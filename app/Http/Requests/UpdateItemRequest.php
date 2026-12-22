<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateItemRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'category_id' => 'required|integer|exists:categories,id',
            'name' => 'required|string|max:100',
            'brand' => 'required|string|max:50',
            'type' => 'required|string|max:50',
            'description' => 'nullable|string|max:500',
            'specification' => 'nullable|array',
            'image' => 'nullable|image|mimes:jpg,png|max:2048',
            'is_active' => 'nullable|boolean',
        ];
    }

    public function messages(): array
    {
        return [
            'category_id.required' => 'Kategori harus dipilih',
            'category_id.exists' => 'Kategori tidak valid',
            'name.required' => 'Nama item harus diisi',
            'name.max' => 'Nama item maksimal 100 karakter',
            'brand.required' => 'Brand harus diisi',
            'brand.max' => 'Brand maksimal 50 karakter',
            'type.required' => 'Tipe item harus diisi',
            'type.max' => 'Tipe item maksimal 50 karakter',
            'description.max' => 'Deskripsi maksimal 500 karakter',
            'image.image' => 'File harus berupa gambar',
            'image.mimes' => 'Format gambar harus JPG atau PNG',
            'image.max' => 'Ukuran gambar maksimal 2MB',
        ];
    }
}
