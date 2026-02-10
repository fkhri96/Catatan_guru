@extends('layouts.app')

@section('title', 'Kelola Mata Pelajaran')

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="card mb-4">
                <div class="card-header pb-0">
                    <div class="d-flex justify-content-between align-items-center">
                        <h6>Daftar Mata Pelajaran per Kelas</h6>
                        <a href="{{ route('admin.mapel.create') }}" class="btn btn-sm btn-primary">
                            <i class="fas fa-plus"></i> Tambah Mata Pelajaran
                        </a>
                    </div>
                </div>
                
                <div class="card-body px-0 pt-0 pb-2">
                    @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show mx-3" role="alert">
                        <strong>Sukses!</strong> {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                    @endif
                    
                    @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show mx-3" role="alert">
                        <strong>Error!</strong> {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                    @endif
                    
                    @if($mapel->count() > 0)
                    <div class="table-responsive p-0">
                        <table class="table align-items-center mb-0">
                            <thead>
                                <tr>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Mata Pelajaran</th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Kelas</th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Ruangan</th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Semester</th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Total Jadwal</th>
                                    <th class="text-secondary opacity-7"></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($mapel as $item)
                                <tr>
                                    <td>
                                        <div class="d-flex px-2 py-1">
                                            <div class="d-flex flex-column justify-content-center">
                                                <h6 class="mb-0 text-sm">{{ $item->nama_mapel }}</h6>
                                                <p class="text-xs text-secondary mb-0">
                                                    ID: {{ $item->id }}
                                                </p>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge bg-gradient-info">
                                            {{ $item->kelas }}
                                        </span>
                                    </td>
                                    <td>
                                        <p class="text-sm font-weight-bold mb-0">{{ $item->ruangan }}</p>
                                    </td>
                                    <td>
                                        @if($item->semester)
                                        <span class="badge bg-gradient-{{ $item->semester == 'Ganjil' ? 'primary' : 'success' }}">
                                            {{ $item->semester }}
                                        </span>
                                        @else
                                        <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge bg-gradient-{{ $item->jadwalDetails->count() > 0 ? 'success' : 'secondary' }}">
                                            {{ $item->jadwalDetails->count() }} jadwal
                                        </span>
                                    </td>
                                    <td class="align-middle">
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('admin.jadwal.index', ['mapel_id' => $item->id]) }}" 
                                               class="btn btn-sm btn-info"
                                               data-bs-toggle="tooltip" title="Lihat Jadwal">
                                                <i class="fas fa-calendar"></i>
                                            </a>
                                            <a href="{{ route('admin.mapel.edit', $item->id) }}" 
                                               class="btn btn-sm btn-warning"
                                               data-bs-toggle="tooltip" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <button type="button" class="btn btn-sm btn-danger" 
                                                    data-bs-toggle="modal" 
                                                    data-bs-target="#deleteModal{{ $item->id }}"
                                                    data-bs-toggle="tooltip" title="Hapus">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>

                                <!-- Modal Delete -->
                                <div class="modal fade" id="deleteModal{{ $item->id }}" tabindex="-1">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header bg-gradient-danger text-white">
                                                <h5 class="modal-title">Konfirmasi Hapus</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <p>Apakah Anda yakin ingin menghapus mata pelajaran ini?</p>
                                                <div class="alert alert-warning">
                                                    <strong>Data yang akan dihapus:</strong><br>
                                                    • {{ $item->nama_mapel }}<br>
                                                    • Kelas: {{ $item->kelas }}<br>
                                                    • Ruangan: {{ $item->ruangan }}
                                                </div>
                                                @if($item->jadwalDetails->count() > 0)
                                                <div class="alert alert-danger">
                                                    <i class="fas fa-exclamation-triangle"></i>
                                                    <strong>Peringatan!</strong> Mata pelajaran ini memiliki 
                                                    {{ $item->jadwalDetails->count() }} jadwal terkait.
                                                    Penghapusan akan gagal jika ada jadwal aktif.
                                                </div>
                                                @endif
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                                <form action="{{ route('admin.mapel.destroy', $item->id) }}" method="POST">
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
                                    Total: {{ $mapel->count() }} mata pelajaran
                                </p>
                            </div>
                            <div>
                                <!-- Jika menggunakan pagination -->
                                {{-- {{ $mapel->links() }} --}}
                            </div>
                        </div>
                    </div>
                    @else
                    <div class="text-center py-5">
                        <i class="fas fa-book fa-4x text-muted mb-3"></i>
                        <h4 class="text-muted">Belum Ada Mata Pelajaran</h4>
                        <p class="text-muted mb-4">Mulai dengan menambahkan mata pelajaran untuk setiap kelas.</p>
                        <a href="{{ route('admin.mapel.create') }}" class="btn btn-primary">
                            <i class="fas fa-plus"></i> Tambah Mata Pelajaran Pertama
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