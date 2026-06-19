<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RewardItem extends Model
{
    protected $fillable = [
        'name',
        'description',
        'price_hc',
        'image_url',
        'stock',
    ];
}
