@extends('layouts.app')

@section('title', $title)

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <h6 class="mb-0">
                            <i class="fas fa-eye text-info me-2"></i>
                            Detail Catatan Mengajar
                        </h6>
                        <div>
                            <a href="{{ route('guru.catatan.edit', $catatan->id) }}" 
                               class="btn btn-sm btn-warning me-1">
                                <i class="fas fa-edit me-1"></i> Edit
                            </a>
                            <a href="{{ route('guru.catatan.index') }}" 
                               class="btn btn-sm btn-secondary">
                                <i class="fas fa-arrow-left me-1"></i> Kembali
                            </a>
                        </div>
                    </div>
                </div>
                
                <div class="card-body">
                    {{-- Info Jadwal --}}
                    <div class="card border mb-4">
                        <div class="card-header bg-light">
                            <h6 class="mb-0">Informasi Jadwal</h6>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-4">
                                    <p class="mb-2">
                                        <strong><i class="fas fa-calendar-alt text-primary me-2"></i>Tanggal:</strong><br>
                                        {{ date('d/m/Y', strtotime($catatan->tanggal)) }}
                                    </p>
                                </div>
                                <div class="col-md-4">
                                    <p class="mb-2">
                                        <strong><i class="fas fa-book text-success me-2"></i>Mata Pelajaran:</strong><br>
                                        {{ $catatan->jadwalDetail->mataPelajaranKelas->nama_mapel ?? 'N/A' }}
                                    </p>
                                </div>
                                <div class="col-md-4">
                                    <p class="mb-2">
                                        <strong><i class="fas fa-users text-info me-2"></i>Kelas:</strong><br>
                                        {{ $catatan->jadwalDetail->mataPelajaranKelas->kelas ?? 'N/A' }}
                                    </p>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-4">
                                    <p class="mb-2">
                                        <strong><i class="fas fa-calendar-day text-warning me-2"></i>Hari:</strong><br>
                                        {{ $catatan->jadwalDetail->hari ?? 'N/A' }}
                                    </p>
                                </div>
                                <div class="col-md-4">
                                    <p class="mb-2">
                                        <strong><i class="fas fa-clock text-danger me-2"></i>jam:</strong><br>
                                        {{ date('H:i', strtotime($catatan->jadwalDetail->jam_mulai ?? '')) }} - 
                                        {{ date('H:i', strtotime($catatan->jadwalDetail->jam_selesai ?? '')) }}
                                        <small class="text-muted">(Jam ke {{ $catatan->jadwalDetail->jam_ke_mulai ?? '' }}-{{ $catatan->jadwalDetail->jam_ke_selesai ?? '' }})</small>
                                    </p>
                                </div>
                                <div class="col-md-4">
                                    <p class="mb-2">
                                        <strong><i class="fas fa-door-open text-secondary me-2"></i>Ruangan:</strong><br>
                                        {{ $catatan->jadwalDetail->mataPelajaranKelas->ruangan ?? 'N/A' }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    {{-- Materi Pokok --}}
                    <div class="card border mb-4">
                        <div class="card-header bg-light">
                            <h6 class="mb-0">
                                <i class="fas fa-book-open text-primary me-2"></i>
                                Materi Pokok
                            </h6>
                        </div>
                        <div class="card-body">
                            <p class="mb-0">{{ $catatan->materi }}</p>
                        </div>
                    </div>
                    
                    {{-- Keterangan --}}
                    <div class="card border mb-4">
                        <div class="card-header bg-light">
                            <h6 class="mb-0">
                                <i class="fas fa-clipboard-list text-success me-2"></i>
                                Keterangan / Pencapaian Pembelajaran
                            </h6>
                        </div>
                        <div class="card-body">
                            @if($catatan->keterangan)
                                <p class="mb-0">{{ $catatan->keterangan }}</p>
                            @else
                                <p class="text-muted mb-0"><i>Tidak ada keterangan</i></p>
                            @endif
                        </div>
                    </div>
                    
                    {{-- Data Tambahan --}}
                    <div class="row">
                        <div class="col-md-6 mb-4">
                            <div class="card border h-100">
                                <div class="card-header bg-light">
                                    <h6 class="mb-0">
                                        <i class="fas fa-users text-info me-2"></i>
                                        Kehadiran Siswa
                                    </h6>
                                </div>
                                <div class="card-body text-center">
                                    @if($catatan->kehadiran_siswa)
                                        <h1 class="display-4 text-success">{{ $catatan->kehadiran_siswa }}</h1>
                                        <p class="text-muted mb-0">siswa hadir</p>
                                    @else
                                        <p class="text-muted mb-0"><i>Data kehadiran belum diisi</i></p>
                                    @endif
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6 mb-4">
                            <div class="card border h-100">
                                <div class="card-header bg-light">
                                    <h6 class="mb-0">
                                        <i class="fas fa-tasks text-warning me-2"></i>
                                        Tugas yang Diberikan
                                    </h6>
                                </div>
                                <div class="card-body">
                                    @if($catatan->tugas)
                                        <p class="mb-0">{{ $catatan->tugas }}</p>
                                    @else
                                        <p class="text-muted mb-0"><i>Tidak ada tugas yang diberikan</i></p>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    {{-- Info Sistem --}}
                    <div class="card border">
                        <div class="card-header bg-light">
                            <h6 class="mb-0">
                                <i class="fas fa-info-circle text-secondary me-2"></i>
                                Informasi Sistem
                            </h6>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <p class="mb-2">
                                        <strong>Dibuat:</strong><br>
                                        {{ $catatan->created_at->format('d/m/Y H:i') }}
                                    </p>
                                </div>
                                <div class="col-md-6">
                                    <p class="mb-2">
                                        <strong>Terakhir Diupdate:</strong><br>
                                        {{ $catatan->updated_at->format('d/m/Y H:i') }}
                                    </p>
                                </div>
                            </div>
                            <p class="mb-0 text-muted">
                                <small>
                                    <i class="fas fa-fingerprint me-1"></i>
                                    ID Catatan: {{ $catatan->id }} | 
                                    ID Jadwal: {{ $catatan->jadwal_detail_id }}
                                </small>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection