<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ReturnAssetLoanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->canOperate() ?? false;
    }

    public function rules(): array
    {
        return [
            'condition_after' => 'required|in:B,KB,RB,HILANG',
            'notes' => 'nullable|string',
            'photo' => 'nullable|required_if:condition_after,RB|image|mimes:jpeg,png,jpg,webp|mimetypes:image/jpeg,image/png,image/webp|max:5120',
        ];
    }

    public function messages(): array
    {
        return [
            'condition_after.required' => 'Kondisi alat saat kembali wajib dipilih.',
            'photo.required_if' => 'Foto bukti wajib diunggah apabila alat dikembalikan dalam kondisi Rusak Berat (RB).',
        ];
    }
}
