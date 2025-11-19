<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BrandModelsConfig extends Model
{
    use HasFactory;

    protected $fillable = [
        'brand_id',
        'brand_model_id',
        'name',
        'subtitle',
        'help_title',
        'help_details_small',
        'help_details_large',
        'status',
    ];

    protected $casts = [
        'status' => 'boolean',
    ];

    /**
     * Get the brand that owns this configuration
     */
    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class);
    }

    /**
     * Get the brand model that owns this configuration
     */
    public function brandModel(): BelongsTo
    {
        return $this->belongsTo(BrandModel::class);
    }

    /**
     * Get all configuration options for this config
     */
    public function brandModelsConfigOptions(): HasMany
    {
        return $this->hasMany(BrandModelsConfigOption::class);
    }
}