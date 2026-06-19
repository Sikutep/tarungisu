<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Market extends Model
{
    protected $fillable = [
        'title',
        'description',
        'category',
        'image_url',
        'status',
        'resolved_outcome',
        'end_time',
        'pool_yes',
        'pool_no',
        'current_price_yes',
        'current_price_no',
        'reference_url',
        'reference_name',
    ];

    protected $casts = [
        'end_time' => 'datetime',
    ];

    public function positions()
    {
        return $this->hasMany(Position::class);
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }

    public function chatMessages()
    {
        return $this->hasMany(ChatMessage::class);
    }

    public function priceHistories()
    {
        return $this->hasMany(MarketPriceHistory::class);
    }
}
