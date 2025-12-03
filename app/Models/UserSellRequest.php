<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserSellRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'unique_id',
        'email',
        'first_name',
        'last_name',
        'phone',
        'address',
        'brand_model_price_id',
        'status',
    ];

    /**
     * Get the brand model price that this request is for
     */
    public function brandModelPrice(): BelongsTo
    {
        return $this->belongsTo(BrandModelPrice::class);
    }
}
