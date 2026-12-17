<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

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
    public function specialties(): BelongsToMany
    {
        return $this->belongsToMany(Specialty::class, 'doctor_specialty');
    }

    /**
     * Get services
     */
    public function services(): BelongsToMany
    {
        return $this->belongsToMany(Service::class, 'doctor_service');
    }

    /**
     * Get education
     */
    public function educations(): HasMany
    {
        return $this->hasMany(Education::class, 'doctor_id');
    }

    /**
     * Get work experience
     */
    public function workExperiences(): HasMany
    {
        return $this->hasMany(WorkExperience::class, 'doctor_id');
    }

    /**
     * Get Videos
     */
    public function videos(): HasMany
    {
        return $this->hasMany(Video::class, 'type_id')->where('type', 'doctor');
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
