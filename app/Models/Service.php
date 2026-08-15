<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    use HasFactory;

    // ✅ FIX: Use fillable (not guarded)
    protected $fillable = [
        'name',
        'text',
        'status',
    ];

    public $timestamps = false;

    /**
     * Meta tags
     */
    public function meta()
    {
        return $this->morphOne(Metainfo::class, 'metable');
    }
}
