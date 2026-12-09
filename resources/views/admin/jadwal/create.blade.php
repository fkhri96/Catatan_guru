@extends('layouts.app')

@section('content')
<div>
    <div class="cg-page-header">
        <div>
            <h1 class="cg-page-title">Tambah Jadwal Mengajar</h1>
            <p class="cg-page-subtitle">Tentukan guru, mata pelajaran, kelas, hari, dan jam pelajaran.</p>
        </div>
        <a href="{{ route('admin.jadwal.index') }}" class="cg-btn cg-btn-secondary">Kembali ke Daftar Jadwal</a>
    </div>

    <div class="cg-panel">
        <div class="cg-panel-body">
            @if ($mataPelajaranKelasList->isEmpty())
                <div class="alert alert-warning mb-4" role="alert">
                    Belum ada penugasan mata pelajaran ke kelas. Tambahkan mata pelajaran dan hubungkan ke kelas terlebih dahulu agar bisa dijadwalkan.
                    <div class="mt-2">
                        <a href="{{ route('admin.mapel.create') }}" class="cg-btn cg-btn-primary cg-btn-sm">Tambah Mata Pelajaran</a>
                    </div>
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

            <div id="jadwal-client-error" class="alert alert-danger d-none mb-4" role="alert"></div>

            <form action="{{ route('admin.jadwal.store') }}" method="POST" id="jadwalForm">
                @csrf

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label for="guru_id" class="form-label">Guru Pengajar *</label>
                        <select id="guru_id" name="guru_id" class="form-select @error('guru_id') is-invalid @enderror" required>
                            <option value="">Pilih guru</option>
                            @foreach ($guruList as $guru)
                                <option value="{{ $guru->id }}" {{ old('guru_id') == $guru->id ? 'selected' : '' }}>
                                    {{ $guru->nama }} ({{ $guru->email }})
                                </option>
                            @endforeach
                        </select>
                        @error('guru_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="mata_pelajaran_kelas_id" class="form-label">Mata Pelajaran & Kelas *</label>
                        <select id="mata_pelajaran_kelas_id" name="mata_pelajaran_kelas_id" class="form-select @error('mata_pelajaran_kelas_id') is-invalid @enderror" required>
                            <option value="">Pilih mata pelajaran dan kelas</option>
                            @foreach ($mataPelajaranKelasList as $mpk)
                                <option value="{{ $mpk->id }}" {{ old('mata_pelajaran_kelas_id') == $mpk->id ? 'selected' : '' }}>
                                    {{ $mpk->mataPelajaran->nama_mapel ?? 'Mapel' }} - {{ $mpk->kelas->nama_kelas ?? 'Kelas' }} ({{ $mpk->guru->nama ?? '-' }})
                                </option>
                            @endforeach
                        </select>
                        @error('mata_pelajaran_kelas_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-4">
                        <label for="hari" class="form-label">Hari *</label>
                        <select id="hari" name="hari" class="form-select @error('hari') is-invalid @enderror" required>
                            <option value="">Pilih hari</option>
                            @foreach (['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'] as $h)
                                <option value="{{ $h }}" {{ old('hari') === $h ? 'selected' : '' }}>{{ $h }}</option>
                            @endforeach
                        </select>
                        @error('hari')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4">
                        <label for="waktu_mulai" class="form-label">Waktu Mulai *</label>
                        <input type="time" id="waktu_mulai" name="waktu_mulai"
                               class="form-control @error('waktu_mulai') is-invalid @enderror"
                               value="{{ old('waktu_mulai') }}" required>
                        @error('waktu_mulai')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4">
                        <label for="waktu_selesai" class="form-label">Waktu Selesai *</label>
                        <input type="time" id="waktu_selesai" name="waktu_selesai"
                               class="form-control @error('waktu_selesai') is-invalid @enderror"
                               value="{{ old('waktu_selesai') }}" required>
                        @error('waktu_selesai')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-sm-6 col-md-3">
                        <label for="jam_ke_mulai" class="form-label">Jam Ke Mulai</label>
                        <input type="number" id="jam_ke_mulai" name="jam_ke_mulai"
                               class="form-control @error('jam_ke_mulai') is-invalid @enderror"
                               value="{{ old('jam_ke_mulai') }}" min="1" max="12">
                        @error('jam_ke_mulai')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-sm-6 col-md-3">
                        <label for="jam_ke_selesai" class="form-label">Jam Ke Selesai</label>
                        <input type="number" id="jam_ke_selesai" name="jam_ke_selesai"
                               class="form-control @error('jam_ke_selesai') is-invalid @enderror"
                               value="{{ old('jam_ke_selesai') }}" min="1" max="12">
                        @error('jam_ke_selesai')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-sm-6 col-md-3">
                        <label for="is_aktif" class="form-label">Status</label>
                        <select id="is_aktif" name="is_aktif" class="form-select">
                            <option value="1" {{ old('is_aktif', '1') == '1' ? 'selected' : '' }}>Aktif</option>
                            <option value="0" {{ old('is_aktif') === '0' ? 'selected' : '' }}>Nonaktif</option>
                        </select>
                    </div>

                    <div class="col-sm-6 col-md-3">
                        <label for="keterangan" class="form-label">Keterangan</label>
                        <input type="text" id="keterangan" name="keterangan"
                               class="form-control @error('keterangan') is-invalid @enderror"
                               value="{{ old('keterangan') }}" placeholder="Opsional">
                        @error('keterangan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="d-flex flex-wrap justify-content-end gap-2">
                    <a href="{{ route('admin.jadwal.index') }}" class="cg-btn cg-btn-secondary">Batal</a>
                    <button type="submit" class="cg-btn cg-btn-primary" id="btn-submit-jadwal" @if($mataPelajaranKelasList->isEmpty()) disabled @endif>
                        Simpan Jadwal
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
        var form = document.getElementById('jadwalForm');
        var errBox = document.getElementById('jadwal-client-error');
        var submitBtn = document.getElementById('btn-submit-jadwal');
        if (!form) return;

        form.addEventListener('submit', function (e) {
            var mulai = document.getElementById('waktu_mulai').value;
            var selesai = document.getElementById('waktu_selesai').value;
            var jMulai = document.getElementById('jam_ke_mulai').value;
            var jSelesai = document.getElementById('jam_ke_selesai').value;
            var msg = '';

            if (mulai && selesai && mulai >= selesai) {
                msg = 'Waktu selesai harus lebih lambat dari waktu mulai.';
            } else if (jMulai && jSelesai && parseInt(jMulai, 10) > parseInt(jSelesai, 10)) {
                msg = 'Jam ke selesai tidak boleh lebih kecil dari jam ke mulai.';
            }

            if (msg) {
                e.preventDefault();
                errBox.textContent = msg;
                errBox.classList.remove('d-none');
                errBox.scrollIntoView({ behavior: 'smooth', block: 'center' });
                return;
            }

            errBox.classList.add('d-none');
            submitBtn.disabled = true;
            submitBtn.textContent = 'Menyimpan...';
        });
    })();
</script>
@endpush
