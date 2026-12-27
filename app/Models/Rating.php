<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Rating extends Model
{
    use HasFactory;

    protected $fillable = [
        'from_user_id',
        'to_user_id',
        'product_id',
        'delivery_offer_id',
        'score',
        'comment',
        'type',
    ];

    public function fromUser()
    {
        return $this->belongsTo(User::class, 'from_user_id');
    }

    public function toUser()
    {
        return $this->belongsTo(User::class, 'to_user_id');
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function deliveryOffer()
    {
        return $this->belongsTo(DeliveryOffer::class);
    }
}
