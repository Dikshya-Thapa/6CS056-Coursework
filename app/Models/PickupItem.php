<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PickupItem extends Model
{
    protected $fillable = [
        'pickup_request_id',
        'scrap_category_id',
        'estimated_weight',
        'actual_weight',
        'price_per_kg',
        'photo',
        'estimated_amount',
        'final_amount',
    ];

    protected $casts = [
        'estimated_weight' => 'decimal:2',
        'actual_weight' => 'decimal:2',
        'price_per_kg' => 'decimal:2',
        'estimated_amount' => 'decimal:2',
        'final_amount' => 'decimal:2',
    ];

    public function pickupRequest(): BelongsTo
    {
        return $this->belongsTo(PickupRequest::class);
    }

    public function scrapCategory(): BelongsTo
    {
        return $this->belongsTo(ScrapCategory::class);
    }
}