<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Specialty extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $with = ['meta'];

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

    /**
     * Meta tags
     */
    public function meta()
    {
        return $this->morphOne(Metainfo::class, 'metable');
    }

    public function doctors()
{
    return $this->belongsToMany(
        Doctor::class,
        'doctor_specialty',
        'specialty_id',
        'doctor_id'
    );
}
}
