<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Services extends Model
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

    public $timestamps = false;
}
