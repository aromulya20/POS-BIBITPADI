<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; 
    }

    public function rules(): array
    {
        return [
            'name'  => 'required|string|max:255',
            'type'  => 'required|in:FS,SS',
            'price' => 'required|integer|min:0',
            'stock' => 'required|integer|min:0',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required'  => 'Nama produk wajib diisi',
            'type.required'  => 'Tipe produk wajib dipilih',
            'type.in'        => 'Tipe hanya boleh FS atau SS',
            'price.required' => 'Harga wajib diisi',
            'stock.required' => 'Stok wajib diisi',
        ];
    }
}
