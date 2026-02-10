@extends('layouts.app')

@section('title', $title)

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="card mb-4">
                <div class="card-header pb-0">
                    <div class="d-flex justify-content-between align-items-center">
                        <h6>Jadwal Mengajar - {{ $user->nama }}</h6>
                        <div>
                            <span class="badge bg-gradient-info">
                                {{ count($jadwalPerHari) }} Hari Mengajar
                            </span>
                        </div>
                    </div>
                </div>
                
                <div class="card-body px-0 pt-0 pb-2">
                    @if(!empty($jadwalPerHari))
                        @foreach(['Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'] as $hari)
                            @if(isset($jadwalPerHari[$hari]) && count($jadwalPerHari[$hari]) > 0)
                            <div class="card m-3 border">
                                <div class="card-header bg-gradient-info text-white">
                                    <h5 class="mb-0">
                                        <i class="fas fa-calendar-day"></i> {{ $hari }}
                                        <span class="badge bg-white text-info ms-2">
                                            {{ count($jadwalPerHari[$hari]) }} Jadwal
                                        </span>
                                    </h5>
                                </div>
                                
                                <div class="card-body">
                                    <div class="row">
                                        @foreach($jadwalPerHari[$hari] as $jadwal)
                                        <div class="col-md-6 mb-3">
                                            <div class="card border shadow-sm">
                                                <div class="card-body">
                                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                                        <h6 class="card-title mb-0 text-primary">
                                                            {{ $jadwal->mataPelajaranKelas->nama_mapel ?? 'Mata Pelajaran' }}
                                                        </h6>
                                                        <span class="badge bg-gradient-primary">
                                                            Jam ke {{ $jadwal->jam_ke_mulai }}-{{ $jadwal->jam_ke_selesai }}
                                                        </span>
                                                    </div>
                                                    
                                                    <div class="mb-2">
                                                        <p class="mb-1">
                                                            <i class="fas fa-clock text-warning"></i>
                                                            <strong>{{ date('H:i', strtotime($jadwal->waktu_mulai)) }} - {{ date('H:i', strtotime($jadwal->waktu_selesai)) }}</strong>
                                                        </p>
                                                        <p class="mb-1">
                                                            <i class="fas fa-users text-info"></i>
                                                            Kelas: <strong>{{ $jadwal->mataPelajaranKelas->kelas ?? '' }}</strong>
                                                        </p>
                                                        <p class="mb-1">
                                                            <i class="fas fa-door-open text-success"></i>
                                                            Ruangan: <strong>{{ $jadwal->mataPelajaranKelas->ruangan ?? '' }}</strong>
                                                        </p>
                                                        @if($jadwal->mataPelajaranKelas->semester ?? false)
                                                        <p class="mb-0">
                                                            <i class="fas fa-book text-secondary"></i>
                                                            Semester: {{ $jadwal->mataPelajaranKelas->semester }}
                                                        </p>
                                                        @endif
                                                    </div>
                                                    
                                                    <div class="d-flex justify-content-between align-items-center mt-3">
                                                        <small class="text-muted">
                                                            ID: {{ $jadwal->id }}
                                                        </small>
                                                        <div>
                                                            <a href="{{ route('guru.catatan.create.withjadwal', $jadwal->id) }}" 
                                                               class="btn btn-sm btn-success">
                                                                <i class="fas fa-plus-circle"></i> Catatan
                                                            </a>
                                                            <a href="{{ route('guru.absensi.kelas') }}" 
                                                               class="btn btn-sm btn-warning ms-1">
                                                                <i class="fas fa-clipboard-list"></i> Absen
                                                            </a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                            @endif
                        @endforeach
                    @else
                    <div class="text-center py-5">
                        <i class="fas fa-calendar-times fa-4x text-muted mb-3"></i>
                        <h4 class="text-muted">Belum Ada Jadwal Mengajar</h4>
                        <p class="text-muted">Silakan hubungi administrator untuk mendapatkan jadwal mengajar.</p>
                        <a href="{{ route('guru.dashboard') }}" class="btn btn-primary mt-3">
                            <i class="fas fa-arrow-left"></i> Kembali ke Dashboard
                        </a>
                    </div>
                    @endif
                </div>
                
                @if(!empty($jadwalPerHari))
                <div class="card-footer">
                    <div class="row">
                        <div class="col-md-6">
                            <p class="mb-0">
                                <i class="fas fa-info-circle text-info"></i>
                                Total: {{ collect($jadwalPerHari)->flatten(1)->count() }} jadwal mengajar
                            </p>
                        </div>
                        <div class="col-md-6 text-end">
                            <small class="text-muted">
                                Terakhir update: {{ date('d/m/Y H:i') }}
                            </small>
                        </div>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .card-hover:hover {
        transform: translateY(-5px);
        transition: transform 0.3s ease;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }
    
    .badge {
        font-size: 0.75em;
        padding: 0.35em 0.65em;
    }
</style>
@endpush