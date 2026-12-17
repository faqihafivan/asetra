<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable([
    'opname_number',
    'location_id',
    'semester',
    'opname_date',
    'status',
    'notes',
    'created_by',
    'finalized_by',
    'finalized_at',
])]
class StockOpname extends Model
{
    use HasFactory, SoftDeletes;

    protected function casts(): array
    {
        return [
            'opname_date' => 'date',
            'finalized_at' => 'datetime',
        ];
    }

    public function location(): BelongsTo
    {
        return $this->belongsTo(Location::class)->withTrashed();
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by')->withTrashed();
    }

    public function finalizer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'finalized_by')->withTrashed();
    }

    public function items(): HasMany
    {
        return $this->hasMany(StockOpnameItem::class);
    }

    public function isFinalized(): bool
    {
        return $this->status === 'finalized';
    }

    public static function generateNumber(): string
    {
        $ym = date('Ym');
        $prefix = "SO-{$ym}-";

        $last = self::withTrashed()
            ->where('opname_number', 'like', "{$prefix}%")
            ->orderBy('opname_number', 'desc')
            ->lockForUpdate()
            ->first();

        $next = 1;
        if ($last) {
            $next = intval(substr($last->opname_number, strlen($prefix))) + 1;
        }

        return $prefix . str_pad((string) $next, 4, '0', STR_PAD_LEFT);
    }
}
