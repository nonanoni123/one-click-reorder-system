<x-layouts.app title="Laporan Manajemen">
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-3 mb-4">
        <h1 class="page-title">Laporan Manajemen</h1>
        <div class="d-flex gap-2">
            <a href="{{ route('reports.pdf', ['start_date' => $startDate->toDateString(), 'end_date' => $endDate->toDateString()]) }}"
               target="_blank" class="btn btn-outline-primary btn-sm rounded-pill px-3">
                <i class="bi bi-printer me-1"></i> Cetak PDF
            </a>
            <a href="{{ route('reports.export', ['start_date' => $startDate->toDateString(), 'end_date' => $endDate->toDateString()]) }}"
               class="btn btn-outline-success btn-sm rounded-pill px-3">
                <i class="bi bi-filetype-csv me-1"></i> Unduh CSV
            </a>
        </div>
    </div>

    {{-- Date Range Filter --}}
    <div class="card mb-4">
        <div class="card-body py-3">
            <form method="GET" action="{{ route('reports.index') }}" class="row g-3 align-items-end">
                <div class="col-sm-4 col-lg-3">
                    <label for="start_date" class="form-label fw-semibold text-secondary mb-1" style="font-size:0.78rem;">Dari Tanggal</label>
                    <input type="date" name="start_date" id="start_date" value="{{ $startDate->toDateString() }}"
                           class="form-control form-control-sm py-2">
                </div>
                <div class="col-sm-4 col-lg-3">
                    <label for="end_date" class="form-label fw-semibold text-secondary mb-1" style="font-size:0.78rem;">Sampai Tanggal</label>
                    <input type="date" name="end_date" id="end_date" value="{{ $endDate->toDateString() }}"
                           class="form-control form-control-sm py-2">
                </div>
                <div class="col-sm-4 col-lg-3">
                    <button type="submit" class="btn btn-primary btn-sm rounded-pill px-4 py-2 w-100">
                        <i class="bi bi-funnel me-1"></i> Filter
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- Summary Stat Cards --}}
    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-lg-3">
            <div class="stat-card bg-gradient-blue">
                <div class="stat-label">Total Pendapatan</div>
                <div class="stat-value">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</div>
            </div>
        </div>
        <div class="col-sm-6 col-lg-3">
            <div class="stat-card bg-gradient-emerald">
                <div class="stat-label">Nilai Aset Gudang</div>
                <div class="stat-value">Rp {{ number_format($totalInventoryValue, 0, ',', '.') }}</div>
            </div>
        </div>
        <div class="col-sm-6 col-lg-3">
            <div class="stat-card bg-gradient-violet">
                <div class="stat-label">Produk Terjual</div>
                <div class="stat-value">{{ $salesReport->count() }} SKU</div>
            </div>
        </div>
        <div class="col-sm-6 col-lg-3">
            <div class="stat-card bg-gradient-amber">
                <div class="stat-label">Produk di Gudang</div>
                <div class="stat-value">{{ $inventoryItems->count() }} item</div>
            </div>
        </div>
    </div>

    {{-- Sales Performance --}}
    <div class="card mb-4">
        <div class="card-header">
            <i class="bi bi-graph-up-arrow me-1"></i> Kinerja Penjualan per Produk
            <span class="text-muted small ms-2">({{ $startDate->translatedFormat('d M Y') }} — {{ $endDate->translatedFormat('d M Y') }})</span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th>Produk</th>
                            <th>SKU</th>
                            <th class="text-center">Terjual (unit)</th>
                            <th class="text-end">Pendapatan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($salesReport as $row)
                            <tr>
                                <td class="fw-medium">{{ $row->product_name }}</td>
                                <td><code class="text-muted">{{ $row->sku }}</code></td>
                                <td class="text-center">{{ number_format($row->total_quantity_sold, 0, ',', '.') }}</td>
                                <td class="text-end fw-semibold">Rp {{ number_format($row->total_revenue, 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center text-muted py-4">Belum ada data penjualan pada periode ini.</td></tr>
                        @endforelse
                    </tbody>
                    @if($salesReport->isNotEmpty())
                        <tfoot>
                            <tr class="fw-bold">
                                <td colspan="3" class="text-end">Total Pendapatan</td>
                                <td class="text-end">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</td>
                            </tr>
                        </tfoot>
                    @endif
                </table>
            </div>
        </div>
    </div>

    {{-- Inventory Valuation --}}
    <div class="card mb-4">
        <div class="card-header">
            <i class="bi bi-archive-fill me-1"></i> Valuasi Inventaris Gudang
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th>Produk</th>
                            <th>SKU</th>
                            <th class="text-center">Stok</th>
                            <th class="text-end">Harga Satuan</th>
                            <th class="text-end">Nilai Aset</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($inventoryItems as $item)
                            <tr>
                                <td class="fw-medium">{{ $item->name }}</td>
                                <td><code class="text-muted">{{ $item->sku }}</code></td>
                                <td class="text-center">{{ number_format($item->stock_quantity, 0, ',', '.') }}</td>
                                <td class="text-end">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                                <td class="text-end fw-semibold">Rp {{ number_format($item->asset_value, 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-center text-muted py-4">Belum ada data produk.</td></tr>
                        @endforelse
                    </tbody>
                    @if($inventoryItems->isNotEmpty())
                        <tfoot>
                            <tr class="fw-bold">
                                <td colspan="4" class="text-end">Total Nilai Aset</td>
                                <td class="text-end">Rp {{ number_format($totalInventoryValue, 0, ',', '.') }}</td>
                            </tr>
                        </tfoot>
                    @endif
                </table>
            </div>
        </div>
    </div>

    {{-- Reorder History Report --}}
    <div class="card">
        <div class="card-header">
            <i class="bi bi-arrow-repeat me-1"></i> Statistik Pemesanan Ulang ({{ $totalReorders }} total)
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th>Produk</th>
                            <th>SKU</th>
                            <th class="text-center">Total Reorder</th>
                            <th class="text-center">Dikonfirmasi</th>
                            <th class="text-center">Menunggu</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($reorderStats as $row)
                            <tr>
                                <td class="fw-medium">{{ $row->product_name }}</td>
                                <td><code class="text-muted">{{ $row->sku }}</code></td>
                                <td class="text-center fw-semibold">{{ $row->total_reorders }}</td>
                                <td class="text-center"><span class="badge-safe">{{ $row->confirmed_count }}</span></td>
                                <td class="text-center"><span class="badge-critical">{{ $row->pending_count }}</span></td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-center text-muted py-4">Belum ada data pemesanan ulang.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-layouts.app>
