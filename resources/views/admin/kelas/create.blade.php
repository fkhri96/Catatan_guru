@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">

    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold text-dark d-flex align-items-center gap-2">
            <i class="fas fa-school text-primary"></i>
            Tambah Kelas
        </h4>

        <a href="{{ route('kelas.index') }}" class="btn btn-secondary px-4">
            <i class="fas fa-arrow-left me-1"></i> Kembali
        </a>
    </div>

    <!-- Card Form -->
    <div class="card border-0 shadow-sm rounded-3">
        <div class="card-body p-4">

            <form action="{{ route('kelas.store') }}" method="POST">
                @csrf

                <!-- Nama Kelas -->
                <div class="mb-3">
                    <label class="form-label fw-semibold">Nama Kelas</label>
                    <input type="text"
                           name="nama_kelas"
                           class="form-control"
                           placeholder="Contoh: X RPL 1"
                           required>
                </div>

                <!-- Wali Kelas -->
                <div class="mb-3">
                    <label class="form-label fw-semibold">Wali Kelas</label>
                    <input type="text"
                           name="wali_kelas"
                           class="form-control"
                           placeholder="Nama wali kelas"
                           required>
                </div>

                <!-- Tahun Ajaran -->
                <div class="mb-4">
                    <label class="form-label fw-semibold">Tahun Ajaran</label>
                    <select name="tahun_ajaran" class="form-control" required>
                        <option value="">-- Pilih Tahun Ajaran --</option>
                        @for ($tahun = date('Y') - 1; $tahun <= date('Y') + 3; $tahun++)
                            <option value="{{ $tahun }}/{{ $tahun + 1 }}">
                                {{ $tahun }}/{{ $tahun + 1 }}
                            </option>
                        @endfor
                    </select>
                </div>

                <!-- Action -->
                <div class="d-flex gap-2">
                    <button class="btn btn-primary px-4">
                        <i class="fas fa-save me-1"></i> Simpan
                    </button>
                </div>

            </form>

        </div>
    </div>

</div>
@endsection
