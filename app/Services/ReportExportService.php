<?php

namespace App\Services;

use Illuminate\Support\Collection;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportExportService
{
    public function exportManagerialReport(Collection $salesReport, Collection $inventoryItems): StreamedResponse
    {
        $headers = [
            'Content-Type' => 'text/csv; charset=utf-8',
            'Content-Disposition' => 'attachment; filename="Laporan_Manajemen_Toko_Retail.csv"',
        ];

        return new StreamedResponse(function () use ($salesReport, $inventoryItems) {
            $output = fopen('php://output', 'w');

            fwrite($output, chr(0xEF).chr(0xBB).chr(0xBF));

            fputcsv($output, ['--- KINERJA PENJUALAN PER PRODUK ---']);
            fputcsv($output, ['Nama Produk', 'SKU', 'Total Terjual', 'Total Pendapatan (Rp)']);

            foreach ($salesReport as $row) {
                fputcsv($output, [
                    $row->product_name,
                    $row->sku,
                    $row->total_quantity_sold,
                    $row->total_revenue,
                ]);
            }

            fputcsv($output, []);

            fputcsv($output, ['--- VALUASI INVENTARIS GUDANG ---']);
            fputcsv($output, ['Nama Produk', 'SKU', 'Stok', 'Harga Satuan (Rp)', 'Nilai Aset (Rp)']);

            foreach ($inventoryItems as $item) {
                fputcsv($output, [
                    $item->name,
                    $item->sku,
                    $item->stock_quantity,
                    $item->price,
                    $item->asset_value,
                ]);
            }

            fclose($output);
        }, 200, $headers);
    }
}
