<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ReorderHistory;
use App\Models\SaleItem;
use App\Services\ReportExportService;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        [$startDate, $endDate] = $this->resolveDateRange($request);

        $salesReport = $this->getSalesReport($startDate, $endDate);
        [$inventoryItems, $totalInventoryValue] = $this->getInventoryData();
        $totalRevenue = $salesReport->sum('total_revenue');
        [$reorderStats, $totalReorders] = $this->getReorderStats();

        return view('reports.index', compact(
            'salesReport',
            'inventoryItems',
            'totalInventoryValue',
            'totalRevenue',
            'reorderStats',
            'totalReorders',
            'startDate',
            'endDate',
        ));
    }

    public function export(Request $request, ReportExportService $service): StreamedResponse
    {
        [$startDate, $endDate] = $this->resolveDateRange($request);

        $salesReport = $this->getSalesReport($startDate, $endDate);
        [$inventoryItems] = $this->getInventoryData();

        return $service->exportManagerialReport($salesReport, $inventoryItems);
    }

    public function pdf(Request $request): View
    {
        [$startDate, $endDate] = $this->resolveDateRange($request);

        $salesReport = $this->getSalesReport($startDate, $endDate);
        [$inventoryItems, $totalInventoryValue] = $this->getInventoryData();
        $totalRevenue = $salesReport->sum('total_revenue');

        return view('reports.pdf', compact(
            'salesReport',
            'inventoryItems',
            'totalInventoryValue',
            'totalRevenue',
            'startDate',
            'endDate',
        ));
    }

    /**
     * @return array{0: Carbon, 1: Carbon}
     */
    private function resolveDateRange(Request $request): array
    {
        $startDate = $request->filled('start_date')
            ? Carbon::parse($request->start_date)->startOfDay()
            : now()->startOfMonth();

        $endDate = $request->filled('end_date')
            ? Carbon::parse($request->end_date)->endOfDay()
            : now()->endOfDay();

        return [$startDate, $endDate];
    }

    private function getSalesReport(Carbon $startDate, Carbon $endDate): Collection
    {
        $productTable = (new Product)->getTable();
        $saleItemTable = (new SaleItem)->getTable();

        return SaleItem::join($productTable, "{$productTable}.id", '=', "{$saleItemTable}.product_id")
            ->whereBetween("{$saleItemTable}.created_at", [$startDate, $endDate])
            ->selectRaw("
                {$productTable}.id AS product_id,
                {$productTable}.name AS product_name,
                {$productTable}.sku AS sku,
                SUM({$saleItemTable}.quantity) AS total_quantity_sold,
                SUM({$saleItemTable}.quantity * {$saleItemTable}.unit_price) AS total_revenue
            ")
            ->groupBy("{$productTable}.id", "{$productTable}.name", "{$productTable}.sku")
            ->orderByDesc('total_revenue')
            ->toBase()
            ->get();
    }

    /**
     * @return array{0: \Illuminate\Database\Eloquent\Collection, 1: float|int}
     */
    private function getInventoryData(): array
    {
        $inventoryItems = Product::selectRaw('id, name, sku, stock_quantity, price, (stock_quantity * price) AS asset_value')
            ->orderByDesc('asset_value')
            ->get();

        $totalInventoryValue = Product::toBase()
            ->selectRaw('SUM(stock_quantity * price) AS total_value')
            ->first()
            ?->total_value ?? 0;

        return [$inventoryItems, $totalInventoryValue];
    }

    /**
     * @return array{0: Collection, 1: int}
     */
    private function getReorderStats(): array
    {
        $productTable = (new Product)->getTable();
        $reorderTable = (new ReorderHistory)->getTable();

        $reorderStats = ReorderHistory::join($productTable, "{$productTable}.id", '=', "{$reorderTable}.product_id")
            ->selectRaw("
                {$productTable}.name AS product_name,
                {$productTable}.sku AS sku,
                COUNT(*) AS total_reorders,
                SUM(CASE WHEN {$reorderTable}.status = 'confirmed' THEN 1 ELSE 0 END) AS confirmed_count,
                SUM(CASE WHEN {$reorderTable}.status = 'pending' THEN 1 ELSE 0 END) AS pending_count
            ")
            ->groupBy("{$productTable}.id", "{$productTable}.name", "{$productTable}.sku")
            ->orderByDesc('total_reorders')
            ->toBase()
            ->get();

        return [$reorderStats, ReorderHistory::count()];
    }
}
