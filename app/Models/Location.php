<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Location extends Model
{
    // ✅ FIX: Use fillable (not guarded)
    protected $fillable = [
        'name',
        'slug',
        'parent_id',
        'text',
        'status',
    ];

    protected $casts = [
        'parent_id' => 'integer',
        'status'    => 'boolean',
    ];

    public function parent()
    {
        return $this->belongsTo(Location::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(Location::class, 'parent_id');
    }
}
