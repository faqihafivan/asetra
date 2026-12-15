<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable([
    'asset_unit_id',
    'loan_number',
    'borrower_name',
    'borrower_unit',
    'purpose',
    'loan_date',
    'due_date',
    'returned_at',
    'condition_before',
    'condition_after',
    'status',
    'created_by',
    'returned_by',
])]
class AssetLoan extends Model
{
    use HasFactory, SoftDeletes;

    protected function casts(): array
    {
        return [
            'loan_date' => 'date',
            'due_date' => 'date',
            'returned_at' => 'datetime',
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

    public function returner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'returned_by')->withTrashed();
    }

    public function isOverdue(): bool
    {
        return $this->status === 'dipinjam' && $this->due_date && $this->due_date->isPast() && !$this->due_date->isToday();
    }

    public static function generateLoanNumber(): string
    {
        $ym = date('Ym');
        $prefix = "PJM-{$ym}-";

        $last = self::withTrashed()
            ->where('loan_number', 'like', "{$prefix}%")
            ->orderBy('loan_number', 'desc')
            ->lockForUpdate()
            ->first();

        $next = 1;
        if ($last) {
            $next = intval(substr($last->loan_number, strlen($prefix))) + 1;
        }

        return $prefix . str_pad((string) $next, 4, '0', STR_PAD_LEFT);
    }
}
