@extends('layouts.app')

@section('content')
<div>
    <div class="cg-page-header">
        <div>
            <h1 class="cg-page-title">{{ $title }}</h1>
            <p class="cg-page-subtitle">Perbarui informasi kelas {{ $kelas->nama_kelas }}.</p>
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

            <form action="{{ route('kelas.update', $kelas->id) }}" method="POST" id="kelasEditForm">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="nama_kelas" class="form-label">Nama Kelas *</label>
                    <input type="text" id="nama_kelas" name="nama_kelas"
                           class="form-control @error('nama_kelas') is-invalid @enderror"
                           value="{{ old('nama_kelas', $kelas->nama_kelas) }}" required>
                    @error('nama_kelas')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="wali_kelas" class="form-label">Wali Kelas *</label>
                    <input type="text" id="wali_kelas" name="wali_kelas"
                           class="form-control @error('wali_kelas') is-invalid @enderror"
                           value="{{ old('wali_kelas', $kelas->wali_kelas) }}" required>
                    @error('wali_kelas')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="tahun_ajaran" class="form-label">Tahun Ajaran *</label>
                    <input type="text" id="tahun_ajaran" name="tahun_ajaran"
                           class="form-control @error('tahun_ajaran') is-invalid @enderror"
                           value="{{ old('tahun_ajaran', $kelas->tahun_ajaran) }}" required>
                    @error('tahun_ajaran')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex flex-wrap justify-content-end gap-2">
                    <a href="{{ route('kelas.index') }}" class="cg-btn cg-btn-secondary">Batal</a>
                    <button type="submit" class="cg-btn cg-btn-primary" id="btn-update-kelas">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    (function () {
        var form = document.getElementById('kelasEditForm');
        var btn = document.getElementById('btn-update-kelas');
        if (!form || !btn) return;
        form.addEventListener('submit', function () {
            btn.disabled = true;
            btn.textContent = 'Menyimpan...';
        });
    })();
</script>
@endpush
