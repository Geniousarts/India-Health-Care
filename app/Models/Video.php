<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Video extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'title',
        'url',
        'type',
        'type_id',
        'status',
    ];

    public function type()
    {
        return $this->morphTo(__FUNCTION__, 'type', 'type_id');
    }
}
