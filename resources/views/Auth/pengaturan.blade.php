@extends('layouts.app')

@section('content')
@php
    $akun = $user ?? Auth::user();
    $namaAkun = $akun->nama ?? $akun->name ?? 'Pengguna';
    $inisialAkun = collect(explode(' ', trim($namaAkun)))
        ->filter()
        ->take(2)
        ->map(fn ($part) => strtoupper(substr($part, 0, 1)))
        ->implode('') ?: 'CG';
    $fotoUrl = $akun->foto_profil_url ?? null;
@endphp
<div>
    <div class="cg-page-header">
        <div>
            <h1 class="cg-page-title">{{ $title ?? 'Pengaturan Akun' }}</h1>
            <p class="cg-page-subtitle">Kelola foto profil dan ubah password akun Anda secara berkala.</p>
        </div>
        <a href="{{ route('dashboard') }}" class="cg-btn cg-btn-secondary">Kembali ke Dashboard</a>
    </div>

    <div class="row g-4">
        <div class="col-lg-5">
            <section class="cg-panel" aria-labelledby="heading-foto-profil">
                <div class="cg-panel-header">
                    <h2 class="cg-panel-title" id="heading-foto-profil">Foto Profil</h2>
                    <span class="cg-status-badge cg-status-neutral">{{ ucfirst($akun->role ?? 'User') }}</span>
                </div>
                <div class="cg-panel-body">
                    @if ($errors->foto->any())
                        <div class="alert alert-danger mb-3" role="alert">
                            <strong>Gagal memperbarui foto profil:</strong>
                            <ul class="mb-0 mt-1">
                                @foreach ($errors->foto->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="d-flex align-items-center gap-3 pb-3 mb-3" style="border-bottom: 1px solid var(--cg-border-subtle);">
                        <div id="cg-foto-preview-wrap">
                            @if ($fotoUrl)
                                <img src="{{ $fotoUrl }}"
                                     alt="Foto profil {{ $namaAkun }}"
                                     id="cg-foto-preview-img"
                                     class="cg-avatar-photo-lg"
                                     width="88" height="88">
                            @else
                                <span class="cg-avatar-initial cg-avatar-initial-lg"
                                      id="cg-foto-preview-initial"
                                      aria-hidden="true">{{ $inisialAkun }}</span>
                                <img src=""
                                     alt="Pratinjau foto profil {{ $namaAkun }}"
                                     id="cg-foto-preview-img"
                                     class="cg-avatar-photo-lg d-none"
                                     width="88" height="88">
                            @endif
                        </div>
                        <div style="min-width: 0;">
                            <div style="font-size: 15px; font-weight: 600; color: var(--cg-ink);">{{ $namaAkun }}</div>
                            <div class="cg-mono" style="font-size: 12px; color: var(--cg-body); word-break: break-all;">{{ $akun->email }}</div>
                            <div class="mt-1" style="font-size: 12px; color: var(--cg-body);">
                                {{ $fotoUrl ? 'Foto profil aktif' : 'Menggunakan inisial nama' }}
                            </div>
                        </div>
                    </div>

                    <form action="{{ route('pengaturan.foto.update') }}"
                          method="POST"
                          enctype="multipart/form-data"
                          id="fotoProfilForm">
                        @csrf

                        <div class="mb-3">
                            <label for="foto_profil" class="form-label">Pilih Foto Profil *</label>
                            <input type="file"
                                   name="foto_profil"
                                   id="foto_profil"
                                   class="form-control @if($errors->foto->has('foto_profil')) is-invalid @endif"
                                   accept="image/jpeg,image/png,image/webp"
                                   required>
                            <small style="color: var(--cg-body);">Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.</small>
                            <div class="text-danger small mt-1 d-none" id="cg-foto-client-error" role="alert"></div>
                        </div>

                        <div class="d-flex flex-wrap gap-2">
                            <button type="submit" class="cg-btn cg-btn-primary" id="btn-simpan-foto">
                                {{ $fotoUrl ? 'Ganti Foto Profil' : 'Simpan Foto Profil' }}
                            </button>
                        </div>
                    </form>

                    @if ($fotoUrl)
                        <div class="pt-3 mt-3" style="border-top: 1px solid var(--cg-border-subtle);">
                            <form action="{{ route('pengaturan.foto.delete') }}"
                                  method="POST"
                                  id="hapusFotoForm">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger" id="btn-hapus-foto">
                                    Hapus Foto Profil
                                </button>
                            </form>
                        </div>
                    @endif
                </div>
            </section>
        </div>

        <div class="col-lg-7">
            <section class="cg-panel" aria-labelledby="heading-ganti-password">
                <div class="cg-panel-header">
                    <h2 class="cg-panel-title" id="heading-ganti-password">Ganti Password</h2>
                </div>
                <div class="cg-panel-body">
                    @if ($errors->default->any())
                        <div class="alert alert-danger mb-4" role="alert">
                            <strong>Periksa kembali isian formulir:</strong>
                            <ul class="mb-0 mt-1">
                                @foreach ($errors->default->all() as $error)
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
        var pwForm = document.getElementById('pengaturanForm');
        var pwBtn = document.getElementById('btn-simpan-pw');
        if (pwForm && pwBtn) {
            pwForm.addEventListener('submit', function () {
                pwBtn.disabled = true;
                pwBtn.textContent = 'Menyimpan...';
            });
        }

        var fotoInput = document.getElementById('foto_profil');
        var fotoForm = document.getElementById('fotoProfilForm');
        var fotoBtn = document.getElementById('btn-simpan-foto');
        var fotoErr = document.getElementById('cg-foto-client-error');
        var previewImg = document.getElementById('cg-foto-preview-img');
        var previewInitial = document.getElementById('cg-foto-preview-initial');
        var allowedTypes = ['image/jpeg', 'image/png', 'image/webp'];
        var maxBytes = 2 * 1024 * 1024;

        function showFotoError(msg) {
            if (!fotoErr) return;
            if (msg) {
                fotoErr.textContent = msg;
                fotoErr.classList.remove('d-none');
            } else {
                fotoErr.textContent = '';
                fotoErr.classList.add('d-none');
            }
        }

        if (fotoInput) {
            fotoInput.addEventListener('change', function () {
                showFotoError('');
                var file = fotoInput.files && fotoInput.files[0];
                if (!file) return;

                if (allowedTypes.indexOf(file.type) === -1) {
                    showFotoError('Format foto harus JPG, JPEG, PNG, atau WEBP.');
                    fotoInput.value = '';
                    return;
                }
                if (file.size > maxBytes) {
                    showFotoError('Ukuran foto maksimal 2 MB. Pilih file yang lebih kecil.');
                    fotoInput.value = '';
                    return;
                }

                if (previewImg && window.URL && window.URL.createObjectURL) {
                    previewImg.src = window.URL.createObjectURL(file);
                    previewImg.classList.remove('d-none');
                    if (previewInitial) {
                        previewInitial.classList.add('d-none');
                    }
                }
            });
        }

        if (fotoForm && fotoBtn) {
            fotoForm.addEventListener('submit', function (e) {
                var file = fotoInput && fotoInput.files && fotoInput.files[0];
                if (!file) {
                    e.preventDefault();
                    showFotoError('Pilih file foto profil terlebih dahulu.');
                    return;
                }
                fotoBtn.disabled = true;
                fotoBtn.textContent = 'Mengunggah...';
            });
        }

        var hapusForm = document.getElementById('hapusFotoForm');
        var hapusBtn = document.getElementById('btn-hapus-foto');
        if (hapusForm && hapusBtn) {
            hapusForm.addEventListener('submit', function (e) {
                if (!window.confirm('Hapus foto profil akun Anda? Foto akan diganti kembali ke inisial nama.')) {
                    e.preventDefault();
                    return;
                }
                hapusBtn.disabled = true;
                hapusBtn.textContent = 'Menghapus...';
            });
        }
    })();
</script>
@endpush
