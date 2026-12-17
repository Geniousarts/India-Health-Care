<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

class Menugroup extends Model
{
    public $timestamps = false;

    // ✅ FIX: Use fillable (not guarded)
    protected $fillable = [
        'title',
    ];

    protected $casts = [];

    public function title(): Attribute
    {
        return Attribute::make(
            get: fn (string $value) => ucfirst($value),
        );
    }
}
