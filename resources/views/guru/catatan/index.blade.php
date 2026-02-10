@extends('layouts.app')

@section('title', $title)

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="card mb-4">
                <div class="card-header pb-0">
                    <div class="d-flex justify-content-between align-items-center">
                        <h6>Catatan Harian Mengajar</h6>
                        <div>
                            <a href="{{ route('guru.catatan.create') }}" class="btn btn-sm btn-primary">
                                <i class="fas fa-plus"></i> Catatan Baru
                            </a>
                            <a href="{{ route('guru.jadwal') }}" class="btn btn-sm btn-info ms-1">
                                <i class="fas fa-calendar"></i> Lihat Jadwal
                            </a>
                        </div>
                    </div>
                </div>
                
                <div class="card-body px-0 pt-0 pb-2">
                    @if($catatan->count() > 0)
                    <div class="table-responsive p-3">
                        <table class="table align-items-center mb-0">
                            <thead>
                                <tr>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Tanggal & Waktu</th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Mata Pelajaran</th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Materi</th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Status</th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($catatan as $item)
                                <tr>
                                    <td>
                                        <div class="d-flex px-2 py-1">
                                            <div>
                                                <i class="fas fa-calendar-alt text-primary me-2"></i>
                                            </div>
                                            <div class="d-flex flex-column justify-content-center">
                                                <h6 class="mb-0 text-sm">
                                                    {{ date('d/m/Y', strtotime($item->tanggal)) }}
                                                </h6>
                                                <p class="text-xs text-secondary mb-0">
                                                    {{ $item->jadwalDetail->hari ?? '' }} 
                                                    {{ date('H:i', strtotime($item->jadwalDetail->waktu_mulai ?? '')) }}
                                                </p>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <p class="text-sm font-weight-bold mb-0">
                                            {{ $item->jadwalDetail->mataPelajaranKelas->nama_mapel ?? 'N/A' }}
                                        </p>
                                        <p class="text-xs text-secondary mb-0">
                                            {{ $item->jadwalDetail->mataPelajaranKelas->kelas ?? '' }}
                                        </p>
                                    </td>
                                    <td>
                                        <p class="text-sm font-weight-bold mb-0" 
                                           data-bs-toggle="tooltip" 
                                           title="{{ $item->materi }}">
                                            {{ Str::limit($item->materi, 40) }}
                                        </p>
                                        @if($item->tugas)
                                        <span class="badge badge-sm bg-gradient-info">
                                            <i class="fas fa-tasks"></i> Ada Tugas
                                        </span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($item->kehadiran_siswa)
                                        <span class="badge badge-sm bg-gradient-success">
                                            <i class="fas fa-users"></i> {{ $item->kehadiran_siswa }} siswa
                                        </span>
                                        @else
                                        <span class="badge badge-sm bg-gradient-secondary">
                                            <i class="fas fa-users"></i> -
                                        </span>
                                        @endif
                                    </td>
                                    <td class="align-middle">
                                        <div class="btn-group" role="group">
                                            <button type="button" class="btn btn-sm btn-info" 
                                                    data-bs-toggle="modal" 
                                                    data-bs-target="#detailModal{{ $item->id }}">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            <a href="{{ route('guru.catatan.edit', $item->id) }}" 
                                               class="btn btn-sm btn-warning">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <button type="button" class="btn btn-sm btn-danger" 
                                                    data-bs-toggle="modal" 
                                                    data-bs-target="#deleteModal{{ $item->id }}">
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
                                                <h5 class="modal-title">Detail Catatan Mengajar</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="row mb-3">
                                                    <div class="col-md-6">
                                                        <p><strong>Tanggal:</strong> {{ date('d/m/Y', strtotime($item->tanggal)) }}</p>
                                                        <p><strong>Hari:</strong> {{ $item->jadwalDetail->hari ?? 'N/A' }}</p>
                                                        <p><strong>Waktu:</strong> 
                                                            {{ date('H:i', strtotime($item->jadwalDetail->waktu_mulai ?? '')) }}
                                                            {{ date('H:i', strtotime($item->jadwalDetail->waktu_selesai ?? '')) }}
                                                        </p>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <p><strong>Mata Pelajaran:</strong> {{ $item->jadwalDetail->mataPelajaranKelas->nama_mapel ?? 'N/A' }}</p>
                                                        <p><strong>Kelas:</strong> {{ $item->jadwalDetail->mataPelajaranKelas->kelas ?? 'N/A' }}</p>
                                                        <p><strong>Ruangan:</strong> {{ $item->jadwalDetail->mataPelajaranKelas->ruangan ?? 'N/A' }}</p>
                                                    </div>
                                                </div>
                                                
                                                <hr>
                                                
                                                <div class="mb-3">
                                                    <h6>Materi Pokok</h6>
                                                    <div class="card">
                                                        <div class="card-body">
                                                            {{ $item->materi }}
                                                        </div>
                                                    </div>
                                                </div>
                                                
                                                <div class="mb-3">
                                                    <h6>Keterangan / Pencapaian Pembelajaran</h6>
                                                    <div class="card">
                                                        <div class="card-body">
                                                            {{ $item->keterangan ?? 'Tidak ada keterangan' }}
                                                        </div>
                                                    </div>
                                                </div>
                                                
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <h6>Kehadiran Siswa</h6>
                                                        <div class="card">
                                                            <div class="card-body text-center">
                                                                @if($item->kehadiran_siswa)
                                                                <h3 class="text-success">{{ $item->kehadiran_siswa }}</h3>
                                                                <p class="mb-0">siswa hadir</p>
                                                                @else
                                                                <p class="text-muted mb-0">Belum diisi</p>
                                                                @endif
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <h6>Tugas yang Diberikan</h6>
                                                        <div class="card">
                                                            <div class="card-body">
                                                                {{ $item->tugas ?? 'Tidak ada tugas' }}
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <small class="text-muted me-auto">
                                                    Dibuat: {{ $item->created_at->format('d/m/Y H:i') }}
                                                </small>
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
                                                <p>Apakah Anda yakin ingin menghapus catatan ini?</p>
                                                <div class="alert alert-warning">
                                                    <strong>Data yang akan dihapus:</strong><br>
                                                    • Tanggal: {{ date('d/m/Y', strtotime($item->tanggal)) }}<br>
                                                    • Mata Pelajaran: {{ $item->jadwalDetail->mataPelajaranKelas->nama_mapel ?? 'N/A' }}<br>
                                                    • Materi: {{ Str::limit($item->materi, 50) }}
                                                </div>
                                                <p class="text-danger"><small>Aksi ini tidak dapat dibatalkan!</small></p>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                                <form action="{{ route('guru.catatan.destroy', $item->id) }}" method="POST">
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
                                    Menampilkan {{ $catatan->firstItem() }} - {{ $catatan->lastItem() }} dari {{ $catatan->total() }} catatan
                                </p>
                            </div>
                            <div>
                                {{ $catatan->links() }}
                            </div>
                        </div>
                    </div>
                    @else
                    <div class="text-center py-5">
                        <i class="fas fa-clipboard fa-4x text-muted mb-3"></i>
                        <h4 class="text-muted">Belum Ada Catatan</h4>
                        <p class="text-muted mb-4">Anda belum membuat catatan mengajar. Mulai dengan membuat catatan pertama Anda.</p>
                        <a href="{{ route('guru.catatan.create') }}" class="btn btn-primary">
                            <i class="fas fa-plus"></i> Buat Catatan Pertama
                        </a>
                        <a href="{{ route('guru.jadwal') }}" class="btn btn-info ms-2">
                            <i class="fas fa-calendar"></i> Lihat Jadwal Saya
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
    // Inisialisasi tooltip
    document.addEventListener('DOMContentLoaded', function() {
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl)
        });
    });
</script>
@endpush