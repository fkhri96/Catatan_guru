@extends('layouts.app')

@section('content')
<div class="container-fluid py-4" style="min-height: 70vh;">
    <!-- Header Dashboard -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="text-dark fw-bold"><i class="fas fa-chart-line me-2"></i> Dashboard Admin</h2>
        <div class="d-flex align-items-center">
            <span class="me-2 text-muted d-none d-md-block">{{ Auth::user()->name }}</span>
            <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}" class="rounded-circle shadow-sm" width="40" height="40" alt="Avatar">
        </div>
    </div>

    <!-- Statistik Dashboard -->
    <div class="row g-4 mb-4">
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
                            <h5 class="card-title text-uppercase mb-0">Total Guru</h5>
                            <h1 class="display-4 fw-bold mt-2">{{ $jumlahGuru }}</h1>
                        </div>
                        <i class="fas fa-user-graduate fa-3x opacity-25"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- DATA KELAS -->
    <div class="row g-4">
        @foreach ($kelas as $k)
        <div class="col-lg-4 col-md-6 col-sm-12 mb-3">
            <div class="card border-0 shadow-sm p-3 h-100">
                <div class="card-body">
                    <h5 class="fw-bold mb-1">{{ $k->nama_kelas }}</h5>
                    <p class="text-muted mb-0">
                        Jumlah Murid: {{ $k->murid_count }}
                    </p>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div> <!-- Hanya satu closing div untuk container utama -->

@endsection