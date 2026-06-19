<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'supplier_id' => ['required', 'integer', 'exists:suppliers,id'],
            'sku' => ['required', 'string', 'max:50', Rule::unique('products', 'sku')->ignore($this->product)],
            'name' => ['required', 'string', 'max:255'],
            'price' => ['required', 'numeric', 'min:0'],
            'stock_quantity' => ['required', 'integer', 'min:0'],
            'minimum_stock' => ['required', 'integer', 'min:0'],
        ];
    }

    public function attributes(): array
    {
        return [
            'supplier_id' => 'Supplier',
            'sku' => 'Kode SKU',
            'name' => 'Nama Produk',
            'price' => 'Harga',
            'stock_quantity' => 'Jumlah Stok',
            'minimum_stock' => 'Batas Minimum Stok',
        ];
    }

    public function messages(): array
    {
        return [
            'supplier_id.required' => ':attribute wajib dipilih.',
            'supplier_id.integer' => ':attribute tidak valid.',
            'supplier_id.exists' => ':attribute tidak ditemukan.',
            'sku.required' => ':attribute wajib diisi.',
            'sku.string' => ':attribute harus berupa teks.',
            'sku.max' => ':attribute maksimal :max karakter.',
            'sku.unique' => ':attribute sudah terdaftar di sistem.',
            'name.required' => ':attribute wajib diisi.',
            'name.string' => ':attribute harus berupa teks.',
            'name.max' => ':attribute maksimal :max karakter.',
            'price.required' => ':attribute wajib diisi.',
            'price.numeric' => ':attribute harus berupa angka.',
            'price.min' => ':attribute tidak boleh bernilai negatif.',
            'stock_quantity.required' => ':attribute wajib diisi.',
            'stock_quantity.integer' => ':attribute harus berupa bilangan bulat.',
            'stock_quantity.min' => ':attribute tidak boleh bernilai negatif.',
            'minimum_stock.required' => ':attribute wajib diisi.',
            'minimum_stock.integer' => ':attribute harus berupa bilangan bulat.',
            'minimum_stock.min' => ':attribute tidak boleh bernilai negatif.',
        ];
    }
}
