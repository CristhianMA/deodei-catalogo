<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Product extends Model
{
    protected $fillable = [
        'line_id',
        'name',
        'slug',
        'subtitle',
        'benefits',
        'active_ingredients',
        'hair_or_concern',
        'presentations',
        'image_path',
        'is_featured',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'benefits' => 'array',
        'is_featured' => 'boolean',
        'is_active' => 'boolean',
    ];

    public function line(): BelongsTo
    {
        return $this->belongsTo(Line::class);
    }
}
