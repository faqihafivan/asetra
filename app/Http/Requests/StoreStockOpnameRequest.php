<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreStockOpnameRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->canOperate() ?? false;
    }

    public function rules(): array
    {
        return [
            'location_id' => 'required|exists:locations,id',
            'opname_date' => 'required|date',
            'semester' => 'required|string|max:100',
            'notes' => 'nullable|string',
        ];
    }

    public function messages(): array
    {
        return [
            'location_id.required' => 'Ruangan yang akan diaudit wajib dipilih.',
            'opname_date.required' => 'Tanggal pelaksanaan opname wajib diisi.',
            'semester.required' => 'Periode semester wajib diisi.',
        ];
    }
}
