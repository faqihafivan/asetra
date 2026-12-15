<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable([
    'asset_unit_id',
    'from_location_id',
    'to_location_id',
    'mutation_date',
    'pic_name',
    'reason',
    'bast_number',
    'created_by',
])]
class AssetMutation extends Model
{
    use HasFactory, SoftDeletes;

    protected function casts(): array
    {
        return [
            'mutation_date' => 'date',
        ];
    }

    public function assetUnit(): BelongsTo
    {
        return $this->belongsTo(AssetUnit::class)->withTrashed();
    }

    public function fromLocation(): BelongsTo
    {
        return $this->belongsTo(Location::class, 'from_location_id')->withTrashed();
    }

    public function toLocation(): BelongsTo
    {
        return $this->belongsTo(Location::class, 'to_location_id')->withTrashed();
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by')->withTrashed();
    }

    public static function generateBastNumber(): string
    {
        $ym = date('Ym');
        $prefix = "BAST-{$ym}-";

        $last = self::withTrashed()
            ->where('bast_number', 'like', "{$prefix}%")
            ->orderBy('bast_number', 'desc')
            ->lockForUpdate()
            ->first();

        $next = 1;
        if ($last) {
            $next = intval(substr($last->bast_number, strlen($prefix))) + 1;
        }

        return $prefix . str_pad((string) $next, 4, '0', STR_PAD_LEFT);
    }
}
