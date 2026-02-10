@extends('layouts.app')

@section('title', 'Tambah Jadwal Mengajar')

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header pb-0">
                    <div class="d-flex justify-content-between align-items-center">
                        <h6>Tambah Jadwal Mengajar Baru</h6>
                        <a href="{{ route('admin.jadwal.index') }}" class="btn btn-sm btn-secondary">
                            <i class="fas fa-arrow-left"></i> Kembali
                        </a>
                    </div>
                </div>
                
                <div class="card-body">
                    <form action="{{ route('admin.jadwal.store') }}" method="POST" id="jadwalForm">
                        @csrf
                        
                        @if($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                        @endif
                        
                        <!-- GURU -->
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-control-label">Guru *</label>
                                    <select name="guru_id" 
                                            class="form-control @error('guru_id') is-invalid @enderror"
                                            required>
                                        <option value="">-- Pilih Guru --</option>
                                        @foreach($guruList as $guru)
                                            <option value="{{ $guru->id }}" {{ old('guru_id') == $guru->id ? 'selected' : '' }}>
                                                {{ $guru->nama }} ({{ $guru->email }})
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('guru_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <!-- MATA PELAJARAN KELAS -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-control-label">Mata Pelajaran & Kelas *</label>
                                    <select name="mata_pelajaran_kelas_id" 
                                            class="form-control @error('mata_pelajaran_kelas_id') is-invalid @enderror"
                                            required>
                                        <option value="">-- Pilih Mata Pelajaran & Kelas --</option>
                                        @foreach($mataPelajaranKelasList as $mpk)
                                            <option value="{{ $mpk->id }}" {{ old('mata_pelajaran_kelas_id') == $mpk->id ? 'selected' : '' }}>
                                                {{ $mpk->mataPelajaran->nama_mapel ?? 'N/A' }} - 
                                                {{ $mpk->kelas->nama_kelas ?? 'N/A' }} 
                                                ({{ $mpk->guru->nama ?? 'N/A' }})
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('mata_pelajaran_kelas_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror>
                                </div>
                            </div>
                        </div>
                        
                        <!-- HARI & WAKTU -->
                        <div class="row mb-3">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="form-control-label">Hari *</label>
                                    <select name="hari" 
                                            class="form-control @error('hari') is-invalid @enderror"
                                            required>
                                        <option value="">-- Pilih Hari --</option>
                                        <option value="Senin" {{ old('hari') == 'Senin' ? 'selected' : '' }}>Senin</option>
                                        <option value="Selasa" {{ old('hari') == 'Selasa' ? 'selected' : '' }}>Selasa</option>
                                        <option value="Rabu" {{ old('hari') == 'Rabu' ? 'selected' : '' }}>Rabu</option>
                                        <option value="Kamis" {{ old('hari') == 'Kamis' ? 'selected' : '' }}>Kamis</option>
                                        <option value="Jumat" {{ old('hari') == 'Jumat' ? 'selected' : '' }}>Jumat</option>
                                        <option value="Sabtu" {{ old('hari') == 'Sabtu' ? 'selected' : '' }}>Sabtu</option>
                                    </select>
                                    @error('hari')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror>
                                </div>
                            </div>
                            
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="form-control-label">Waktu Mulai *</label>
                                    <input type="time" name="waktu_mulai" 
                                           class="form-control @error('waktu_mulai') is-invalid @enderror"
                                           value="{{ old('waktu_mulai') }}"
                                           required>
                                    @error('waktu_mulai')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror>
                                </div>
                            </div>
                            
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="form-control-label">Waktu Selesai *</label>
                                    <input type="time" name="waktu_selesai" 
                                           class="form-control @error('waktu_selesai') is-invalid @enderror"
                                           value="{{ old('waktu_selesai') }}"
                                           required>
                                    @error('waktu_selesai')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror>
                                </div>
                            </div>
                        </div>
                        
                        <!-- JAM KE & LAINNYA -->
                        <div class="row mb-3">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label class="form-control-label">Jam Ke Mulai</label>
                                    <input type="number" name="jam_ke_mulai" 
                                           class="form-control @error('jam_ke_mulai') is-invalid @enderror"
                                           value="{{ old('jam_ke_mulai') }}"
                                           min="1" max="12">
                                    @error('jam_ke_mulai')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror>
                                </div>
                            </div>
                            
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label class="form-control-label">Jam Ke Selesai</label>
                                    <input type="number" name="jam_ke_selesai" 
                                           class="form-control @error('jam_ke_selesai') is-invalid @enderror"
                                           value="{{ old('jam_ke_selesai') }}"
                                           min="1" max="12">
                                    @error('jam_ke_selesai')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror>
                                </div>
                            </div>
                            
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label class="form-control-label">Status</label>
                                    <select name="is_aktif" class="form-control">
                                        <option value="1" {{ old('is_aktif', 1) == 1 ? 'selected' : '' }}>Aktif</option>
                                        <option value="0" {{ old('is_aktif') == 0 ? 'selected' : '' }}>Non-Aktif</option>
                                    </select>
                                </div>
                            </div>
                            
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label class="form-control-label">Keterangan</label>
                                    <textarea name="keterangan" 
                                              class="form-control @error('keterangan') is-invalid @enderror"
                                              rows="1">{{ old('keterangan') }}</textarea>
                                    @error('keterangan')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror>
                                </div>
                            </div>
                        </div>
                        
                        <div class="d-flex justify-content-end mt-4">
                            <button type="reset" class="btn btn-secondary me-2">
                                <i class="fas fa-redo"></i> Reset
                            </button>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Simpan Jadwal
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
        const form = document.getElementById('jadwalForm');
        const waktuMulai = document.querySelector('input[name="waktu_mulai"]');
        const waktuSelesai = document.querySelector('input[name="waktu_selesai"]');
        const jamKeMulai = document.querySelector('input[name="jam_ke_mulai"]');
        const jamKeSelesai = document.querySelector('input[name="jam_ke_selesai"]');
        
        // Validasi waktu
        if (waktuMulai && waktuSelesai) {
            waktuSelesai.addEventListener('change', function() {
                if (waktuMulai.value >= waktuSelesai.value) {
                    alert('Waktu selesai harus setelah waktu mulai!');
                    waktuSelesai.value = '';
                }
            });
            
            form.addEventListener('submit', function(e) {
                if (waktuMulai.value >= waktuSelesai.value) {
                    e.preventDefault();
                    alert('Waktu selesai harus setelah waktu mulai!');
                    waktuMulai.focus();
                    return false;
                }
                return true;
            });
        }
        
        // Validasi jam ke
        if (jamKeMulai && jamKeSelesai) {
            jamKeSelesai.addEventListener('change', function() {
                if (parseInt(jamKeMulai.value) > parseInt(jamKeSelesai.value)) {
                    alert('Jam ke selesai harus setelah jam ke mulai!');
                    jamKeSelesai.value = '';
                }
            });
        }
    });
</script>
@endpush