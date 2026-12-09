@extends('layouts.app')

@section('content')
@php
    $totalSesi = collect($jadwalPerHari)->flatten(1)->count();
@endphp
<div>
    <div class="cg-page-header">
        <div>
            <h1 class="cg-page-title">Jadwal Mengajar</h1>
            <p class="cg-page-subtitle">{{ $user->nama }} &middot; {{ count($jadwalPerHari) }} hari mengajar ({{ $totalSesi }} sesi per minggu).</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('guru.absensi.kelas') }}" class="cg-btn cg-btn-secondary">Absensi Siswa</a>
            <a href="{{ route('guru.catatan.create') }}" class="cg-btn cg-btn-primary">Buat Catatan</a>
        </div>
    </div>

    @if (!empty($jadwalPerHari))
        <div class="d-flex flex-column gap-4">
            @foreach (['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'] as $hari)
                @if (isset($jadwalPerHari[$hari]) && count($jadwalPerHari[$hari]) > 0)
                    <section class="cg-panel" aria-labelledby="hari-{{ strtolower($hari) }}">
                        <div class="cg-panel-header">
                            <h2 class="cg-panel-title" id="hari-{{ strtolower($hari) }}">{{ $hari }}</h2>
                            <span class="cg-status-badge cg-status-neutral">{{ count($jadwalPerHari[$hari]) }} sesi</span>
                        </div>
                        <div>
                            @foreach ($jadwalPerHari[$hari] as $jadwal)
                                @php
                                    $namaMapel = $jadwal->mataPelajaranKelas->mataPelajaran->nama_mapel ?? 'Mata Pelajaran';
                                    $namaKelas = $jadwal->mataPelajaranKelas->kelas->nama_kelas ?? '-';
                                    $semester = $jadwal->mataPelajaranKelas->semester ?? null;
                                    $kelasId = $jadwal->mataPelajaranKelas->kelas_id ?? null;
                                @endphp
                                <div class="cg-list-row">
                                    <div>
                                        <div style="font-weight: 600; font-size: 14px; color: var(--cg-ink);">
                                            {{ $namaMapel }}
                                            <span style="font-weight: 400; color: var(--cg-body);">({{ $namaKelas }})</span>
                                        </div>
                                        <div class="mt-1 d-flex flex-wrap align-items-center gap-2" style="font-size: 12px; color: var(--cg-body);">
                                            <span class="cg-mono">
                                                {{ \Carbon\Carbon::parse($jadwal->waktu_mulai)->format('H:i') }} - {{ \Carbon\Carbon::parse($jadwal->waktu_selesai)->format('H:i') }}
                                            </span>
                                            @if ($jadwal->jam_ke_mulai && $jadwal->jam_ke_selesai)
                                                <span class="cg-status-badge cg-status-neutral">Jam ke {{ $jadwal->jam_ke_mulai }}-{{ $jadwal->jam_ke_selesai }}</span>
                                            @endif
                                            @if ($semester)
                                                <span>Semester {{ $semester }}</span>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="d-flex flex-wrap gap-2">
                                        <a href="{{ route('guru.catatan.create.withjadwal', $jadwal->id) }}"
                                           class="cg-btn cg-btn-primary cg-btn-sm">
                                            Isi Catatan
                                        </a>
                                        <a href="{{ $kelasId ? route('guru.absensi.form', $kelasId) : route('guru.absensi.kelas') }}"
                                           class="cg-btn cg-btn-secondary cg-btn-sm">
                                            Isi Absensi
                                        </a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </section>
                @endif
            @endforeach
        </div>
    @else
        <div class="cg-panel">
            <div class="cg-empty-state">
                <h3>Belum ada jadwal mengajar</h3>
                <p>Jadwal Anda belum diatur oleh admin sekolah. Hubungi administrator jika jadwal seharusnya sudah tersedia.</p>
                <a href="{{ route('guru.dashboard') }}" class="cg-btn cg-btn-secondary">Kembali ke Dashboard</a>
            </div>
        </div>
    @endif
</div>
@endsection
