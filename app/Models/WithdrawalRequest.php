<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WithdrawalRequest extends Model
{
    protected $fillable = [
        'user_id',
        'amount_hc',
        'status',
        'payment_details',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
