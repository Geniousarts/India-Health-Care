<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Video extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $fillable = [
        'title',
        'url',
        'type',
        'type_id',
        'status',
    ];

    public function owner()
    {
        return $this->morphTo('owner', 'type', 'type_id');
    }
}
