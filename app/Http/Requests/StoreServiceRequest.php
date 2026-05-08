<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreServiceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'category' => 'required|in:Nailart,Eyelash,Nail Extension,Lash Lift',
            'price' => 'required|integer|min:0',
            'duration' => 'required|integer|min:15',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Nama layanan harus diisi',
            'category.required' => 'Kategori harus dipilih',
            'price.required' => 'Harga harus diisi',
            'duration.required' => 'Durasi harus diisi',
        ];
    }
}
