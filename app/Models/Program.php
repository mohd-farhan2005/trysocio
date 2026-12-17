<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Program extends Model
{
    protected $fillable = [
        'category_id', 'title', 'slug', 'duration', 'level', 'eligibility',
        'enquiry_btn_text', 'short_description', 'full_description',
        'highlights', 'learning_outcomes', 'benefits', 'modules', 'branch_ids',
        'seo_title', 'meta_description', 'meta_keywords',
        'is_active', 'is_featured', 'display_order', 'featured_image', 'banner_image',
    ];

    protected function casts(): array
    {
        return [
            'modules' => 'array',
            'branch_ids' => 'array',
            'is_active' => 'boolean',
            'is_featured' => 'boolean',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }
}
