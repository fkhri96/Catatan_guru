@extends('layouts.app')

@section('title', $title)

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header pb-0">
                    <div class="d-flex justify-content-between align-items-center">
                        <h6>Tambah Catatan Harian</h6>
                        <a href="{{ route('guru.catatan.index') }}" class="btn btn-sm btn-secondary">
                            <i class="fas fa-arrow-left"></i> Kembali
                        </a>
                    </div>
                </div>
                
                <div class="card-body">
                    <form action="{{ route('guru.catatan.store') }}" method="POST" id="catatanForm">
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
                        
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-control-label">Pilih Jadwal Mengajar *</label>
                                    <select name="jadwal_detail_id" class="form-control @error('jadwal_detail_id') is-invalid @enderror" required>
                                        <option value="">-- Pilih Jadwal --</option>
                                        @foreach($jadwal as $j)
                                            <option value="{{ $j->id }}" 
                                                {{ (old('jadwal_detail_id') == $j->id) || ($selectedJadwal && $selectedJadwal->id == $j->id) ? 'selected' : '' }}>
                                                {{ $j->hari }} | {{ date('H:i', strtotime($j->jam_mulai)) }}-{{ date('H:i', strtotime($j->jam_selesai)) }} | 
                                                {{ $j->mataPelajaranKelas->nama_mapel ?? 'N/A' }} - {{ $j->mataPelajaranKelas->kelas ?? 'N/A' }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('jadwal_detail_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="text-muted">Pilih jadwal yang akan dibuatkan catatan</small>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-control-label">Tanggal Mengajar *</label>
                                    <input type="date" name="tanggal" 
                                           class="form-control @error('tanggal') is-invalid @enderror"
                                           value="{{ old('tanggal', date('Y-m-d')) }}" 
                                           max="{{ date('Y-m-d') }}"
                                           required>
                                    @error('tanggal')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="text-muted">Tanggal ketika mengajar (maksimal hari ini)</small>
                                </div>
                            </div>
                        </div>
                        
                        <div class="form-group mb-4">
                            <label class="form-control-label">Materi Pokok *</label>
                            <input type="text" name="materi" 
                                   class="form-control @error('materi') is-invalid @enderror"
                                   value="{{ old('materi') }}"
                                   placeholder="Contoh: Teorema Pythagoras, Sistem Pencernaan, dll."
                                   required>
                            @error('materi')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">Ringkasan materi yang diajarkan</small>
                        </div>
                        
                        <div class="form-group mb-4">
                            <label class="form-control-label">Keterangan / Pencapaian Pembelajaran</label>
                            <textarea name="keterangan" 
                                      class="form-control @error('keterangan') is-invalid @enderror"
                                      rows="4"
                                      placeholder="Deskripsikan kegiatan pembelajaran, pencapaian siswa, kendala, dan solusi...">{{ old('keterangan') }}</textarea>
                            @error('keterangan')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">Detail pelaksanaan pembelajaran</small>
                        </div>
                        
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-control-label">Kehadiran Siswa</label>
                                    <input type="number" name="kehadiran_siswa" 
                                           class="form-control @error('kehadiran_siswa') is-invalid @enderror"
                                           value="{{ old('kehadiran_siswa') }}"
                                           min="0"
                                           placeholder="Jumlah siswa yang hadir">
                                    @error('kehadiran_siswa')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="text-muted">Isi dengan jumlah siswa yang hadir (opsional)</small>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-control-label">Tugas yang Diberikan</label>
                                    <textarea name="tugas" 
                                              class="form-control @error('tugas') is-invalid @enderror"
                                              rows="2"
                                              placeholder="Tugas/PR yang diberikan kepada siswa...">{{ old('tugas') }}</textarea>
                                    @error('tugas')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="text-muted">Tugas rumah atau pekerjaan kelas (opsional)</small>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="alert alert-info">
                                    <h6 class="alert-heading">
                                        <i class="fas fa-lightbulb"></i> Tips
                                    </h6>
                                    <ul class="mb-0">
                                        <li>Pastikan materi sesuai dengan RPP</li>
                                        <li>Catat kendala yang dihadapi</li>
                                        <li>Isi kehadiran untuk monitoring</li>
                                        <li>Simpan dengan data yang valid</li>
                                    </ul>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="alert alert-warning">
                                    <h6 class="alert-heading">
                                        <i class="fas fa-exclamation-triangle"></i> Perhatian
                                    </h6>
                                    <p class="mb-0">
                                        Catatan tidak dapat diedit setelah disimpan kecuali oleh Anda sendiri.
                                        Pastikan data sudah benar sebelum menyimpan.
                                    </p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="d-flex justify-content-end mt-4">
                            <button type="reset" class="btn btn-secondary me-2">
                                <i class="fas fa-redo"></i> Reset
                            </button>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Simpan Catatan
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
        // Set max date to today
        const today = new Date().toISOString().split('T')[0];
        document.querySelector('input[name="tanggal"]').setAttribute('max', today);
        
        // Form validation
        const form = document.getElementById('catatanForm');
        form.addEventListener('submit', function(e) {
            const jadwalSelect = document.querySelector('select[name="jadwal_detail_id"]');
            if (!jadwalSelect.value) {
                e.preventDefault();
                alert('Silakan pilih jadwal mengajar!');
                jadwalSelect.focus();
                return false;
            }
            
            const materiInput = document.querySelector('input[name="materi"]');
            if (!materiInput.value.trim()) {
                e.preventDefault();
                alert('Silakan isi materi pokok!');
                materiInput.focus();
                return false;
            }
            
            return true;
        });
    });
</script>
@endpush