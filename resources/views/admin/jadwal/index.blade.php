@extends('layouts.app')

@section('content')
<div>
    <div class="cg-page-header">
        <div>
            <h1 class="cg-page-title">Kelola Jadwal Mengajar</h1>
            <p class="cg-page-subtitle">Atur jadwal pelajaran per hari, guru pengajar, dan kelas.</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('admin.mapel.index') }}" class="cg-btn cg-btn-secondary">Kelola Mata Pelajaran</a>
            <a href="{{ route('admin.jadwal.create') }}" class="cg-btn cg-btn-primary">Tambah Jadwal</a>
        </div>
    </div>

    <section class="cg-panel mb-4" aria-label="Filter jadwal">
        <div class="cg-panel-body">
            <form method="GET" action="{{ route('admin.jadwal.index') }}" class="row g-2 align-items-end">
                <div class="col-sm-6 col-md-3">
                    <label for="filter-hari" class="form-label mb-1">Hari</label>
                    <select id="filter-hari" name="hari" class="form-select">
                        <option value="">Semua hari</option>
                        @foreach (['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'] as $hari)
                            <option value="{{ $hari }}" {{ request('hari') === $hari ? 'selected' : '' }}>{{ $hari }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-sm-6 col-md-3">
                    <label for="filter-guru" class="form-label mb-1">Guru</label>
                    <select id="filter-guru" name="guru_id" class="form-select">
                        <option value="">Semua guru</option>
                        @foreach ($guruList as $guru)
                            <option value="{{ $guru->id }}" {{ (string) request('guru_id') === (string) $guru->id ? 'selected' : '' }}>
                                {{ $guru->nama }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-sm-6 col-md-3">
                    <label for="filter-kelas" class="form-label mb-1">Kelas</label>
                    <select id="filter-kelas" name="kelas_id" class="form-select">
                        <option value="">Semua kelas</option>
                        @foreach ($kelasList as $kelas)
                            <option value="{{ $kelas->id }}" {{ (string) request('kelas_id') === (string) $kelas->id ? 'selected' : '' }}>
                                {{ $kelas->nama_kelas }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-sm-6 col-md-3 d-flex gap-2">
                    <button type="submit" class="cg-btn cg-btn-primary flex-fill">Terapkan Filter</button>
                    @if ($hasFilter)
                        <a href="{{ route('admin.jadwal.index') }}" class="cg-btn cg-btn-secondary">Reset</a>
                    @endif
                </div>
            </form>
        </div>
    </section>

    <section class="cg-panel" aria-labelledby="heading-daftar-jadwal">
        <div class="cg-panel-header">
            <h2 class="cg-panel-title" id="heading-daftar-jadwal">Daftar Jadwal</h2>
            <span style="font-size: 12px; color: var(--cg-body);">Total: {{ $jadwal->total() }} jadwal</span>
        </div>

        @if ($jadwal->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th scope="col">No</th>
                            <th scope="col">Hari & Waktu</th>
                            <th scope="col">Mata Pelajaran & Kelas</th>
                            <th scope="col">Guru</th>
                            <th scope="col">Jam Ke</th>
                            <th scope="col">Status</th>
                            <th scope="col" class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($jadwal as $item)
                            @php
                                $namaMapel = $item->mataPelajaranKelas->mataPelajaran->nama_mapel ?? 'Belum diatur';
                                $namaKelas = $item->mataPelajaranKelas->kelas->nama_kelas ?? 'Belum diatur';
                            @endphp
                            <tr>
                                <td class="cg-mono">{{ $jadwal->firstItem() + $loop->index }}</td>
                                <td>
                                    <div style="font-weight: 600;">{{ $item->hari }}</div>
                                    <div class="cg-mono" style="font-size: 12px; color: var(--cg-body);">
                                        {{ \Carbon\Carbon::parse($item->waktu_mulai)->format('H:i') }} - {{ \Carbon\Carbon::parse($item->waktu_selesai)->format('H:i') }}
                                    </div>
                                </td>
                                <td>
                                    <div style="font-weight: 600;">{{ $namaMapel }}</div>
                                    <div style="font-size: 12px; color: var(--cg-body);">{{ $namaKelas }}</div>
                                </td>
                                <td>
                                    <div>{{ $item->guru->nama ?? 'Belum ditentukan' }}</div>
                                    <div style="font-size: 12px; color: var(--cg-body);">{{ $item->guru->email ?? '' }}</div>
                                </td>
                                <td>
                                    @if ($item->jam_ke_mulai && $item->jam_ke_selesai)
                                        <span class="cg-status-badge cg-status-neutral cg-mono">Jam {{ $item->jam_ke_mulai }}-{{ $item->jam_ke_selesai }}</span>
                                    @else
                                        <span style="color: var(--cg-body);">-</span>
                                    @endif
                                </td>
                                <td>
                                    @if ($item->is_aktif)
                                        <span class="cg-status-badge cg-status-success">Aktif</span>
                                    @else
                                        <span class="cg-status-badge cg-status-neutral">Nonaktif</span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    <div class="d-inline-flex flex-wrap justify-content-end gap-1">
                                        <button type="button"
                                                class="cg-btn cg-btn-secondary cg-btn-sm"
                                                data-bs-toggle="modal"
                                                data-bs-target="#detailModal{{ $item->id }}"
                                                aria-label="Lihat detail jadwal {{ $namaMapel }} hari {{ $item->hari }}">
                                            Detail
                                        </button>
                                        <a href="{{ route('admin.jadwal.edit', $item->id) }}"
                                           class="cg-btn cg-btn-secondary cg-btn-sm"
                                           aria-label="Edit jadwal {{ $namaMapel }} hari {{ $item->hari }}">
                                            Edit
                                        </a>
                                        <button type="button"
                                                class="btn btn-danger btn-sm"
                                                data-bs-toggle="modal"
                                                data-bs-target="#deleteModal{{ $item->id }}"
                                                aria-label="Hapus jadwal {{ $namaMapel }} hari {{ $item->hari }}">
                                            Hapus
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if ($jadwal->hasPages())
                <div class="cg-panel-header" style="border-top: 1px solid var(--cg-border); border-bottom: 0;">
                    <span style="font-size: 12px; color: var(--cg-body);">
                        Menampilkan {{ $jadwal->firstItem() }} sampai {{ $jadwal->lastItem() }} dari {{ $jadwal->total() }} jadwal
                    </span>
                    <div>{{ $jadwal->links() }}</div>
                </div>
            @endif
        @elseif ($hasFilter)
            <div class="cg-empty-state">
                <h3>Tidak ada jadwal yang sesuai filter</h3>
                <p>Coba ubah pilihan hari, guru, atau kelas, atau tampilkan semua jadwal kembali.</p>
                <a href="{{ route('admin.jadwal.index') }}" class="cg-btn cg-btn-secondary">Tampilkan Semua Jadwal</a>
            </div>
        @else
            <div class="cg-empty-state">
                <h3>Belum ada jadwal mengajar</h3>
                <p>Tambahkan mata pelajaran terlebih dahulu lalu buat jadwal mengajar untuk guru.</p>
                <div class="d-inline-flex flex-wrap gap-2 justify-content-center">
                    <a href="{{ route('admin.jadwal.create') }}" class="cg-btn cg-btn-primary">Tambah Jadwal Pertama</a>
                    <a href="{{ route('admin.mapel.index') }}" class="cg-btn cg-btn-secondary">Kelola Mata Pelajaran</a>
                </div>
            </div>
        @endif
    </section>

    {{-- Modal ditempatkan di luar tabel agar markup HTML valid --}}
    @foreach ($jadwal as $item)
        @php
            $namaMapel = $item->mataPelajaranKelas->mataPelajaran->nama_mapel ?? 'Belum diatur';
            $namaKelas = $item->mataPelajaranKelas->kelas->nama_kelas ?? 'Belum diatur';
        @endphp

        <div class="modal fade" id="detailModal{{ $item->id }}" tabindex="-1" aria-labelledby="detailLabel{{ $item->id }}" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h3 class="modal-title" id="detailLabel{{ $item->id }}">Detail Jadwal Mengajar</h3>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup dialog"></button>
                    </div>
                    <div class="modal-body">
                        <dl class="row mb-0">
                            <dt class="col-sm-4">Hari & Waktu</dt>
                            <dd class="col-sm-8">{{ $item->hari }}, {{ \Carbon\Carbon::parse($item->waktu_mulai)->format('H:i') }} - {{ \Carbon\Carbon::parse($item->waktu_selesai)->format('H:i') }}</dd>

                            <dt class="col-sm-4">Jam Ke</dt>
                            <dd class="col-sm-8">{{ $item->jam_ke_mulai && $item->jam_ke_selesai ? $item->jam_ke_mulai . ' - ' . $item->jam_ke_selesai : '-' }}</dd>

                            <dt class="col-sm-4">Mata Pelajaran</dt>
                            <dd class="col-sm-8">{{ $namaMapel }}</dd>

                            <dt class="col-sm-4">Kelas</dt>
                            <dd class="col-sm-8">{{ $namaKelas }}</dd>

                            <dt class="col-sm-4">Guru Pengajar</dt>
                            <dd class="col-sm-8">{{ $item->guru->nama ?? '-' }} ({{ $item->guru->email ?? '-' }})</dd>

                            <dt class="col-sm-4">Status</dt>
                            <dd class="col-sm-8">{{ $item->is_aktif ? 'Aktif' : 'Nonaktif' }}</dd>

                            @if ($item->keterangan)
                                <dt class="col-sm-4">Keterangan</dt>
                                <dd class="col-sm-8">{{ $item->keterangan }}</dd>
                            @endif
                        </dl>
                    </div>
                    <div class="modal-footer">
                        <a href="{{ route('admin.jadwal.edit', $item->id) }}" class="cg-btn cg-btn-secondary">Edit Jadwal</a>
                        <button type="button" class="cg-btn cg-btn-primary" data-bs-dismiss="modal">Tutup</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="deleteModal{{ $item->id }}" tabindex="-1" aria-labelledby="deleteLabel{{ $item->id }}" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h3 class="modal-title" id="deleteLabel{{ $item->id }}">Konfirmasi Hapus Jadwal</h3>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup dialog"></button>
                    </div>
                    <div class="modal-body">
                        <p class="mb-2">Anda akan menghapus jadwal mengajar berikut:</p>
                        <div class="alert alert-warning mb-2">
                            <strong>{{ $namaMapel }} ({{ $namaKelas }})</strong><br>
                            Hari {{ $item->hari }}, pukul {{ \Carbon\Carbon::parse($item->waktu_mulai)->format('H:i') }} - {{ \Carbon\Carbon::parse($item->waktu_selesai)->format('H:i') }}<br>
                            Guru: {{ $item->guru->nama ?? '-' }}
                        </div>
                        <p class="mb-0" style="font-size: 12px; color: var(--cg-danger-fg);">Tindakan ini tidak dapat dibatalkan.</p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="cg-btn cg-btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <form action="{{ route('admin.jadwal.destroy', $item->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">Hapus Jadwal</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
</div>
@endsection
