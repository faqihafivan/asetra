<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Collection;

#[Fillable([
    'item_id',
    'procurement_item_id',
    'asset_code',
    'serial_number',
    'purchase_year',
    'funding_source_id',
    'unit_price',
    'location_id',
    'condition',
    'availability_status',
    'is_initial_balance',
    'is_disposal_proposed',
    'notes',
    'created_by',
])]
class AssetUnit extends Model
{
    use HasFactory, SoftDeletes;

    public const CONDITIONS = [
        'B' => 'Baik (B)',
        'KB' => 'Kurang Baik (KB)',
        'RB' => 'Rusak Berat (RB)',
        'HILANG' => 'Hilang',
    ];

    protected function casts(): array
    {
        return [
            'unit_price' => 'decimal:2',
            'purchase_year' => 'integer',
            'is_initial_balance' => 'boolean',
            'is_disposal_proposed' => 'boolean',
        ];
    }

    public function item(): BelongsTo
    {
        return $this->belongsTo(Item::class)->withTrashed();
    }

    public function procurementItem(): BelongsTo
    {
        return $this->belongsTo(ProcurementItem::class);
    }

    public function fundingSource(): BelongsTo
    {
        return $this->belongsTo(FundingSource::class)->withTrashed();
    }

    public function location(): BelongsTo
    {
        return $this->belongsTo(Location::class)->withTrashed();
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by')->withTrashed();
    }

    public function mutations(): HasMany
    {
        return $this->hasMany(AssetMutation::class)->latest('mutation_date');
    }

    public function conditionLogs(): HasMany
    {
        return $this->hasMany(AssetConditionLog::class)->latest('recorded_date');
    }

    public function loans(): HasMany
    {
        return $this->hasMany(AssetLoan::class)->latest('loan_date');
    }

    public function mediaGalleries(): MorphMany
    {
        return $this->morphMany(MediaGallery::class, 'mediable');
    }

    public function isBorrowed(): bool
    {
        return $this->availability_status === 'dipinjam';
    }

    /**
     * Generate unique asset code per unit: SMK3-{ITEM_CODE}-{YEAR}-{SEQ_3DIGIT}
     */
    public static function generateAssetCode(Item $item, int $year): string
    {
        $shortCode = str_replace(' ', '-', strtoupper($item->code));
        $prefix = "SMK3-{$shortCode}-{$year}-";

        $lastUnit = self::withTrashed()
            ->where('asset_code', 'like', "{$prefix}%")
            ->orderBy('asset_code', 'desc')
            ->first();

        $nextSeq = 1;
        if ($lastUnit) {
            $suffix = substr($lastUnit->asset_code, strlen($prefix));
            $nextSeq = intval($suffix) + 1;
        }

        return $prefix . str_pad((string) $nextSeq, 3, '0', STR_PAD_LEFT);
    }

    /**
     * Format daftar kode unit aset menjadi rentang nomor register ringkas.
     * Contoh: 001-010, 001-005, 007-010, atau 001.
     */
    public static function formatRegisterRange(Collection|array $codes, bool $includePrefix = true): string
    {
        $items = collect($codes)
            ->map(fn ($c) => trim((string) $c))
            ->filter()
            ->unique()
            ->values();

        if ($items->isEmpty()) {
            return '-';
        }

        $groupedByPrefix = [];
        $plainCodes = [];

        foreach ($items as $code) {
            if (preg_match('/^(.*)-(\d+)$/', $code, $matches)) {
                $prefix = $matches[1];
                $numStr = $matches[2];
                $num = (int) $numStr;
                $padWidth = max(3, strlen($numStr));

                if (!isset($groupedByPrefix[$prefix])) {
                    $groupedByPrefix[$prefix] = [
                        'pad' => $padWidth,
                        'numbers' => [],
                    ];
                }
                $groupedByPrefix[$prefix]['pad'] = max($groupedByPrefix[$prefix]['pad'], $padWidth);
                $groupedByPrefix[$prefix]['numbers'][] = $num;
            } else {
                $plainCodes[] = $code;
            }
        }

        $formattedGroups = [];
        foreach ($groupedByPrefix as $prefix => $group) {
            $nums = array_values(array_unique($group['numbers']));
            sort($nums);
            $pad = $group['pad'];

            $ranges = [];
            $start = $nums[0];
            $prev = $nums[0];
            $totalNums = count($nums);

            for ($i = 1; $i < $totalNums; $i++) {
                if ($nums[$i] === $prev + 1) {
                    $prev = $nums[$i];
                    continue;
                }
                $ranges[] = $start === $prev
                    ? str_pad((string) $start, $pad, '0', STR_PAD_LEFT)
                    : str_pad((string) $start, $pad, '0', STR_PAD_LEFT) . '-' . str_pad((string) $prev, $pad, '0', STR_PAD_LEFT);
                $start = $nums[$i];
                $prev = $nums[$i];
            }

            $ranges[] = $start === $prev
                ? str_pad((string) $start, $pad, '0', STR_PAD_LEFT)
                : str_pad((string) $start, $pad, '0', STR_PAD_LEFT) . '-' . str_pad((string) $prev, $pad, '0', STR_PAD_LEFT);

            $rangeText = implode(', ', $ranges);

            if (!$includePrefix) {
                $formattedGroups[] = $rangeText;
            } elseif ($totalNums === 1) {
                $formattedGroups[] = "{$prefix}-{$rangeText}";
            } else {
                $formattedGroups[] = "{$prefix} ({$rangeText})";
            }
        }

        $all = array_merge($formattedGroups, $plainCodes);

        return implode($includePrefix ? '; ' : ', ', $all);
    }

    /**
     * Kembalikan hanya bagian nomor register ringkas (mis. 001-010 atau 001-005, 007-010).
     */
    public static function formatRegisterNumbersOnly(Collection|array $codes): string
    {
        return self::formatRegisterRange($codes, false);
    }
}
