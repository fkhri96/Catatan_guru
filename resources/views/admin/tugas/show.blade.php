@extends('layoauts.app') {{-- Perbaikan di sini --}}

@section('content')
    <h1 class="h3 mb-4 text-gray-800">
        <i class="fas fa-list-alt me-2"></i> Detail Tugas
    </h1>

    <div class="card shadow p-4">
        <div class="card-body">
            <div class="mb-3">
                <strong>ID User:</strong>
                <span>{{ $tugas->user_id ?? '-' }}</span> {{-- Tambahkan ?? --}}
            </div>
            <div class="mb-3">
                <strong>Nama Tugas:</strong>
                <span>{{ $tugas->nama_tugas ?? '-' }}</span> {{-- Tambahkan ?? --}}
            </div>
            <div class="mb-3">
                <strong>Deskripsi:</strong>
                <span>{{ $tugas->deskripsi ?? '-' }}</span> {{-- Tambahkan ?? --}}
            </div>
            <div class="mb-3">
                <strong>Tanggal Mulai:</strong>
                <span>{{ $tugas->tanggal_mulai ? \Carbon\Carbon::parse($tugas->tanggal_mulai)->format('d F Y') : '-' }}</span>
            </div>
            <div class="mb-3">
                <strong>Tanggal Selesai:</strong>
                <span>{{ $tugas->tanggal_selesai ? \Carbon\Carbon::parse($tugas->tanggal_selesai)->format('d F Y') : '-' }}</span>
            </div>
            <div class="mb-3">
                <strong>Status:</strong>
                <span>{{ $tugas->status ?? '-' }}</span> {{-- Tambahkan ?? --}}
            </div>
        </div>

        <div class="card-footer bg-white">
            <a href="{{ url()->previous() }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-1"></i> Kembali
            </a>
        </div>
    </div>
@endsection
