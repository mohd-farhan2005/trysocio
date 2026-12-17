<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SeoPage extends Model
{
    protected $fillable = [
        'page_key', 'page_label', 'seo_title', 'meta_description',
        'meta_keywords', 'canonical_url', 'meta_robots', 'og_title',
    ];
}
