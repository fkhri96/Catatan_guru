@extends('layouts.app')

@section('title', 'Kelola Jadwal Mengajar')

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="card mb-4">
                <div class="card-header pb-0">
                    <div class="d-flex justify-content-between align-items-center">
                        <h6>Kelola Jadwal Mengajar</h6>
                        <div>
                            <a href="{{ route('admin.mapel.index') }}" class="btn btn-sm btn-info me-2">
                                <i class="fas fa-book"></i> Mata Pelajaran
                            </a>
                            <a href="{{ route('admin.jadwal.create') }}" class="btn btn-sm btn-primary">
                                <i class="fas fa-plus"></i> Tambah Jadwal
                            </a>
                        </div>
                    </div>
                </div>
                
                <div class="card-body px-0 pt-0 pb-2">
                    @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show mx-3" role="alert">
                        <strong>Sukses!</strong> {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                    @endif
                    
                    <!-- Filter -->
                    <div class="card border-0 shadow-none mb-3 mx-3">
                        <div class="card-body py-2">
                            <form method="GET" class="row g-2">
                                <div class="col-md-3">
                                    <select name="hari" class="form-control form-control-sm">
                                        <option value="">Semua Hari</option>
                                        @foreach(['Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'] as $hari)
                                        <option value="{{ $hari }}" {{ request('hari') == $hari ? 'selected' : '' }}>
                                            {{ $hari }}
                                        </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <select name="guru_id" class="form-control form-control-sm">
                                        <option value="">Semua Guru</option>
                                        @foreach($guruList ?? [] as $guru)
                                        <option value="{{ $guru->id }}" {{ request('guru_id') == $guru->id ? 'selected' : '' }}>
                                            {{ $guru->nama }}
                                        </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <select name="kelas_id" class="form-control form-control-sm">
                                        <option value="">Semua Kelas</option>
                                        @foreach($kelasList ?? [] as $kelas)
                                        <option value="{{ $kelas->id }}" {{ request('kelas_id') == $kelas->id ? 'selected' : '' }}>
                                            {{ $kelas->nama_kelas }}
                                        </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <div class="d-flex">
                                        <button type="submit" class="btn btn-sm btn-primary me-2">
                                            <i class="fas fa-filter"></i> Filter
                                        </button>
                                        <a href="{{ route('admin.jadwal.index') }}" class="btn btn-sm btn-secondary">
                                            <i class="fas fa-redo"></i> Reset
                                        </a>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                    
                    @if(isset($jadwal) && $jadwal->count() > 0)
                    <div class="table-responsive p-3">
                        <table class="table align-items-center mb-0">
                            <thead>
                                <tr>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">No</th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Hari & Waktu</th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Guru</th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Mata Pelajaran & Kelas</th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Jam Ke</th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Status</th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($jadwal as $index => $item)
                                <tr>
                                    <td class="ps-4">
                                        <p class="text-xs font-weight-bold mb-0">{{ $index + 1 }}</p>
                                    </td>
                                    <td>
                                        <div class="d-flex px-2 py-1">
                                            <div class="d-flex flex-column justify-content-center">
                                                <h6 class="mb-0 text-sm">
                                                    <span class="badge bg-gradient-primary">{{ $item->hari }}</span>
                                                </h6>
                                                <p class="text-xs text-secondary mb-0">
                                                    {{ \Carbon\Carbon::parse($item->waktu_mulai)->format('H:i') }} - 
                                                    {{ \Carbon\Carbon::parse($item->waktu_selesai)->format('H:i') }}
                                                </p>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <p class="text-sm font-weight-bold mb-0">
                                            {{ $item->guru->nama ?? 'N/A' }}
                                        </p>
                                        <p class="text-xs text-secondary mb-0">
                                            {{ $item->guru->email ?? '' }}
                                        </p>
                                    </td>
                                    <td>
                                        <p class="text-sm font-weight-bold mb-0">
                                            {{ $item->mataPelajaranKelas->mataPelajaran->nama_mapel ?? 'N/A' }}
                                        </p>
                                        <p class="text-xs text-secondary mb-0">
                                            {{ $item->mataPelajaranKelas->kelas->nama_kelas ?? 'N/A' }}
                                        </p>
                                        <small class="text-muted">
                                            ID: {{ $item->mata_pelajaran_kelas_id }}
                                        </small>
                                    </td>
                                    <td>
                                        @if($item->jam_ke_mulai && $item->jam_ke_selesai)
                                        <span class="badge badge-sm bg-gradient-info">
                                            Jam {{ $item->jam_ke_mulai }} - {{ $item->jam_ke_selesai }}
                                        </span>
                                        @else
                                        <span class="text-xs text-muted">-</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($item->is_aktif)
                                        <span class="badge badge-sm bg-gradient-success">
                                            <i class="fas fa-check-circle"></i> Aktif
                                        </span>
                                        @else
                                        <span class="badge badge-sm bg-gradient-secondary">
                                            <i class="fas fa-times-circle"></i> Non-Aktif
                                        </span>
                                        @endif
                                    </td>
                                    <td class="align-middle">
                                        <div class="btn-group" role="group">
                                            <button type="button" class="btn btn-sm btn-info" 
                                                    data-bs-toggle="modal" 
                                                    data-bs-target="#detailModal{{ $item->id }}"
                                                    title="Detail">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            <a href="{{ route('admin.jadwal.edit', $item->id) }}" 
                                               class="btn btn-sm btn-warning"
                                               title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <button type="button" class="btn btn-sm btn-danger" 
                                                    data-bs-toggle="modal" 
                                                    data-bs-target="#deleteModal{{ $item->id }}"
                                                    title="Hapus">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>

                                <!-- Modal Detail -->
                                <div class="modal fade" id="detailModal{{ $item->id }}" tabindex="-1">
                                    <div class="modal-dialog modal-lg">
                                        <div class="modal-content">
                                            <div class="modal-header bg-gradient-info text-white">
                                                <h5 class="modal-title">Detail Jadwal Mengajar</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="row mb-3">
                                                    <div class="col-md-6">
                                                        <p><strong>ID Jadwal:</strong> {{ $item->id }}</p>
                                                        <p><strong>Hari:</strong> {{ $item->hari }}</p>
                                                        <p><strong>Waktu:</strong> 
                                                            {{ \Carbon\Carbon::parse($item->waktu_mulai)->format('H:i') }} - 
                                                            {{ \Carbon\Carbon::parse($item->waktu_selesai)->format('H:i') }}
                                                        </p>
                                                        <p><strong>Jam Ke:</strong> 
                                                            @if($item->jam_ke_mulai && $item->jam_ke_selesai)
                                                            {{ $item->jam_ke_mulai }} - {{ $item->jam_ke_selesai }}
                                                            @else
                                                            -
                                                            @endif
                                                        </p>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <p><strong>Status:</strong> 
                                                            @if($item->is_aktif)
                                                            <span class="badge bg-success">Aktif</span>
                                                            @else
                                                            <span class="badge bg-secondary">Non-Aktif</span>
                                                            @endif
                                                        </p>
                                                        <p><strong>Dibuat:</strong> {{ $item->created_at->format('d/m/Y H:i') }}</p>
                                                        <p><strong>Diupdate:</strong> {{ $item->updated_at->format('d/m/Y H:i') }}</p>
                                                    </div>
                                                </div>
                                                
                                                <hr>
                                                
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <h6>Informasi Guru</h6>
                                                        <div class="card">
                                                            <div class="card-body">
                                                                <p class="mb-1"><strong>Nama:</strong> {{ $item->guru->nama ?? 'N/A' }}</p>
                                                                <p class="mb-1"><strong>Email:</strong> {{ $item->guru->email ?? 'N/A' }}</p>
                                                                <p class="mb-0"><strong>ID:</strong> {{ $item->guru_id }}</p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <h6>Informasi Mata Pelajaran & Kelas</h6>
                                                        <div class="card">
                                                            <div class="card-body">
                                                                <p class="mb-1"><strong>Mata Pelajaran:</strong> 
                                                                    {{ $item->mataPelajaranKelas->mataPelajaran->nama_mapel ?? 'N/A' }}
                                                                </p>
                                                                <p class="mb-1"><strong>Kelas:</strong> 
                                                                    {{ $item->mataPelajaranKelas->kelas->nama_kelas ?? 'N/A' }}
                                                                </p>
                                                                <p class="mb-0"><strong>Guru Mapel:</strong> 
                                                                    {{ $item->mataPelajaranKelas->guru->nama ?? 'N/A' }}
                                                                </p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                
                                                @if($item->keterangan)
                                                <div class="mt-3">
                                                    <h6>Keterangan</h6>
                                                    <div class="card">
                                                        <div class="card-body">
                                                            {{ $item->keterangan }}
                                                        </div>
                                                    </div>
                                                </div>
                                                @endif
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Modal Delete -->
                                <div class="modal fade" id="deleteModal{{ $item->id }}" tabindex="-1">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header bg-gradient-danger text-white">
                                                <h5 class="modal-title">Konfirmasi Hapus</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <p>Apakah Anda yakin ingin menghapus jadwal ini?</p>
                                                <div class="alert alert-warning">
                                                    <strong>Data yang akan dihapus:</strong><br>
                                                    • Hari: {{ $item->hari }}<br>
                                                    • Waktu: {{ \Carbon\Carbon::parse($item->waktu_mulai)->format('H:i') }} - 
                                                              {{ \Carbon\Carbon::parse($item->waktu_selesai)->format('H:i') }}<br>
                                                    • Mata Pelajaran: {{ $item->mataPelajaranKelas->mataPelajaran->nama_mapel ?? 'N/A' }}<br>
                                                    • Kelas: {{ $item->mataPelajaranKelas->kelas->nama_kelas ?? 'N/A' }}
                                                </div>
                                                <p class="text-danger"><small>Aksi ini tidak dapat dibatalkan!</small></p>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                                <form action="{{ route('admin.jadwal.destroy', $item->id) }}" method="POST">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger">Hapus</button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    
                    <div class="card-footer">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <p class="mb-0 text-sm">
                                    Menampilkan {{ $jadwal->count() }} dari {{ $jadwal->total() ?? $jadwal->count() }} jadwal
                                </p>
                            </div>
                            <div>
                                @if(method_exists($jadwal, 'links'))
                                    {{ $jadwal->links() }}
                                @endif
                            </div>
                        </div>
                    </div>
                    @else
                    <div class="text-center py-5">
                        <i class="fas fa-calendar-times fa-4x text-muted mb-3"></i>
                        <h4 class="text-muted">Belum Ada Jadwal</h4>
                        <p class="text-muted mb-4">Mulai dengan menambahkan jadwal mengajar.</p>
                        <a href="{{ route('admin.jadwal.create') }}" class="btn btn-primary me-2">
                            <i class="fas fa-plus"></i> Tambah Jadwal
                        </a>
                        <a href="{{ route('admin.mapel.index') }}" class="btn btn-info">
                            <i class="fas fa-book"></i> Kelola Mata Pelajaran
                        </a>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Inisialisasi tooltip
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl)
        });
    });
</script>
@endpush