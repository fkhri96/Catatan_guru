@extends('layouts.app')

@section('title', $title)

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header pb-0">
                    <div class="d-flex justify-content-between align-items-center">
                        <h6>Edit Catatan Harian</h6>
                        <a href="{{ route('guru.catatan.index') }}" class="btn btn-sm btn-secondary">
                            <i class="fas fa-arrow-left"></i> Kembali
                        </a>
                    </div>
                </div>
                
                <div class="card-body">
                    <form action="{{ route('guru.catatan.update', $catatan->id) }}" method="POST" id="editCatatanForm">
                        @csrf
                        @method('PUT')
                        
                        @if($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                        @endif
                        
                        <!-- Informasi Jadwal (Readonly) -->
                        <div class="card bg-light mb-4">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-4">
                                        <p class="mb-1"><strong>Tanggal:</strong> {{ date('d/m/Y', strtotime($catatan->tanggal)) }}</p>
                                    </div>
                                    <div class="col-md-4">
                                        <p class="mb-1"><strong>Mata Pelajaran:</strong> {{ $catatan->jadwalDetail->mataPelajaranKelas->nama_mapel ?? 'N/A' }}</p>
                                    </div>
                                    <div class="col-md-4">
                                        <p class="mb-1"><strong>Kelas:</strong> {{ $catatan->jadwalDetail->mataPelajaranKelas->kelas ?? 'N/A' }}</p>
                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <p class="mb-1"><strong>Hari:</strong> {{ $catatan->jadwalDetail->hari ?? 'N/A' }}</p>
                                    </div>
                                    <div class="col-md-6">
                                        <p class="mb-1"><strong>jam:</strong> 
                                            {{ date('H:i', strtotime($catatan->jadwalDetail->jam_mulai ?? '')) }} - 
                                            {{ date('H:i', strtotime($catatan->jadwalDetail->jam_selesai ?? '')) }}
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="form-group mb-4">
                            <label class="form-control-label">Materi Pokok *</label>
                            <input type="text" name="materi" 
                                   class="form-control @error('materi') is-invalid @enderror"
                                   value="{{ old('materi', $catatan->materi) }}"
                                   placeholder="Contoh: Teorema Pythagoras, Sistem Pencernaan, dll."
                                   required>
                            @error('materi')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="form-group mb-4">
                            <label class="form-control-label">Keterangan / Pencapaian Pembelajaran</label>
                            <textarea name="keterangan" 
                                      class="form-control @error('keterangan') is-invalid @enderror"
                                      rows="4"
                                      placeholder="Deskripsikan kegiatan pembelajaran, pencapaian siswa, kendala, dan solusi...">{{ old('keterangan', $catatan->keterangan) }}</textarea>
                            @error('keterangan')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-control-label">Kehadiran Siswa</label>
                                    <input type="number" name="kehadiran_siswa" 
                                           class="form-control @error('kehadiran_siswa') is-invalid @enderror"
                                           value="{{ old('kehadiran_siswa', $catatan->kehadiran_siswa) }}"
                                           min="0"
                                           placeholder="Jumlah siswa yang hadir">
                                    @error('kehadiran_siswa')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-control-label">Tugas yang Diberikan</label>
                                    <textarea name="tugas" 
                                              class="form-control @error('tugas') is-invalid @enderror"
                                              rows="2"
                                              placeholder="Tugas/PR yang diberikan kepada siswa...">{{ old('tugas', $catatan->tugas) }}</textarea>
                                    @error('tugas')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        
                        <div class="d-flex justify-content-between mt-4">
                            <div>
                                <small class="text-muted">
                                    <i class="fas fa-info-circle"></i>
                                    Catatan dibuat: {{ $catatan->created_at->format('d/m/Y H:i') }}
                                    @if($catatan->updated_at != $catatan->created_at)
                                    <br>Terakhir diupdate: {{ $catatan->updated_at->format('d/m/Y H:i') }}
                                    @endif
                                </small>
                            </div>
                            <div>
                                <button type="reset" class="btn btn-secondary me-2">
                                    <i class="fas fa-redo"></i> Reset
                                </button>
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save"></i> Update Catatan
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection