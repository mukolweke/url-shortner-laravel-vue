<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Url extends Model
{
    protected $fillable = [
        'original_url',
        'short_code',
        'custom_alias',
        'expire_at',
        'clicks',
    ];

    protected $casts = [
        'expire_at' => 'datetime'
    ];

    public function getSlugAttribute()
    {
        return $this->custom_alias ?? $this->short_code;
    }

    // scope active -> tracked when click
    public function scopeActive($query)
    {
        return $query->where(function($q) {
            $q->whereNull('expire_at')
            ->orWhere('expire_at', '>', now());
        });
    }
}
