<?php

namespace App\Models;

use Database\Factories\WorkExperienceFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WorkExperience extends Model
{
    /** @use HasFactory<WorkExperienceFactory> */
    use HasFactory;

    protected $table = 'work_experiences';

    public $timestamps = false;

    protected $fillable = [
        'doctor_id',
        'title',
        'organization',
        'start_year',
        'end_year',
        'description',
        'status',
    ];

    protected $casts = [
        'start_year' => 'integer',
        'end_year' => 'integer',
        'status' => 'boolean',
    ];

    /**
     * The doctor this work experience record belongs to.
     */
    public function doctor()
    {
        return $this->belongsTo(Doctor::class);
    }
}
