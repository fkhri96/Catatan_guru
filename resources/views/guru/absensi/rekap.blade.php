@extends('layouts.app')

@section('content')
<div>
    <div class="cg-page-header">
        <div>
            <h1 class="cg-page-title">{{ $rekap ? "Rekap Absensi {$rekap->kelas->nama_kelas}" : 'Rekap Absensi' }}</h1>
            @if ($rekap)
                <p class="cg-page-subtitle">
                    {{ $rekap->namaBulan() }}, {{ $rekap->hariTercatat }} hari tercatat{{ $rekap->persenKelas() !== null ? ', rata-rata kehadiran ' . $rekap->persenKelas() . '%' : '' }}
                </p>
            @endif
        </div>
        @if ($rekap && $rekap->hariTercatat > 0)
            <div class="d-flex flex-wrap gap-2 cg-no-print">
                <button type="button" class="cg-btn cg-btn-secondary" id="cetak-rekap">Cetak</button>
                <a href="{{ route('guru.absensi.rekap.excel', ['kelas_id' => $rekap->kelas->id, 'bulan' => $rekap->bulan->format('Y-m')]) }}"
                   class="cg-btn cg-btn-primary">Unduh Excel</a>
            </div>
        @endif
    </div>

    @if (!$rekap)
        <div class="cg-panel">
            <div class="cg-empty-state">
                <h3>Belum ada kelas</h3>
                <p class="mb-0">Rekap tersedia setelah admin menambahkan kelas dan murid.</p>
            </div>
        </div>
    @else
        <form method="GET" action="{{ route('guru.absensi.rekap') }}" class="cg-panel mb-4 cg-no-print" aria-label="Pilih rekap">
            <div class="cg-panel-body row g-3 align-items-end mx-0">
                <div class="col-sm-6 col-lg-3">
                    <label for="rekap-kelas" class="form-label mb-1">Kelas</label>
                    <select id="rekap-kelas" name="kelas_id" class="form-select">
                        @foreach ($daftarKelas as $k)
                            <option value="{{ $k->id }}" @selected($k->id === $rekap->kelas->id)>{{ $k->nama_kelas }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-sm-6 col-lg-3">
                    <label for="rekap-bulan" class="form-label mb-1">Bulan</label>
                    <select id="rekap-bulan" name="bulan" class="form-select">
                        @foreach ($daftarBulan as $b)
                            <option value="{{ $b->format('Y-m') }}" @selected($b->format('Y-m') === $rekap->bulan->format('Y-m'))>{{ $b->copy()->locale('id')->translatedFormat('F Y') }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-sm-6 col-lg-3">
                    <label for="rekap-urut" class="form-label mb-1">Urutkan</label>
                    <select id="rekap-urut" name="urut" class="form-select">
                        <option value="nama" @selected($urut === 'nama')>Nama A sampai Z</option>
                        <option value="kehadiran" @selected($urut === 'kehadiran')>Kehadiran paling rendah</option>
                    </select>
                </div>
                <div class="col-sm-6 col-lg-3">
                    <button type="submit" class="cg-btn cg-btn-secondary w-100" style="min-height: 44px;">Tampilkan Rekap</button>
                </div>
            </div>
        </form>

        <section class="cg-panel" aria-label="Rekap per murid">
            @if ($rekap->baris->isEmpty())
                <div class="cg-empty-state">
                    <h3>Belum ada murid di kelas {{ $rekap->kelas->nama_kelas }}</h3>
                    <p class="mb-0">Hubungi admin untuk menambahkan data murid kelas ini.</p>
                </div>
            @elseif ($rekap->hariTercatat === 0)
                <div class="cg-empty-state">
                    <h3>Belum ada absensi di {{ $rekap->namaBulan() }}</h3>
                    <p>Pilih bulan lain, atau isi absensi hari ini agar rekapnya mulai terbentuk.</p>
                    <a href="{{ route('guru.absensi.form', $rekap->kelas->id) }}" class="cg-btn cg-btn-primary">Isi Absensi {{ $rekap->kelas->nama_kelas }}</a>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover mb-0" style="font-variant-numeric: tabular-nums;">
                        <thead>
                            <tr>
                                <th scope="col" style="width: 56px;">No</th>
                                <th scope="col">Nama Murid</th>
                                <th scope="col">NIS</th>
                                <th scope="col" class="text-end">Hadir</th>
                                <th scope="col" class="text-end">Izin</th>
                                <th scope="col" class="text-end">Sakit</th>
                                <th scope="col" class="text-end">Alpa</th>
                                <th scope="col" style="min-width: 170px;">Kehadiran</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($rekap->baris as $b)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td style="font-weight: 600;">{{ $b->nama }}</td>
                                    <td>{{ $b->nis }}</td>
                                    @foreach ($b->jumlah as $n)
                                        <td class="text-end" @if ($n === 0) style="color: var(--cg-body);" @endif>{{ $n }}</td>
                                    @endforeach
                                    <td>
                                        @if ($b->persen === null)
                                            <span style="color: var(--cg-body);">Belum ada data</span>
                                        @else
                                            <div class="d-flex align-items-center gap-2">
                                                <div class="cg-meter flex-grow-1 cg-no-print" aria-hidden="true"><span style="width: {{ $b->persen }}%;"></span></div>
                                                <span style="min-width: 44px; text-align: right; font-weight: 600;">{{ $b->persen }}%</span>
                                            </div>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <p class="cg-panel-note">Persentase dihitung dari jumlah hadir dibagi jumlah hari yang absensinya tercatat untuk murid itu.</p>
            @endif
        </section>
    @endif
</div>
@endsection

@push('scripts')
<script>
    (function () {
        var print = document.getElementById('cetak-rekap');
        if (print) print.addEventListener('click', function () { window.print(); });
    })();
</script>
@endpush
