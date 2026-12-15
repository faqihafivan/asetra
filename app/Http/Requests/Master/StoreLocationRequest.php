<?php

namespace App\Http\Requests\Master;

use Illuminate\Foundation\Http\FormRequest;

class StoreLocationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $locationId = $this->route('location') ? ($this->route('location')->id ?? $this->route('location')) : null;

        return [
            'name' => 'required|string|max:255|unique:locations,name,' . $locationId,
            'room_type' => 'required|in:gudang,bengkel,lab,kelas,kantor',
            'pic_name' => 'nullable|string|max:255',
            'pic_nip' => 'nullable|string|max:100',
            'description' => 'nullable|string',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Nama lokasi/ruangan wajib diisi.',
            'name.unique' => 'Nama lokasi/ruangan sudah digunakan.',
            'room_type.required' => 'Jenis ruangan wajib dipilih.',
            'room_type.in' => 'Jenis ruangan tidak valid.',
        ];
    }
}
