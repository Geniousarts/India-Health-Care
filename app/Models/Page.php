<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Page extends Model
{
    // ✅ FIX: Use fillable (not guarded)
    protected $fillable = [
        'name',
        'menu_id',
        'link',
        'small_text',
        'image',
        'text',
        'status',
    ];

    protected $casts = [
        'status' => 'boolean',
    ];

    public function menu(): BelongsTo
    {
        return $this->belongsTo(Menu::class, 'menu_id');
    }

    public function scopeActive($query, $status)
    {
        return $query->where('status', $status);
    }

    public function meta()
    {
        return $this->morphOne(Metainfo::class, 'metable');
    }
}
