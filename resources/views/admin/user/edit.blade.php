@extends('layoauts.app')

@section('content')
    <h1 class="h3 mb-4 text-gray-800 fw-bold">
        <i class="fas fa-user-edit me-2"></i> {{ $title }}
    </h1>

    <div class="card border-0 shadow-lg">
        <div class="card-body px-4 py-5">
            {{-- PERBAIKAN: Mengubah action ke route 'user.update' --}}
            <form action="{{ route('user.update', $user->id) }}" method="POST">
                @csrf
                @method('PUT')

                {{-- Nama Lengkap --}}
                <div class="mb-4">
                    <label for="nama" class="form-label">
                        <i class="fas fa-user text-primary me-1"></i> Nama Lengkap
                    </label>
                    <input type="text" name="nama" id="nama"
                        class="form-control rounded-3 @error('nama') is-invalid @enderror"
                        placeholder="Masukkan nama lengkap"
                        value="{{ old('nama', $user->nama) }}" required>
                    @error('nama')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Email --}}
                <div class="mb-4">
                    <label for="email" class="form-label">
                        <i class="fas fa-envelope text-primary me-1"></i> Email
                    </label>
                    <input type="email" name="email" id="email"
                        class="form-control rounded-3 @error('email') is-invalid @enderror"
                        placeholder="contoh@email.com"
                        value="{{ old('email', $user->email) }}" required>
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Role --}}
                <div class="mb-4">
                    <label for="role" class="form-label">
                        <i class="fas fa-user-tag text-primary me-1"></i> Role
                    </label>
                    <select name="role" id="role"
                        class="form-select rounded-3 @error('role') is-invalid @enderror" required>
                        <option disabled {{ old('role', $user->role) ? '' : 'selected' }}>-- Pilih Role --</option>
                        <option value="Admin" {{ old('role', $user->role) == 'Admin' ? 'selected' : '' }}>Admin</option>
                        <option value="Murid" {{ old('role', $user->role) == 'Murid' ? 'selected' : '' }}>Murid</option>
                    </select>
                    @error('role')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Password Baru --}}
                <div class="mb-4">
                    <label for="password" class="form-label">
                        <i class="fas fa-lock text-primary me-1"></i> Password Baru
                        <small class="text-muted">(Kosongkan jika tidak ingin diubah)</small>
                    </label>
                    <input type="password" name="password" id="password"
                        class="form-control rounded-3 @error('password') is-invalid @enderror"
                        placeholder="********">
                    @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Konfirmasi Password --}}
                <div class="mb-4">
                    <label for="password_confirmation" class="form-label">
                        <i class="fas fa-check-circle text-primary me-1"></i> Konfirmasi Password
                    </label>
                    <input type="password" name="password_confirmation" id="password_confirmation"
                        class="form-control rounded-3 @error('password_confirmation') is-invalid @enderror"
                        placeholder="Ulangi password">
                    @error('password_confirmation')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Tombol --}}
                <div class="d-flex justify-content-end gap-2">
                    {{-- PERBAIKAN: Mengubah route 'user' ke 'user.index' --}}
                    <a href="{{ route('user.index') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-left me-1"></i> Batal
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-1"></i> Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
