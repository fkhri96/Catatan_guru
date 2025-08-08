@extends('layoauts.app')

@section('content')
<div class="container-fluid py-4 bg-gray-50 min-h-screen">
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm rounded-xl">
                <div class="card-header bg-primary text-white py-4 d-flex align-items-center">
                    <i class="fas fa-tasks fa-2x me-3"></i>
                    <h1 class="h4 font-weight-bold mb-0 text-white">DAFTAR TUGAS</h1>
                </div>
                <div class="card-body p-0">
                    <ul class="list-group list-group-flush">
                        @forelse($tugas as $item)
                            <li class="list-group-item d-flex justify-content-between align-items-center py-3 px-4">
                                <div>
                                    <h5 class="mb-1">{{ $item->judul }}</h5>
                                    <small class="text-muted">Deadline: {{ \Carbon\Carbon::parse($item->deadline)->format('d F Y') }}</small>
                                </div>
                                <a href="{{ route('siswa.tugas.kirim', $item->id) }}" class="btn btn-primary btn-sm text-white">
                                    <i class="fas fa-paper-plane me-1"></i> Kirim Tugas
                                </a>
                            </li>
                        @empty
                            <li class="list-group-item text-center text-muted py-4">
                                Tidak ada tugas yang ditemukan.
                            </li>
                        @endforelse
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
