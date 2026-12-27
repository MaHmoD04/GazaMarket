<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\DB;

class Auction extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id',
        'start_price',
        'current_price',
        'min_increment',
        'start_time',
        'end_time',
        'winner_id',
        'status',
    ];

    protected $casts = [
        'start_price' => 'decimal:2',
        'current_price' => 'decimal:2',
        'min_increment' => 'decimal:2',
        'start_time' => 'datetime',
        'end_time' => 'datetime',
    ];

    // Relations
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function winner()
    {
        return $this->belongsTo(User::class, 'winner_id');
    }

    public function bids()
    {
        return $this->hasMany(Bid::class)->orderBy('amount', 'desc');
    }

    public function highestBid()
    {
        return $this->hasOne(Bid::class)->orderBy('amount', 'desc');
    }

    /** المزادات المعروضة للناس: منتجها مقبول من الإدارة ووقتها لم ينته */
    public function scopeLive($query)
    {
        return $query->where('status', 'active')
            ->where('end_time', '>', now())
            ->whereHas('product', fn ($q) => $q->approved());
    }

    // Helpers
    public function isActive(): bool
    {
        return $this->status === 'active'
            && $this->product->isApproved()
            && now()->between($this->start_time, $this->end_time);
    }

    public function hasEnded(): bool
    {
        return $this->status === 'ended' || ($this->product->isApproved() && now()->greaterThan($this->end_time));
    }

    public function timeRemaining()
    {
        if ($this->hasEnded()) {
            return 'انتهى المزاد';
        }

        return $this->end_time->diffForHumans();
    }

    public function minimumBid(): float
    {
        return (float) $this->current_price + (float) $this->min_increment;
    }

    public function canBid(float $amount): bool
    {
        return $this->isActive() && $amount >= $this->minimumBid();
    }

    /** القفل يمنع قبول مزايدتين في اللحظة نفسها على السعر القديم */
    public function placeBid(User $user, float $amount): Bid
    {
        return DB::transaction(function () use ($user, $amount) {
            $auction = static::lockForUpdate()->findOrFail($this->id);
            if (! $auction->canBid($amount)) {
                throw new \DomainException('سبقك أحد بمزايدة أو انتهى المزاد. راجع السعر الحالي وحاول مرة أخرى.');
            }
            $bid = $auction->bids()->create(['user_id' => $user->id, 'amount' => $amount]);
            $auction->update(['current_price' => $amount]);

            return $bid;
        });
    }

    /** سحب كل مزايدات المستخدم من مزاد مفتوح، ويعود السعر إلى أعلى مزايدة باقية أو سعر البداية */
    public function withdrawBids(User $user): bool
    {
        return DB::transaction(function () use ($user) {
            $auction = static::lockForUpdate()->findOrFail($this->id);
            if (! $auction->isActive() || ! Bid::where('auction_id', $auction->id)->where('user_id', $user->id)->delete()) {
                return false;
            }
            $highest = Bid::where('auction_id', $auction->id)->max('amount');
            $auction->update(['current_price' => $highest ?? $auction->start_price]);

            return true;
        });
    }

    /** إنهاء المزاد وتحديد الفائز. إذا لم يزايد أحد يعود المنتج إلى صاحبه دون بيع. */
    public function finish(): void
    {
        DB::transaction(function () {
            $auction = static::lockForUpdate()->findOrFail($this->id);
            if ($auction->status !== 'active') {
                return;
            }
            $highest = Bid::where('auction_id', $auction->id)->orderByDesc('amount')->first();
            $auction->update([
                'status' => 'ended',
                'winner_id' => $highest?->user_id,
                'end_time' => $auction->end_time->min(now()),
            ]);
            if ($highest) {
                $auction->product->update(['status' => 'sold']);
            }
        });
        $this->refresh();
    }

    /** إغلاق كل مزاد انتهى وقته. المنتج غير المقبول لا يُحسب وقته. */
    public static function closeExpired(): int
    {
        $expired = static::where('status', 'active')
            ->where('end_time', '<=', now())
            ->whereHas('product', fn ($q) => $q->approved())
            ->get();
        $expired->each->finish();

        return $expired->count();
    }
}
