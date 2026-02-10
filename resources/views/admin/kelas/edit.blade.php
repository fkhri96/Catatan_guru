@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">

    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold text-dark d-flex align-items-center gap-2">
            <i class="fas fa-school text-warning"></i>
            {{ $title }}
        </h4>

        <a href="{{ route('kelas.index') }}" class="btn btn-secondary px-4">
            <i class="fas fa-arrow-left me-1"></i> Kembali
        </a>
    </div>

    <!-- Card Form -->
    <div class="card border-0 shadow-sm rounded-3">
        <div class="card-body p-4">

            <form action="{{ route('kelas.update', $kelas->id) }}" method="POST">
                @csrf
                @method('PUT')

                <!-- Nama Kelas -->
                <div class="mb-3">
                    <label class="form-label fw-semibold">Nama Kelas</label>
                    <input type="text"
                           name="nama_kelas"
                           class="form-control"
                           value="{{ $kelas->nama_kelas }}"
                           required>
                </div>

                <!-- Wali Kelas -->
                <div class="mb-3">
                    <label class="form-label fw-semibold">Wali Kelas</label>
                    <input type="text"
                           name="wali_kelas"
                           class="form-control"
                           value="{{ $kelas->wali_kelas }}"
                           required>
                </div>

                <!-- Tahun Ajaran -->
                <div class="mb-4">
                    <label class="form-label fw-semibold">Tahun Ajaran</label>
                    <input type="text"
                           name="tahun_ajaran"
                           class="form-control"
                           value="{{ $kelas->tahun_ajaran }}"
                           required>
                </div>

                <!-- Action -->
                <div class="d-flex gap-2">
                    <button class="btn btn-warning px-4 text-white">
                        <i class="fas fa-save me-1"></i> Update
                    </button>
                </div>

            </form>

        </div>
    </div>

</div>
@endsection
