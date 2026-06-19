<x-layouts.app title="Ubah Pengguna">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="page-title">Ubah Pengguna</h1>
        <a href="{{ route('users.index') }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </div>

    <div class="card">
        <div class="card-body p-4 p-lg-5">
            <form action="{{ route('users.update', $user) }}" method="POST" novalidate>
                @csrf @method('PUT')

                <div class="row g-4">
                    <div class="col-md-6">
                        <label for="name" class="form-label fw-semibold text-secondary mb-2">Nama</label>
                        <input type="text" name="name" id="name"
                               value="{{ old('name', $user->name) }}"
                               class="form-control py-2 @error('name') is-invalid @enderror">
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label for="email" class="form-label fw-semibold text-secondary mb-2">Email</label>
                        <input type="email" name="email" id="email"
                               value="{{ old('email', $user->email) }}"
                               class="form-control py-2 @error('email') is-invalid @enderror">
                        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label for="password" class="form-label fw-semibold text-secondary mb-2">
                            Kata Sandi <span class="fw-normal text-muted">(kosongkan jika tidak diubah)</span>
                        </label>
                        <input type="password" name="password" id="password"
                               class="form-control py-2 @error('password') is-invalid @enderror">
                        @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label for="role" class="form-label fw-semibold text-secondary mb-2">Peran</label>
                        <select name="role" id="role"
                                class="form-select py-2 @error('role') is-invalid @enderror">
                            <option value="owner" {{ old('role', $user->role) === 'owner' ? 'selected' : '' }}>Owner</option>
                            <option value="admin" {{ old('role', $user->role) === 'admin' ? 'selected' : '' }}>Admin</option>
                            <option value="sales" {{ old('role', $user->role) === 'sales' ? 'selected' : '' }}>Staf Penjualan</option>
                            <option value="warehouse" {{ old('role', $user->role) === 'warehouse' ? 'selected' : '' }}>Warehouse</option>
                        </select>
                        @error('role')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>

                <div class="mt-4 pt-3 border-top d-flex justify-content-end">
                    <button type="submit" class="btn btn-primary rounded-pill px-4 py-2">
                        <i class="bi bi-check2-circle me-1"></i> Perbarui Pengguna
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-layouts.app>
