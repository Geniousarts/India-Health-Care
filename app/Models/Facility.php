<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Facility extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $fillable = ['facility_name', 'description', 'status'];

    protected $casts = [
        'status' => 'boolean',
    ];
}
