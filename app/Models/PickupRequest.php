<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class PickupRequest extends Model
{
    protected $fillable = [
        'household_id',
        'collector_id',
        'pickup_address',
        'area',
        'latitude',
        'longitude',
        'pickup_date',
        'pickup_time',
        'notes',
        'status',
        'estimated_amount',
        'final_amount',
    ];

    protected $casts = [
        'pickup_date' => 'date',
        'latitude' => 'decimal:7',
        'longitude' => 'decimal:7',
        'estimated_amount' => 'decimal:2',
        'final_amount' => 'decimal:2',
    ];

    public function household(): BelongsTo
    {
        return $this->belongsTo(User::class, 'household_id');
    }

    public function collector(): BelongsTo
    {
        return $this->belongsTo(User::class, 'collector_id');
    }

    public function items(): HasMany
    {
        return $this->hasMany(PickupItem::class);
    }

    public function transaction(): HasOne
    {
        return $this->hasOne(Transaction::class);
    }
}