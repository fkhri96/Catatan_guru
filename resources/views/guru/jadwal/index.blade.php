@extends('layouts.app')

@section('content')
@php
    $totalSesi = collect($jadwalPerHari)->flatten(1)->count();
@endphp
<div>
    <div class="cg-page-header">
        <div>
            <h1 class="cg-page-title">Jadwal Mengajar</h1>
            <p class="cg-page-subtitle">{{ $totalSesi }} sesi per minggu di {{ count($jadwalPerHari) }} hari mengajar.</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('guru.absensi.kelas') }}" class="cg-btn cg-btn-secondary">Absensi Siswa</a>
            <a href="{{ route('guru.catatan.create') }}" class="cg-btn cg-btn-primary">Buat Catatan</a>
        </div>
    </div>

    @if (!empty($jadwalPerHari))
        <div class="cg-week">
            @foreach (['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'] as $hari)
                @continue(empty($jadwalPerHari[$hari]))
                <section class="cg-panel {{ $hari === $hariSekarang ? 'is-today' : '' }}" aria-labelledby="hari-{{ strtolower($hari) }}">
                    <div class="cg-panel-header">
                        <h2 class="cg-panel-title" id="hari-{{ strtolower($hari) }}">{{ $hari }}{{ $hari === $hariSekarang ? ' (hari ini)' : '' }}</h2>
                        <span style="font-size: 14px; color: var(--cg-body);">{{ count($jadwalPerHari[$hari]) }} sesi</span>
                    </div>
                    @foreach ($jadwalPerHari[$hari] as $jadwal)
                        @php
                            $namaMapel = $jadwal->mataPelajaranKelas->mataPelajaran->nama_mapel ?? 'Mata Pelajaran';
                            $namaKelas = $jadwal->mataPelajaranKelas->kelas->nama_kelas ?? '-';
                            $semester = $jadwal->mataPelajaranKelas->semester ?? null;
                            $kelasId = $jadwal->mataPelajaranKelas->kelas_id ?? null;
                            $rincian = collect([
                                $namaKelas,
                                $jadwal->jam_ke_mulai && $jadwal->jam_ke_selesai ? "jam ke {$jadwal->jam_ke_mulai}-{$jadwal->jam_ke_selesai}" : null,
                                $semester ? "semester " . mb_strtolower($semester) : null,
                            ])->filter()->implode(', ');
                        @endphp
                        <article class="cg-week-item">
                            <p class="cg-session-time mb-1">
                                {{ $jadwal->waktu_mulai->format('H.i') }} sampai {{ $jadwal->waktu_selesai->format('H.i') }}
                            </p>
                            <h3 class="cg-session-title">{{ $namaMapel }}</h3>
                            <p class="cg-session-sub">
                                {{ $rincian }}
                            </p>
                            <div class="cg-session-actions">
                                <a href="{{ $kelasId ? route('guru.absensi.form', $kelasId) : route('guru.absensi.kelas') }}"
                                   class="cg-btn cg-btn-secondary cg-btn-sm"
                                   aria-label="Isi absensi {{ $namaKelas }}">Isi Absensi</a>
                                <a href="{{ route('guru.catatan.create.withjadwal', $jadwal->id) }}"
                                   class="cg-btn cg-btn-secondary cg-btn-sm"
                                   aria-label="Isi catatan {{ $namaMapel }} {{ $namaKelas }}">Isi Catatan</a>
                            </div>
                        </article>
                    @endforeach
                </section>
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
