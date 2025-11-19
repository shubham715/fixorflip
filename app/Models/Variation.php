<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Variation extends Model
{
    protected $fillable = [
        'category_id',
        'title',
        'subtitle',
        'help_title',
        'help_detail_small',
        'help_detail_large',
        'status',
    ];

    protected $casts = [
        'status' => 'boolean',
    ];

    /**
     * Get the category that owns the variation.
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Get the variation options for this variation.
     */
    public function variationOptions(): HasMany
    {
        return $this->hasMany(VariationOption::class);
    }
}
