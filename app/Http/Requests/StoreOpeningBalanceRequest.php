<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreOpeningBalanceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->canOperate() ?? false;
    }

    public function rules(): array
    {
        return [
            'item_id' => 'required|exists:items,id',
            'location_id' => 'required|exists:locations,id',
            'funding_source_id' => 'nullable|exists:funding_sources,id',
            'purchase_year' => 'required|integer|min:1990|max:' . date('Y'),
            'quantity' => 'required|integer|min:1|max:500',
            'unit_price' => 'nullable|numeric|min:0',
            'condition' => 'required|in:B,KB,RB,HILANG',
            'serial_number' => 'nullable|string|max:100',
            'notes' => 'nullable|string',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,webp|mimetypes:image/jpeg,image/png,image/webp|max:5120',
        ];
    }

    public function messages(): array
    {
        return [
            'item_id.required' => 'Barang aset wajib dipilih.',
            'location_id.required' => 'Ruangan penempatan wajib dipilih.',
            'purchase_year.required' => 'Tahun perolehan wajib diisi.',
            'quantity.required' => 'Jumlah unit wajib diisi.',
        ];
    }
}
