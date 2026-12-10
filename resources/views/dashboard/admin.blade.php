@extends('layouts.app')

@section('content')
<div>
    <div class="cg-page-header">
        <div>
            <h1 class="cg-page-title">Dashboard Admin</h1>
            <p class="cg-page-subtitle">Ringkasan pengguna, kelas, dan data murid sekolah.</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('kelas.create') }}" class="cg-btn cg-btn-secondary">Tambah Kelas</a>
            <a href="{{ route('user.create') }}" class="cg-btn cg-btn-primary">Tambah User</a>
        </div>
    </div>

    <section class="cg-metric-strip" aria-label="Ringkasan data sekolah">
        <div class="cg-metric-cell">
            <p class="cg-metric-label">Total User</p>
            <p class="cg-metric-value">{{ $jumlahUser }}</p>
            <p class="cg-metric-meta">Seluruh akun terdaftar</p>
        </div>
        <div class="cg-metric-cell">
            <p class="cg-metric-label">Admin</p>
            <p class="cg-metric-value">{{ $jumlahAdmin }}</p>
            <p class="cg-metric-meta">Pengelola sistem</p>
        </div>
        <div class="cg-metric-cell">
            <p class="cg-metric-label">Guru</p>
            <p class="cg-metric-value">{{ $jumlahGuru }}</p>
            <p class="cg-metric-meta">Pengajar aktif</p>
        </div>
        @isset($jumlahKelas)
        <div class="cg-metric-cell">
            <p class="cg-metric-label">Total Kelas</p>
            <p class="cg-metric-value">{{ $jumlahKelas }}</p>
            <p class="cg-metric-meta">Rombongan belajar</p>
        </div>
        @endisset
        @isset($jumlahMurid)
        <div class="cg-metric-cell">
            <p class="cg-metric-label">Total Murid</p>
            <p class="cg-metric-value">{{ $jumlahMurid }}</p>
            <p class="cg-metric-meta">Siswa terdaftar</p>
        </div>
        @endisset
    </section>

    <section class="cg-panel" aria-labelledby="heading-daftar-kelas">
        <div class="cg-panel-header">
            <h2 class="cg-panel-title" id="heading-daftar-kelas">Daftar Kelas</h2>
            <a href="{{ route('kelas.index') }}" class="cg-btn cg-btn-secondary cg-btn-sm">Kelola Semua Kelas</a>
        </div>

        @if ($kelas->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th scope="col">Nama Kelas</th>
                            <th scope="col">Jumlah Murid</th>
                            <th scope="col" class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($kelas as $k)
                            @php
                                $muridCount = $k->murids_count ?? $k->murid_count ?? 0;
                            @endphp
                            <tr>
                                <td style="font-weight: 500;">{{ $k->nama_kelas }}</td>
                                <td class="cg-mono">{{ $muridCount }} siswa</td>
                                <td class="text-end">
                                    <a href="{{ route('kelas.show', $k->id) }}" class="cg-btn cg-btn-secondary cg-btn-sm">
                                        Lihat Murid
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="cg-empty-state">
                <h3>Belum ada data kelas</h3>
                <p>Tambahkan kelas pertama agar data murid dan jadwal mengajar dapat diatur.</p>
                <a href="{{ route('kelas.create') }}" class="cg-btn cg-btn-primary">Tambah Kelas Pertama</a>
            </div>
        @endif
    </section>
</div>
@endsection
