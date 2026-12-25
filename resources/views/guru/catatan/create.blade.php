@extends('layouts.app')

@section('content')
<div>
    <div class="cg-page-header">
        <div>
            <h1 class="cg-page-title">Tambah Catatan Harian</h1>
            <p class="cg-page-subtitle">Catat materi, kehadiran siswa, dan tugas untuk sesi mengajar Anda.</p>
        </div>
        <a href="{{ route('guru.catatan.index') }}" class="cg-btn cg-btn-secondary">Kembali ke Riwayat Catatan</a>
    </div>

    <div class="cg-panel">
        <div class="cg-panel-body">
            @if ($jadwal->isEmpty())
                <div class="alert alert-warning mb-4" role="alert">
                    Anda belum memiliki jadwal mengajar yang terdaftar. Hubungi admin untuk menambahkan jadwal terlebih dahulu.
                </div>
            @endif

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

            <form action="{{ route('guru.catatan.store') }}" method="POST" id="catatanForm">
                @csrf

                <div class="row g-3 mb-3">
                    <div class="col-md-7">
                        <label for="jadwal_detail_id" class="form-label">Jadwal Mengajar *</label>
                        <select id="jadwal_detail_id" name="jadwal_detail_id"
                                class="form-select @error('jadwal_detail_id') is-invalid @enderror" required>
                            <option value="">Pilih jadwal mengajar</option>
                            @foreach ($jadwal as $j)
                                @php
                                    $namaMapel = $j->mataPelajaranKelas->mataPelajaran->nama_mapel ?? 'Mata Pelajaran';
                                    $namaKelas = $j->mataPelajaranKelas->kelas->nama_kelas ?? '-';
                                @endphp
                                <option value="{{ $j->id }}"
                                    {{ (string) old('jadwal_detail_id', $selectedJadwal->id ?? '') === (string) $j->id ? 'selected' : '' }}>
                                    {{ $j->hari }} | {{ \Carbon\Carbon::parse($j->waktu_mulai)->format('H:i') }}-{{ \Carbon\Carbon::parse($j->waktu_selesai)->format('H:i') }} | {{ $namaMapel }} ({{ $namaKelas }})
                                </option>
                            @endforeach
                        </select>
                        @error('jadwal_detail_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-5">
                        <label for="tanggal" class="form-label">Tanggal Mengajar *</label>
                        <input type="date" id="tanggal" name="tanggal"
                               class="form-control @error('tanggal') is-invalid @enderror"
                               value="{{ old('tanggal', $tanggal->toDateString()) }}"
                               max="{{ date('Y-m-d') }}" required>
                        @error('tanggal')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="mb-3">
                    <label for="materi" class="form-label">Materi Pokok *</label>
                    <input type="text" id="materi" name="materi"
                           class="form-control @error('materi') is-invalid @enderror"
                           value="{{ old('materi') }}"
                           placeholder="Contoh: Persamaan Linear Dua Variabel" required>
                    @error('materi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="keterangan" class="form-label">Keterangan / Pencapaian Pembelajaran</label>
                    <textarea id="keterangan" name="keterangan" rows="4"
                              class="form-control @error('keterangan') is-invalid @enderror"
                              placeholder="Catat jalannya pembelajaran, pencapaian siswa, atau kendala di kelas (opsional)">{{ old('keterangan') }}</textarea>
                    @error('keterangan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-md-4">
                        <label for="kehadiran_siswa" class="form-label">Jumlah Siswa Hadir</label>
                        <input type="number" id="kehadiran_siswa" name="kehadiran_siswa"
                               class="form-control @error('kehadiran_siswa') is-invalid @enderror"
                               value="{{ old('kehadiran_siswa', $absensiKelas?->hadir) }}" min="0" max="200" placeholder="Opsional"
                               @if ($absensiKelas) aria-describedby="asal-kehadiran" @endif>
                        @if ($absensiKelas)
                            <small id="asal-kehadiran" class="d-block mt-1" style="font-size: 13px; color: var(--cg-body);">
                                Terisi dari absensi {{ $tanggal->format('d/m/Y') }}: {{ $absensiKelas->hadir }} dari {{ $absensiKelas->tercatat }} hadir.
                            </small>
                        @endif
                        @error('kehadiran_siswa')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-8">
                        <label for="tugas" class="form-label">Tugas yang Diberikan</label>
                        <textarea id="tugas" name="tugas" rows="2"
                                  class="form-control @error('tugas') is-invalid @enderror"
                                  placeholder="Tugas kelas atau pekerjaan rumah (opsional)">{{ old('tugas') }}</textarea>
                        @error('tugas')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="d-flex flex-wrap justify-content-end gap-2">
                    <a href="{{ route('guru.catatan.index') }}" class="cg-btn cg-btn-secondary">Batal</a>
                    <button type="submit" class="cg-btn cg-btn-primary" id="btn-simpan-catatan" @if($jadwal->isEmpty()) disabled @endif>
                        Simpan Catatan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    (function () {
        var form = document.getElementById('catatanForm');
        var btn = document.getElementById('btn-simpan-catatan');
        if (!form || !btn) return;
        form.addEventListener('submit', function () {
            btn.disabled = true;
            btn.textContent = 'Menyimpan...';
        });

        // Angka dari absensi hanya berlaku untuk jadwal dan tanggal semula
        var source = document.getElementById('asal-kehadiran');
        var present = document.getElementById('kehadiran_siswa');
        if (!source) return;
        var filled = present.value;
        ['jadwal_detail_id', 'tanggal'].forEach(function (id) {
            document.getElementById(id).addEventListener('change', function () {
                if (source.hidden) return;
                if (present.value === filled) present.value = '';
                source.classList.replace('d-block', 'd-none');
                source.hidden = true;
            });
        });
    })();
</script>
@endpush
