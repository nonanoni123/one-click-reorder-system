<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Manajemen — {{ config('app.name') }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Arial, sans-serif; font-size: 11px; color: #1e293b; padding: 20px; }
        h1 { font-size: 16px; margin-bottom: 4px; }
        h2 { font-size: 13px; margin: 20px 0 8px; padding-bottom: 4px; border-bottom: 2px solid #2563eb; }
        .meta { color: #64748b; font-size: 10px; margin-bottom: 16px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 16px; }
        th, td { padding: 6px 8px; border: 1px solid #e2e8f0; text-align: left; }
        th { background: #f8fafc; font-size: 10px; text-transform: uppercase; letter-spacing: 0.03em; }
        .text-end { text-align: right; }
        .text-center { text-align: center; }
        .fw-bold { font-weight: 700; }
        .summary { display: flex; gap: 16px; margin-bottom: 16px; }
        .summary-item { flex: 1; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 6px; padding: 10px 12px; }
        .summary-item .label { font-size: 9px; color: #64748b; text-transform: uppercase; }
        .summary-item .value { font-size: 14px; font-weight: 700; margin-top: 2px; }
        tfoot td { background: #f8fafc; font-weight: 700; }
        @media print {
            body { padding: 0; }
            @page { margin: 15mm; }
        }
    </style>
</head>
<body onload="window.print()">
    <h1>Laporan Manajemen — {{ config('app.name') }}</h1>
    <div class="meta">
        Periode: {{ $startDate->translatedFormat('d F Y') }} — {{ $endDate->translatedFormat('d F Y') }}
        | Dicetak: {{ now()->translatedFormat('d F Y, H:i') }} WIB
    </div>

    <div class="summary">
        <div class="summary-item">
            <div class="label">Total Pendapatan</div>
            <div class="value">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</div>
        </div>
        <div class="summary-item">
            <div class="label">Nilai Aset Gudang</div>
            <div class="value">Rp {{ number_format($totalInventoryValue, 0, ',', '.') }}</div>
        </div>
        <div class="summary-item">
            <div class="label">Produk Terjual</div>
            <div class="value">{{ $salesReport->count() }} SKU</div>
        </div>
    </div>

    <h2>Kinerja Penjualan per Produk</h2>
    <table>
        <thead>
            <tr>
                <th>Produk</th>
                <th>SKU</th>
                <th class="text-center">Terjual (unit)</th>
                <th class="text-end">Pendapatan (Rp)</th>
            </tr>
        </thead>
        <tbody>
            @forelse($salesReport as $row)
                <tr>
                    <td>{{ $row->product_name }}</td>
                    <td>{{ $row->sku }}</td>
                    <td class="text-center">{{ number_format($row->total_quantity_sold, 0, ',', '.') }}</td>
                    <td class="text-end">{{ number_format($row->total_revenue, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr><td colspan="4" class="text-center">Tidak ada data.</td></tr>
            @endforelse
        </tbody>
        @if($salesReport->isNotEmpty())
            <tfoot>
                <tr>
                    <td colspan="3" class="text-end">Total</td>
                    <td class="text-end">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</td>
                </tr>
            </tfoot>
        @endif
    </table>

    <h2>Valuasi Inventaris Gudang</h2>
    <table>
        <thead>
            <tr>
                <th>Produk</th>
                <th>SKU</th>
                <th class="text-center">Stok</th>
                <th class="text-end">Harga Satuan (Rp)</th>
                <th class="text-end">Nilai Aset (Rp)</th>
            </tr>
        </thead>
        <tbody>
            @forelse($inventoryItems as $item)
                <tr>
                    <td>{{ $item->name }}</td>
                    <td>{{ $item->sku }}</td>
                    <td class="text-center">{{ number_format($item->stock_quantity, 0, ',', '.') }}</td>
                    <td class="text-end">{{ number_format($item->price, 0, ',', '.') }}</td>
                    <td class="text-end">{{ number_format($item->asset_value, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center">Tidak ada data.</td></tr>
            @endforelse
        </tbody>
        @if($inventoryItems->isNotEmpty())
            <tfoot>
                <tr>
                    <td colspan="4" class="text-end">Total Nilai Aset</td>
                    <td class="text-end">Rp {{ number_format($totalInventoryValue, 0, ',', '.') }}</td>
                </tr>
            </tfoot>
        @endif
    </table>
</body>
</html>
