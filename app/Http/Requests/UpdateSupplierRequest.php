<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateSupplierRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'whatsapp_number' => ['required', 'string', 'max:20', 'regex:/^\d{10,20}$/', Rule::unique('suppliers', 'whatsapp_number')->ignore($this->supplier)],
            'address' => ['nullable', 'string', 'max:500'],
        ];
    }

    public function attributes(): array
    {
        return [
            'name' => 'Nama Supplier',
            'whatsapp_number' => 'Nomor WhatsApp',
            'address' => 'Alamat',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => ':attribute wajib diisi.',
            'name.string' => ':attribute harus berupa teks.',
            'name.max' => ':attribute maksimal :max karakter.',
            'whatsapp_number.required' => ':attribute wajib diisi.',
            'whatsapp_number.string' => ':attribute harus berupa teks.',
            'whatsapp_number.max' => ':attribute maksimal :max karakter.',
            'whatsapp_number.regex' => 'Format :attribute tidak valid (hanya angka, 10-20 digit).',
            'whatsapp_number.unique' => ':attribute sudah terdaftar di sistem.',
            'address.string' => ':attribute harus berupa teks.',
            'address.max' => ':attribute maksimal :max karakter.',
        ];
    }
}
