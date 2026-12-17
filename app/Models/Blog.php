<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Blog extends Model
{
    protected $fillable = [
        'category_id', 'title', 'slug', 'short_description', 'content',
        'author_name', 'reading_time', 'views', 'featured_image',
        'seo_title', 'meta_description', 'meta_keywords',
        'is_published', 'is_featured',
    ];

    protected function casts(): array
    {
        return ['is_published' => 'boolean', 'is_featured' => 'boolean'];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }
}
