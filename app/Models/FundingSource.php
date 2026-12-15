<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable(['name', 'description'])]
class FundingSource extends Model
{
    use HasFactory, SoftDeletes;

    public function procurements(): HasMany
    {
        return $this->hasMany(Procurement::class);
    }

    public function procurementItems(): HasMany
    {
        return $this->hasMany(ProcurementItem::class);
    }

    public function assetUnits(): HasMany
    {
        return $this->hasMany(AssetUnit::class);
    }
}
