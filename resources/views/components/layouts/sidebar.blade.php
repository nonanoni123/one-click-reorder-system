<aside class="app-sidebar" id="appSidebar" aria-label="Menu navigasi utama" aria-hidden="true">
    <div class="sidebar-brand">
        <h1>Toko Retail Pamekasan</h1>
        <small>Sistem Inventaris</small>
    </div>

    <nav class="sidebar-nav">
        <div class="nav-section">Menu Utama</div>

        @can('view-dashboard')
            <a class="nav-link" href="{{ route('dashboard') }}"
               @if(request()->routeIs('dashboard')) aria-current="page" @endif>
                <i class="bi bi-grid-1x2-fill"></i> Dasbor
            </a>
        @endcan

        @can('manage-inventory')
            <div class="nav-section">Manajemen</div>

            <a class="nav-link" href="{{ route('products.index') }}"
               @if(request()->routeIs('products.*')) aria-current="page" @endif>
                <i class="bi bi-box-seam-fill"></i> Produk
            </a>

            <a class="nav-link" href="{{ route('suppliers.index') }}"
               @if(request()->routeIs('suppliers.*')) aria-current="page" @endif>
                <i class="bi bi-building"></i> Supplier
            </a>
        @endcan

        @can('record-sales')
            <div class="nav-section">Penjualan</div>

            <a class="nav-link" href="{{ route('sales.create') }}"
               @if(request()->routeIs('sales.create')) aria-current="page" @endif>
                <i class="bi bi-cart-plus-fill"></i> Catat Penjualan
            </a>

            <a class="nav-link" href="{{ route('sales.index') }}"
               @if(request()->routeIs('sales.index')) aria-current="page" @endif>
                <i class="bi bi-receipt-cutoff"></i> Riwayat Penjualan
            </a>
        @endcan

        <div class="nav-section">Pemesanan Ulang</div>

        <a class="nav-link" href="{{ route('reorders.index') }}"
           @if(request()->routeIs('reorders.*')) aria-current="page" @endif>
            <i class="bi bi-arrow-repeat"></i> Riwayat Reorder
        </a>

        @can('view-reports')
            <div class="nav-section">Analitik</div>

            <a class="nav-link" href="{{ route('reports.index') }}"
               @if(request()->routeIs('reports.*')) aria-current="page" @endif>
                <i class="bi bi-bar-chart-line-fill"></i> Laporan
            </a>
        @endcan

        @can('manage-users')
            <div class="nav-section">Administrasi</div>

            <a class="nav-link" href="{{ route('users.index') }}"
               @if(request()->routeIs('users.*')) aria-current="page" @endif>
                <i class="bi bi-people-fill"></i> Pengguna
            </a>
        @endcan
    </nav>
</aside>
