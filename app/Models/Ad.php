<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ad extends Model
{
    /** أماكن الإعلانات في الموقع */
    public const PLACEMENTS = [
        'home_top' => 'الرئيسية: أعلى الصفحة',
        'home_middle' => 'الرئيسية: بين المنتجات والمزادات',
        'products_top' => 'صفحة المنتجات: فوق القائمة',
        'auctions_top' => 'صفحة المزادات: فوق القائمة',
        'product_page' => 'صفحة تفاصيل المنتج: أسفل الصفحة',
    ];

    protected $fillable = ['user_id', 'title', 'image_path', 'link', 'placement', 'is_active'];

    protected $casts = ['is_active' => 'boolean'];

    public function scopeShownIn($query, string $placement)
    {
        return $query->where('placement', $placement)->where('is_active', true)->latest('id');
    }

    /** الرابط قد يكون موقعًا أو رقم هاتف */
    public function href(): ?string
    {
        return $this->link && ! str_starts_with($this->link, 'http') ? 'tel:'.$this->link : $this->link;
    }
}
