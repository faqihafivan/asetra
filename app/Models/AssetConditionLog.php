<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'asset_unit_id',
    'previous_condition',
    'new_condition',
    'recorded_date',
    'notes',
    'photo_path',
    'created_by',
])]
class AssetConditionLog extends Model
{
    use HasFactory;

    protected function casts(): array
    {
        return [
            'recorded_date' => 'date',
        ];
    }

    public function assetUnit(): BelongsTo
    {
        return $this->belongsTo(AssetUnit::class)->withTrashed();
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by')->withTrashed();
    }
}
