@extends('layouts.app')

@section('content')
@php
    $sesiLewat = $sesi->where('status', '!=', 'nanti');
    $catatanTerisi = $sesi->filter(fn ($s) => $s->catatan)->count();
    $kelasSudahAbsen = $kelas->filter(fn ($k) => $absensiHariIni->has($k->id))->count();
    $adaKekurangan = $kelasTanpaMurid->isNotEmpty() || $kelasTanpaWali->isNotEmpty() || $guruTanpaJadwal->isNotEmpty();
@endphp
<div>
    <div class="cg-page-header">
        <div>
            <h1 class="cg-page-title">Dashboard Admin</h1>
            <p class="cg-page-subtitle">
                @if ($sesi->isEmpty())
                    Tidak ada jadwal mengajar di hari {{ $hariSekarang }}.
                @else
                    Hari ini {{ $sesi->count() }} sesi mengajar, {{ $catatanTerisi }} sudah punya catatan. Absensi masuk dari {{ $kelasSudahAbsen }} dari {{ $kelas->count() }} kelas.
                @endif
            </p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('kelas.create') }}" class="cg-btn cg-btn-secondary">Tambah Kelas</a>
            <a href="{{ route('user.create') }}" class="cg-btn cg-btn-primary">Tambah User</a>
        </div>
    </div>

    <ul class="cg-counts" aria-label="Jumlah data sekolah">
        <li><a href="{{ route('user.index') }}"><strong>{{ $jumlahGuru }}</strong> <span>guru</span></a></li>
        <li><a href="{{ route('user.index') }}"><strong>{{ $jumlahAdmin }}</strong> <span>admin</span></a></li>
        <li><a href="{{ route('kelas.index') }}"><strong>{{ $kelas->count() }}</strong> <span>kelas</span></a></li>
        <li><a href="{{ route('kelas.index') }}"><strong>{{ $jumlahMurid }}</strong> <span>murid</span></a></li>
        <li><a href="{{ route('admin.mapel.index') }}"><strong>{{ $jumlahMapel }}</strong> <span>mata pelajaran</span></a></li>
    </ul>

    <div class="row g-4">
        <div class="col-xl-8 d-flex flex-column gap-4">
            <section class="cg-panel" aria-labelledby="heading-pantau">
                <div class="cg-panel-header">
                    <h2 class="cg-panel-title" id="heading-pantau">Kegiatan mengajar hari ini</h2>
                    <a href="{{ route('admin.jadwal.index', ['hari' => $hariSekarang]) }}" class="cg-btn cg-btn-secondary cg-btn-sm">Buka Jadwal {{ $hariSekarang }}</a>
                </div>

                @forelse ($sesi as $s)
                    <article class="cg-session {{ $s->status === 'berlangsung' ? 'is-now' : '' }}">
                        <div class="cg-session-time">
                            {{ $s->mulai->format('H.i') }}
                            <small>{{ $s->selesai->format('H.i') }}</small>
                        </div>
                        <div style="grid-column: span 2;">
                            <h3 class="cg-session-title">{{ $s->mapel }}, {{ $s->kelas }}</h3>
                            <p class="cg-session-sub">{{ $s->guru }}</p>
                            <ul class="cg-session-checks" aria-label="Kelengkapan sesi">
                                @if ($s->absensi)
                                    <li class="cg-check is-done"><i class="fas fa-check" aria-hidden="true"></i> Absensi {{ $s->absensi->hadir }} dari {{ $s->absensi->tercatat }} hadir</li>
                                @else
                                    <li class="cg-check {{ $s->status === 'nanti' ? '' : 'is-missing' }}">Absensi belum masuk</li>
                                @endif
                                @if ($s->catatan)
                                    <li class="cg-check is-done"><i class="fas fa-check" aria-hidden="true"></i> Catatan sudah diisi</li>
                                @else
                                    <li class="cg-check {{ $s->status === 'nanti' ? '' : 'is-missing' }}">Catatan belum diisi</li>
                                @endif
                            </ul>
                        </div>
                    </article>
                @empty
                    <div class="cg-empty-state">
                        <h3>Tidak ada jadwal di hari {{ $hariSekarang }}</h3>
                        <p>Kegiatan mengajar muncul di sini sesuai jadwal yang Anda atur.</p>
                        <a href="{{ route('admin.jadwal.index') }}" class="cg-btn cg-btn-secondary">Atur Jadwal</a>
                    </div>
                @endforelse
            </section>
        </div>

        <div class="col-xl-4 d-flex flex-column gap-4">
            <section class="cg-panel" aria-labelledby="heading-lengkapi">
                <div class="cg-panel-header">
                    <h2 class="cg-panel-title" id="heading-lengkapi">Data yang perlu dilengkapi</h2>
                </div>
                @foreach ($kelasTanpaMurid as $k)
                    <div class="cg-list-row" style="flex-wrap: nowrap;">
                        <div>
                            <div style="font-size: 15px; font-weight: 600;">{{ $k->nama_kelas }}</div>
                            <div style="font-size: 13px; color: var(--cg-body);">Belum punya murid, absensi belum bisa diisi</div>
                        </div>
                        <a href="{{ route('murid.create', $k->id) }}" class="cg-btn cg-btn-secondary cg-btn-sm" style="flex: none;" aria-label="Tambah murid di {{ $k->nama_kelas }}">Tambah Murid</a>
                    </div>
                @endforeach
                @foreach ($kelasTanpaWali as $k)
                    <div class="cg-list-row" style="flex-wrap: nowrap;">
                        <div>
                            <div style="font-size: 15px; font-weight: 600;">{{ $k->nama_kelas }}</div>
                            <div style="font-size: 13px; color: var(--cg-body);">Wali kelas belum diisi</div>
                        </div>
                        <a href="{{ route('kelas.edit', $k->id) }}" class="cg-btn cg-btn-secondary cg-btn-sm" style="flex: none;" aria-label="Isi wali kelas {{ $k->nama_kelas }}">Isi Wali</a>
                    </div>
                @endforeach
                @foreach ($guruTanpaJadwal->take(5) as $g)
                    <div class="cg-list-row" style="flex-wrap: nowrap;">
                        <div>
                            <div style="font-size: 15px; font-weight: 600;">{{ $g->nama }}</div>
                            <div style="font-size: 13px; color: var(--cg-body);">Guru belum punya jadwal mengajar</div>
                        </div>
                        <a href="{{ route('admin.jadwal.create') }}" class="cg-btn cg-btn-secondary cg-btn-sm" style="flex: none;" aria-label="Buat jadwal untuk {{ $g->nama }}">Buat Jadwal</a>
                    </div>
                @endforeach
                @if ($guruTanpaJadwal->count() > 5)
                    <p class="cg-panel-note">{{ $guruTanpaJadwal->count() - 5 }} guru lain juga belum punya jadwal.</p>
                @endif
                @unless ($adaKekurangan)
                    <div class="cg-empty-state">
                        <h3>Data sudah lengkap</h3>
                        <p class="mb-0">Setiap kelas punya murid dan wali, dan setiap guru punya jadwal.</p>
                    </div>
                @endunless
            </section>
        </div>

        <div class="col-12">
            <section class="cg-panel" aria-labelledby="heading-daftar-kelas">
                <div class="cg-panel-header">
                    <h2 class="cg-panel-title" id="heading-daftar-kelas">Absensi per kelas hari ini</h2>
                    <a href="{{ route('kelas.index') }}" class="cg-btn cg-btn-secondary cg-btn-sm">Kelola Semua Kelas</a>
                </div>

                @if ($kelas->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th scope="col">Kelas</th>
                                    <th scope="col">Wali Kelas</th>
                                    <th scope="col">Absensi Hari Ini</th>
                                    <th scope="col">Murid</th>
                                    <th scope="col" class="text-end">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($kelas as $k)
                                    @php $absen = $absensiHariIni->get($k->id); @endphp
                                    <tr>
                                        <td style="font-weight: 600;">{{ $k->nama_kelas }}</td>
                                        <td>{{ $k->wali_kelas ?: '-' }}</td>
                                        <td>
                                            @if ($absen)
                                                {{ $absen->hadir }} dari {{ $absen->tercatat }} hadir
                                            @else
                                                <span style="color: var(--cg-body);">Belum masuk</span>
                                            @endif
                                        </td>
                                        <td>{{ $k->murids_count }}</td>
                                        <td class="text-end">
                                            <a href="{{ route('kelas.show', $k->id) }}" class="cg-btn cg-btn-secondary cg-btn-sm" aria-label="Lihat murid {{ $k->nama_kelas }}">Lihat Murid</a>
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
    </div>
</div>
@endsection
