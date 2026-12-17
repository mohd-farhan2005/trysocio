<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Event extends Model
{
    protected $fillable = [
        'branch_id', 'title', 'category', 'event_date', 'event_time',
        'location', 'short_description', 'full_description', 'image', 'is_active',
    ];

    protected function casts(): array
    {
        return ['event_date' => 'date', 'is_active' => 'boolean'];
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }
}
