<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'client_id', 'talent_id', 'service_id',
        'notes', 'amount', 'deadline', 'status'
    ];

    public function client()
    {
        return $this->belongsTo(User::class, 'client_id');
    }

    public function talent()
    {
        return $this->belongsTo(User::class, 'talent_id');
    }

    public function service()
    {
        return $this->belongsTo(Service::class);
    }

    public function escrow()
    {
        return $this->hasOne(Escrow::class);
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }
}