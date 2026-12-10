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
                                {{ $fotoUrl ? 'Foto profil aktif (1:1)' : 'Menggunakan inisial nama' }}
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
                            <small style="color: var(--cg-body);">Format JPG, JPEG, PNG, atau WEBP (maks. 4 MB). Setelah memilih gambar, geser dan perbesar agar posisi pas 1:1.</small>
                            <div class="text-danger small mt-1 d-none" id="cg-foto-client-error" role="alert"></div>
                        </div>

                        <div class="cg-crop-panel d-none" id="cg-crop-panel" aria-label="Pengaturan posisi dan zoom foto profil">
                            <div class="d-flex align-items-center justify-content-between mb-2">
                                <span style="font-size: 13px; font-weight: 600; color: var(--cg-ink);">Atur Posisi Foto (1:1)</span>
                                <span class="cg-mono" id="cg-crop-zoom-val" style="font-size: 12px; color: var(--cg-body);">100%</span>
                            </div>

                            <div class="cg-crop-stage">
                                <canvas id="cg-crop-canvas" class="cg-crop-canvas" width="240" height="240" aria-label="Area geser foto profil"></canvas>
                                <div class="cg-crop-grid" aria-hidden="true"></div>
                            </div>

                            <div class="cg-crop-controls">
                                <div class="cg-crop-zoom-row">
                                    <button type="button" class="cg-btn cg-btn-secondary cg-btn-sm" id="cg-zoom-out" aria-label="Perkecil foto">
                                        <i class="fas fa-minus" aria-hidden="true"></i>
                                    </button>
                                    <label for="cg-crop-zoom" class="visually-hidden">Perbesaran foto</label>
                                    <input type="range"
                                           id="cg-crop-zoom"
                                           class="cg-crop-range"
                                           min="1"
                                           max="3"
                                           step="0.02"
                                           value="1">
                                    <button type="button" class="cg-btn cg-btn-secondary cg-btn-sm" id="cg-zoom-in" aria-label="Perbesar foto">
                                        <i class="fas fa-plus" aria-hidden="true"></i>
                                    </button>
                                </div>

                                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
                                    <small style="color: var(--cg-body);">Seret foto untuk mengatur posisi wajah.</small>
                                    <button type="button" class="cg-btn cg-btn-secondary cg-btn-sm" id="cg-crop-reset">Reset Posisi</button>
                                </div>
                            </div>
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

        var cropPanel = document.getElementById('cg-crop-panel');
        var cropCanvas = document.getElementById('cg-crop-canvas');
        var cropCtx = cropCanvas ? cropCanvas.getContext('2d') : null;
        var zoomRange = document.getElementById('cg-crop-zoom');
        var zoomVal = document.getElementById('cg-crop-zoom-val');
        var zoomOutBtn = document.getElementById('cg-zoom-out');
        var zoomInBtn = document.getElementById('cg-zoom-in');
        var resetBtn = document.getElementById('cg-crop-reset');

        var allowedTypes = ['image/jpeg', 'image/png', 'image/webp'];
        var maxBytes = 8 * 1024 * 1024;
        var VIEW_SIZE = 240;
        var OUTPUT_SIZE = 400;

        var loadedImg = null;
        var sourceMime = 'image/jpeg';
        var baseScale = 1;
        var zoom = 1;
        var offsetX = 0;
        var offsetY = 0;
        var dragging = false;
        var dragStartX = 0;
        var dragStartY = 0;
        var startOffsetX = 0;
        var startOffsetY = 0;
        var submittingCropped = false;
        var objectUrl = null;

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

        function clampOffsets() {
            if (!loadedImg) return;
            var drawW = loadedImg.naturalWidth * baseScale * zoom;
            var drawH = loadedImg.naturalHeight * baseScale * zoom;
            var maxX = Math.max(0, (drawW - VIEW_SIZE) / 2);
            var maxY = Math.max(0, (drawH - VIEW_SIZE) / 2);
            offsetX = Math.min(maxX, Math.max(-maxX, offsetX));
            offsetY = Math.min(maxY, Math.max(-maxY, offsetY));
        }

        function drawCropToContext(ctx, size) {
            if (!loadedImg || !ctx) return;
            var ratio = size / VIEW_SIZE;
            var drawW = loadedImg.naturalWidth * baseScale * zoom * ratio;
            var drawH = loadedImg.naturalHeight * baseScale * zoom * ratio;
            var dx = (size - drawW) / 2 + offsetX * ratio;
            var dy = (size - drawH) / 2 + offsetY * ratio;

            ctx.clearRect(0, 0, size, size);
            if (sourceMime === 'image/jpeg') {
                ctx.fillStyle = '#0F172A';
                ctx.fillRect(0, 0, size, size);
            }
            ctx.imageSmoothingEnabled = true;
            ctx.imageSmoothingQuality = 'high';
            ctx.drawImage(loadedImg, dx, dy, drawW, drawH);
        }

        function renderCropper() {
            if (!loadedImg || !cropCtx) return;
            clampOffsets();
            drawCropToContext(cropCtx, VIEW_SIZE);

            if (zoomVal) {
                zoomVal.textContent = Math.round(zoom * 100) + '%';
            }

            if (previewImg && cropCanvas) {
                try {
                    previewImg.src = cropCanvas.toDataURL('image/jpeg', 0.85);
                    previewImg.classList.remove('d-none');
                    if (previewInitial) {
                        previewInitial.classList.add('d-none');
                    }
                } catch (e) {}
            }
        }

        function resetCropState() {
            if (!loadedImg) return;
            // Cover 1:1 tanpa distorsi: sisi terpendek gambar mengisi tepat VIEW_SIZE
            baseScale = Math.max(VIEW_SIZE / loadedImg.naturalWidth, VIEW_SIZE / loadedImg.naturalHeight);
            zoom = 1;
            offsetX = 0;
            offsetY = 0;
            if (zoomRange) zoomRange.value = '1';
            renderCropper();
        }

        if (fotoInput) {
            fotoInput.addEventListener('change', function () {
                showFotoError('');
                var file = fotoInput.files && fotoInput.files[0];
                if (!file) {
                    if (cropPanel) cropPanel.classList.add('d-none');
                    loadedImg = null;
                    return;
                }

                if (allowedTypes.indexOf(file.type) === -1) {
                    showFotoError('Format foto harus JPG, JPEG, PNG, atau WEBP.');
                    fotoInput.value = '';
                    if (cropPanel) cropPanel.classList.add('d-none');
                    loadedImg = null;
                    return;
                }

                if (file.size > maxBytes) {
                    showFotoError('Ukuran file sumber maksimal 8 MB. Pilih file yang lebih kecil.');
                    fotoInput.value = '';
                    if (cropPanel) cropPanel.classList.add('d-none');
                    loadedImg = null;
                    return;
                }

                sourceMime = file.type === 'image/png' ? 'image/png' : 'image/jpeg';

                if (objectUrl && window.URL && window.URL.revokeObjectURL) {
                    window.URL.revokeObjectURL(objectUrl);
                }
                objectUrl = window.URL.createObjectURL(file);

                var img = new Image();
                img.onload = function () {
                    loadedImg = img;
                    if (cropPanel) cropPanel.classList.remove('d-none');
                    resetCropState();
                };
                img.onerror = function () {
                    showFotoError('File gambar tidak dapat dibaca. Pilih foto lain.');
                    fotoInput.value = '';
                    if (cropPanel) cropPanel.classList.add('d-none');
                    loadedImg = null;
                };
                img.src = objectUrl;
            });
        }

        if (cropCanvas) {
            cropCanvas.addEventListener('pointerdown', function (e) {
                if (!loadedImg) return;
                dragging = true;
                dragStartX = e.clientX;
                dragStartY = e.clientY;
                startOffsetX = offsetX;
                startOffsetY = offsetY;
                cropCanvas.classList.add('is-dragging');
                if (cropCanvas.setPointerCapture) {
                    cropCanvas.setPointerCapture(e.pointerId);
                }
            });

            cropCanvas.addEventListener('pointermove', function (e) {
                if (!dragging || !loadedImg) return;
                var rect = cropCanvas.getBoundingClientRect();
                var scaleFactor = rect.width > 0 ? VIEW_SIZE / rect.width : 1;
                offsetX = startOffsetX + (e.clientX - dragStartX) * scaleFactor;
                offsetY = startOffsetY + (e.clientY - dragStartY) * scaleFactor;
                renderCropper();
            });

            function endDrag(e) {
                if (!dragging) return;
                dragging = false;
                cropCanvas.classList.remove('is-dragging');
                if (cropCanvas.releasePointerCapture && e && e.pointerId !== undefined) {
                    try { cropCanvas.releasePointerCapture(e.pointerId); } catch (err) {}
                }
            }

            cropCanvas.addEventListener('pointerup', endDrag);
            cropCanvas.addEventListener('pointercancel', endDrag);
        }

        if (zoomRange) {
            zoomRange.addEventListener('input', function () {
                zoom = parseFloat(zoomRange.value) || 1;
                renderCropper();
            });
        }

        if (zoomOutBtn && zoomRange) {
            zoomOutBtn.addEventListener('click', function () {
                zoom = Math.max(1, Math.round((zoom - 0.15) * 100) / 100);
                zoomRange.value = String(zoom);
                renderCropper();
            });
        }

        if (zoomInBtn && zoomRange) {
            zoomInBtn.addEventListener('click', function () {
                zoom = Math.min(3, Math.round((zoom + 0.15) * 100) / 100);
                zoomRange.value = String(zoom);
                renderCropper();
            });
        }

        if (resetBtn) {
            resetBtn.addEventListener('click', resetCropState);
        }

        if (fotoForm && fotoBtn) {
            fotoForm.addEventListener('submit', function (e) {
                if (submittingCropped) {
                    return;
                }

                var file = fotoInput && fotoInput.files && fotoInput.files[0];
                if (!file) {
                    e.preventDefault();
                    showFotoError('Pilih file foto profil terlebih dahulu.');
                    return;
                }

                // Jika foto sudah dimuat ke editor 1:1, ekspor hasil potongan 400x400 px sebelum dikirim
                if (loadedImg && typeof DataTransfer !== 'undefined') {
                    e.preventDefault();
                    fotoBtn.disabled = true;
                    fotoBtn.textContent = 'Memproses...';

                    var outCanvas = document.createElement('canvas');
                    outCanvas.width = OUTPUT_SIZE;
                    outCanvas.height = OUTPUT_SIZE;
                    var outCtx = outCanvas.getContext('2d');
                    drawCropToContext(outCtx, OUTPUT_SIZE);

                    var ext = sourceMime === 'image/png' ? 'png' : 'jpg';
                    outCanvas.toBlob(function (blob) {
                        if (blob) {
                            var croppedFile = new File([blob], 'foto-profil.' + ext, { type: sourceMime });
                            var dt = new DataTransfer();
                            dt.items.add(croppedFile);
                            fotoInput.files = dt.files;
                        }
                        submittingCropped = true;
                        fotoBtn.textContent = 'Mengunggah...';
                        fotoForm.submit();
                    }, sourceMime, 0.92);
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
