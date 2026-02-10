@extends('layouts.app')

@section('title', 'Edit Jadwal Mengajar')

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header pb-0">
                    <div class="d-flex justify-content-between align-items-center">
                        <h6>Edit Jadwal Mengajar</h6>
                        <a href="{{ route('admin.jadwal.index') }}" class="btn btn-sm btn-secondary">
                            <i class="fas fa-arrow-left"></i> Kembali
                        </a>
                    </div>
                </div>
                
                <div class="card-body">
                    <form action="{{ route('admin.jadwal.update', $jadwal->id) }}" method="POST" id="editJadwalForm">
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
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label class="form-control-label">Mata Pelajaran *</label>
                                    
                                    {{-- PERBAIKAN: Gunakan $mataPelajaranList, bukan $mapelKelas --}}
                                    @if(isset($mataPelajaranList) && $mataPelajaranList->count() > 0)
                                    <select name="mapel_id" 
                                            class="form-control @error('mapel_id') is-invalid @enderror"
                                            required>
                                        <option value="">-- Pilih Mata Pelajaran --</option>
                                        @foreach($mataPelajaranList as $mapel)
                                            <option value="{{ $mapel->id }}" 
                                                {{ (old('mapel_id', $jadwal->mapel_id) == $mapel->id) ? 'selected' : '' }}>
                                                {{ $mapel->nama_mapel }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @else
                                    <div class="alert alert-warning">
                                        <i class="fas fa-exclamation-triangle"></i> 
                                        Tidak ada data mata pelajaran.
                                    </div>
                                    @endif
                                    
                                    @error('mapel_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        
                        <div class="row mb-3">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="form-control-label">Hari *</label>
                                    <select name="hari" 
                                            class="form-control @error('hari') is-invalid @enderror"
                                            required>
                                        <option value="">-- Pilih Hari --</option>
                                        <option value="Senin" {{ (old('hari', $jadwal->hari) == 'Senin') ? 'selected' : '' }}>Senin</option>
                                        <option value="Selasa" {{ (old('hari', $jadwal->hari) == 'Selasa') ? 'selected' : '' }}>Selasa</option>
                                        <option value="Rabu" {{ (old('hari', $jadwal->hari) == 'Rabu') ? 'selected' : '' }}>Rabu</option>
                                        <option value="Kamis" {{ (old('hari', $jadwal->hari) == 'Kamis') ? 'selected' : '' }}>Kamis</option>
                                        <option value="Jumat" {{ (old('hari', $jadwal->hari) == 'Jumat') ? 'selected' : '' }}>Jumat</option>
                                        <option value="Sabtu" {{ (old('hari', $jadwal->hari) == 'Sabtu') ? 'selected' : '' }}>Sabtu</option>
                                    </select>
                                    @error('hari')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror>
                                </div>
                            </div>
                            
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="form-control-label">Jam Mulai *</label>
                                    {{-- PERBAIKAN: jam_mulai, bukan waktu_mulai --}}
                                    <input type="time" name="jam_mulai" 
                                           class="form-control @error('jam_mulai') is-invalid @enderror"
                                           value="{{ old('waktu_mulai', $jadwal->waktu_mulai) }}"
                                           required>
                                    @error('jam_mulai')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror>
                                </div>
                            </div>
                            
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="form-control-label">Jam Selesai *</label>
                                    {{-- PERBAIKAN: jam_selesai, bukan waktu_selesai --}}
                                    <input type="time" name="jam_selesai" 
                                           class="form-control @error('jam_selesai') is-invalid @enderror"
                                           value="{{ old('jam_selesai', $jadwal->jam_selesai) }}"
                                           required>
                                    @error('jam_selesai')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Info Jadwal -->
                        <div class="card border mb-4">
                            <div class="card-header bg-light">
                                <h6 class="mb-0">Informasi Jadwal</h6>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <p class="mb-1">
                                            <strong>ID Jadwal:</strong> {{ $jadwal->id }}
                                        </p>
                                        <p class="mb-1">
                                            <strong>Mata Pelajaran:</strong> 
                                            {{ $jadwal->mataPelajaran->nama_mapel ?? 'N/A' }}
                                        </p>
                                    </div>
                                    <div class="col-md-6">
                                        <p class="mb-1">
                                            <strong>Dibuat:</strong> {{ $jadwal->created_at->format('d/m/Y H:i') }}
                                        </p>
                                        <p class="mb-0">
                                            <strong>Diupdate:</strong> {{ $jadwal->updated_at->format('d/m/Y H:i') }}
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
                                <i class="fas fa-save"></i> Update Jadwal
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const form = document.getElementById('editJadwalForm');
        const jamMulai = document.querySelector('input[name="jam_mulai"]');
        const jamSelesai = document.querySelector('input[name="jam_selesai"]');
        
        if (jamMulai && jamSelesai) {
            // Validasi waktu
            jamSelesai.addEventListener('change', function() {
                if (jamMulai.value >= jamSelesai.value) {
                    alert('Jam selesai harus setelah jam mulai!');
                    jamSelesai.value = '';
                }
            });
            
            // Form validation
            form.addEventListener('submit', function(e) {
                if (jamMulai.value >= jamSelesai.value) {
                    e.preventDefault();
                    alert('Jam selesai harus setelah jam mulai!');
                    jamMulai.focus();
                    return false;
                }
                return true;
            });
        }
    });
</script>
@endpush