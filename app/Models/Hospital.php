<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Hospital extends Model
{
    use HasFactory;

    protected $with = ['meta'];

    // ✅ FIX: Use fillable (not guarded)
    protected $fillable = [
        'name',
        'slug',
        'phone',
        'email',
        'address',
        'location_ids',
        'doctor_ids',
        'year_established',
        'number_of_beds',
        'facilities_ids',
        'specialty_ids',
        'short_description',
        'small_image',
        'image',
        'logo',
        'text',
        'rating',
        'featured',
        'status',
    ];

    protected $casts = [
        'rating' => 'decimal:2',
        'featured' => 'boolean',
        'status' => 'boolean',
    ];

    /**
     * Doctors working in this hospital
     */
    public function doctors()
    {
        return $this->hasMany(Doctor::class);
    }

    /**
     * Branches of this hospital
     */
    public function branches()
    {
        return $this->hasMany(Branch::class, 'hospital_id');
    }

    /**
     * Get Videos
     */
    public function videos()
    {
        return $this->morphMany(Video::class, 'type', 'type', 'type_id');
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
        $ids = ! empty($this->location_ids) ? explode(',', $this->location_ids) : [];

        return Location::whereIn('id', $ids);
    }

    /**
     * Meta tags
     */
    public function meta()
    {
        return $this->morphOne(Metainfo::class, 'metable');
    }
}
