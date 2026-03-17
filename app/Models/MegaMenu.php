<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MegaMenu extends Model
{
    protected $table = 'mega_menus';

    // ✅ FIX: Use fillable (not guarded)
    protected $fillable = [
        'menu_id',
        'title',
        'links',
    ];

    protected $casts = [
        'menu_id' => 'integer',
    ];

    public $timestamps = false;

    public function getLinkedServiceNamesAttribute()
    {
        $ids = explode(',', $this->links);

        return Service::whereIn('id', $ids)->pluck('name');
    }

    public function menu(): BelongsTo
    {
        return $this->belongsTo(Menu::class, 'menu_id');
    }
}
