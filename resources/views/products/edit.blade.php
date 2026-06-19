<x-layouts.app title="Ubah Produk">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="page-title">Ubah Produk</h1>
        <a href="{{ route('products.index') }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </div>

    <div class="card">
        <div class="card-body p-4 p-lg-5">
            <form action="{{ route('products.update', $product) }}" method="POST" novalidate>
                @csrf @method('PUT')

                <div class="row g-4">
                    <div class="col-md-6">
                        <label for="name" class="form-label fw-semibold text-secondary mb-2">Nama Produk</label>
                        <input type="text" name="name" id="name"
                               value="{{ old('name', $product->name) }}"
                               class="form-control py-2 @error('name') is-invalid @enderror">
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label for="supplier_id" class="form-label fw-semibold text-secondary mb-2">Supplier</label>
                        <select name="supplier_id" id="supplier_id"
                                class="form-select py-2 @error('supplier_id') is-invalid @enderror">
                            <option value="">-- Pilih Supplier --</option>
                            @foreach($suppliers as $supplier)
                                <option value="{{ $supplier->id }}"
                                    {{ old('supplier_id', $product->supplier_id) == $supplier->id ? 'selected' : '' }}>
                                    {{ $supplier->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('supplier_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label for="sku" class="form-label fw-semibold text-secondary mb-2">Kode SKU</label>
                        <input type="text" name="sku" id="sku"
                               value="{{ old('sku', $product->sku) }}"
                               class="form-control py-2 @error('sku') is-invalid @enderror">
                        @error('sku')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label for="price" class="form-label fw-semibold text-secondary mb-2">Harga (Rp)</label>
                        <input type="number" name="price" id="price" min="0" step="100"
                               value="{{ old('price', $product->price) }}"
                               class="form-control py-2 @error('price') is-invalid @enderror">
                        @error('price')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label for="stock_quantity" class="form-label fw-semibold text-secondary mb-2">Jumlah Stok</label>
                        <input type="number" name="stock_quantity" id="stock_quantity" min="0"
                               value="{{ old('stock_quantity', $product->stock_quantity) }}"
                               class="form-control py-2 @error('stock_quantity') is-invalid @enderror">
                        @error('stock_quantity')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label for="minimum_stock" class="form-label fw-semibold text-secondary mb-2">Stok Minimum</label>
                        <input type="number" name="minimum_stock" id="minimum_stock" min="0"
                               value="{{ old('minimum_stock', $product->minimum_stock) }}"
                               class="form-control py-2 @error('minimum_stock') is-invalid @enderror">
                        @error('minimum_stock')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>

                <div class="mt-4 pt-3 border-top d-flex justify-content-end">
                    <button type="submit" class="btn btn-primary rounded-pill px-4 py-2">
                        <i class="bi bi-check2-circle me-1"></i> Perbarui Produk
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-layouts.app>
