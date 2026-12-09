@extends('layouts.app')

@section('content')
<div>
    <div class="cg-page-header">
        <div>
            <h1 class="cg-page-title">Isi Absensi {{ $kelas->nama_kelas }}</h1>
            <p class="cg-page-subtitle">Tanggal: <span class="cg-mono">{{ date('d/m/Y') }}</span> &middot; Wali kelas: {{ $kelas->wali_kelas ?? '-' }}</p>
        </div>
        <a href="{{ route('guru.absensi.kelas') }}" class="cg-btn cg-btn-secondary">Pilih Kelas Lain</a>
    </div>

    <div class="cg-panel">
        <div class="cg-panel-body">
            @if ($errors->any())
                <div class="alert alert-danger mb-4" role="alert">
                    <strong>Periksa kembali isian absensi:</strong>
                    <ul class="mb-0 mt-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if ($murids->count() > 0)
                <form action="{{ route('guru.absensi.store') }}" method="POST" id="absensiForm">
                    @csrf
                    <input type="hidden" name="kelas_id" value="{{ $kelas->id }}">

                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead>
                                <tr>
                                    <th scope="col" style="width: 48px;">No</th>
                                    <th scope="col">Nama Murid</th>
                                    <th scope="col" style="width: 190px;">Status Kehadiran *</th>
                                    <th scope="col">Keterangan</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($murids as $no => $murid)
                                    @php
                                        $existing = $absensiHariIni[$murid->id] ?? null;
                                        $selectedStatus = old("status.{$murid->id}", $existing->status ?? 'hadir');
                                        $ketValue = old("keterangan.{$murid->id}", $existing->keterangan ?? '');
                                    @endphp
                                    <tr>
                                        <td class="cg-mono">{{ $no + 1 }}</td>
                                        <td>
                                            <div style="font-weight: 500;">{{ $murid->nama }}</div>
                                            <div class="cg-mono" style="font-size: 12px; color: var(--cg-body);">NIS: {{ $murid->nis }}</div>
                                        </td>
                                        <td>
                                            <label for="status-{{ $murid->id }}" class="visually-hidden">Status kehadiran {{ $murid->nama }}</label>
                                            <select id="status-{{ $murid->id }}"
                                                    name="status[{{ $murid->id }}]"
                                                    class="form-select"
                                                    required>
                                                <option value="hadir" {{ $selectedStatus === 'hadir' ? 'selected' : '' }}>Hadir</option>
                                                <option value="izin" {{ $selectedStatus === 'izin' ? 'selected' : '' }}>Izin</option>
                                                <option value="sakit" {{ $selectedStatus === 'sakit' ? 'selected' : '' }}>Sakit</option>
                                                <option value="alpa" {{ $selectedStatus === 'alpa' ? 'selected' : '' }}>Alpa</option>
                                            </select>
                                        </td>
                                        <td>
                                            <label for="ket-{{ $murid->id }}" class="visually-hidden">Keterangan {{ $murid->nama }}</label>
                                            <input type="text"
                                                   id="ket-{{ $murid->id }}"
                                                   name="keterangan[{{ $murid->id }}]"
                                                   class="form-control"
                                                   value="{{ $ketValue }}"
                                                   placeholder="Keterangan opsional">
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mt-4">
                        <a href="{{ route('guru.absensi.kelas') }}" class="cg-btn cg-btn-secondary">Kembali</a>
                        <button type="submit" class="cg-btn cg-btn-primary" id="btn-simpan-absensi">Simpan Absensi</button>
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
</div>
@endsection

@push('scripts')
<script>
    (function () {
        var form = document.getElementById('absensiForm');
        var btn = document.getElementById('btn-simpan-absensi');
        if (!form || !btn) return;
        form.addEventListener('submit', function () {
            btn.disabled = true;
            btn.textContent = 'Menyimpan...';
        });
    })();
</script>
@endpush
