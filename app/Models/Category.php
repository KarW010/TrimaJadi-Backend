<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = [
        'name', 'icon', 'description', 'is_active'
    ];

    public function services()
    {
        return $this->hasMany(Service::class);
    }
}