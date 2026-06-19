<x-layouts.app title="Daftar Supplier">
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-3 mb-4">
        <h1 class="page-title">Daftar Supplier</h1>
        <a href="{{ route('suppliers.create') }}" class="btn btn-primary btn-sm rounded-pill px-3">
            <i class="bi bi-plus-lg me-1"></i> Tambah Supplier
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
            <span class="fw-semibold"><i class="bi bi-building me-1"></i> {{ $suppliers->count() }} supplier</span>
            <form method="GET" action="{{ route('suppliers.index') }}" class="w-100" style="max-width:320px;">
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-transparent border-end-0"><i class="bi bi-search"></i></span>
                    <input type="text" name="search" value="{{ request('search') }}"
                           class="form-control border-start-0 py-2" placeholder="Cari nama atau nomor WA...">
                </div>
            </form>
        </div>

        {{-- Desktop Table (lg+) --}}
        <div class="card-body p-0 d-none d-lg-block">
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th>Nama Supplier</th>
                            <th>No. WhatsApp</th>
                            <th>Alamat</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($suppliers as $supplier)
                            <tr>
                                <td class="fw-medium">{{ $supplier->name }}</td>
                                <td><code class="text-muted">{{ $supplier->whatsapp_number }}</code></td>
                                <td>{{ $supplier->address ?? '-' }}</td>
                                <td class="text-center">
                                    <a href="{{ route('suppliers.edit', $supplier) }}" class="btn btn-sm btn-outline-primary rounded-pill px-3 me-1">Ubah</a>
                                    <form action="{{ route('suppliers.destroy', $supplier) }}" method="POST" class="d-inline" data-confirm="Hapus supplier ini?">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-3">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-5">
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
        @forelse($suppliers as $supplier)
            <div class="card mb-3">
                <div class="card-body">
                    <h6 class="fw-bold mb-2">{{ $supplier->name }}</h6>
                    <div class="small text-secondary mb-3">
                        <div class="mb-1"><i class="bi bi-whatsapp text-success me-1"></i> {{ $supplier->whatsapp_number }}</div>
                        <div><i class="bi bi-geo-alt me-1"></i> {{ $supplier->address ?? '-' }}</div>
                    </div>
                    <div class="d-flex gap-2 border-top pt-3">
                        <a href="{{ route('suppliers.edit', $supplier) }}" class="btn btn-sm btn-outline-primary rounded-pill px-3 flex-fill text-center">
                            <i class="bi bi-pencil me-1"></i> Ubah
                        </a>
                        <form action="{{ route('suppliers.destroy', $supplier) }}" method="POST" class="flex-fill" data-confirm="Hapus supplier ini?">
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
