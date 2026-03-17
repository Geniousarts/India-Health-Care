<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    // ✅ FIX: Use fillable (not guarded)
    protected $fillable = [
        'name',
        'text',
        'status',
    ];

    protected $casts = [
        'status' => 'boolean',
    ];
}
