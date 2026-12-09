@extends('layouts.app')

@section('content')
<div>
    <div class="cg-page-header">
        <div>
            <h1 class="cg-page-title">Tambah Murid</h1>
            <p class="cg-page-subtitle">Kelas {{ $kelas->nama_kelas }} ({{ $kelas->tahun_ajaran }}).</p>
        </div>
        <a href="{{ route('kelas.show', $kelas->id) }}" class="cg-btn cg-btn-secondary">Kembali ke Kelas</a>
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

            <form action="{{ route('murid.store') }}" method="POST" id="muridCreateForm">
                @csrf
                <input type="hidden" name="kelas_id" value="{{ $kelas->id }}">

                <div class="mb-3">
                    <label for="nama" class="form-label">Nama Murid *</label>
                    <input type="text" id="nama" name="nama"
                           class="form-control @error('nama') is-invalid @enderror"
                           value="{{ old('nama') }}" placeholder="Nama lengkap murid" required>
                    @error('nama')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="nis" class="form-label">NIS *</label>
                    <input type="text" id="nis" name="nis"
                           class="form-control @error('nis') is-invalid @enderror"
                           value="{{ old('nis') }}" placeholder="Nomor Induk Siswa" required>
                    @error('nis')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="jenis_kelamin" class="form-label">Jenis Kelamin *</label>
                    <select id="jenis_kelamin" name="jenis_kelamin"
                            class="form-select @error('jenis_kelamin') is-invalid @enderror" required>
                        <option value="">Pilih jenis kelamin</option>
                        <option value="L" {{ old('jenis_kelamin') === 'L' ? 'selected' : '' }}>Laki-laki</option>
                        <option value="P" {{ old('jenis_kelamin') === 'P' ? 'selected' : '' }}>Perempuan</option>
                    </select>
                    @error('jenis_kelamin')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex flex-wrap justify-content-end gap-2">
                    <a href="{{ route('kelas.show', $kelas->id) }}" class="cg-btn cg-btn-secondary">Batal</a>
                    <button type="submit" class="cg-btn cg-btn-primary" id="btn-simpan-murid">Simpan Murid</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    (function () {
        var form = document.getElementById('muridCreateForm');
        var btn = document.getElementById('btn-simpan-murid');
        if (!form || !btn) return;
        form.addEventListener('submit', function () {
            btn.disabled = true;
            btn.textContent = 'Menyimpan...';
        });
    })();
</script>
@endpush
