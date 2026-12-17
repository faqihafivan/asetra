<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateSchoolSettingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        return [
            'school_name' => 'required|string|max:255',
            'city' => 'required|string|max:100',
            'principal_name' => 'required|string|max:255',
            'principal_nip' => 'nullable|string|max:100',
            'asset_officer_name' => 'required|string|max:255',
            'asset_officer_nip' => 'nullable|string|max:100',
            'active_semester' => 'required|string|max:100',
            'letterhead' => 'nullable|image|mimes:jpeg,png,jpg|mimetypes:image/jpeg,image/png|max:4096',
        ];
    }

    public function messages(): array
    {
        return [
            'school_name.required' => 'Nama sekolah wajib diisi.',
            'city.required' => 'Nama kota dokumen wajib diisi.',
            'principal_name.required' => 'Nama Kepala Sekolah wajib diisi.',
            'asset_officer_name.required' => 'Nama Pengurus Barang Pembantu wajib diisi.',
            'active_semester.required' => 'Semester aktif wajib diisi.',
        ];
    }
}
