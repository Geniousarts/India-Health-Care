<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Specialty extends Model
{
    // ✅ FIX: Use fillable (not guarded)
    protected $fillable = [
        'name',
        'slug',
        'icon',
        'color',
        'text',
        'status',
    ];

    protected $casts = [
        'status' => 'boolean',
    ];
}
