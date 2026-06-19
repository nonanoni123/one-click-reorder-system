<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users', 'email')],
            'password' => ['required', 'string', 'min:8'],
            'role' => ['required', 'string', Rule::in(['owner', 'admin', 'warehouse', 'sales'])],
        ];
    }

    public function attributes(): array
    {
        return [
            'name' => 'Nama',
            'email' => 'Email',
            'password' => 'Kata Sandi',
            'role' => 'Peran',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => ':attribute wajib diisi.',
            'name.string' => ':attribute harus berupa teks.',
            'name.max' => ':attribute maksimal :max karakter.',
            'email.required' => ':attribute wajib diisi.',
            'email.email' => 'Format :attribute tidak valid.',
            'email.unique' => ':attribute sudah terdaftar di sistem.',
            'password.required' => ':attribute wajib diisi.',
            'password.min' => ':attribute minimal :min karakter.',
            'role.required' => ':attribute wajib dipilih.',
            'role.in' => ':attribute yang dipilih tidak valid.',
        ];
    }
}
