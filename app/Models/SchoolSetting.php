<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'school_name',
    'letterhead_path',
    'city',
    'principal_name',
    'principal_nip',
    'asset_officer_name',
    'asset_officer_nip',
    'active_semester',
])]
class SchoolSetting extends Model
{
    use HasFactory;

    public static function current(): self
    {
        return self::first() ?? self::create([
            'school_name' => 'SMK Negeri 3 Palu',
            'city' => 'Palu',
            'principal_name' => 'H. Hamka, S.Pd',
            'principal_nip' => '19690427 199412 1 003',
            'asset_officer_name' => "Ahmad Syafi'i, S.Pd.I",
            'asset_officer_nip' => '19940203 201908 1 001',
            'active_semester' => 'Ganjil 2026/2027',
        ]);
    }
}
