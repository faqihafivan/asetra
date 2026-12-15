<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreItemRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'item_type' => 'required|in:atk,bahan_praktik,aset',
            'kir_group' => 'nullable|in:utama,mobiler',
            'category_id' => 'required|exists:categories,id',
            'brand' => 'nullable|string|max:255',
            'model_type' => 'nullable|string|max:255',
            'size' => 'nullable|string|max:255',
            'material' => 'nullable|string|max:255',
            'specification' => 'nullable|string',
            'unit' => 'required|string|max:50',
            'min_stock' => 'required|integer|min:0',
            'location_id' => 'nullable|exists:locations,id',
            'description' => 'nullable|string',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|mimetypes:image/jpeg,image/png,image/gif,image/webp|max:4096',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Nama barang wajib diisi.',
            'item_type.required' => 'Tipe barang wajib dipilih.',
            'item_type.in' => 'Tipe barang harus berupa ATK, Bahan Praktik, atau Aset.',
            'category_id.required' => 'Kategori wajib dipilih.',
            'category_id.exists' => 'Kategori yang dipilih tidak valid.',
            'unit.required' => 'Satuan barang wajib diisi.',
            'min_stock.required' => 'Batas stok minimal wajib diisi.',
            'min_stock.integer' => 'Batas stok minimal harus berupa angka.',
            'min_stock.min' => 'Batas stok minimal tidak boleh negatif.',
            'location_id.exists' => 'Lokasi yang dipilih tidak valid.',
            'photo.image' => 'File yang diunggah harus berupa gambar.',
            'photo.max' => 'Ukuran gambar tidak boleh lebih dari 4MB.',
        ];
    }
}
