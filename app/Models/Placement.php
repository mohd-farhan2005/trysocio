<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Placement extends Model
{
    protected $fillable = [
        'title', 'person_name', 'company_name', 'role',
        'image', 'display_order', 'is_featured_home', 'is_active',
    ];

    protected function casts(): array
    {
        return ['is_featured_home' => 'boolean', 'is_active' => 'boolean'];
    }
}
