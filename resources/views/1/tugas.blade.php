@extends('layouts.app') {{-- sesuaikan jika pakai layout lain --}}

@section('content')
<div class="container">
    <h3 class="mb-4">📋 Detail Tugas Saya</h3>

    @forelse ($tugas as $item)
        <div class="card mb-3 shadow-sm">
            <div class="card-body">
                <p><strong>Deskripsi:</strong> {{ $item->deskripsi ?? '-' }}</p>
                <p><strong>Mulai:</strong>
                    <span class="badge bg-info text-white">
                        {{ \Carbon\Carbon::parse($item->tanggal_mulai)->format('d M Y') }}
                    </span>
                </p>
                <p><strong>Selesai:</strong>
                    <span class="badge bg-success text-white">
                        {{ \Carbon\Carbon::parse($item->tanggal_selesai)->format('d M Y') }}
                    </span>
                </p>
            </div>
        </div>
    @empty
        <div class="alert alert-info">
            Tidak ada tugas saat ini.
        </div>
    @endforelse
</div>
@endsection
 