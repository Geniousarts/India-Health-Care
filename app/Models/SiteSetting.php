<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SiteSetting extends Model
{
    // ✅ FIX: Use fillable (not guarded)
    protected $fillable = [
        'logo',
        'favicon',
        'site_title',
        'app_name',
        'meta_description',
        'meta_keywords',
        'about',
        'phone',
        'address',
        'email',
        'send_email',
        'facebook',
        'twitter',
        'pinterest',
        'instagram',
        'youtube',
        'copywrite',
        'pagination',
        'script',
        'body_script',
        'disclaimer'
    ];

    protected $casts = [
        'pagination' => 'integer',
    ];
}
