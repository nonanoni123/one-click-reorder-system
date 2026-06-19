<x-layouts.app title="Dasbor Inventaris">
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-2 mb-4">
        <h1 class="page-title">Dasbor Inventaris</h1>
        <span class="text-muted" style="font-size:0.8rem;">{{ now()->translatedFormat('l, d F Y — H:i') }} WIB</span>
    </div>

    {{-- Summary Cards --}}
    <div class="row g-3 mb-4">
        <div class="col-6 col-lg-3">
            <div class="stat-card bg-gradient-blue">
                <div class="stat-label">Pendapatan Hari Ini</div>
                <div class="stat-value">Rp {{ number_format($todayRevenue, 0, ',', '.') }}</div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="stat-card bg-gradient-emerald">
                <div class="stat-label">Transaksi Hari Ini</div>
                <div class="stat-value">{{ $todayTransactions }}</div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="stat-card bg-gradient-violet">
                <div class="stat-label">Produk Terlaris</div>
                <div class="stat-value" style="font-size:0.95rem;">{{ $topProduct?->name ?? '-' }}</div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="stat-card bg-gradient-amber">
                <div class="stat-label">Stok Kritis</div>
                <div class="stat-value">{{ $lowStockCount }} produk</div>
            </div>
        </div>
    </div>

    @if($products->isEmpty())
        <div class="alert alert-info"><i class="bi bi-info-circle me-1"></i> Belum ada data produk.</div>
    @else
        {{-- Desktop Table (lg+) --}}
        <div class="card d-none d-lg-block">
            <div class="card-header d-flex align-items-center justify-content-between">
                <span><i class="bi bi-box-seam me-1"></i> Monitoring Stok Produk</span>
                <span class="text-muted" style="font-size:0.75rem;">{{ $products->count() }} produk</span>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead>
                            <tr>
                                <th>Produk</th>
                                <th>SKU</th>
                                <th>Supplier</th>
                                <th class="text-end">Harga</th>
                                <th class="text-center">Stok</th>
                                <th class="text-center">Minimum</th>
                                <th class="text-center">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($products as $product)
                                <tr>
                                    <td class="fw-medium">{{ $product->name }}</td>
                                    <td><code class="text-muted">{{ $product->sku }}</code></td>
                                    <td>{{ $product->supplier->name }}</td>
                                    <td class="text-end">Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                                    <td class="text-center fw-bold {{ $product->is_low_stock ? 'text-danger' : '' }}">{{ $product->stock_quantity }}</td>
                                    <td class="text-center">{{ $product->minimum_stock }}</td>
                                    <td class="text-center">
                                        @if($product->is_low_stock)
                                            <a href="{{ route('products.reorder', $product) }}" class="btn-reorder">
                                                <i class="bi bi-whatsapp"></i> Pesan Ulang
                                            </a>
                                        @else
                                            <span class="badge-safe"><i class="bi bi-check-circle-fill"></i> Aman</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Mobile Card List (<lg) --}}
        <div class="d-block d-lg-none">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <span class="fw-semibold"><i class="bi bi-box-seam me-1"></i> Monitoring Stok</span>
                <span class="text-muted small">{{ $products->count() }} produk</span>
            </div>

            @foreach($products as $product)
                <div class="card mb-3 {{ $product->is_low_stock ? 'border-danger border-opacity-25' : '' }}">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <div>
                                <h6 class="fw-bold mb-1">{{ $product->name }}</h6>
                                <code class="text-muted small">{{ $product->sku }}</code>
                            </div>
                            @if($product->is_low_stock)
                                <span class="badge-critical"><i class="bi bi-exclamation-circle-fill"></i> Kritis</span>
                            @else
                                <span class="badge-safe"><i class="bi bi-check-circle-fill"></i> Aman</span>
                            @endif
                        </div>
                        <div class="row g-2 small text-secondary mb-3">
                            <div class="col-6"><span class="fw-semibold text-dark">Supplier:</span> {{ $product->supplier->name }}</div>
                            <div class="col-6"><span class="fw-semibold text-dark">Harga:</span> Rp {{ number_format($product->price, 0, ',', '.') }}</div>
                            <div class="col-6"><span class="fw-semibold text-dark">Stok:</span> <span class="{{ $product->is_low_stock ? 'text-danger fw-bold' : '' }}">{{ $product->stock_quantity }}</span></div>
                            <div class="col-6"><span class="fw-semibold text-dark">Minimum:</span> {{ $product->minimum_stock }}</div>
                        </div>
                        @if($product->is_low_stock)
                            <div class="border-top pt-3">
                                <a href="{{ route('products.reorder', $product) }}" class="btn-reorder w-100 justify-content-center">
                                    <i class="bi bi-whatsapp"></i> Pesan Ulang via WhatsApp
                                </a>
                            </div>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</x-layouts.app>
