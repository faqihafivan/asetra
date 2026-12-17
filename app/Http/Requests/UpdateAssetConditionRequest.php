<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateAssetConditionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->canOperate() ?? false;
    }

    public function rules(): array
    {
        return [
            'new_condition' => 'required|in:B,KB,RB,HILANG',
            'recorded_date' => 'required|date',
            'notes' => 'nullable|string',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,webp|mimetypes:image/jpeg,image/png,image/webp|max:5120',
        ];
    }

    public function messages(): array
    {
        return [
            'new_condition.required' => 'Kondisi baru wajib dipilih.',
            'recorded_date.required' => 'Tanggal pencatatan wajib diisi.',
        ];
    }
}
