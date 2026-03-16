<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Hospital extends Model
{
    use HasFactory;

    protected $guarded = [];

    /**
     * Doctors working in this hospital
     */
    public function doctors()
    {
        return $this->hasMany(Doctor::class);
    }

    /**
     * Hospital specialties
     */
    public function specialties()
    {
        return $this->belongsToMany(
            Specialty::class,
            'hospital_specialties',
            'hospital_id',
            'specialty_id'
        );
    }

    /**
     * Hospital facilities
     */
    public function facilities()
    {
        return $this->belongsToMany(
            Facility::class,
            'hospital_facilities',
            'hospital_id',
            'facility_id'
        );
    }

    /**
     * Locations where hospital exists
     */
    public function locations()
    {
        return $this->belongsToMany(
            Location::class,
            'hospital_locations',
            'hospital_id',
            'location_id'
        );
    }
}
