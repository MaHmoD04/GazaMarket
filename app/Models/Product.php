<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Support\PublicImage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'category_id',
        'title',
        'slug',
        'description',
        'condition',
        'price',
        'sale_type',
        'location',
        'city',
        'contact_phone',
        'status',
        'rejection_reason',
        'views_count',
        'is_featured',
    ];

    public const STATUSES = ['pending' => 'بانتظار الموافقة', 'approved' => 'معروض', 'rejected' => 'مرفوض', 'sold' => 'مباع'];

    public const CONDITIONS = ['new' => 'جديد', 'used_like_new' => 'مستعمل كالجديد', 'used_good' => 'مستعمل جيد', 'used_fair' => 'مستعمل مقبول'];

    protected $casts = [
        'price' => 'decimal:2',
        'is_featured' => 'boolean',
    ];

    // Boot method for slug
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($product) {
            $product->slug = Str::slug($product->title) . '-' . Str::random(5);
        });
    }

    // Relations
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function images()
    {
        return $this->hasMany(ProductImage::class)->orderBy('sort_order');
    }

    public function primaryImage()
    {
        return $this->hasOne(ProductImage::class)->where('is_primary', true);
    }

    public function auction()
    {
        return $this->hasOne(Auction::class);
    }

    public function deliveryOffers()
    {
        return $this->hasMany(DeliveryOffer::class);
    }

    public function ratings()
    {
        return $this->hasMany(Rating::class);
    }

    public function deliveryRequests()
    {
        return $this->hasMany(DeliveryRequest::class);
    }

    // Scopes
    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    /**
     * كل كلمة مطلوبة، وتطابق أول الكلمة مع «ال» التعريف أو بدونها: "اللابتوب" تصبح +(لابتوب* اللابتوب*).
     * الكلمات الأقصر من 3 أحرف لا يفهرسها MySQL فنتجاهلها.
     */
    public static function searchWords(string $term): string
    {
        $words = preg_split('/[^\p{L}\p{M}\p{N}]+/u', $term, -1, PREG_SPLIT_NO_EMPTY) ?: [];
        $words = array_slice(array_filter($words, fn ($w) => mb_strlen($w) >= 3), 0, 8);

        return implode(' ', array_map(function ($word) {
            $stem = preg_replace('/^ال(?=.{3,})/u', '', $word);

            return "+({$stem}* ال{$stem}*)";
        }, $words));
    }

    /** البحث في العنوان والوصف. على MySQL يستخدم فهرسًا نصيًا بدل قراءة كل المنتجات. */
    public function scopeSearch($query, string $term)
    {
        $connection = $query->getConnection();
        $words = self::searchWords($term);
        if ($words !== '' && in_array($connection->getDriverName(), ['mysql', 'mariadb'], true)) {
            return $query->whereRaw('MATCH (title, description) AGAINST (? IN BOOLEAN MODE)', [$words]);
        }

        return $query->where(fn ($q) => $q->where('title', 'like', "%{$term}%")->orWhere('description', 'like', "%{$term}%"));
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeFixed($query)
    {
        return $query->where('sale_type', 'fixed');
    }

    public function scopeAuction($query)
    {
        return $query->where('sale_type', 'auction');
    }

    // Helpers
    public function isAuction(): bool
    {
        return $this->sale_type === 'auction';
    }

    public function isApproved(): bool
    {
        return $this->status === 'approved';
    }

    /** الموافقة على المنتج. وقت المزاد يبدأ من لحظة الموافقة وليس من لحظة الإضافة. */
    public function approve(): void
    {
        DB::transaction(function () {
            $this->update(['status' => 'approved', 'rejection_reason' => null]);
            $auction = $this->auction;
            if ($auction && $auction->status === 'active' && ! $auction->bids()->exists()) {
                $length = $auction->start_time->diffInSeconds($auction->end_time, true);
                $auction->update(['start_time' => now(), 'end_time' => now()->addSeconds((int) $length)]);
            }
        });
    }

    /** حذف المنتج وكل ما يتبعه، مع إلغاء طلبات التوصيل المفتوحة عليه وحذف صوره من القرص. */
    public function remove(): void
    {
        $images = $this->images()->pluck('image_path');
        DB::transaction(function () {
            $this->deliveryRequests()->whereIn('status', DeliveryRequest::OPEN)->update(['status' => 'cancelled']);
            $this->deliveryRequests()->update(['product_id' => null]);
            Rating::where('product_id', $this->id)->update(['product_id' => null]);
            Report::where('product_id', $this->id)->update(['product_id' => null]);
            Rating::whereIn('delivery_offer_id', $this->deliveryOffers()->select('id'))->update(['delivery_offer_id' => null]);
            $this->deliveryOffers()->delete();
            if ($this->auction) {
                Bid::where('auction_id', $this->auction->id)->delete();
                $this->auction->delete();
            }
            $this->images()->delete();
            $this->delete();
        });
        $images->each(fn ($path) => PublicImage::delete($path));
    }

    /** من يحق له طلب توصيل: أي مشترٍ لمنتج بسعر ثابت، أو الفائز وحده في المزاد المنتهي. */
    public function canBeDeliveredTo(User $user): bool
    {
        if ($this->user_id === $user->id || $user->isDelivery()) {
            return false;
        }
        if (! $this->isAuction()) {
            return $this->isApproved();
        }

        return $this->isWonBy($user);
    }

    public function isWonBy(User $user): bool
    {
        return $this->status === 'sold' && $this->auction?->winner_id === $user->id;
    }

    public function incrementViews()
    {
        $this->increment('views_count');
    }
}
