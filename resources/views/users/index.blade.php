<x-layouts.app title="Kelola Pengguna">
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-3 mb-4">
        <h1 class="page-title">Kelola Pengguna</h1>
        <a href="{{ route('users.create') }}" class="btn btn-primary btn-sm rounded-pill px-3">
            <i class="bi bi-plus-lg me-1"></i> Tambah Pengguna
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="bi bi-check-circle me-1"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card mb-3 mb-lg-0">
        <div class="card-header d-flex flex-column flex-sm-row align-items-start align-items-sm-center justify-content-between gap-2">
            <span class="fw-semibold"><i class="bi bi-people me-1"></i> {{ $users->count() }} pengguna</span>
            <form method="GET" action="{{ route('users.index') }}" class="w-100" style="max-width:320px;">
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-transparent border-end-0"><i class="bi bi-search"></i></span>
                    <input type="text" name="search" value="{{ request('search') }}"
                           class="form-control border-start-0 py-2" placeholder="Cari nama atau email...">
                </div>
            </form>
        </div>

        {{-- Desktop Table --}}
        <div class="card-body p-0 d-none d-lg-block">
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Peran</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($users as $user)
                            <tr>
                                <td class="fw-medium">
                                    {{ $user->name }}
                                    @if(auth()->id() === $user->id)
                                        <span class="badge bg-secondary ms-2">Anda</span>
                                    @endif
                                </td>
                                <td><code class="text-muted">{{ $user->email }}</code></td>
                                <td><span class="badge bg-secondary bg-opacity-10 text-dark rounded-pill px-3 py-1">{{ ucfirst($user->role) }}</span></td>
                                <td class="text-center">
                                    <a href="{{ route('users.edit', $user) }}" class="btn btn-sm btn-outline-primary rounded-pill px-3 me-1">Ubah</a>
                                    @if(auth()->id() !== $user->id)
                                        <form action="{{ route('users.destroy', $user) }}" method="POST" class="d-inline" data-confirm="Hapus pengguna ini?">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-3">Hapus</button>
                                        </form>
                                    @endif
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

    {{-- Mobile Card List --}}
    <div class="d-block d-lg-none mt-3">
        @forelse($users as $user)
            <div class="card mb-3">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <div>
                            <h6 class="fw-bold mb-1">
                                {{ $user->name }}
                                @if(auth()->id() === $user->id)
                                    <span class="badge bg-secondary ms-1">Anda</span>
                                @endif
                            </h6>
                            <code class="text-muted small">{{ $user->email }}</code>
                        </div>
                        <span class="badge bg-secondary bg-opacity-10 text-dark rounded-pill px-3 py-1 small">{{ ucfirst($user->role) }}</span>
                    </div>
                    <div class="d-flex gap-2 border-top pt-3">
                        <a href="{{ route('users.edit', $user) }}" class="btn btn-sm btn-outline-primary rounded-pill px-3 flex-fill text-center">
                            <i class="bi bi-pencil me-1"></i> Ubah
                        </a>
                        @if(auth()->id() !== $user->id)
                            <form action="{{ route('users.destroy', $user) }}" method="POST" class="flex-fill" data-confirm="Hapus pengguna ini?">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-3 w-100">
                                    <i class="bi bi-trash me-1"></i> Hapus
                                </button>
                            </form>
                        @endif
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
