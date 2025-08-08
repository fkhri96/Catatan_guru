@extends('layoauts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="text-dark fw-bold"><i class="fas fa-user-graduate me-2"></i> Dashboard Murid</h2>
        <div class="d-flex align-items-center">
            <span class="me-2 text-muted d-none d-md-block">{{ Auth::user()->name }}</span>
            <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}" class="rounded-circle shadow-sm" width="40" height="40" alt="Avatar">
        </div>
    </div>
    <div class="row g-4">
        <div class="col-lg-6 col-md-6 col-sm-12 mb-3">
            <div class="card card-hover-animation card-task-completed h-100 border-0 shadow p-3 bg-success text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h5 class="card-title text-uppercase mb-0">Tugas Selesai</h5>
                            <h1 class="display-4 fw-bold mt-2">{{ count($tugasSudahDikerjakan) }}</h1>
                        </div>
                        <i class="fas fa-check-circle fa-3x opacity-25"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-6 col-md-6 col-sm-12 mb-3">
            <div class="card card-hover-animation card-task-incomplete h-100 border-0 shadow p-3 bg-danger text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h5 class="card-title text-uppercase mb-0">Tugas Belum Selesai</h5>
                            <h1 class="display-4 fw-bold mt-2">{{ count($tugasBelumDikerjakan) }}</h1>
                        </div>
                        <i class="fas fa-times-circle fa-3x opacity-25"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="row mt-5 g-4">
        <div class="col-md-6">
            <div class="card h-100 border-0 shadow">
                <div class="card-header bg-success text-white fw-bold d-flex align-items-center">
                    <i class="fas fa-check-double me-2"></i> Daftar Tugas yang Sudah Dikerjakan
                </div>
                <div class="card-body p-0">
                    <ul class="list-group list-group-flush">
                        @forelse ($tugasSudahDikerjakan as $tugasSiswa)
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                {{ $tugasSiswa->tugas->judul }} <span class="text-success"><i class="fas fa-check"></i> Selesai</span>
                            </li>
                        @empty
                            <li class="list-group-item text-muted">
                                Tidak ada tugas yang sudah dikerjakan.
                            </li>
                        @endforelse
                    </ul>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card h-100 border-0 shadow">
                <div class="card-header bg-danger text-white fw-bold d-flex align-items-center">
                    <i class="fas fa-exclamation-triangle me-2"></i> Daftar Tugas yang Belum Dikerjakan
                </div>
                <div class="card-body p-0">
                    <ul class="list-group list-group-flush">
                        @forelse ($tugasBelumDikerjakan as $tugasSiswa)
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                {{ $tugasSiswa->tugas->judul }} <span class="text-danger"><i class="fas fa-times"></i> Belum Dikerjakan</span>
                            </li>
                        @empty
                            <li class="list-group-item text-muted">
                                Semua tugas sudah dikerjakan.
                            </li>
                        @endforelse
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
