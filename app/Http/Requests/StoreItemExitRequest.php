<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreItemExitRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'date' => 'required|date',
            'item_id' => 'required|exists:items,id',
            'location_id' => 'required|exists:locations,id',
            'quantity' => 'required|integer|min:1',
            'destination' => 'nullable|string|max:255',
            'semester' => 'required|string|max:100',
            'pic' => 'required|string|max:255',
            'description' => 'nullable|string',
        ];
    }

    public function messages(): array
    {
        return [
            'date.required' => 'Tanggal pengeluaran wajib diisi.',
            'item_id.required' => 'Barang wajib dipilih.',
            'location_id.required' => 'Ruangan / kelas tujuan wajib dipilih.',
            'quantity.required' => 'Jumlah barang wajib diisi.',
            'quantity.min' => 'Jumlah barang minimal adalah 1.',
            'semester.required' => 'Periode semester wajib diisi.',
            'pic.required' => 'Nama pengambil / penanggung jawab wajib diisi.',
        ];
    }
}
