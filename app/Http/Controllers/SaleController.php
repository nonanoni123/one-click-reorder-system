<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSaleRequest;
use App\Models\Product;
use App\Models\Sale;
use App\Services\SaleService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SaleController extends Controller
{
    public function index(Request $request): View
    {
        $sales = Sale::with('user', 'items.product')
            ->when($request->search, fn ($q, $search) => $q
                ->where('id', $search)
                ->orWhereHas('user', fn ($q) => $q->where('name', 'like', "%{$search}%")))
            ->latest()
            ->paginate(20);

        return view('sales.index', compact('sales'));
    }

    public function create(): View
    {
        $products = Product::orderBy('name')->get(['id', 'name', 'sku', 'stock_quantity', 'price']);

        return view('sales.create', compact('products'));
    }

    public function store(StoreSaleRequest $request, SaleService $service): RedirectResponse
    {
        $service->process($request->validated(), $request->user());

        session()->flash('success', 'Transaksi penjualan berhasil dicatat.');

        return redirect()->route('sales.create');
    }
}
