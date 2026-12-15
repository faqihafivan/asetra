<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable([
    'title',
    'category',
    'file_path',
    'folder_path',
    'file_size',
    'mime_type',
    'taken_at',
    'captured_by',
    'mediable_type',
    'mediable_id',
    'item_id',
    'funding_source_id',
    'location_id',
    'notes',
])]
class MediaGallery extends Model
{
    use HasFactory, SoftDeletes;

    public const CATEGORIES = [
        'pengadaan' => 'Pengadaan / Nota',
        'aset' => 'Dokumentasi Aset',
        'kondisi_rusak' => 'Bukti Kondisi / Kerusakan',
        'saldo_awal' => 'Saldo Awal Aset Lama',
    ];

    protected function casts(): array
    {
        return [
            'taken_at' => 'datetime',
            'file_size' => 'integer',
        ];
    }

    public function mediable(): MorphTo
    {
        return $this->morphTo();
    }

    public function capturer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'captured_by')->withTrashed();
    }

    public function item(): BelongsTo
    {
        return $this->belongsTo(Item::class)->withTrashed();
    }

    public function fundingSource(): BelongsTo
    {
        return $this->belongsTo(FundingSource::class)->withTrashed();
    }

    public function location(): BelongsTo
    {
        return $this->belongsTo(Location::class)->withTrashed();
    }
}
