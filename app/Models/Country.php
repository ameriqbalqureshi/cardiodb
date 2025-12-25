<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Country extends Model
{
    protected $fillable = [
        'name',
        'code',
        'iso2',
        'phone_code',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function profiles()
    {
        return $this->hasMany(Profile::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
