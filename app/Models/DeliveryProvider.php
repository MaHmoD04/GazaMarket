<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class DeliveryProvider extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'vehicle_type',
        'coverage_areas',
        'is_verified',
        'is_available',
        'average_rating',
        'total_ratings',
        'delivery_price',
        'rejection_reason',
    ];

    protected $casts = [
        'is_verified' => 'boolean',
        'is_available' => 'boolean',
        'average_rating' => 'decimal:2',
        'delivery_price' => 'decimal:2',
    ];

    public const VEHICLES = ['دراجة هوائية', 'دراجة نارية', 'توك توك', 'سيارة', 'شاحنة صغيرة', 'عربة'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function offers()
    {
        return $this->hasMany(DeliveryOffer::class);
    }

    public function requests()
    {
        return $this->hasMany(DeliveryRequest::class);
    }

    /** تُحفظ مناطق العمل كقائمة JSON. البيانات القديمة قد تكون نصًا مفصولًا بفواصل. */
    public function setCoverageAreasAttribute($value): void
    {
        $this->attributes['coverage_areas'] = is_array($value) ? json_encode(array_values($value), JSON_UNESCAPED_UNICODE) : $value;
    }

    public function areas(): array
    {
        $raw = (string) $this->coverage_areas;
        $list = json_decode($raw, true);

        return is_array($list) ? $list : array_values(array_filter(array_map('trim', preg_split('/[,،]/u', $raw))));
    }

    /** حالة طلب الانضمام: approved أو rejected أو pending */
    public function state(): string
    {
        return $this->is_verified ? 'approved' : ($this->rejection_reason ? 'rejected' : 'pending');
    }

    public function scopeAwaitingReview($query)
    {
        return $query->where('is_verified', false)->whereNull('rejection_reason');
    }

    public function scopeVerified($query)
    {
        return $query->where('is_verified', true);
    }

    public function scopeAvailable($query)
    {
        return $query->where('is_available', true);
    }

    public function updateRating(float $newScore)
    {
        $total = $this->total_ratings;
        $currentAvg = $this->average_rating;

        $newTotal = $total + 1;
        $newAvg = (($currentAvg * $total) + $newScore) / $newTotal;

        $this->update([
            'average_rating' => round($newAvg, 2),
            'total_ratings' => $newTotal,
        ]);
    }
}
