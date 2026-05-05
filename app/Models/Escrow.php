<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Escrow extends Model
{
    protected $fillable = [
        'order_id', 'amount', 'status', 'released_at'
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}