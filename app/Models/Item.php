<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

#[Fillable([
    'code',
    'name',
    'item_type',
    'kir_group',
    'category_id',
    'brand',
    'model_type',
    'size',
    'material',
    'specification',
    'unit',
    'min_stock',
    'location_id',
    'stock',
    'description',
    'photo_path',
])]
class Item extends Model
{
    use HasFactory, SoftDeletes;

    protected $appends = ['display_label'];

    public const ITEM_TYPES = [
        'atk' => 'Persediaan ATK (Habis Pakai)',
        'bahan_praktik' => 'Bahan Praktik (Habis Pakai)',
        'aset' => 'Aset / Inventaris Ber-KIR',
    ];

    public const KIR_GROUPS = [
        'utama' => 'Inventaris Utama',
        'mobiler' => 'Mobiler (Meja/Kursi/Lemari)',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class)->withTrashed();
    }

    public function location(): BelongsTo
    {
        return $this->belongsTo(Location::class)->withTrashed();
    }

    public function procurementItems(): HasMany
    {
        return $this->hasMany(ProcurementItem::class);
    }

    public function latestProcurementItem(): HasOne
    {
        return $this->hasOne(ProcurementItem::class)->latestOfMany();
    }

    public function itemExits(): HasMany
    {
        return $this->hasMany(ItemExit::class);
    }

    public function assetUnits(): HasMany
    {
        return $this->hasMany(AssetUnit::class);
    }

    public function activeAssetUnits(): HasMany
    {
        return $this->hasMany(AssetUnit::class)->where('condition', '!=', 'HILANG');
    }

    public function isAsset(): bool
    {
        return $this->item_type === 'aset';
    }

    public function isConsumable(): bool
    {
        return in_array($this->item_type, ['atk', 'bahan_praktik'], true);
    }

    public function isStockLow(): bool
    {
        return $this->stock <= $this->min_stock;
    }

    public function getDisplayLabelAttribute(): string
    {
        $brandModel = trim(implode(' ', array_filter([$this->brand, $this->model_type])));
        $spec = $this->specification ? Str::limit(trim($this->specification), 45) : null;

        $label = $this->name;
        if ($brandModel !== '') {
            $label .= " — {$brandModel}";
        }
        if ($spec) {
            $label .= " ({$spec})";
        }

        return $label;
    }

    public static function generateCode(): string
    {
        $year = date('Y');
        $prefix = "AST-{$year}-";

        $lastItem = self::where('code', 'like', "{$prefix}%")
            ->withTrashed()
            ->orderBy('code', 'desc')
            ->first();

        if (!$lastItem) {
            return $prefix . '0001';
        }

        $lastNumber = intval(substr($lastItem->code, strlen($prefix)));
        $nextNumber = str_pad($lastNumber + 1, 4, '0', STR_PAD_LEFT);

        return $prefix . $nextNumber;
    }
}
