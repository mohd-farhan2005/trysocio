<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Branch extends Model
{
    protected $fillable = [
        'name', 'city', 'slug', 'short_description', 'full_description',
        'phone', 'alt_phone', 'email', 'whatsapp', 'address', 'map_embed_url',
        'facilities', 'seo_title', 'meta_description', 'meta_keywords',
        'is_active', 'is_hq', 'display_order', 'banner_image', 'thumbnail_image',
    ];

    protected function casts(): array
    {
        return [
            'facilities' => 'array',
            'is_active' => 'boolean',
            'is_hq' => 'boolean',
        ];
    }

    public function faculty(): HasMany
    {
        return $this->hasMany(FacultyMember::class);
    }
}
