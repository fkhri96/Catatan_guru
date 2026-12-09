@extends('layouts.app')

@section('content')
@php
    $namaMapel = $catatan->jadwalDetail->mataPelajaranKelas->mataPelajaran->nama_mapel ?? 'Mata Pelajaran';
    $namaKelas = $catatan->jadwalDetail->mataPelajaranKelas->kelas->nama_kelas ?? '-';
    $waktuMulai = !empty($catatan->jadwalDetail->waktu_mulai) ? \Carbon\Carbon::parse($catatan->jadwalDetail->waktu_mulai)->format('H:i') : '-';
    $waktuSelesai = !empty($catatan->jadwalDetail->waktu_selesai) ? \Carbon\Carbon::parse($catatan->jadwalDetail->waktu_selesai)->format('H:i') : '-';
@endphp
<div>
    <div class="cg-page-header">
        <div>
            <h1 class="cg-page-title">Edit Catatan Harian</h1>
            <p class="cg-page-subtitle">{{ $namaMapel }} ({{ $namaKelas }}) &middot; {{ date('d/m/Y', strtotime($catatan->tanggal)) }}</p>
        </div>
        <a href="{{ route('guru.catatan.index') }}" class="cg-btn cg-btn-secondary">Kembali ke Riwayat Catatan</a>
    </div>

    <div class="cg-panel mb-4">
        <div class="cg-panel-header">
            <h2 class="cg-panel-title">Informasi Jadwal</h2>
        </div>
        <div class="cg-panel-body">
            <div class="row g-3" style="font-size: 14px;">
                <div class="col-sm-6 col-md-3">
                    <div style="font-size: 12px; color: var(--cg-body);">Tanggal</div>
                    <div class="cg-mono" style="font-weight: 600;">{{ date('d/m/Y', strtotime($catatan->tanggal)) }}</div>
                </div>
                <div class="col-sm-6 col-md-3">
                    <div style="font-size: 12px; color: var(--cg-body);">Mata Pelajaran</div>
                    <div style="font-weight: 600;">{{ $namaMapel }}</div>
                </div>
                <div class="col-sm-6 col-md-3">
                    <div style="font-size: 12px; color: var(--cg-body);">Kelas</div>
                    <div style="font-weight: 600;">{{ $namaKelas }}</div>
                </div>
                <div class="col-sm-6 col-md-3">
                    <div style="font-size: 12px; color: var(--cg-body);">Hari & Jam</div>
                    <div>{{ $catatan->jadwalDetail->hari ?? '-' }}, <span class="cg-mono">{{ $waktuMulai }} - {{ $waktuSelesai }}</span></div>
                </div>
            </div>
        </div>
    </div>

    <div class="cg-panel">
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

            <form action="{{ route('guru.catatan.update', $catatan->id) }}" method="POST" id="editCatatanForm">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="materi" class="form-label">Materi Pokok *</label>
                    <input type="text" id="materi" name="materi"
                           class="form-control @error('materi') is-invalid @enderror"
                           value="{{ old('materi', $catatan->materi) }}" required>
                    @error('materi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="keterangan" class="form-label">Keterangan / Pencapaian Pembelajaran</label>
                    <textarea id="keterangan" name="keterangan" rows="4"
                              class="form-control @error('keterangan') is-invalid @enderror">{{ old('keterangan', $catatan->keterangan) }}</textarea>
                    @error('keterangan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-md-4">
                        <label for="kehadiran_siswa" class="form-label">Jumlah Siswa Hadir</label>
                        <input type="number" id="kehadiran_siswa" name="kehadiran_siswa"
                               class="form-control @error('kehadiran_siswa') is-invalid @enderror"
                               value="{{ old('kehadiran_siswa', $catatan->kehadiran_siswa) }}" min="0" max="200">
                        @error('kehadiran_siswa')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-8">
                        <label for="tugas" class="form-label">Tugas yang Diberikan</label>
                        <textarea id="tugas" name="tugas" rows="2"
                                  class="form-control @error('tugas') is-invalid @enderror">{{ old('tugas', $catatan->tugas) }}</textarea>
                        @error('tugas')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <span style="font-size: 12px; color: var(--cg-body);">
                        Dibuat: {{ $catatan->created_at->format('d/m/Y H:i') }}
                    </span>
                    <div class="d-flex gap-2">
                        <a href="{{ route('guru.catatan.index') }}" class="cg-btn cg-btn-secondary">Batal</a>
                        <button type="submit" class="cg-btn cg-btn-primary" id="btn-update-catatan">Simpan Perubahan</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    (function () {
        var form = document.getElementById('editCatatanForm');
        var btn = document.getElementById('btn-update-catatan');
        if (!form || !btn) return;
        form.addEventListener('submit', function () {
            btn.disabled = true;
            btn.textContent = 'Menyimpan...';
        });
    })();
</script>
@endpush
