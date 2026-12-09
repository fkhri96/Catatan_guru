@extends('layouts.app')

@section('content')
<div>
    <div class="cg-page-header">
        <div>
            <h1 class="cg-page-title">Pilih Kelas Absensi</h1>
            <p class="cg-page-subtitle">Pilih kelas untuk mencatat kehadiran siswa hari ini ({{ date('d/m/Y') }}).</p>
        </div>
        <a href="{{ route('guru.dashboard') }}" class="cg-btn cg-btn-secondary">Kembali ke Dashboard</a>
    </div>

    <section class="cg-panel" aria-labelledby="heading-pilih-kelas">
        <div class="cg-panel-header">
            <h2 class="cg-panel-title" id="heading-pilih-kelas">Daftar Kelas</h2>
            <span style="font-size: 12px; color: var(--cg-body);">Total: {{ $kelas->count() }} kelas</span>
        </div>

        @if ($kelas->count() > 0)
            <div>
                @foreach ($kelas as $k)
                    <div class="cg-list-row">
                        <div>
                            <div style="font-weight: 600; font-size: 15px; color: var(--cg-ink);">{{ $k->nama_kelas }}</div>
                            <div style="font-size: 12px; color: var(--cg-body);">
                                Wali kelas: {{ $k->wali_kelas ?? '-' }} &middot;
                                {{ $k->murids_count ?? 0 }} murid &middot;
                                Tahun ajaran {{ $k->tahun_ajaran }}
                            </div>
                        </div>
                        <a href="{{ route('guru.absensi.form', $k->id) }}" class="cg-btn cg-btn-primary">
                            Isi Absensi
                        </a>
                    </div>
                @endforeach
            </div>
        @else
            <div class="cg-empty-state">
                <h3>Belum ada kelas tersedia</h3>
                <p>Data kelas belum ditambahkan oleh admin sekolah. Hubungi admin agar kelas dan daftar murid dapat diinput.</p>
                <a href="{{ route('guru.dashboard') }}" class="cg-btn cg-btn-secondary">Kembali ke Dashboard</a>
            </div>
        @endif
    </section>
</div>
@endsection
