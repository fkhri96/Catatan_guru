@extends('layouts.app')

@section('content')
<div>
    <div class="cg-page-header">
        <div>
            <h1 class="cg-page-title">Absensi Siswa</h1>
            <p class="cg-page-subtitle">Pilih kelas untuk mencatat kehadiran {{ now()->locale('id')->translatedFormat('l, j F Y') }}.</p>
        </div>
        <a href="{{ route('guru.absensi.rekap') }}" class="cg-btn cg-btn-secondary">Rekap Absensi</a>
    </div>

    <section class="cg-panel" aria-labelledby="heading-pilih-kelas">
        <div class="cg-panel-header">
            <h2 class="cg-panel-title" id="heading-pilih-kelas">Daftar kelas</h2>
            <span style="font-size: 14px; color: var(--cg-body);">{{ $absensiHariIni->count() }} dari {{ $kelas->count() }} kelas sudah diisi hari ini</span>
        </div>

        @forelse ($kelas as $k)
            @php $absen = $absensiHariIni->get($k->id); @endphp
            <div class="cg-list-row">
                <div style="min-width: 0; flex: 1 1 240px;">
                    <div class="d-flex flex-wrap align-items-center gap-2">
                        <span style="font-weight: 600; font-size: 16px;">{{ $k->nama_kelas }}</span>
                        @if ($kelasTerjadwal->contains($k->id))
                            <span class="cg-status-badge cg-status-info">Anda mengajar hari ini</span>
                        @endif
                    </div>
                    <div style="font-size: 14px; color: var(--cg-body);">
                        {{ $k->murids_count }} murid{{ $k->wali_kelas ? ', wali kelas ' . $k->wali_kelas : '' }}, tahun ajaran {{ $k->tahun_ajaran }}
                    </div>
                    @if ($absen)
                        <div class="cg-check is-done mt-1"><i class="fas fa-check" aria-hidden="true"></i> {{ $absen->hadir }} dari {{ $absen->tercatat }} hadir</div>
                    @endif
                </div>
                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('guru.absensi.rekap', ['kelas_id' => $k->id]) }}" class="cg-btn cg-btn-secondary" aria-label="Rekap absensi {{ $k->nama_kelas }}">Rekap</a>
                    <a href="{{ route('guru.absensi.form', $k->id) }}"
                       class="cg-btn {{ $absen || $k->murids_count === 0 ? 'cg-btn-secondary' : 'cg-btn-primary' }}"
                       aria-label="{{ $absen ? 'Ubah' : 'Isi' }} absensi {{ $k->nama_kelas }}">{{ $absen ? 'Ubah Absensi' : 'Isi Absensi' }}</a>
                </div>
            </div>
        @empty
            <div class="cg-empty-state">
                <h3>Belum ada kelas tersedia</h3>
                <p>Data kelas belum ditambahkan oleh admin sekolah. Hubungi admin agar kelas dan daftar murid dapat diinput.</p>
                <a href="{{ route('guru.dashboard') }}" class="cg-btn cg-btn-secondary">Kembali ke Dashboard</a>
            </div>
        @endforelse
    </section>
</div>
@endsection
