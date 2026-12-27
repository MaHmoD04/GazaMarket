<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Bid extends Model
{
    use HasFactory;

    protected $fillable = [
    'auction_id',
    'user_id',
    'amount',
    'seller_seen',
];

protected $casts = [
    'amount' => 'decimal:2',
    'seller_seen' => 'boolean',
];

    public function auction()
    {
        return $this->belongsTo(Auction::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
