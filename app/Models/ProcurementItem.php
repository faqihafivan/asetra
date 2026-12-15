<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'procurement_id',
    'item_id',
    'funding_source_id',
    'initial_location_id',
    'quantity',
    'unit_price',
    'subtotal',
    'photo_path',
])]
class ProcurementItem extends Model
{
    use HasFactory;

    public function procurement(): BelongsTo
    {
        return $this->belongsTo(Procurement::class);
    }

    public function item(): BelongsTo
    {
        return $this->belongsTo(Item::class)->withTrashed();
    }

    public function fundingSource(): BelongsTo
    {
        return $this->belongsTo(FundingSource::class)->withTrashed();
    }

    public function initialLocation(): BelongsTo
    {
        return $this->belongsTo(Location::class, 'initial_location_id')->withTrashed();
    }

    public function assetUnits(): HasMany
    {
        return $this->hasMany(AssetUnit::class);
    }
}
