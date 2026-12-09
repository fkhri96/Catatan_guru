@extends('layouts.app')

@section('content')
@php
    $namaMapel = $catatan->jadwalDetail->mataPelajaranKelas->mataPelajaran->nama_mapel ?? 'Mata Pelajaran';
    $namaKelas = $catatan->jadwalDetail->mataPelajaranKelas->kelas->nama_kelas ?? '-';
    $waktuMulai = !empty($catatan->jadwalDetail->waktu_mulai) ? \Carbon\Carbon::parse($catatan->jadwalDetail->waktu_mulai)->format('H:i') : '-';
    $waktuSelesai = !empty($catatan->jadwalDetail->waktu_selesai) ? \Carbon\Carbon::parse($catatan->jadwalDetail->waktu_selesai)->format('H:i') : '-';
@endphp
<div>
    <div class="cg-page-header">
        <div>
            <h1 class="cg-page-title">{{ $catatan->materi }}</h1>
            <p class="cg-page-subtitle">{{ $namaMapel }} ({{ $namaKelas }}) &middot; {{ date('d/m/Y', strtotime($catatan->tanggal)) }}</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('guru.catatan.edit', $catatan->id) }}" class="cg-btn cg-btn-primary">Edit Catatan</a>
            <a href="{{ route('guru.catatan.index') }}" class="cg-btn cg-btn-secondary">Kembali</a>
        </div>
    </div>

    <section class="cg-metric-strip" aria-label="Ringkasan pertemuan">
        <div class="cg-metric-cell">
            <p class="cg-metric-label">Tanggal</p>
            <p class="cg-metric-value cg-mono" style="font-size: 18px;">{{ date('d/m/Y', strtotime($catatan->tanggal)) }}</p>
            <p class="cg-metric-meta">{{ $catatan->jadwalDetail->hari ?? '-' }}</p>
        </div>
        <div class="cg-metric-cell">
            <p class="cg-metric-label">Waktu</p>
            <p class="cg-metric-value cg-mono" style="font-size: 18px;">{{ $waktuMulai }} - {{ $waktuSelesai }}</p>
            <p class="cg-metric-meta">
                @if (!empty($catatan->jadwalDetail->jam_ke_mulai) && !empty($catatan->jadwalDetail->jam_ke_selesai))
                    Jam ke {{ $catatan->jadwalDetail->jam_ke_mulai }}-{{ $catatan->jadwalDetail->jam_ke_selesai }}
                @else
                    Sesi mengajar
                @endif
            </p>
        </div>
        <div class="cg-metric-cell">
            <p class="cg-metric-label">Kelas</p>
            <p class="cg-metric-value" style="font-size: 18px;">{{ $namaKelas }}</p>
            <p class="cg-metric-meta">{{ $namaMapel }}</p>
        </div>
        <div class="cg-metric-cell">
            <p class="cg-metric-label">Kehadiran Siswa</p>
            <p class="cg-metric-value" style="font-size: 18px;">
                {{ $catatan->kehadiran_siswa !== null ? $catatan->kehadiran_siswa . ' siswa' : 'Belum diisi' }}
            </p>
            <p class="cg-metric-meta">Jumlah hadir tercatat</p>
        </div>
    </section>

    <div class="row g-4">
        <div class="col-lg-7">
            <section class="cg-panel h-100" aria-labelledby="heading-keterangan-catatan">
                <div class="cg-panel-header">
                    <h2 class="cg-panel-title" id="heading-keterangan-catatan">Keterangan & Pencapaian Pembelajaran</h2>
                </div>
                <div class="cg-panel-body">
                    @if ($catatan->keterangan)
                        <p class="mb-0" style="white-space: pre-line;">{{ $catatan->keterangan }}</p>
                    @else
                        <p class="mb-0" style="color: var(--cg-body);">Tidak ada keterangan tambahan untuk pertemuan ini.</p>
                    @endif
                </div>
            </section>
        </div>

        <div class="col-lg-5">
            <section class="cg-panel h-100" aria-labelledby="heading-tugas-catatan">
                <div class="cg-panel-header">
                    <h2 class="cg-panel-title" id="heading-tugas-catatan">Tugas yang Diberikan</h2>
                </div>
                <div class="cg-panel-body">
                    @if ($catatan->tugas)
                        <p class="mb-0" style="white-space: pre-line;">{{ $catatan->tugas }}</p>
                    @else
                        <p class="mb-0" style="color: var(--cg-body);">Tidak ada tugas yang diberikan pada pertemuan ini.</p>
                    @endif
                </div>
            </section>
        </div>
    </div>

    <p class="mt-3 mb-0" style="font-size: 12px; color: var(--cg-body);">
        Dibuat: {{ $catatan->created_at->format('d/m/Y H:i') }}
        @if ($catatan->updated_at != $catatan->created_at)
            &middot; Diperbarui: {{ $catatan->updated_at->format('d/m/Y H:i') }}
        @endif
    </p>
</div>
@endsection
