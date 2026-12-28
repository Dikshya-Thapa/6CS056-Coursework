<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Rate extends Model
{
    protected $fillable = [
        'scrap_category_id',
        'price_per_kg',
        'effective_date',
        'is_active',
    ];

    protected $casts = [
        'price_per_kg' => 'decimal:2',
        'effective_date' => 'date',
        'is_active' => 'boolean',
    ];

    public function scrapCategory(): BelongsTo
    {
        return $this->belongsTo(ScrapCategory::class);
    }
}