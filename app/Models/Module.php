<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Module extends Model
{
    public $timestamps = false;

    // ✅ FIX: Use fillable (not guarded)
    protected $fillable = [
        'name',
        'heading',
        'link',
        'small_text',
        'image',
        'text',
        'status',
    ];

    protected $casts = [
        'status' => 'boolean',
    ];

    public function scopeActive($query, $status)
    {
        return $query->where('status', $status);
    }
}
