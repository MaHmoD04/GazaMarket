<?php

namespace App\Support;

/** المدن كما تُحفظ في قاعدة البيانات، مع الاسم المعروض. */
class Cities
{
    public const ALL = [
        'Gaza' => 'غزة',
        'الشمال' => 'الشمال',
        'الوسطى' => 'الوسطى',
        'خان يونس' => 'خان يونس',
        'رفح' => 'رفح',
    ];

    public static function name(?string $key): string
    {
        return self::ALL[$key] ?? (string) $key;
    }
}
