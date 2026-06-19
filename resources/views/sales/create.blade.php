<x-layouts.app title="Catat Penjualan">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="page-title">Catat Penjualan</h1>
        <a href="{{ route('dashboard') }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="bi bi-check-circle me-1"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card">
        <div class="card-body p-4 p-lg-5">
            <form action="{{ route('sales.store') }}" method="POST" novalidate>
                @csrf

                <div class="row g-4">
                    <div class="col-md-6">
                        <label for="product_id" class="form-label fw-semibold text-secondary mb-2">Produk</label>
                        <select name="product_id" id="product_id"
                                class="form-select py-2 @error('product_id') is-invalid @enderror">
                            <option value="">-- Pilih Produk --</option>
                            @foreach($products as $product)
                                <option value="{{ $product->id }}"
                                        {{ old('product_id') == $product->id ? 'selected' : '' }}>
                                    {{ $product->name }} ({{ $product->sku }}) — Stok: {{ $product->stock_quantity }}
                                </option>
                            @endforeach
                        </select>
                        @error('product_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label for="quantity" class="form-label fw-semibold text-secondary mb-2">Jumlah</label>
                        <input type="number" name="quantity" id="quantity" min="1"
                               value="{{ old('quantity') }}"
                               class="form-control py-2 @error('quantity') is-invalid @enderror">
                        @error('quantity')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>

                <div class="mt-4 pt-3 border-top d-flex justify-content-end">
                    <button type="submit" class="btn btn-primary rounded-pill px-4 py-2">
                        <i class="bi bi-check2-circle me-1"></i> Simpan Transaksi
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-layouts.app>
