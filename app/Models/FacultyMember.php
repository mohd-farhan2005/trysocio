<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FacultyMember extends Model
{
    protected $fillable = [
        'branch_id', 'name', 'designation', 'qualification', 'experience',
        'email', 'phone', 'linkedin_url', 'bio', 'photo', 'display_order', 'is_active',
    ];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }
}
