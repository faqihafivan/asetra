<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreAssetMutationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->canOperate() ?? false;
    }

    public function rules(): array
    {
        return [
            'asset_unit_ids' => 'required|array|min:1',
            'asset_unit_ids.*' => 'required|exists:asset_units,id',
            'to_location_id' => 'required|exists:locations,id',
            'mutation_date' => 'required|date',
            'pic_name' => 'required|string|max:255',
            'reason' => 'nullable|string',
        ];
    }

    public function messages(): array
    {
        return [
            'asset_unit_ids.required' => 'Pilih minimal 1 unit aset yang akan dimutasi.',
            'to_location_id.required' => 'Ruangan tujuan wajib dipilih.',
            'mutation_date.required' => 'Tanggal mutasi wajib diisi.',
            'pic_name.required' => 'Nama penerima / PIC wajib diisi.',
        ];
    }
}
