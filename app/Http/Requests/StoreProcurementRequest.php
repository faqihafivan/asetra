<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreProcurementRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'date' => 'required|date',
            'supplier_id' => 'required|exists:suppliers,id',
            'invoice_number' => 'required|string|max:255',
            'funding_source_id' => 'nullable|exists:funding_sources,id',
            'description' => 'nullable|string',
            'invoice_photos' => 'required|array|min:1',
            'invoice_photos.*' => 'required|image|mimes:jpeg,png,jpg,gif,webp|mimetypes:image/jpeg,image/png,image/gif,image/webp|max:5120',

            'items' => 'required|array|min:1',
            'items.*.item_id' => 'required|exists:items,id',
            'items.*.funding_source_id' => 'required|exists:funding_sources,id',
            'items.*.initial_location_id' => 'nullable|exists:locations,id',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.unit_price' => 'required|numeric|min:0',
            'items.*.serial_number_prefix' => 'nullable|string|max:100',
            'items.*.photo' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|mimetypes:image/jpeg,image/png,image/gif,image/webp|max:5120',
        ];
    }

    public function messages(): array
    {
        return [
            'date.required' => 'Tanggal pengadaan wajib diisi.',
            'supplier_id.required' => 'Supplier wajib dipilih.',
            'invoice_number.required' => 'Nomor nota wajib diisi.',
            'invoice_photos.required' => 'Foto bukti nota wajib diunggah minimal 1 foto.',
            'invoice_photos.min' => 'Wajib mengunggah minimal 1 foto bukti nota.',
            'invoice_photos.*.image' => 'Setiap berkas bukti harus berupa gambar.',
            'items.required' => 'Daftar item pengadaan minimal harus berisi 1 barang.',
            'items.*.item_id.required' => 'Item barang wajib dipilih.',
            'items.*.funding_source_id.required' => 'Sumber dana per barang wajib dipilih.',
            'items.*.quantity.required' => 'Jumlah barang wajib diisi.',
            'items.*.quantity.min' => 'Jumlah barang minimal adalah 1.',
            'items.*.unit_price.required' => 'Harga satuan wajib diisi.',
        ];
    }
}
