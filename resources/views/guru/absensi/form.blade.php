@extends('layouts.app')

@section('content')
@php
    $pencatat = $absensiHariIni->first()?->guru;
    $pilihan = ['hadir' => 'Hadir', 'izin' => 'Izin', 'sakit' => 'Sakit', 'alpa' => 'Alpa'];
@endphp
<div>
    <div class="cg-page-header">
        <div>
            <h1 class="cg-page-title">Absensi {{ $kelas->nama_kelas }}</h1>
            <p class="cg-page-subtitle">
                {{ now()->locale('id')->translatedFormat('l, j F Y') }}@if ($kelas->wali_kelas), wali kelas {{ $kelas->wali_kelas }}@endif
            </p>
        </div>
        <a href="{{ route('guru.absensi.kelas') }}" class="cg-btn cg-btn-secondary">Pilih Kelas Lain</a>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger mb-3" role="alert">
            <strong>Periksa kembali isian absensi:</strong>
            <ul class="mb-0 mt-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if ($murids->isNotEmpty() && $pencatat)
        <div class="alert alert-info mb-3" role="status">
            Absensi hari ini sudah diisi oleh {{ $pencatat->id === auth()->id() ? 'Anda' : $pencatat->nama }}. Menyimpan lagi akan memperbarui data yang ada.
        </div>
    @endif

    <div class="cg-panel">
        @if ($murids->isNotEmpty())
            <form action="{{ route('guru.absensi.store') }}" method="POST" id="absensiForm">
                @csrf
                <input type="hidden" name="kelas_id" value="{{ $kelas->id }}">

                <div class="cg-attend-tools">
                    <div class="flex-grow-1">
                        <label for="cari-murid" class="visually-hidden">Cari nama atau NIS</label>
                        <input type="search" id="cari-murid" class="form-control" placeholder="Cari nama atau NIS" autocomplete="off">
                    </div>
                    <button type="button" class="cg-btn cg-btn-secondary" id="semua-hadir">Tandai Semua Hadir</button>
                </div>

                <div id="daftar-murid">
                    @foreach ($murids as $murid)
                        @php
                            $tersimpan = $absensiHariIni->get($murid->id);
                            $status = old("status.{$murid->id}", $tersimpan->status ?? 'hadir');
                            $catatanMurid = old("keterangan.{$murid->id}", $tersimpan->keterangan ?? '');
                        @endphp
                        <fieldset class="cg-attend-row {{ $status !== 'hadir' ? 'is-absent' : '' }}"
                                  data-cari="{{ mb_strtolower($murid->nama . ' ' . $murid->nis) }}">
                            <legend class="visually-hidden">Kehadiran {{ $murid->nama }}</legend>
                            <span class="cg-attend-no">{{ $loop->iteration }}</span>
                            <div class="cg-attend-name">
                                {{ $murid->nama }}
                                <small>NIS {{ $murid->nis }}</small>
                            </div>
                            <div class="cg-seg">
                                @foreach ($pilihan as $nilai => $label)
                                    <label>
                                        <input type="radio"
                                               name="status[{{ $murid->id }}]"
                                               value="{{ $nilai }}"
                                               required
                                               @checked($status === $nilai)>
                                        <span>{{ $label }}</span>
                                    </label>
                                @endforeach
                            </div>
                            <div class="cg-attend-note">
                                <label for="ket-{{ $murid->id }}" class="visually-hidden">Keterangan {{ $murid->nama }}</label>
                                <input type="text"
                                       id="ket-{{ $murid->id }}"
                                       name="keterangan[{{ $murid->id }}]"
                                       class="form-control"
                                       maxlength="255"
                                       value="{{ $catatanMurid }}"
                                       placeholder="Keterangan (opsional)">
                            </div>
                        </fieldset>
                    @endforeach
                    <div class="cg-empty-state" id="cari-kosong" hidden>
                        <h3>Murid tidak ditemukan</h3>
                        <p class="mb-0">Periksa ejaan nama atau NIS yang diketik.</p>
                    </div>
                </div>

                <div class="cg-savebar">
                    <p class="cg-savebar-counts" id="ringkasan" aria-live="polite">
                        @foreach ($pilihan as $nilai => $label)
                            <span><strong data-hitung="{{ $nilai }}">0</strong> {{ mb_strtolower($label) }}</span>
                        @endforeach
                    </p>
                    <button type="submit" class="cg-btn cg-btn-primary cg-btn-lg" id="btn-simpan-absensi">Simpan Absensi</button>
                </div>
            </form>
        @else
            <div class="cg-empty-state">
                <h3>Belum ada murid di kelas {{ $kelas->nama_kelas }}</h3>
                <p>Absensi belum dapat diisi karena daftar murid kelas ini masih kosong. Hubungi admin untuk menambahkan data murid.</p>
                <a href="{{ route('guru.absensi.kelas') }}" class="cg-btn cg-btn-secondary">Pilih Kelas Lain</a>
            </div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script>
    (function () {
        var form = document.getElementById('absensiForm');
        if (!form) return;

        var rows = Array.prototype.slice.call(form.querySelectorAll('.cg-attend-row'));
        var search = document.getElementById('cari-murid');
        var empty = document.getElementById('cari-kosong');
        var save = document.getElementById('btn-simpan-absensi');
        var changed = false;
        var sending = false;

        function refresh() {
            var counts = { hadir: 0, izin: 0, sakit: 0, alpa: 0 };
            rows.forEach(function (row) {
                var value = row.querySelector('input[type="radio"]:checked').value;
                counts[value]++;
                row.classList.toggle('is-absent', value !== 'hadir');
                // Kolom keterangan hanya muncul saat dibutuhkan supaya daftar tetap pendek
                var note = row.querySelector('.cg-attend-note');
                note.style.visibility = value !== 'hadir' || note.querySelector('input').value ? 'visible' : 'hidden';
                note.classList.toggle('d-none', value === 'hadir' && !note.querySelector('input').value && window.innerWidth < 992);
            });
            Object.keys(counts).forEach(function (key) {
                form.querySelector('[data-hitung="' + key + '"]').textContent = counts[key];
            });
        }

        form.addEventListener('change', function (event) {
            if (event.target === search) return;
            changed = true;
            refresh();
        });

        document.getElementById('semua-hadir').addEventListener('click', function () {
            rows.forEach(function (row) {
                row.querySelector('input[value="hadir"]').checked = true;
            });
            changed = true;
            refresh();
        });

        search.addEventListener('input', function () {
            var term = search.value.trim().toLowerCase();
            var visible = 0;
            rows.forEach(function (row) {
                var match = row.dataset.cari.indexOf(term) !== -1;
                row.hidden = !match;
                if (match) visible++;
            });
            empty.hidden = visible > 0;
        });

        // Enter di kolom cari jangan sampai menyimpan absensi yang belum selesai
        search.addEventListener('keydown', function (event) {
            if (event.key === 'Enter') event.preventDefault();
        });

        form.addEventListener('submit', function () {
            sending = true;
            save.disabled = true;
            save.textContent = 'Menyimpan...';
        });

        window.addEventListener('beforeunload', function (event) {
            if (changed && !sending) event.preventDefault();
        });

        window.addEventListener('resize', refresh);
        refresh();
    })();
</script>
@endpush
