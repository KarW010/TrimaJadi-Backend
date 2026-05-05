<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentVerification extends Model
{
    protected $fillable = [
        'user_id', 'nim', 'university', 'faculty',
        'major', 'ktm_photo', 'status',
        'rejection_reason', 'verified_at'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}