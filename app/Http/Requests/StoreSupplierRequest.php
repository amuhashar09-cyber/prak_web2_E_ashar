<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreSupplierRequest extends FormRequest
{
    // 1. Ubah ini dari false menjadi true
    public function authorize(): bool
    {
        return true; 
    }

    // 2. Masukkan aturan validasi di sini
    public function rules(): array
    {
        return [
            'supplier_name' => 'required|string|max:255',
        ];
    }
}





