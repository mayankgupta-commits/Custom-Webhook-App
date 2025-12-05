<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Store extends Model
{
    protected $fillable = [
        'domain',
        'access_token',
        'name',
        'email',
        'currency',
        'shopify_plan',
        'country',
        'timezone',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    // users
    public function users()
    {
        return $this->hasMany(User::class);
    }
}



