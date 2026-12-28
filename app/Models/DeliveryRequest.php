<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** طلب توصيل من مشترٍ إلى عامل ديليفري اختاره بنفسه. */
class DeliveryRequest extends Model
{
    public const STATUSES = [
        'pending' => 'بانتظار رد الديليفري',
        'accepted' => 'تم القبول، قيد التوصيل',
        'rejected' => 'اعتذر الديليفري',
        'delivered' => 'تم التسليم',
        'cancelled' => 'ملغى',
    ];

    public const OPEN = ['pending', 'accepted'];

    protected $fillable = [
        'product_id', 'product_title', 'buyer_id', 'delivery_provider_id',
        'price', 'phone', 'address', 'note', 'status', 'provider_seen',
    ];

    protected $casts = ['price' => 'decimal:2', 'provider_seen' => 'boolean'];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function buyer()
    {
        return $this->belongsTo(User::class, 'buyer_id');
    }

    public function deliveryProvider()
    {
        return $this->belongsTo(DeliveryProvider::class);
    }

    /** تغيير الحالة فقط إذا كانت ما زالت كما نتوقع، حتى لا يتعارض طلبان في اللحظة نفسها */
    public function moveTo(string $status, string $from): bool
    {
        $done = static::whereKey($this->id)->where('status', $from)->update(['status' => $status]) === 1;

        if ($done) {
            // الإلغاء من المشتري فيُبلَّغ الديليفري، وباقي الحالات يُبلَّغ بها المشتري
            $to = $status === 'cancelled' ? $this->deliveryProvider?->user : $this->buyer;
            $to?->notify(new \App\Notifications\MarketAlert("طلب توصيل «{$this->product_title}»: ".self::STATUSES[$status]));
        }

        return $done;
    }
}
