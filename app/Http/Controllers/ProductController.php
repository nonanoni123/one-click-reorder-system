<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Models\Product;
use App\Models\Supplier;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $products = Product::with('supplier')
            ->when($request->search, fn ($q, $search) => $q
                ->where('name', 'like', "%{$search}%")
                ->orWhere('sku', 'like', "%{$search}%"))
            ->orderBy('name')
            ->get();

        return view('products.index', compact('products'));
    }

    public function create(): View
    {
        $suppliers = Supplier::orderBy('name')->get(['id', 'name']);

        return view('products.create', compact('suppliers'));
    }

    public function store(StoreProductRequest $request): RedirectResponse
    {
        Product::create($request->validated());

        session()->flash('success', 'Produk berhasil ditambahkan.');

        return redirect()->route('products.index');
    }

    public function edit(Product $product): View
    {
        $suppliers = Supplier::orderBy('name')->get(['id', 'name']);

        return view('products.edit', compact('product', 'suppliers'));
    }

    public function update(UpdateProductRequest $request, Product $product): RedirectResponse
    {
        $product->update($request->validated());

        session()->flash('success', 'Produk berhasil diperbarui.');

        return redirect()->route('products.index');
    }

    public function destroy(Product $product): RedirectResponse
    {
        $product->delete();

        session()->flash('success', 'Produk berhasil dihapus.');

        return redirect()->route('products.index');
    }
}
