@extends('layoauts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="text-dark fw-bold"><i class="fas fa-chart-line me-2"></i> Dashboard Admin</h2>
        <div class="d-flex align-items-center">
            <span class="me-2 text-muted d-none d-md-block">{{ Auth::user()->name }}</span>
            <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}" class="rounded-circle shadow-sm" width="40" height="40" alt="Avatar">
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-4 col-md-6 col-sm-12 mb-3">
            <div class="card card-hover-animation card-info-on-hover h-100 border-0 shadow-sm p-3 bg-white text-dark">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h5 class="card-title text-uppercase mb-0">Total User</h5>
                            <h1 class="display-4 fw-bold mt-2">{{ $jumlahUser }}</h1>
                        </div>
                        <i class="fas fa-users fa-3x opacity-25"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4 col-md-6 col-sm-12 mb-3">
            <div class="card card-hover-animation card-dark-on-hover h-100 border-0 shadow-sm p-3 bg-white text-dark">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h5 class="card-title text-uppercase mb-0">Total Admin</h5>
                            <h1 class="display-4 fw-bold mt-2">{{ $jumlahAdmin }}</h1>
                        </div>
                        <i class="fas fa-user-shield fa-3x opacity-25"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4 col-md-12 col-sm-12 mb-3">
            <div class="card card-hover-animation card-warning-on-hover h-100 border-0 shadow-sm p-3 bg-white text-dark">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h5 class="card-title text-uppercase mb-0">Total Murid</h5>
                            <h1 class="display-4 fw-bold mt-2">{{ $jumlahMurid }}</h1>
                        </div>
                        <i class="fas fa-user-graduate fa-3x opacity-25"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-5 g-4">
        <div class="col-md-6">
            <div class="card h-100 border-0 shadow">
                <div class="card-header bg-success text-white fw-bold d-flex align-items-center">
                    <i class="fas fa-check-circle me-2"></i> Murid yang Sudah Ditugaskan
                </div>
                <div class="card-body p-0">
                    <ul class="list-group list-group-flush">
                        @forelse ($muridSudahDitugaskan as $item)
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                {{ $item->nama }}
                                <span class="text-success"><i class="fas fa-check-circle"></i> Sudah Ditugaskan</span>
                            </li>
                        @empty
                            <li class="list-group-item text-muted">
                                Tidak ada murid yang sudah ditugaskan.
                            </li>
                        @endforelse
                    </ul>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card h-100 border-0 shadow">
                <div class="card-header bg-danger text-white fw-bold d-flex align-items-center">
                    <i class="fas fa-times-circle me-2"></i> Murid yang Belum Ditugaskan
                </div>
                <div class="card-body p-0">
                    <ul class="list-group list-group-flush">
                        @forelse ($muridBelumDitugaskan as $item)
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                {{ $item->nama }}
                                <span class="text-danger"><i class="fas fa-times-circle"></i> Belum Ditugaskan</span>
                            </li>
                        @empty
                            <li class="list-group-item text-muted">
                                Semua murid sudah ditugaskan.
                            </li>
                        @endforelse
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
