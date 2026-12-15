<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable(['name', 'room_type', 'pic_name', 'pic_nip', 'description'])]
class Location extends Model
{
    use HasFactory, SoftDeletes;

    public const ROOM_TYPES = [
        'gudang' => 'Gudang',
        'bengkel' => 'Bengkel',
        'lab' => 'Laboratorium',
        'kelas' => 'Ruang Kelas',
        'kantor' => 'Ruang Kantor / Guru',
    ];

    /**
     * Relationship with Item.
     */
    public function items(): HasMany
    {
        return $this->hasMany(Item::class);
    }

    /**
     * Relationship with AssetUnits.
     */
    public function assetUnits(): HasMany
    {
        return $this->hasMany(AssetUnit::class);
    }

    /**
     * Relationship with ItemExits.
     */
    public function itemExits(): HasMany
    {
        return $this->hasMany(ItemExit::class);
    }
}
