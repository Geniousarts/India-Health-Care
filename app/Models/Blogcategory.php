<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Blogcategory extends Model
{
    protected $fillable = ['name', 'slug', 'category_name', 'status'];

    public function blogs(): HasMany
    {
        return $this->hasMany(Blog::class, 'blogcat_id');
    }
}
