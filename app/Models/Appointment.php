<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{

    protected $guarded = [];
    // ✅ FIX: Use fillable (not guarded)
    protected $fillable = [
        'doctor_id',
        'patient_id',
        'scheduled_at',
        'status',
        'reason',
        'notes',
    ];

    protected $casts = [
        'doctor_id'    => 'integer',
        'patient_id'   => 'integer',
        'scheduled_at' => 'datetime',
    ];
}
