<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Education extends Model
{
    protected $table = 'educations';

    // ✅ Use fillable instead of guarded (security best practice)
    protected $fillable = [
        'doctor_id',
        'degree',
        'institution',
        'field_of_study',
        'year_completed',
        'text',
        'status',
    ];

    // ✅ Casting for consistency
    protected $casts = [
        'year_completed' => 'integer',
        'status' => 'boolean',
    ];
}
