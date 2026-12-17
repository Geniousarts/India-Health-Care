<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Menu extends Model
{
    use HasFactory;

    public $timestamps = false;

    // ✅ FIX: Use fillable (not guarded)
    protected $fillable = [
        'parent_id',
        'title',
        'url',
        'type',
        'position',
        'group_id',
        'status',
    ];

    protected $casts = [
        'parent_id' => 'integer',
        'type' => 'integer',
        'position' => 'integer',
        'group_id' => 'integer',
        'status' => 'boolean',
    ];

    public function group(): BelongsTo
    {
        return $this->belongsTo(Menugroup::class);
    }

    /**
     * Parent menu (self-referential)
     */
    public function menu(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    /**
     * Alias relation named `parent` for clarity in views/controllers
     */
    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    /**
     * Child menus
     */
    public function children()
    {
        return $this->hasMany(self::class, 'parent_id');
    }

    public function title(): Attribute
    {
        return Attribute::make(
            get: fn (string $value) => ucfirst($value),
        );
    }

    public function page(): HasOne
    {
        return $this->hasOne(Page::class);
    }

    public function scopeActive($query, $status)
    {
        return $query->where('status', $status);
    }

    public function scopeGroup($query, $group_id)
    {
        return $query->where('group_id', $group_id);
    }

    public function meta()
    {
        return $this->morphOne(Metainfo::class, 'metable');
    }

    protected function megamenu(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => (bool) $value,           // Cast 1/0 to true/false
            set: fn ($value) => $value ? 1 : 0
        );
    }
}
