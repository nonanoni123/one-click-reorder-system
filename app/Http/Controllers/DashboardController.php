<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleItem;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $products = Product::with('supplier')
            ->orderByRaw('(stock_quantity <= minimum_stock) DESC')
            ->orderBy('name')
            ->get();

        $saleItemTable = (new SaleItem)->getTable();
        $productTable = (new Product)->getTable();

        $todayRevenue = Sale::whereDate('created_at', today())->toBase()
            ->selectRaw('COALESCE(SUM(total_amount), 0) AS total')
            ->first()->total;

        $todayTransactions = Sale::whereDate('created_at', today())->count();

        $topProduct = SaleItem::join($productTable, "{$productTable}.id", '=', "{$saleItemTable}.product_id")
            ->selectRaw("{$productTable}.name, SUM({$saleItemTable}.quantity) AS total_sold")
            ->groupBy("{$productTable}.id", "{$productTable}.name")
            ->orderByDesc('total_sold')
            ->toBase()
            ->first();

        $lowStockCount = Product::whereColumn('stock_quantity', '<=', 'minimum_stock')->count();

        return view('dashboard', compact(
            'products',
            'todayRevenue',
            'todayTransactions',
            'topProduct',
            'lowStockCount',
        ));
    }
}
