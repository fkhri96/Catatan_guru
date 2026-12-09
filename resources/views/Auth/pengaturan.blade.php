@extends('layouts.app')

@section('content')
<div>
    <div class="cg-page-header">
        <div>
            <h1 class="cg-page-title">{{ $title ?? 'Pengaturan Akun' }}</h1>
            <p class="cg-page-subtitle">Ubah password akun Anda secara berkala untuk menjaga keamanan.</p>
        </div>
        <a href="{{ route('dashboard') }}" class="cg-btn cg-btn-secondary">Kembali ke Dashboard</a>
    </div>

    <div class="row">
        <div class="col-lg-7">
            <section class="cg-panel" aria-labelledby="heading-ganti-password">
                <div class="cg-panel-header">
                    <h2 class="cg-panel-title" id="heading-ganti-password">Ganti Password</h2>
                </div>
                <div class="cg-panel-body">
                    @if ($errors->any())
                        <div class="alert alert-danger mb-4" role="alert">
                            <strong>Periksa kembali isian formulir:</strong>
                            <ul class="mb-0 mt-1">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('pengaturan.update') }}" method="POST" id="pengaturanForm">
                        @csrf

                        <div class="mb-3">
                            <label for="password_lama" class="form-label">Password Lama *</label>
                            <div class="input-group">
                                <input type="password" name="password_lama" id="password_lama"
                                       class="form-control @error('password_lama') is-invalid @enderror" required>
                                <button class="btn btn-outline-secondary toggle-password" type="button" aria-label="Tampilkan password lama">
                                    <i class="fas fa-eye" aria-hidden="true"></i>
                                </button>
                            </div>
                            @error('password_lama')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="password_baru" class="form-label">Password Baru *</label>
                            <div class="input-group">
                                <input type="password" name="password_baru" id="password_baru"
                                       class="form-control @error('password_baru') is-invalid @enderror" minlength="8" required>
                                <button class="btn btn-outline-secondary toggle-password" type="button" aria-label="Tampilkan password baru">
                                    <i class="fas fa-eye" aria-hidden="true"></i>
                                </button>
                            </div>
                            <small style="color: var(--cg-body);">Minimal 8 karakter.</small>
                            @error('password_baru')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="password_baru_confirmation" class="form-label">Konfirmasi Password Baru *</label>
                            <div class="input-group">
                                <input type="password" name="password_baru_confirmation" id="password_baru_confirmation"
                                       class="form-control" minlength="8" required>
                                <button class="btn btn-outline-secondary toggle-password" type="button" aria-label="Tampilkan konfirmasi password baru">
                                    <i class="fas fa-eye" aria-hidden="true"></i>
                                </button>
                            </div>
                        </div>

                        <div class="d-flex flex-wrap justify-content-end gap-2">
                            <a href="{{ route('dashboard') }}" class="cg-btn cg-btn-secondary">Batal</a>
                            <button type="submit" class="cg-btn cg-btn-primary" id="btn-simpan-pw">Simpan Password Baru</button>
                        </div>
                    </form>
                </div>
            </section>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    (function () {
        var form = document.getElementById('pengaturanForm');
        var btn = document.getElementById('btn-simpan-pw');
        if (!form || !btn) return;
        form.addEventListener('submit', function () {
            btn.disabled = true;
            btn.textContent = 'Menyimpan...';
        });
    })();
</script>
@endpush
