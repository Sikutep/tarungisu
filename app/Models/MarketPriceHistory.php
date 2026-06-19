<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MarketPriceHistory extends Model
{
    protected $fillable = [
        'market_id',
        'price_yes',
        'price_no',
        'created_at',
    ];

    public function market()
    {
        return $this->belongsTo(Market::class);
    }
}
