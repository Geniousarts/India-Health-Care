<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Doctor extends Model
{
    use HasFactory;

    protected $guarded = [];

    /**
     * Cast JSON fields
     */
    protected $casts = [
        'specialty_ids' => 'array',
        'service_ids' => 'array',
        'education_ids' => 'array',
        'featured' => 'boolean',
        'status' => 'boolean',
    ];

    /**
     * Doctor belongs to a hospital
     */
    public function hospital()
    {
        return $this->belongsTo(Hospital::class);
    }

    /**
     * Get specialties
     */
    public function specialties()
    {
        return Specialty::whereIn('id', $this->specialty_ids ?? []);
    }

    /**
     * Get services
     */
    public function services()
    {
        return Service::whereIn('id', $this->service_ids ?? []);
    }

    /**
     * Get education
     */
    public function educations()
    {
        return Education::whereIn('id', $this->education_ids ?? []);
    }

    /**
     * Full name accessor
     */
    public function getFullNameAttribute()
    {
        return trim($this->first_name . ' ' . $this->middle_name . ' ' . $this->last_name);
    }
}
