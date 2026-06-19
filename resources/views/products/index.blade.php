<x-layouts.app title="Daftar Produk">
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-3 mb-4">
        <h1 class="page-title">Daftar Produk</h1>
        <a href="{{ route('products.create') }}" class="btn btn-primary btn-sm rounded-pill px-3">
            <i class="bi bi-plus-lg me-1"></i> Tambah Produk
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="bi bi-check-circle me-1"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Search --}}
    <div class="card mb-3 mb-lg-0">
        <div class="card-header d-flex flex-column flex-sm-row align-items-start align-items-sm-center justify-content-between gap-2">
            <span class="fw-semibold"><i class="bi bi-box-seam me-1"></i> {{ $products->count() }} produk</span>
            <form method="GET" action="{{ route('products.index') }}" class="w-100" style="max-width:320px;">
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-transparent border-end-0"><i class="bi bi-search"></i></span>
                    <input type="text" name="search" value="{{ request('search') }}"
                           class="form-control border-start-0 py-2" placeholder="Cari nama atau SKU...">
                </div>
            </form>
        </div>

        {{-- Desktop Table (lg+) --}}
        <div class="card-body p-0 d-none d-lg-block">
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th>Nama Produk</th>
                            <th>SKU</th>
                            <th>Supplier</th>
                            <th class="text-end">Harga</th>
                            <th class="text-center">Stok</th>
                            <th class="text-center">Min.</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($products as $product)
                            <tr>
                                <td class="fw-medium">{{ $product->name }}</td>
                                <td><code class="text-muted">{{ $product->sku }}</code></td>
                                <td>{{ $product->supplier->name }}</td>
                                <td class="text-end">Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                                <td class="text-center">{{ $product->stock_quantity }}</td>
                                <td class="text-center">{{ $product->minimum_stock }}</td>
                                <td class="text-center">
                                    <a href="{{ route('products.edit', $product) }}" class="btn btn-sm btn-outline-primary rounded-pill px-3 me-1">Ubah</a>
                                    <form action="{{ route('products.destroy', $product) }}" method="POST" class="d-inline" data-confirm="Hapus produk ini?">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-3">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5">
                                    <div class="text-muted"><i class="bi bi-search fs-3 d-block mb-2"></i> Data tidak ditemukan.</div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Mobile Card List (<lg) --}}
    <div class="d-block d-lg-none mt-3">
        @forelse($products as $product)
            <div class="card mb-3">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <div>
                            <h6 class="fw-bold mb-1">{{ $product->name }}</h6>
                            <code class="text-muted small">{{ $product->sku }}</code>
                        </div>
                        @if($product->stock_quantity <= $product->minimum_stock)
                            <span class="badge-critical"><i class="bi bi-exclamation-circle-fill"></i> Kritis</span>
                        @endif
                    </div>
                    <div class="row g-2 small text-secondary mb-3">
                        <div class="col-6"><span class="fw-semibold text-dark">Supplier:</span> {{ $product->supplier->name }}</div>
                        <div class="col-6"><span class="fw-semibold text-dark">Harga:</span> Rp {{ number_format($product->price, 0, ',', '.') }}</div>
                        <div class="col-6"><span class="fw-semibold text-dark">Stok:</span> {{ $product->stock_quantity }}</div>
                        <div class="col-6"><span class="fw-semibold text-dark">Min. Stok:</span> {{ $product->minimum_stock }}</div>
                    </div>
                    <div class="d-flex gap-2 border-top pt-3">
                        <a href="{{ route('products.edit', $product) }}" class="btn btn-sm btn-outline-primary rounded-pill px-3 flex-fill text-center">
                            <i class="bi bi-pencil me-1"></i> Ubah
                        </a>
                        <form action="{{ route('products.destroy', $product) }}" method="POST" class="flex-fill" data-confirm="Hapus produk ini?">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-3 w-100">
                                <i class="bi bi-trash me-1"></i> Hapus
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="card">
                <div class="card-body text-center py-5 text-muted">
                    <i class="bi bi-search fs-3 d-block mb-2"></i> Data tidak ditemukan.
                </div>
            </div>
        @endforelse
    </div>
</x-layouts.app>
