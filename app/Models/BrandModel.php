<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BrandModel extends Model
{
    use HasFactory;

    protected $fillable = [
        'brand_id',
        'name',
        'subtitle',
        'slug',
        'image',
        'status',
    ];

    protected $casts = [
        'status' => 'boolean',
    ];

    /**
     * Get the brand that owns this model
     */
    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class);
    }

    /**
     * Get all configurations for this brand model
     */
    public function brandModelsConfigs(): HasMany
    {
        return $this->hasMany(BrandModelsConfig::class);
    }

    /**
     * Get all prices for this brand model
     */
    public function brandModelPrices(): HasMany
    {
        return $this->hasMany(BrandModelPrice::class);
    }
}