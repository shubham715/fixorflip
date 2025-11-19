<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BrandModelsConfigOption extends Model
{
    use HasFactory;

    protected $fillable = [
        'brand_id',
        'brand_model_id',
        'brand_model_config_id',
        'name',
        'detail',
        'status',
    ];

    protected $casts = [
        'status' => 'boolean',
    ];

    /**
     * Get the brand that owns this option
     */
    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class);
    }

    /**
     * Get the brand model that owns this option
     */
    public function brandModel(): BelongsTo
    {
        return $this->belongsTo(BrandModel::class);
    }

    /**
     * Get the configuration that owns this option
     */
    public function brandModelsConfig(): BelongsTo
    {
        return $this->belongsTo(BrandModelsConfig::class);
    }
}