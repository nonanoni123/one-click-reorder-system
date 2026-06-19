<x-layouts.app title="Riwayat Pemesanan Ulang">
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-3 mb-4">
        <h1 class="page-title">Riwayat Pemesanan Ulang</h1>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="bi bi-check-circle me-1"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card mb-3 mb-lg-0">
        <div class="card-header d-flex flex-column flex-sm-row align-items-start align-items-sm-center justify-content-between gap-2">
            <span class="fw-semibold"><i class="bi bi-arrow-repeat me-1"></i> {{ $histories->total() }} pemesanan</span>
            <form method="GET" action="{{ route('reorders.index') }}" class="w-100" style="max-width:320px;">
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-transparent border-end-0"><i class="bi bi-search"></i></span>
                    <input type="text" name="search" value="{{ request('search') }}"
                           class="form-control border-start-0 py-2" placeholder="Cari nama produk...">
                </div>
            </form>
        </div>

        {{-- Desktop Table --}}
        <div class="card-body p-0 d-none d-lg-block">
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Produk</th>
                            <th>Supplier</th>
                            <th>Dipesan Oleh</th>
                            <th class="text-center">Status</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($histories as $history)
                            <tr>
                                <td>{{ $history->created_at->translatedFormat('d M Y, H:i') }}</td>
                                <td class="fw-medium">{{ $history->product?->name ?? 'Produk Dihapus' }}</td>
                                <td>{{ $history->supplier?->name ?? 'Supplier Dihapus' }}</td>
                                <td>{{ $history->user?->name ?? 'Pengguna Dihapus' }}</td>
                                <td class="text-center">
                                    @if($history->status === 'confirmed')
                                        <span class="badge-safe"><i class="bi bi-check-circle-fill"></i> Dikonfirmasi</span>
                                    @else
                                        <span class="badge-critical"><i class="bi bi-clock-fill"></i> Menunggu</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    @if($history->status === 'pending')
                                        <button type="button" class="btn btn-sm btn-outline-success rounded-pill px-3"
                                                data-bs-toggle="modal" data-bs-target="#confirmModal"
                                                data-action="{{ route('reorders.confirm', $history) }}"
                                                data-product="{{ $history->product?->name ?? 'Produk Dihapus' }}">
                                            <i class="bi bi-check2 me-1"></i> Konfirmasi
                                        </button>
                                    @else
                                        <span class="text-muted small">{{ $history->quantity_ordered }} unit diterima</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-5">
                                    <div class="text-muted"><i class="bi bi-arrow-repeat fs-3 d-block mb-2"></i> Belum ada riwayat pemesanan ulang.</div>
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
        @forelse($histories as $history)
            <div class="card mb-3">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <div>
                            <h6 class="fw-bold mb-1">{{ $history->product?->name ?? 'Produk Dihapus' }}</h6>
                            <div class="text-muted small">{{ $history->created_at->translatedFormat('d M Y, H:i') }}</div>
                        </div>
                        @if($history->status === 'confirmed')
                            <span class="badge-safe"><i class="bi bi-check-circle-fill"></i> Dikonfirmasi</span>
                        @else
                            <span class="badge-critical"><i class="bi bi-clock-fill"></i> Menunggu</span>
                        @endif
                    </div>
                    <div class="row g-2 small text-secondary mb-3">
                        <div class="col-6"><span class="fw-semibold text-dark">Supplier:</span> {{ $history->supplier?->name ?? 'Supplier Dihapus' }}</div>
                        <div class="col-6"><span class="fw-semibold text-dark">Oleh:</span> {{ $history->user?->name ?? 'Pengguna Dihapus' }}</div>
                    </div>
                    @if($history->status === 'pending')
                        <div class="border-top pt-3">
                            <button type="button" class="btn btn-sm btn-outline-success rounded-pill px-3 w-100"
                                    data-bs-toggle="modal" data-bs-target="#confirmModal"
                                    data-action="{{ route('reorders.confirm', $history) }}"
                                    data-product="{{ $history->product?->name ?? 'Produk Dihapus' }}">
                                <i class="bi bi-check2 me-1"></i> Konfirmasi Diterima
                            </button>
                        </div>
                    @else
                        <div class="border-top pt-3 text-muted small">
                            <i class="bi bi-check-circle-fill text-success me-1"></i> {{ $history->quantity_ordered }} unit diterima
                        </div>
                    @endif
                </div>
            </div>
        @empty
            <div class="card">
                <div class="card-body text-center py-5 text-muted">
                    <i class="bi bi-arrow-repeat fs-3 d-block mb-2"></i> Belum ada riwayat pemesanan ulang.
                </div>
            </div>
        @endforelse
    </div>

    @if($histories->hasPages())
        <div class="card mt-3">
            <div class="card-body d-flex justify-content-center py-3">
                {{ $histories->withQueryString()->links() }}
            </div>
        </div>
    @endif
    {{-- Confirm Reorder Modal --}}
    <div class="modal fade" id="confirmModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" style="max-width:420px;">
            <div class="modal-content border-0" style="border-radius:1rem; box-shadow:0 20px 60px rgba(15,23,42,0.15);">
                <div class="modal-header border-0 pb-0 pt-4 px-4">
                    <div class="d-flex align-items-center gap-3">
                        <div class="d-flex align-items-center justify-content-center rounded-circle bg-success bg-opacity-10"
                             style="width:44px; height:44px;">
                            <i class="bi bi-box-seam-fill text-success fs-5"></i>
                        </div>
                        <div>
                            <h6 class="modal-title fw-bold mb-0">Konfirmasi Penerimaan</h6>
                            <small class="text-muted" id="confirmProductName"></small>
                        </div>
                    </div>
                </div>
                <form id="confirmForm" method="POST">
                    @csrf @method('PATCH')
                    <div class="modal-body px-4 py-3">
                        <label for="modal_quantity" class="form-label fw-semibold text-secondary mb-2">Jumlah barang yang diterima dari supplier <span class="fw-normal text-muted">(opsional)</span></label>
                        <input type="number" name="quantity_ordered" id="modal_quantity" min="1"
                               class="form-control py-2" placeholder="Masukkan jumlah unit">
                    </div>
                    <div class="modal-footer border-0 pt-0 px-4 pb-4">
                        <div class="d-grid gap-2 w-100">
                            <button type="submit" class="btn btn-success rounded-pill py-2">
                                <i class="bi bi-check2-circle me-1"></i> Konfirmasi & Tambah Stok
                            </button>
                            <button type="button" class="btn btn-outline-secondary rounded-pill py-2" data-bs-dismiss="modal">
                                Batal
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-layouts.app>
