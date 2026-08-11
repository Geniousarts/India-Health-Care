<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Education extends Model
{
    protected $table = 'educations';
    public $timestamps = false;

    // ✅ Use fillable instead of guarded (security best practice)
    protected $fillable = [
        'degree',
        'text',
        'status',
    ];

    // ✅ Casting for consistency
    protected $casts = [
        'status' => 'boolean',
    ];
}
