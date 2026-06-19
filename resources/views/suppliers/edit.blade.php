<x-layouts.app title="Ubah Supplier">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="page-title">Ubah Supplier</h1>
        <a href="{{ route('suppliers.index') }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </div>

    <div class="card">
        <div class="card-body p-4 p-lg-5">
            <form action="{{ route('suppliers.update', $supplier) }}" method="POST" novalidate>
                @csrf @method('PUT')

                <div class="row g-4">
                    <div class="col-md-6">
                        <label for="name" class="form-label fw-semibold text-secondary mb-2">Nama Supplier</label>
                        <input type="text" name="name" id="name"
                               value="{{ old('name', $supplier->name) }}"
                               class="form-control py-2 @error('name') is-invalid @enderror">
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label for="whatsapp_number" class="form-label fw-semibold text-secondary mb-2">Nomor WhatsApp</label>
                        <input type="text" name="whatsapp_number" id="whatsapp_number"
                               value="{{ old('whatsapp_number', $supplier->whatsapp_number) }}"
                               class="form-control py-2 @error('whatsapp_number') is-invalid @enderror">
                        @error('whatsapp_number')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12">
                        <label for="address" class="form-label fw-semibold text-secondary mb-2">Alamat <span class="fw-normal text-muted">(opsional)</span></label>
                        <textarea name="address" id="address" rows="3"
                                  class="form-control py-2 @error('address') is-invalid @enderror">{{ old('address', $supplier->address) }}</textarea>
                        @error('address')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>

                <div class="mt-4 pt-3 border-top d-flex justify-content-end">
                    <button type="submit" class="btn btn-primary rounded-pill px-4 py-2">
                        <i class="bi bi-check2-circle me-1"></i> Perbarui Supplier
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-layouts.app>
