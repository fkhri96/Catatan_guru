@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">

    {{-- Header Welcome --}}
    <div class="row mb-4">
        <div class="col-12">
            <div class="card bg-gradient-primary shadow">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h2 class="text-white mb-1">Selamat Datang, {{ Auth::user()->nama }}!</h2>
                            <p class="text-white opacity-8 mb-0">
                                <i class="fas fa-user-graduate me-1"></i>
                                Guru {{ Auth::user()->role }} - {{ Auth::user()->email }}
                            </p>
                        </div>
                        <div class="text-end">
                            <p class="text-white mb-0">
                                <i class="fas fa-calendar-day me-1"></i>
                                {{ \Carbon\Carbon::now()->translatedFormat('l, d F Y') }}
                            </p>
                            <p class="text-white opacity-8 mb-0">
                                <i class="fas fa-clock me-1"></i>
                                {{ \Carbon\Carbon::now()->format('H:i') }} WIB
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Statistik Cards --}}
    <div class="row mb-4">
        {{-- Total Kelas --}}
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-8">
                            <h6 class="text-muted mb-1">Total Kelas</h6>
                            <h3 class="fw-bold mb-0">{{ $totalKelas }}</h3>
                            <p class="text-sm text-muted mb-0">Kelas tersedia</p>
                        </div>
                        <div class="col-4 text-end">
                            <div class="icon icon-shape bg-gradient-primary text-white rounded-circle">
                                <i class="fas fa-school text-lg"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Total Jadwal --}}
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-8">
                            <h6 class="text-muted mb-1">Total Jadwal</h6>
                            <h3 class="fw-bold mb-0">{{ $totalJadwal }}</h3>
                            <p class="text-sm text-muted mb-0">Jam/minggu</p>
                        </div>
                        <div class="col-4 text-end">
                            <div class="icon icon-shape bg-gradient-success text-white rounded-circle">
                                <i class="fas fa-calendar-alt text-lg"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Absensi Hari Ini --}}
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-8">
                            <h6 class="text-muted mb-1">Absensi Hari Ini</h6>
                            <h3 class="fw-bold mb-0">{{ $absenHariIni }}</h3>
                            <p class="text-sm text-muted mb-0">Kelas diabsen</p>
                        </div>
                        <div class="col-4 text-end">
                            <div class="icon icon-shape bg-gradient-warning text-white rounded-circle">
                                <i class="fas fa-clipboard-list text-lg"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Catatan Hari Ini --}}
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-8">
                            <h6 class="text-muted mb-1">Catatan Hari Ini</h6>
                            <h3 class="fw-bold mb-0">{{ $catatanHariIni }}</h3>
                            <p class="text-sm text-muted mb-0">Catatan dibuat</p>
                        </div>
                        <div class="col-4 text-end">
                            <div class="icon icon-shape bg-gradient-info text-white rounded-circle">
                                <i class="fas fa-clipboard-check text-lg"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        {{-- Jadwal Hari Ini --}}
        <div class="col-lg-6 mb-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <h6 class="mb-0">
                            <i class="fas fa-calendar-day text-primary me-2"></i>
                            Jadwal Hari Ini ({{ $hariSekarang }})
                        </h6>
                        <a href="{{ route('guru.jadwal') }}" class="btn btn-sm btn-primary">
                            <i class="fas fa-list me-1"></i> Semua Jadwal
                        </a>
                    </div>
                </div>
                
                <div class="card-body">
                    @if($jadwalHariIni->count() > 0)
                        <div class="list-group list-group-flush">
                            @foreach($jadwalHariIni as $jadwal)
                            <div class="list-group-item border-0 px-0 py-3">
                                <div class="d-flex align-items-center">
                                    <div class="icon icon-shape icon-sm bg-gradient-primary text-white text-center rounded-circle me-3">
                                        <i class="fas fa-clock text-xs"></i>
                                    </div>
                                    <div class="flex-fill">
                                        <h6 class="mb-1">{{ $jadwal->mataPelajaranKelas->nama_mapel ?? 'Mata Pelajaran' }}</h6>
                                        <p class="text-sm mb-0">
                                            <i class="fas fa-clock text-warning me-1"></i>
                                            {{ date('H:i', strtotime($jadwal->waktu_mulai)) }} - {{ date('H:i', strtotime($jadwal->waktu_selesai)) }}
                                            <span class="badge bg-light text-dark ms-2">
                                                Jam ke {{ $jadwal->jam_ke_mulai }}-{{ $jadwal->jam_ke_selesai }}
                                            </span>
                                        </p>
                                        <p class="text-sm text-muted mb-0">
                                            <i class="fas fa-users me-1"></i> {{ $jadwal->mataPelajaranKelas->kelas ?? '' }}
                                            <i class="fas fa-door-open ms-3 me-1"></i> {{ $jadwal->mataPelajaranKelas->ruangan ?? '' }}
                                        </p>
                                    </div>
                                    <div>
                                        <a href="{{ route('guru.catatan.create.withjadwal', $jadwal->id) }}" 
                                           class="btn btn-sm btn-success">
                                            <i class="fas fa-plus me-1"></i> Catatan
                                        </a>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    @else
                    <div class="text-center py-5">
                        <i class="fas fa-calendar-times fa-3x text-muted mb-3"></i>
                        <h5 class="text-muted">Tidak ada jadwal hari ini</h5>
                        <p class="text-sm text-muted mb-0">Anda tidak memiliki jadwal mengajar di hari {{ $hariSekarang }}</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Absensi Terbaru --}}
        <div class="col-lg-6 mb-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-white">
                    <h6 class="mb-0">
                        <i class="fas fa-history text-info me-2"></i>
                        Absensi Terbaru
                    </h6>
                </div>
                
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="thead-light">
                                <tr>
                                    <th>Tanggal</th>
                                    <th>Nama Murid</th>
                                    <th>Kelas</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($absensiTerbaru as $a)
                                <tr>
                                    <td>{{ date('d/m/Y', strtotime($a->tanggal)) }}</td>
                                    <td>{{ $a->murid->nama ?? 'N/A' }}</td>
                                    <td>{{ $a->kelas->nama_kelas ?? 'N/A' }}</td>
                                    <td>
                                        @php
                                            $statusClass = [
                                                'hadir' => 'success',
                                                'sakit' => 'warning',
                                                'izin' => 'info',
                                                'alpha' => 'danger'
                                            ][$a->status] ?? 'secondary';
                                        @endphp
                                        <span class="badge bg-{{ $statusClass }}">
                                            {{ ucfirst($a->status) }}
                                        </span>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-4">
                                        <i class="fas fa-clipboard-list fa-2x mb-3"></i>
                                        <p class="mb-0">Belum ada data absensi</p>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Quick Actions --}}
    <div class="row mt-4">
        <div class="col-12">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white">
                    <h6 class="mb-0">
                        <i class="fas fa-bolt text-warning me-2"></i>
                        Menu Cepat
                    </h6>
                </div>
                
                <div class="card-body">
                    <div class="row">
                        {{-- Jadwal Saya --}}
                        <div class="col-md-3 col-sm-6 mb-3">
                            <a href="{{ route('guru.jadwal') }}" class="card card-hover text-center h-100 border">
                                <div class="card-body py-4">
                                    <div class="icon icon-shape bg-gradient-primary text-white rounded-circle mb-3 mx-auto">
                                        <i class="fas fa-calendar-alt"></i>
                                    </div>
                                    <h6 class="mb-1">Jadwal Saya</h6>
                                    <p class="text-sm text-muted mb-0">Lihat semua jadwal mengajar</p>
                                </div>
                            </a>
                        </div>

                        {{-- Buat Catatan --}}
                        <div class="col-md-3 col-sm-6 mb-3">
                            <a href="{{ route('guru.catatan.create') }}" class="card card-hover text-center h-100 border">
                                <div class="card-body py-4">
                                    <div class="icon icon-shape bg-gradient-success text-white rounded-circle mb-3 mx-auto">
                                        <i class="fas fa-clipboard-check"></i>
                                    </div>
                                    <h6 class="mb-1">Buat Catatan</h6>
                                    <p class="text-sm text-muted mb-0">Tambah catatan harian</p>
                                </div>
                            </a>
                        </div>

                        {{-- Riwayat Catatan --}}
                        <div class="col-md-3 col-sm-6 mb-3">
                            <a href="{{ route('guru.catatan.index') }}" class="card card-hover text-center h-100 border">
                                <div class="card-body py-4">
                                    <div class="icon icon-shape bg-gradient-info text-white rounded-circle mb-3 mx-auto">
                                        <i class="fas fa-history"></i>
                                    </div>
                                    <h6 class="mb-1">Riwayat Catatan</h6>
                                    <p class="text-sm text-muted mb-0">Lihat semua catatan</p>
                                </div>
                            </a>
                        </div>

                        {{-- Absensi --}}
                        <div class="col-md-3 col-sm-6 mb-3">
                            <a href="{{ route('guru.absensi.kelas') }}" class="card card-hover text-center h-100 border">
                                <div class="card-body py-4">
                                    <div class="icon icon-shape bg-gradient-warning text-white rounded-circle mb-3 mx-auto">
                                        <i class="fas fa-clipboard-list"></i>
                                    </div>
                                    <h6 class="mb-1">Absensi</h6>
                                    <p class="text-sm text-muted mb-0">Input absensi siswa</p>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection

@push('styles')
<style>
    .card-hover {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        text-decoration: none;
        color: inherit;
    }
    
    .card-hover:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.1) !important;
        color: inherit;
    }
    
    .icon-shape {
        width: 48px;
        height: 48px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    .icon-shape.icon-sm {
        width: 36px;
        height: 36px;
    }
    
    .bg-gradient-primary {
        background: linear-gradient(87deg, #5e72e4 0, #825ee4 100%) !important;
    }
    
    .bg-gradient-success {
        background: linear-gradient(87deg, #2dce89 0, #2dcecc 100%) !important;
    }
    
    .bg-gradient-warning {
        background: linear-gradient(87deg, #fb6340 0, #fbb140 100%) !important;
    }
    
    .bg-gradient-info {
        background: linear-gradient(87deg, #11cdef 0, #1171ef 100%) !important;
    }
    
    .list-group-item {
        border-bottom: 1px solid #f0f0f0;
    }
    
    .list-group-item:last-child {
        border-bottom: none;
    }
</style>
@endpush

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Auto-refresh jadwal hari ini setiap 30 menit
        setInterval(function() {
            location.reload();
        }, 30 * 60 * 1000); // 30 menit
    });
</script>
@endpush