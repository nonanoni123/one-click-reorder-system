<x-layouts.app title="Riwayat Penjualan">
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-3 mb-4">
        <h1 class="page-title">Riwayat Penjualan</h1>
        <a href="{{ route('sales.create') }}" class="btn btn-primary btn-sm rounded-pill px-3">
            <i class="bi bi-plus-lg me-1"></i> Catat Penjualan
        </a>
    </div>

    <div class="card mb-3 mb-lg-0">
        <div class="card-header d-flex flex-column flex-sm-row align-items-start align-items-sm-center justify-content-between gap-2">
            <span class="fw-semibold"><i class="bi bi-receipt-cutoff me-1"></i> {{ $sales->total() }} transaksi</span>
            <form method="GET" action="{{ route('sales.index') }}" class="w-100" style="max-width:320px;">
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-transparent border-end-0"><i class="bi bi-search"></i></span>
                    <input type="text" name="search" value="{{ request('search') }}"
                           class="form-control border-start-0 py-2" placeholder="Cari ID atau nama kasir...">
                </div>
            </form>
        </div>

        {{-- Desktop Table --}}
        <div class="card-body p-0 d-none d-lg-block">
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Tanggal & Waktu</th>
                            <th>Kasir</th>
                            <th>Produk</th>
                            <th class="text-end">Total (Rp)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($sales as $sale)
                            <tr>
                                <td class="fw-medium">#{{ $sale->id }}</td>
                                <td>{{ $sale->created_at->translatedFormat('d M Y, H:i') }}</td>
                                <td>{{ $sale->user?->name ?? 'Pengguna Dihapus' }}</td>
                                <td>
                                    @foreach($sale->items as $item)
                                        <span class="badge bg-light text-dark border me-1">{{ $item->product?->name ?? 'Produk Dihapus' }} ({{ $item->quantity }})</span>
                                    @endforeach
                                </td>
                                <td class="text-end fw-semibold">Rp {{ number_format($sale->total_amount, 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-5">
                                    <div class="text-muted"><i class="bi bi-receipt fs-3 d-block mb-2"></i> Belum ada data transaksi.</div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Mobile Card List --}}
    <div class="d-block d-lg-none mt-3">
        @forelse($sales as $sale)
            <div class="card mb-3">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <div>
                            <h6 class="fw-bold mb-1">#{{ $sale->id }}</h6>
                            <div class="text-muted small">{{ $sale->created_at->translatedFormat('d M Y, H:i') }}</div>
                        </div>
                        <span class="fw-bold">Rp {{ number_format($sale->total_amount, 0, ',', '.') }}</span>
                    </div>
                    <div class="small text-secondary mb-2">
                        <i class="bi bi-person me-1"></i> {{ $sale->user?->name ?? 'Pengguna Dihapus' }}
                    </div>
                    <div class="d-flex flex-wrap gap-1">
                        @foreach($sale->items as $item)
                            <span class="badge bg-light text-dark border">{{ $item->product?->name ?? 'Produk Dihapus' }} ({{ $item->quantity }})</span>
                        @endforeach
                    </div>
                </div>
            </div>
        @empty
            <div class="card">
                <div class="card-body text-center py-5 text-muted">
                    <i class="bi bi-receipt fs-3 d-block mb-2"></i> Belum ada data transaksi.
                </div>
            </div>
        @endforelse
    </div>

    {{-- Pagination --}}
    @if($sales->hasPages())
        <div class="card mt-3">
            <div class="card-body d-flex justify-content-center py-3">
                {{ $sales->withQueryString()->links() }}
            </div>
        </div>
    @endif
</x-layouts.app>
