<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SmtpSetting extends Model
{
    // ✅ FIX: Use fillable (not guarded)
    protected $fillable = [
        'mailer',
        'host',
        'port',
        'username',
        'password',
        'encryption',
        'from_name',
        'from_email',
    ];

    protected $casts = [];
}
