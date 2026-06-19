<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CopyTrade extends Model
{
    protected $fillable = [
        'follower_id',
        'leader_id',
        'is_active',
        'max_amount_per_trade',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'max_amount_per_trade' => 'float',
        ];
    }

    public function follower()
    {
        return $this->belongsTo(User::class, 'follower_id');
    }

    public function leader()
    {
        return $this->belongsTo(User::class, 'leader_id');
    }
}
