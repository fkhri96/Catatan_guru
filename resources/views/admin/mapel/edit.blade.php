@extends('layouts.app')

@section('content')
<div>
    <div class="cg-page-header">
        <div>
            <h1 class="cg-page-title">Edit Mata Pelajaran</h1>
            <p class="cg-page-subtitle">Perbarui informasi mata pelajaran dan tambah penugasan kelas bila diperlukan.</p>
        </div>
        <a href="{{ route('admin.mapel.index') }}" class="cg-btn cg-btn-secondary">Kembali ke Daftar Mapel</a>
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

            <form action="{{ route('admin.mapel.update', $mapel->id) }}" method="POST" id="mapelEditForm">
                @csrf
                @method('PUT')

                <div class="row g-3 mb-3">
                    <div class="col-md-8">
                        <label for="nama_mapel" class="form-label">Nama Mata Pelajaran *</label>
                        <input type="text" id="nama_mapel" name="nama_mapel"
                               class="form-control @error('nama_mapel') is-invalid @enderror"
                               value="{{ old('nama_mapel', $mapel->nama_mapel) }}" required>
                        @error('nama_mapel')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4">
                        <label for="kode_mapel" class="form-label">Kode Mata Pelajaran</label>
                        <input type="text" id="kode_mapel" name="kode_mapel"
                               class="form-control @error('kode_mapel') is-invalid @enderror"
                               value="{{ old('kode_mapel', $mapel->kode_mapel) }}">
                        @error('kode_mapel')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="mb-4">
                    <label for="deskripsi" class="form-label">Deskripsi</label>
                    <textarea id="deskripsi" name="deskripsi" rows="3"
                              class="form-control @error('deskripsi') is-invalid @enderror">{{ old('deskripsi', $mapel->deskripsi) }}</textarea>
                    @error('deskripsi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="cg-panel mb-4">
                    <div class="cg-panel-header">
                        <h2 class="cg-panel-title">Penugasan Kelas Saat Ini ({{ $mapel->mataPelajaranKelas->count() }})</h2>
                        <span style="font-size: 12px; color: var(--cg-body);">Total jadwal: {{ $mapel->jadwal_details_count }}</span>
                    </div>
                    <div class="cg-panel-body">
                        @if ($mapel->mataPelajaranKelas->count() > 0)
                            <div class="d-flex flex-wrap gap-2 mb-3">
                                @foreach ($mapel->mataPelajaranKelas as $mpk)
                                    <span class="cg-status-badge cg-status-neutral">
                                        {{ $mpk->kelas->nama_kelas ?? '-' }} ({{ $mpk->guru->nama ?? '-' }}, {{ $mpk->semester ?? '-' }} {{ $mpk->tahun_ajaran ?? '' }})
                                    </span>
                                @endforeach
                            </div>
                        @else
                            <p style="font-size: 13px; color: var(--cg-body);" class="mb-3">Belum ada kelas yang ditugaskan untuk mata pelajaran ini.</p>
                        @endif

                        <p style="font-size: 12px; color: var(--cg-body);" class="mb-2">Tambah atau perbarui penugasan kelas (opsional):</p>
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label for="kelas_id" class="form-label">Kelas</label>
                                <select id="kelas_id" name="kelas_id" class="form-select @error('kelas_id') is-invalid @enderror">
                                    <option value="">Tidak menambah penugasan</option>
                                    @foreach ($kelasList as $kelas)
                                        <option value="{{ $kelas->id }}" {{ old('kelas_id') == $kelas->id ? 'selected' : '' }}>
                                            {{ $kelas->nama_kelas }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('kelas_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-4">
                                <label for="guru_id" class="form-label">Guru Pengampu</label>
                                <select id="guru_id" name="guru_id" class="form-select @error('guru_id') is-invalid @enderror">
                                    <option value="">Pilih guru</option>
                                    @foreach ($guruList as $guru)
                                        <option value="{{ $guru->id }}" {{ old('guru_id') == $guru->id ? 'selected' : '' }}>
                                            {{ $guru->nama }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('guru_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-sm-6 col-md-2">
                                <label for="semester" class="form-label">Semester</label>
                                <select id="semester" name="semester" class="form-select">
                                    <option value="Ganjil" {{ old('semester', 'Ganjil') === 'Ganjil' ? 'selected' : '' }}>Ganjil</option>
                                    <option value="Genap" {{ old('semester') === 'Genap' ? 'selected' : '' }}>Genap</option>
                                </select>
                            </div>

                            <div class="col-sm-6 col-md-2">
                                <label for="tahun_ajaran" class="form-label">Tahun Ajaran</label>
                                <input type="text" id="tahun_ajaran" name="tahun_ajaran"
                                       class="form-control"
                                       value="{{ old('tahun_ajaran', date('Y') . '/' . (date('Y') + 1)) }}">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="d-flex flex-wrap justify-content-end gap-2">
                    <a href="{{ route('admin.mapel.index') }}" class="cg-btn cg-btn-secondary">Batal</a>
                    <button type="submit" class="cg-btn cg-btn-primary" id="btn-update-mapel">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    (function () {
        var form = document.getElementById('mapelEditForm');
        var btn = document.getElementById('btn-update-mapel');
        if (!form || !btn) return;
        form.addEventListener('submit', function () {
            btn.disabled = true;
            btn.textContent = 'Menyimpan...';
        });
    })();
</script>
@endpush
