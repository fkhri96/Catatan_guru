@extends('layouts.app')

@section('title', 'Edit Mata Pelajaran')

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header pb-0">
                    <div class="d-flex justify-content-between align-items-center">
                        <h6>Edit Mata Pelajaran</h6>
                        <a href="{{ route('admin.mapel.index') }}" class="btn btn-sm btn-secondary">
                            <i class="fas fa-arrow-left"></i> Kembali
                        </a>
                    </div>
                </div>
                
                <div class="card-body">
                    <form action="{{ route('admin.mapel.update', $mapel->id) }}" method="POST">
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
                        
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-control-label">Nama Mata Pelajaran *</label>
                                    <input type="text" name="nama_mapel" 
                                           class="form-control @error('nama_mapel') is-invalid @enderror"
                                           value="{{ old('nama_mapel', $mapel->nama_mapel) }}"
                                           required>
                                    @error('nama_mapel')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-control-label">Kelas *</label>
                                    <input type="text" name="kelas" 
                                           class="form-control @error('kelas') is-invalid @enderror"
                                           value="{{ old('kelas', $mapel->kelas) }}"
                                           required>
                                    @error('kelas')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-control-label">Ruangan *</label>
                                    <input type="text" name="ruangan" 
                                           class="form-control @error('ruangan') is-invalid @enderror"
                                           value="{{ old('ruangan', $mapel->ruangan) }}"
                                           required>
                                    @error('ruangan')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-control-label">Semester</label>
                                    <select name="semester" class="form-control @error('semester') is-invalid @enderror">
                                        <option value="">-- Pilih Semester --</option>
                                        <option value="Ganjil" {{ (old('semester', $mapel->semester) == 'Ganjil') ? 'selected' : '' }}>Ganjil</option>
                                        <option value="Genap" {{ (old('semester', $mapel->semester) == 'Genap') ? 'selected' : '' }}>Genap</option>
                                    </select>
                                    @error('semester')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        
                        <div class="form-group mb-4">
                            <label class="form-control-label">Tahun Ajaran</label>
                            <input type="text" name="tahun_ajaran" 
                                   class="form-control @error('tahun_ajaran') is-invalid @enderror"
                                   value="{{ old('tahun_ajaran', $mapel->tahun_ajaran) }}">
                            @error('tahun_ajaran')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="card border mb-4">
                            <div class="card-header bg-light">
                                <h6 class="mb-0">Informasi Tambahan</h6>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <p class="mb-1">
                                            <strong>ID Mata Pelajaran:</strong> {{ $mapel->id }}
                                        </p>
                                        <p class="mb-1">
                                            <strong>Dibuat:</strong> {{ $mapel->created_at->format('d/m/Y H:i') }}
                                        </p>
                                    </div>
                                    <div class="col-md-6">
                                        <p class="mb-1">
                                            <strong>Total Jadwal:</strong> 
                                            <span class="badge bg-gradient-{{ $mapel->jadwalDetails->count() > 0 ? 'success' : 'secondary' }}">
                                                {{ $mapel->jadwalDetails->count() }} jadwal
                                            </span>
                                        </p>
                                        <p class="mb-0">
                                            <strong>Diupdate:</strong> {{ $mapel->updated_at->format('d/m/Y H:i') }}
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="d-flex justify-content-end mt-4">
                            <button type="reset" class="btn btn-secondary me-2">
                                <i class="fas fa-redo"></i> Reset
                            </button>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Update Mata Pelajaran
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection