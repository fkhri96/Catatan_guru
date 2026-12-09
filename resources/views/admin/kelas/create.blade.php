@extends('layouts.app')

@section('content')
<div>
    <div class="cg-page-header">
        <div>
            <h1 class="cg-page-title">Tambah Kelas</h1>
            <p class="cg-page-subtitle">Tambahkan rombongan belajar baru beserta wali kelas dan tahun ajaran.</p>
        </div>
        <a href="{{ route('kelas.index') }}" class="cg-btn cg-btn-secondary">Kembali ke Data Kelas</a>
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

            <form action="{{ route('kelas.store') }}" method="POST" id="kelasCreateForm">
                @csrf

                <div class="mb-3">
                    <label for="nama_kelas" class="form-label">Nama Kelas *</label>
                    <input type="text" id="nama_kelas" name="nama_kelas"
                           class="form-control @error('nama_kelas') is-invalid @enderror"
                           value="{{ old('nama_kelas') }}"
                           placeholder="Contoh: X RPL 1" required>
                    @error('nama_kelas')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="wali_kelas" class="form-label">Wali Kelas *</label>
                    <input type="text" id="wali_kelas" name="wali_kelas"
                           class="form-control @error('wali_kelas') is-invalid @enderror"
                           value="{{ old('wali_kelas') }}"
                           placeholder="Nama lengkap wali kelas" required>
                    @error('wali_kelas')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="tahun_ajaran" class="form-label">Tahun Ajaran *</label>
                    <select id="tahun_ajaran" name="tahun_ajaran"
                            class="form-select @error('tahun_ajaran') is-invalid @enderror" required>
                        <option value="">Pilih tahun ajaran</option>
                        @for ($tahun = date('Y') - 1; $tahun <= date('Y') + 3; $tahun++)
                            @php $ta = $tahun . '/' . ($tahun + 1); @endphp
                            <option value="{{ $ta }}" {{ old('tahun_ajaran') === $ta ? 'selected' : '' }}>{{ $ta }}</option>
                        @endfor
                    </select>
                    @error('tahun_ajaran')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex flex-wrap justify-content-end gap-2">
                    <a href="{{ route('kelas.index') }}" class="cg-btn cg-btn-secondary">Batal</a>
                    <button type="submit" class="cg-btn cg-btn-primary" id="btn-simpan-kelas">Simpan Kelas</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    (function () {
        var form = document.getElementById('kelasCreateForm');
        var btn = document.getElementById('btn-simpan-kelas');
        if (!form || !btn) return;
        form.addEventListener('submit', function () {
            btn.disabled = true;
            btn.textContent = 'Menyimpan...';
        });
    })();
</script>
@endpush
