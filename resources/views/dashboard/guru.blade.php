@extends('layouts.app')

@section('content')
@php
    $guruNama = Auth::user()->nama ?? Auth::user()->name ?? 'Guru';
@endphp
<div>
    <div class="cg-page-header">
        <div>
            <h1 class="cg-page-title">Selamat datang, {{ $guruNama }}</h1>
            <p class="cg-page-subtitle">
                {{ $hariSekarang }}, {{ \Carbon\Carbon::now()->format('d/m/Y') }} &middot;
                <span class="cg-mono">{{ \Carbon\Carbon::now()->format('H:i') }} WIB</span>
            </p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('guru.absensi.kelas') }}" class="cg-btn cg-btn-secondary">Input Absensi</a>
            <a href="{{ route('guru.catatan.create') }}" class="cg-btn cg-btn-primary">Buat Catatan</a>
        </div>
    </div>

    <section class="cg-metric-strip" aria-label="Ringkasan kegiatan mengajar">
        <div class="cg-metric-cell">
            <p class="cg-metric-label">Total Kelas</p>
            <p class="cg-metric-value">{{ $totalKelas }}</p>
            <p class="cg-metric-meta">Kelas tersedia</p>
        </div>
        <div class="cg-metric-cell">
            <p class="cg-metric-label">Jadwal Anda</p>
            <p class="cg-metric-value">{{ $totalJadwal }}</p>
            <p class="cg-metric-meta">Sesi per minggu</p>
        </div>
        <div class="cg-metric-cell">
            <p class="cg-metric-label">Absensi Hari Ini</p>
            <p class="cg-metric-value">{{ $absenHariIni }}</p>
            <p class="cg-metric-meta">Data kehadiran tercatat</p>
        </div>
        <div class="cg-metric-cell">
            <p class="cg-metric-label">Catatan Hari Ini</p>
            <p class="cg-metric-value">{{ $catatanHariIni }}</p>
            <p class="cg-metric-meta">Catatan mengajar dibuat</p>
        </div>
    </section>

    <div class="row g-4">
        <div class="col-lg-7">
            <section class="cg-panel h-100" aria-labelledby="heading-jadwal-hari-ini">
                <div class="cg-panel-header">
                    <h2 class="cg-panel-title" id="heading-jadwal-hari-ini">Jadwal Hari Ini ({{ $hariSekarang }})</h2>
                    <a href="{{ route('guru.jadwal') }}" class="cg-btn cg-btn-secondary cg-btn-sm">Semua Jadwal</a>
                </div>

                @if ($jadwalHariIni->count() > 0)
                    <div>
                        @foreach ($jadwalHariIni as $jadwal)
                            @php
                                $namaMapel = $jadwal->mataPelajaranKelas->mataPelajaran->nama_mapel ?? 'Mata Pelajaran';
                                $namaKelas = $jadwal->mataPelajaranKelas->kelas->nama_kelas ?? '-';
                            @endphp
                            <div class="cg-list-row">
                                <div>
                                    <div style="font-weight: 600; font-size: 14px; color: var(--cg-ink);">
                                        {{ $namaMapel }}
                                    </div>
                                    <div class="mt-1" style="font-size: 12px; color: var(--cg-body);">
                                        <span class="cg-mono">
                                            {{ \Carbon\Carbon::parse($jadwal->waktu_mulai)->format('H:i') }} - {{ \Carbon\Carbon::parse($jadwal->waktu_selesai)->format('H:i') }}
                                        </span>
                                        @if ($jadwal->jam_ke_mulai && $jadwal->jam_ke_selesai)
                                            <span class="cg-status-badge cg-status-neutral ms-2">
                                                Jam ke {{ $jadwal->jam_ke_mulai }}-{{ $jadwal->jam_ke_selesai }}
                                            </span>
                                        @endif
                                    </div>
                                    <div class="mt-1" style="font-size: 12px; color: var(--cg-body);">
                                        Kelas: {{ $namaKelas }}
                                    </div>
                                </div>
                                <div class="d-flex flex-wrap gap-1">
                                    <a href="{{ route('guru.catatan.create.withjadwal', $jadwal->id) }}"
                                       class="cg-btn cg-btn-primary cg-btn-sm">
                                        Isi Catatan
                                    </a>
                                    @if (!empty($jadwal->mataPelajaranKelas->kelas_id))
                                        <a href="{{ route('guru.absensi.form', $jadwal->mataPelajaranKelas->kelas_id) }}"
                                           class="cg-btn cg-btn-secondary cg-btn-sm">
                                            Absensi
                                        </a>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="cg-empty-state">
                        <h3>Tidak ada jadwal hari ini</h3>
                        <p>Anda tidak memiliki sesi mengajar pada hari {{ $hariSekarang }}. Buka jadwal mingguan untuk melihat sesi lainnya.</p>
                        <a href="{{ route('guru.jadwal') }}" class="cg-btn cg-btn-secondary">Lihat Jadwal Mingguan</a>
                    </div>
                @endif
            </section>
        </div>

        <div class="col-lg-5">
            <section class="cg-panel h-100" aria-labelledby="heading-absensi-terbaru">
                <div class="cg-panel-header">
                    <h2 class="cg-panel-title" id="heading-absensi-terbaru">Absensi Terbaru</h2>
                    <a href="{{ route('guru.absensi.kelas') }}" class="cg-btn cg-btn-secondary cg-btn-sm">Buka Absensi</a>
                </div>

                @if ($absensiTerbaru->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th scope="col">Tanggal</th>
                                    <th scope="col">Murid</th>
                                    <th scope="col">Kelas</th>
                                    <th scope="col">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($absensiTerbaru as $a)
                                    @php
                                        $badgeClass = [
                                            'hadir' => 'cg-status-success',
                                            'sakit' => 'cg-status-warning',
                                            'izin'  => 'cg-status-info',
                                            'alpa'  => 'cg-status-danger',
                                        ][$a->status] ?? 'cg-status-neutral';
                                    @endphp
                                    <tr>
                                        <td class="cg-mono">{{ date('d/m/Y', strtotime($a->tanggal)) }}</td>
                                        <td>{{ $a->murid->nama ?? '-' }}</td>
                                        <td>{{ $a->kelas->nama_kelas ?? '-' }}</td>
                                        <td>
                                            <span class="cg-status-badge {{ $badgeClass }}">
                                                {{ ucfirst($a->status) }}
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="cg-empty-state">
                        <h3>Belum ada data absensi</h3>
                        <p>Riwayat absensi terbaru akan muncul setelah Anda mencatat kehadiran kelas.</p>
                        <a href="{{ route('guru.absensi.kelas') }}" class="cg-btn cg-btn-primary">Catat Absensi</a>
                    </div>
                @endif
            </section>
        </div>
    </div>
</div>
@endsection
