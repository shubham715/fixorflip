<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VariationOption extends Model
{
    protected $fillable = [
        'category_id',
        'variation_id',
        'name',
        'details',
        'status',
    ];

    protected $casts = [
        'status' => 'boolean',
    ];

    /**
     * Get the category that owns the variation option.
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Get the variation that owns the variation option.
     */
    public function variation(): BelongsTo
    {
        return $this->belongsTo(Variation::class);
    }
}
