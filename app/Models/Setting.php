<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    /** رقم مؤقت، يغيّره الأدمن من صفحة الإعلانات */
    public const DEFAULT_ADS_PHONE = '0590000000';

    protected $primaryKey = 'key';

    protected $keyType = 'string';

    public $incrementing = false;

    public $timestamps = false;

    protected $fillable = ['key', 'value'];

    public static function adsPhone(): string
    {
        return static::find('ads_phone')?->value ?: self::DEFAULT_ADS_PHONE;
    }
}
