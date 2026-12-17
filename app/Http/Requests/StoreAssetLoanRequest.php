<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreAssetLoanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->canOperate() ?? false;
    }

    public function rules(): array
    {
        return [
            'asset_unit_id' => 'required_without:asset_unit_ids|nullable|exists:asset_units,id',
            'asset_unit_ids' => 'required_without:asset_unit_id|nullable|array|min:1',
            'asset_unit_ids.*' => 'required|exists:asset_units,id',
            'borrower_name' => 'required|string|max:255',
            'borrower_unit' => 'nullable|string|max:255',
            'purpose' => 'nullable|string',
            'loan_date' => 'required|date',
            'due_date' => 'required|date|after_or_equal:loan_date',
        ];
    }

    public function messages(): array
    {
        return [
            'asset_unit_id.required_without' => 'Pilih minimal 1 unit alat yang akan dipinjam.',
            'asset_unit_ids.required_without' => 'Pilih minimal 1 unit alat yang akan dipinjam.',
            'borrower_name.required' => 'Nama peminjam wajib diisi.',
            'loan_date.required' => 'Tanggal pinjam wajib diisi.',
            'due_date.required' => 'Tanggal batas pengembalian wajib diisi.',
            'due_date.after_or_equal' => 'Batas pengembalian harus sama atau setelah tanggal pinjam.',
        ];
    }
}
