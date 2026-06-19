<header class="app-header">
    <button type="button" class="sidebar-toggle" id="sidebarToggle"
            aria-label="Toggle Sidebar" aria-expanded="false">
        <i class="bi bi-list fs-4"></i>
    </button>

    <div class="ms-auto d-flex align-items-center gap-3">
        {{-- Notification Bell --}}
        <div class="dropdown">
            <button class="btn btn-link text-dark position-relative p-0" type="button"
                    data-bs-toggle="dropdown" aria-expanded="false" aria-label="Notifikasi">
                <i class="bi bi-bell fs-5"></i>
                @if(auth()->user()->unreadNotifications->count() > 0)
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size:0.6rem;">
                        {{ auth()->user()->unreadNotifications->count() }}
                    </span>
                @endif
            </button>
            <div class="dropdown-menu dropdown-menu-end shadow-lg border-0 p-0" style="width:min(340px, calc(100vw - 2rem)); border-radius:0.75rem; right:-0.5rem;">
                <div class="px-3 py-2 border-bottom d-flex justify-content-between align-items-center">
                    <span class="fw-semibold small">Notifikasi</span>
                    @if(auth()->user()->unreadNotifications->count() > 0)
                        <form action="{{ route('notifications.markRead') }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-link btn-sm text-primary p-0 text-decoration-none" style="font-size:0.75rem;">
                                Tandai semua dibaca
                            </button>
                        </form>
                    @endif
                </div>
                <div style="max-height:320px; overflow-y:auto;">
                    @forelse(auth()->user()->unreadNotifications->take(5) as $notification)
                        <div class="px-3 py-2 border-bottom bg-light bg-opacity-50">
                            <div class="d-flex align-items-start gap-2">
                                <i class="bi bi-exclamation-triangle-fill text-warning mt-1" style="font-size:0.85rem;"></i>
                                <div class="flex-grow-1">
                                    <div class="fw-semibold small">{{ $notification->data['product_name'] }}</div>
                                    <div class="text-muted" style="font-size:0.75rem;">
                                        Stok: {{ $notification->data['current_stock'] }} unit — {{ $notification->data['message'] }}
                                    </div>
                                    <div class="text-muted" style="font-size:0.68rem;">{{ $notification->created_at->diffForHumans() }}</div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="px-3 py-4 text-center text-muted small">
                            <i class="bi bi-bell-slash d-block mb-1 fs-5"></i> Tidak ada notifikasi baru.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="text-end d-none d-sm-block">
            <div class="user-name">{{ auth()->user()->name }}</div>
            <div class="user-role">{{ ucfirst(auth()->user()->role) }}</div>
        </div>
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-sm btn-outline-secondary rounded-pill px-3">
                <i class="bi bi-box-arrow-right me-1"></i> Keluar
            </button>
        </form>
    </div>
</header>
