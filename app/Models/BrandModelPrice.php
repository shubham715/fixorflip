<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BrandModelPrice extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'brand_id',
        'brand_model_id',
        'variation_id_1',
        'variation_option_id_1',
        'variation_id_2',
        'variation_option_id_2',
        'variation_id_3',
        'variation_option_id_3',
        'variation_id_4',
        'variation_option_id_4',
        'variation_id_5',
        'variation_option_id_5',
        'variation_id_6',
        'variation_option_id_6',
        'variation_id_7',
        'variation_option_id_7',
        'device_condition_id',
        'price',
        'note',
        'status',
    ];

    protected $casts = [
        'status' => 'boolean',
        'price' => 'decimal:2',
    ];

    /**
     * Get the brand that owns this price
     */
    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class);
    }

    /**
     * Get the brand model that owns this price
     */
    public function brandModel(): BelongsTo
    {
        return $this->belongsTo(BrandModel::class);
    }

    /**
     * Get the category that owns this price
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Get the device condition that owns this price
     */
    public function deviceCondition(): BelongsTo
    {
        return $this->belongsTo(DeviceCondition::class);
    }
}