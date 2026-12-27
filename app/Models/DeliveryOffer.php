<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class DeliveryOffer extends Model
{
    use HasFactory;

    protected $fillable = [
        'delivery_provider_id',
        'product_id',
        'price',
        'estimated_days',
        'notes',
        'status',
        'seller_seen',
        'delivery_seen',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'seller_seen' => 'boolean',
        'delivery_seen' => 'boolean',
    ];

    public function deliveryProvider()
    {
        return $this->belongsTo(DeliveryProvider::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}