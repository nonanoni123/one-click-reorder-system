<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ConfirmReorderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'quantity_ordered' => ['nullable', 'integer', 'min:1'],
        ];
    }

    public function attributes(): array
    {
        return [
            'quantity_ordered' => 'Jumlah Diterima',
        ];
    }

    public function messages(): array
    {
        return [
            'quantity_ordered.integer' => ':attribute harus berupa bilangan bulat.',
            'quantity_ordered.min' => ':attribute minimal bernilai :min.',
        ];
    }
}
