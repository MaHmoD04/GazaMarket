<?php

namespace App\Support;

/** صلاحيات الأدمن الفرعي. الأدمن الأساسي يملكها كلها دائمًا، وهو وحده من يضيف أدمن. */
class Permissions
{
    public const ALL = [
        'approve' => 'قبول ورفض طلبات المنتجات',
        'delete' => 'حذف المنتجات',
        'ads' => 'إضافة الإعلانات وحذفها',
        'delivery' => 'قبول ورفض عمال الديليفري',
    ];

    public static function labels(array $keys): string
    {
        return implode('، ', array_intersect_key(self::ALL, array_flip($keys)));
    }
}
