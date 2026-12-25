@extends('layouts.app')

@section('content')
@php
    $jam = now()->hour;
    $sapaan = match (true) {
        $jam < 11 => 'Selamat pagi',
        $jam < 15 => 'Selamat siang',
        $jam < 18 => 'Selamat sore',
        default => 'Selamat malam',
    };
    $belumLengkap = $sesi->filter(fn ($s) => $s->status !== 'nanti' && (!$s->catatan || !$s->absensi))->count();
    $labelStatus = ['nanti' => 'Nanti', 'berlangsung' => 'Sedang berlangsung', 'selesai' => 'Selesai'];
@endphp
<div>
    <div class="cg-page-header">
        <div>
            <h1 class="cg-page-title">{{ $sapaan }}, {{ $user->nama }}</h1>
            <p class="cg-page-subtitle">
                @if ($sesi->isEmpty())
                    Tidak ada jadwal mengajar hari ini.
                @elseif ($belumLengkap > 0)
                    {{ $sesi->count() }} sesi mengajar hari ini, {{ $belumLengkap }} belum lengkap catatan atau absensinya.
                @else
                    {{ $sesi->count() }} sesi mengajar hari ini.
                @endif
            </p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('guru.absensi.rekap') }}" class="cg-btn cg-btn-secondary">Rekap Absensi</a>
            <a href="{{ route('guru.catatan.create') }}" class="cg-btn cg-btn-secondary">Buat Catatan</a>
        </div>
    </div>

    <section class="cg-spot" aria-labelledby="judul-fokus">
        <div class="cg-spot-inner">
            @if ($fokus)
                <div>
                    <p class="cg-spot-state" id="cg-spot-state">
                        @if ($fokus->status === 'berlangsung')
                            Sedang berlangsung, sisa {{ (int) ceil(now()->diffInMinutes($fokus->selesai)) }} menit
                        @else
                            Sesi berikutnya, mulai {{ $fokus->mulai->format('H.i') }}
                        @endif
                    </p>
                    <h2 class="cg-spot-title" id="judul-fokus">{{ $fokus->mapel }}, {{ $fokus->kelas }}</h2>
                    <p class="cg-spot-meta">
                        {{ $fokus->mulai->format('H.i') }} sampai {{ $fokus->selesai->format('H.i') }}@if ($fokus->jamKe), jam ke {{ $fokus->jamKe }}@endif, {{ $fokus->jumlahMurid }} siswa
                    </p>
                </div>
                <div class="cg-spot-actions">
                    @if ($fokus->kelasId)
                        <a href="{{ route('guru.absensi.form', $fokus->kelasId) }}"
                           class="cg-btn cg-btn-lg {{ $fokus->absensi ? 'cg-btn-secondary' : 'cg-btn-primary' }}">
                            {{ $fokus->absensi ? 'Ubah Absensi' : 'Isi Absensi' }}
                        </a>
                    @endif
                    @if ($fokus->catatan)
                        <a href="{{ route('guru.catatan.edit', $fokus->catatan->id) }}" class="cg-btn cg-btn-lg cg-btn-secondary">Ubah Catatan</a>
                    @else
                        <a href="{{ route('guru.catatan.create.withjadwal', $fokus->id) }}"
                           class="cg-btn cg-btn-lg {{ $fokus->absensi || !$fokus->kelasId ? 'cg-btn-primary' : 'cg-btn-secondary' }}">Isi Catatan</a>
                    @endif
                </div>
            @else
                <div>
                    <p class="cg-spot-state">
                        {{ $sesi->isEmpty() ? "Hari {$hariSekarang} tanpa jadwal" : 'Semua sesi hari ini sudah selesai' }}
                    </p>
                    @if ($sesiBerikutnya)
                        <h2 class="cg-spot-title" id="judul-fokus">{{ $sesiBerikutnya->mapel }}, {{ $sesiBerikutnya->kelas }}</h2>
                        <p class="cg-spot-meta">
                            Jadwal Anda berikutnya: {{ $sesiBerikutnya->tanggal->copy()->locale('id')->translatedFormat('l, j F') }} pukul {{ str_replace(':', '.', $sesiBerikutnya->jam) }}
                        </p>
                    @else
                        <h2 class="cg-spot-title" id="judul-fokus">Belum ada jadwal mengajar</h2>
                        <p class="cg-spot-meta">Jadwal diatur oleh admin sekolah. Hubungi admin bila seharusnya sudah ada.</p>
                    @endif
                </div>
                <div class="cg-spot-actions">
                    <a href="{{ route('guru.jadwal') }}" class="cg-btn cg-btn-lg cg-btn-secondary">Lihat Jadwal Mingguan</a>
                </div>
            @endif
        </div>
        @if ($fokus)
            <div class="cg-spot-track" aria-hidden="true">
                <div class="cg-spot-fill" id="cg-spot-fill"
                     data-mulai="{{ $fokus->mulai->getTimestampMs() }}"
                     data-selesai="{{ $fokus->selesai->getTimestampMs() }}"></div>
            </div>
        @endif
    </section>

    <div class="row g-4">
        <div class="col-xl-8">
            <section class="cg-panel" aria-labelledby="heading-jadwal-hari-ini">
                <div class="cg-panel-header">
                    <h2 class="cg-panel-title" id="heading-jadwal-hari-ini">Jadwal hari ini</h2>
                    <a href="{{ route('guru.jadwal') }}" class="cg-btn cg-btn-secondary cg-btn-sm">Semua Jadwal</a>
                </div>

                @forelse ($sesi as $s)
                    <article class="cg-session {{ $s->status === 'berlangsung' ? 'is-now' : '' }}">
                        <div class="cg-session-time">
                            {{ $s->mulai->format('H.i') }}
                            <small>{{ $s->selesai->format('H.i') }}</small>
                        </div>
                        <div>
                            <h3 class="cg-session-title">{{ $s->mapel }}</h3>
                            <p class="cg-session-sub">
                                {{ $s->kelas }}@if ($s->jamKe), jam ke {{ $s->jamKe }}@endif, {{ mb_strtolower($labelStatus[$s->status]) }}
                            </p>
                            <ul class="cg-session-checks" aria-label="Kelengkapan sesi">
                                @if ($s->absensi)
                                    <li class="cg-check is-done"><i class="fas fa-check" aria-hidden="true"></i> Absensi {{ $s->absensi->hadir }} dari {{ $s->absensi->tercatat }} hadir</li>
                                @else
                                    <li class="cg-check {{ $s->status === 'nanti' ? '' : 'is-missing' }}">Absensi belum diisi</li>
                                @endif
                                @if ($s->catatan)
                                    <li class="cg-check is-done"><i class="fas fa-check" aria-hidden="true"></i> {{ \Illuminate\Support\Str::limit($s->catatan->materi, 48) }}</li>
                                @else
                                    <li class="cg-check {{ $s->status === 'nanti' ? '' : 'is-missing' }}">Catatan belum diisi</li>
                                @endif
                            </ul>
                        </div>
                        <div class="cg-session-actions">
                            @if ($s->kelasId)
                                <a href="{{ route('guru.absensi.form', $s->kelasId) }}"
                                   class="cg-btn cg-btn-secondary cg-btn-sm"
                                   aria-label="{{ $s->absensi ? 'Ubah' : 'Isi' }} absensi {{ $s->kelas }}">{{ $s->absensi ? 'Ubah Absensi' : 'Isi Absensi' }}</a>
                            @endif
                            @if ($s->catatan)
                                <a href="{{ route('guru.catatan.show', $s->catatan->id) }}"
                                   class="cg-btn cg-btn-secondary cg-btn-sm"
                                   aria-label="Lihat catatan {{ $s->mapel }} {{ $s->kelas }}">Lihat Catatan</a>
                            @else
                                <a href="{{ route('guru.catatan.create.withjadwal', $s->id) }}"
                                   class="cg-btn cg-btn-secondary cg-btn-sm"
                                   aria-label="Isi catatan {{ $s->mapel }} {{ $s->kelas }}">Isi Catatan</a>
                            @endif
                        </div>
                    </article>
                @empty
                    <div class="cg-empty-state">
                        <h3>Tidak ada jadwal hari {{ $hariSekarang }}</h3>
                        <p>Sesi di hari lain bisa dilihat di jadwal mingguan.</p>
                        <a href="{{ route('guru.jadwal') }}" class="cg-btn cg-btn-secondary">Lihat Jadwal Mingguan</a>
                    </div>
                @endforelse
            </section>
        </div>

        <div class="col-xl-4 d-flex flex-column gap-4">
            <section class="cg-panel" aria-labelledby="heading-terlewat">
                <div class="cg-panel-header">
                    <h2 class="cg-panel-title" id="heading-terlewat">Catatan yang terlewat</h2>
                    @if ($catatanTerlewat->isNotEmpty())
                        <span style="font-size: 14px; color: var(--cg-body);">{{ $catatanTerlewat->count() }} sesi</span>
                    @endif
                </div>
                @forelse ($catatanTerlewat->take(4) as $t)
                    <div class="cg-list-row" style="flex-wrap: nowrap;">
                        <div style="min-width: 0;">
                            <div style="font-size: 15px; font-weight: 600;">{{ $t->mapel }}</div>
                            <div style="font-size: 13px; color: var(--cg-body);">{{ $t->kelas }}, {{ $t->tanggal->copy()->locale('id')->translatedFormat('l j M') }} {{ str_replace(':', '.', $t->jam) }}</div>
                        </div>
                        <a href="{{ route('guru.catatan.create.withjadwal', ['jadwal_id' => $t->id, 'tanggal' => $t->tanggal->toDateString()]) }}"
                           class="cg-btn cg-btn-secondary cg-btn-sm" style="flex: none;"
                           aria-label="Isi catatan {{ $t->mapel }} {{ $t->kelas }} tanggal {{ $t->tanggal->format('d/m/Y') }}">Isi</a>
                    </div>
                @empty
                    <div class="cg-empty-state">
                        <h3>Tidak ada yang terlewat</h3>
                        <p class="mb-0">Tidak ada sesi dari tujuh hari terakhir yang menunggu catatan.</p>
                    </div>
                @endforelse
                @if ($catatanTerlewat->isNotEmpty())
                    <p class="cg-panel-note">
                        Dihitung dari jadwal tujuh hari terakhir. Hari libur boleh dilewati.
                    </p>
                @endif
            </section>

            <section class="cg-panel" aria-labelledby="heading-kehadiran">
                <div class="cg-panel-header">
                    <h2 class="cg-panel-title" id="heading-kehadiran">Kehadiran bulan ini</h2>
                </div>
                @forelse ($kelasDiampu as $k)
                    @php
                        $data = $kehadiranBulanIni->get($k->id);
                        $persen = $data ? (int) round($data->hadir / $data->tercatat * 100) : null;
                    @endphp
                    <a class="cg-meter-row" href="{{ route('guru.absensi.rekap', ['kelas_id' => $k->id]) }}">
                        <span class="cg-meter-head">
                            <span>{{ $k->nama_kelas }}</span>
                            <span>{{ $persen === null ? 'Belum ada data' : $persen . '% hadir' }}</span>
                        </span>
                        @if ($persen !== null)
                            <span class="cg-meter d-block" aria-hidden="true"><span style="width: {{ $persen }}%;"></span></span>
                            <span class="cg-meter-note d-block">{{ $data->alpa }} kali alpa tercatat</span>
                        @endif
                    </a>
                @empty
                    <div class="cg-empty-state">
                        <h3>Belum ada kelas yang diampu</h3>
                        <p class="mb-0">Kelas muncul di sini setelah admin membuat jadwal Anda.</p>
                    </div>
                @endforelse
            </section>
        </div>
    </div>
</div>
@endsection

@if ($fokus)
@push('scripts')
<script>
    (function () {
        var fill = document.getElementById('cg-spot-fill');
        var state = document.getElementById('cg-spot-state');
        var start = Number(fill.dataset.mulai);
        var end = Number(fill.dataset.selesai);
        var wasRunning = window.cgNow() >= start;

        function render() {
            var now = window.cgNow();

            // Pergantian sesi mengubah seluruh isi panel, jadi halaman diambil ulang dari server
            if (now >= end + 1000 || (!wasRunning && now >= start + 1000)) {
                window.location.reload();
                return;
            }

            if (now >= start) {
                fill.style.width = Math.min(100, (now - start) / (end - start) * 100) + '%';
                state.textContent = 'Sedang berlangsung, sisa ' + Math.ceil((end - now) / 60000) + ' menit';
            } else {
                var minutes = Math.ceil((start - now) / 60000);
                if (minutes <= 60) {
                    state.textContent = 'Sesi berikutnya, mulai ' + minutes + ' menit lagi';
                }
            }
            setTimeout(render, 5000);
        }
        render();
    })();
</script>
@endpush
@endif
