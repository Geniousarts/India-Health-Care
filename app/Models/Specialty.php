<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Specialty extends Model
{
    public $timestamps = false;

    // ✅ FIX: Use fillable (not guarded)
    protected $fillable = [
        'name',
        'slug',
        'icon',
        'color',
        'bg_color',
        'text',
        'status',
    ];

    protected $casts = [
        'status' => 'boolean',
    ];
}
