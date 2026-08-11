<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Doctor extends Model
{
    use HasFactory;
    protected $with = ['meta'];
    // ✅ Fillable (complete + secure)
    protected $fillable = [
        'hospital_id',
        'first_name',
        'middle_name',
        'last_name',
        'slug',
        'email',
        'phone',
        'gender',
        'specialty_ids',
        'service_ids',
        'education_ids',
        'consultation_price',
        'address',
        'short_description',
        'text',
        'bio',
        'rating',
        'featured',
        'profile_image',
        'status',
    ];

    // ✅ Casts (important for JSON + booleans)
    protected $casts = [
        'specialty_ids' => 'array',
        'service_ids' => 'array',
        'education_ids' => 'array',
        'consultation_price' => 'decimal:2',
        'rating' => 'decimal:2',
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
     * Get Videos
     */
    public function videos()
    {
        return $this->morphMany(Video::class, 'type');
    }

    /**
     * Full name accessor
     */
    public function getFullNameAttribute()
    {
        return implode(' ', array_filter([
            trim($this->first_name),
            trim($this->middle_name),
            trim($this->last_name),
        ]));
    }
    /**
     * Meta tags
     */
    public function meta()
    {
        return $this->morphOne(Metainfo::class, 'metable');
    }
}
