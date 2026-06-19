<?php

namespace App\Http\Requests;

use App\Models\Product;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class StoreSaleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'quantity' => ['required', 'integer', 'min:1'],
        ];
    }

    public function attributes(): array
    {
        return [
            'product_id' => 'Produk',
            'quantity' => 'Jumlah',
        ];
    }

    public function messages(): array
    {
        return [
            'product_id.required' => ':attribute wajib dipilih.',
            'product_id.integer' => ':attribute tidak valid.',
            'product_id.exists' => ':attribute tidak ditemukan.',
            'quantity.required' => ':attribute wajib diisi.',
            'quantity.integer' => ':attribute harus berupa bilangan bulat.',
            'quantity.min' => ':attribute minimal bernilai :min.',
        ];
    }

    public function after(): array
    {
        return [
            function (Validator $validator) {
                $product = Product::find($this->integer('product_id'));

                if ($product && $this->integer('quantity') > $product->stock_quantity) {
                    $validator->errors()->add(
                        'quantity',
                        "Jumlah melebihi stok tersedia ({$product->stock_quantity} unit)."
                    );
                }
            },
        ];
    }
}
