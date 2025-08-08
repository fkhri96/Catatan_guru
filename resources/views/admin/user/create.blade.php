@extends('layoauts/app')

@section('content')
    <h1 class="h3 mb-4 text-gray-800 fw-bold">
        <i class="fas fa-plus me-2"></i> {{ $title }}
    </h1>

    <div class="card">
        <div class="card-header row align-items-center bg-primary">
            <div class="col-12 col-md-6 mb-2 mb-md-0">
                <a href="{{ route('user.index') }}" class="btn btn-sm btn-success">
                    <i class="fas fa-arrow-left me-1"></i> Kembali
                </a>
            </div>
        </div>

        <div class="card-body">
            {{-- Alert --}}
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif

          <form action="{{ route('user.store') }}" method="post" id="userForm">
                @csrf

                {{-- Nama & Email --}}
                <div class="row mb-2">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold"><span class="text-danger">*</span> Nama:</label>
                        <input type="text" name="nama" class="form-control fw-semibold @error('nama') is-invalid @enderror"
                               value="{{ old('nama') }}" required autofocus>
                        <small class="text-muted">Masukkan nama lengkap pengguna.</small>
                        @error('nama') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold"><span class="text-danger">*</span> Email:</label>
                        <input type="email" name="email" class="form-control fw-semibold @error('email') is-invalid @enderror"
                               value="{{ old('email') }}" required>
                        <small class="text-muted">Masukkan email yang valid dan aktif.</small>
                        @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>

                {{-- Role --}}
                <div class="mb-3">
                    <label class="form-label fw-bold"><span class="text-danger">*</span> Role:</label>
                    <select name="role" class="form-select fw-semibold @error('role') is-invalid @enderror" required>
                        <option disabled {{ old('role') ? '' : 'selected' }}>-- Pilih Role --</option>
                        <option value="Admin" {{ old('role') == 'Admin' ? 'selected' : '' }}>Admin</option>
                        <option value="Murid" {{ old('role') == 'Murid' ? 'selected' : '' }}>Murid</option>
                    </select>
                    <small class="text-muted">Pilih peran pengguna.</small>
                    @error('role') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                {{-- Password & Konfirmasi --}}
                <div class="row mb-2">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold"><span class="text-danger">*</span> Password:</label>
                        <input type="password" name="password" class="form-control fw-semibold @error('password') is-invalid @enderror"
                               id="password" required>
                        @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold"><span class="text-danger">*</span> Konfirmasi Password:</label>
                        <input type="password" name="password_confirmation"
                               class="form-control fw-semibold @error('password_confirmation') is-invalid @enderror"
                               id="password_confirmation" required>
                        @error('password_confirmation') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>

                {{-- Tombol --}}
                <div class="d-flex justify-content-between px-2 gap-2">
                    <button type="reset" class="btn btn-secondary btn-sm fw-bold">
                        <i class="fas fa-undo me-1"></i> Reset
                    </button>
                    <button type="submit" class="btn btn-primary btn-sm fw-bold" id="submitBtn">
                        <i class="fas fa-save me-1"></i> Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- Script --}}
    <script>
        // Loading indicator saat submit
        document.getElementById('user.store').addEventListener('submit', function () {
            const btn = document.getElementById('submitBtn');
            btn.disabled = true;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> Menyimpan...';
        });

        // Validasi password match
        const password = document.getElementById('password');
        const password_confirmation = document.getElementById('password_confirmation');
        password_confirmation.addEventListener('input', function () {
            if (password.value !== password_confirmation.value) {
                password_confirmation.setCustomValidity("Password tidak cocok");
            } else {
                password_confirmation.setCustomValidity("");
            }
        });
    </script>

    <style>
        input:focus, select:focus, textarea:focus {
            border-color: #4a90e2 !important;
            box-shadow: 0 0 0 0.2rem rgba(74, 144, 226, 0.25) !important;
        }
    </style>
@endsection
