@extends('layouts.app')

@section('content')
<div>
    <div class="cg-page-header">
        <div>
            <h1 class="cg-page-title">Catatan Harian Mengajar</h1>
            <p class="cg-page-subtitle">Riwayat materi yang diajarkan, kehadiran siswa, dan tugas per pertemuan.</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('guru.jadwal') }}" class="cg-btn cg-btn-secondary">Lihat Jadwal</a>
            <a href="{{ route('guru.catatan.create') }}" class="cg-btn cg-btn-primary">Buat Catatan Baru</a>
        </div>
    </div>

    <section class="cg-panel mb-4" aria-label="Pencarian catatan">
        <div class="cg-panel-body">
            <form method="GET" action="{{ route('guru.catatan.index') }}" class="row g-2 align-items-end">
                <div class="col-md-8">
                    <label for="cari-catatan" class="form-label mb-1">Cari materi, keterangan, atau tugas</label>
                    <input type="search" id="cari-catatan" name="q" class="form-control"
                           value="{{ $search ?? '' }}" placeholder="Ketik kata kunci materi...">
                </div>
                <div class="col-md-4 d-flex gap-2">
                    <button type="submit" class="cg-btn cg-btn-primary flex-fill">Cari Catatan</button>
                    @if (!empty($search))
                        <a href="{{ route('guru.catatan.index') }}" class="cg-btn cg-btn-secondary">Reset</a>
                    @endif
                </div>
            </form>
        </div>
    </section>

    <section class="cg-panel" aria-labelledby="heading-riwayat-catatan">
        <div class="cg-panel-header">
            <h2 class="cg-panel-title" id="heading-riwayat-catatan">Daftar Catatan</h2>
            <span style="font-size: 12px; color: var(--cg-body);">Total: {{ $catatan->total() }} catatan</span>
        </div>

        @if ($catatan->count() > 0)
            <div>
                @foreach ($catatan as $item)
                    @php
                        $namaMapel = $item->jadwalDetail->mataPelajaranKelas->mataPelajaran->nama_mapel ?? 'Mata Pelajaran';
                        $namaKelas = $item->jadwalDetail->mataPelajaranKelas->kelas->nama_kelas ?? '-';
                        $waktuMulai = !empty($item->jadwalDetail->waktu_mulai) ? \Carbon\Carbon::parse($item->jadwalDetail->waktu_mulai)->format('H:i') : '';
                        $waktuSelesai = !empty($item->jadwalDetail->waktu_selesai) ? \Carbon\Carbon::parse($item->jadwalDetail->waktu_selesai)->format('H:i') : '';
                    @endphp
                    <div class="cg-list-row">
                        <div style="min-width: 0; flex: 1 1 320px;">
                            <div class="d-flex flex-wrap align-items-center gap-2">
                                <a href="{{ route('guru.catatan.show', $item->id) }}" style="font-weight: 600; font-size: 15px; text-decoration: none;">
                                    {{ $item->materi }}
                                </a>
                                @if ($item->tugas)
                                    <span class="cg-status-badge cg-status-info">Ada Tugas</span>
                                @endif
                                @if ($item->kehadiran_siswa !== null)
                                    <span class="cg-status-badge cg-status-success">{{ $item->kehadiran_siswa }} siswa hadir</span>
                                @endif
                            </div>
                            <div class="mt-1" style="font-size: 13px; color: var(--cg-body);">
                                <strong>{{ $namaMapel }}</strong> ({{ $namaKelas }}) &middot;
                                <span class="cg-mono">{{ date('d/m/Y', strtotime($item->tanggal)) }}</span>
                                @if (!empty($item->jadwalDetail->hari))
                                    &middot; {{ $item->jadwalDetail->hari }}
                                    @if ($waktuMulai && $waktuSelesai)
                                        <span class="cg-mono">{{ $waktuMulai }}-{{ $waktuSelesai }}</span>
                                    @endif
                                @endif
                            </div>
                            @if ($item->keterangan)
                                <p class="mb-0 mt-1" style="font-size: 13px; color: var(--cg-body);">
                                    {{ \Illuminate\Support\Str::limit($item->keterangan, 120) }}
                                </p>
                            @endif
                        </div>

                        <div class="d-flex flex-wrap gap-1">
                            <a href="{{ route('guru.catatan.show', $item->id) }}"
                               class="cg-btn cg-btn-secondary cg-btn-sm"
                               aria-label="Lihat detail catatan {{ $item->materi }}">
                                Detail
                            </a>
                            <a href="{{ route('guru.catatan.edit', $item->id) }}"
                               class="cg-btn cg-btn-secondary cg-btn-sm"
                               aria-label="Edit catatan {{ $item->materi }}">
                                Edit
                            </a>
                            <button type="button"
                                    class="btn btn-danger btn-sm"
                                    data-bs-toggle="modal"
                                    data-bs-target="#deleteCatatanModal{{ $item->id }}"
                                    aria-label="Hapus catatan {{ $item->materi }}">
                                Hapus
                            </button>
                        </div>
                    </div>
                @endforeach
            </div>

            @if ($catatan->hasPages())
                <div class="cg-panel-header" style="border-top: 1px solid var(--cg-border); border-bottom: 0;">
                    <span style="font-size: 12px; color: var(--cg-body);">
                        Menampilkan {{ $catatan->firstItem() }} sampai {{ $catatan->lastItem() }} dari {{ $catatan->total() }} catatan
                    </span>
                    <div>{{ $catatan->links() }}</div>
                </div>
            @endif
        @elseif (!empty($search))
            <div class="cg-empty-state">
                <h3>Catatan tidak ditemukan</h3>
                <p>Tidak ada catatan yang cocok dengan kata kunci "{{ $search }}".</p>
                <a href="{{ route('guru.catatan.index') }}" class="cg-btn cg-btn-secondary">Tampilkan Semua Catatan</a>
            </div>
        @else
            <div class="cg-empty-state">
                <h3>Belum ada catatan mengajar</h3>
                <p>Mulai buat catatan harian mengajar berdasarkan jadwal Anda.</p>
                <div class="d-inline-flex flex-wrap gap-2 justify-content-center">
                    <a href="{{ route('guru.catatan.create') }}" class="cg-btn cg-btn-primary">Buat Catatan Pertama</a>
                    <a href="{{ route('guru.jadwal') }}" class="cg-btn cg-btn-secondary">Lihat Jadwal Saya</a>
                </div>
            </div>
        @endif
    </section>

    @foreach ($catatan as $item)
        @php
            $namaMapel = $item->jadwalDetail->mataPelajaranKelas->mataPelajaran->nama_mapel ?? 'Mata Pelajaran';
            $namaKelas = $item->jadwalDetail->mataPelajaranKelas->kelas->nama_kelas ?? '-';
        @endphp
        <div class="modal fade" id="deleteCatatanModal{{ $item->id }}" tabindex="-1" aria-labelledby="deleteCatatanLabel{{ $item->id }}" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h3 class="modal-title" id="deleteCatatanLabel{{ $item->id }}">Konfirmasi Hapus Catatan</h3>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup dialog"></button>
                    </div>
                    <div class="modal-body">
                        <p class="mb-2">Anda akan menghapus catatan mengajar berikut:</p>
                        <div class="alert alert-warning mb-2">
                            <strong>{{ $item->materi }}</strong><br>
                            {{ $namaMapel }} ({{ $namaKelas }}) &middot; {{ date('d/m/Y', strtotime($item->tanggal)) }}
                        </div>
                        <p class="mb-0" style="font-size: 12px; color: var(--cg-danger-fg);">Tindakan ini tidak dapat dibatalkan.</p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="cg-btn cg-btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <form action="{{ route('guru.catatan.destroy', $item->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">Hapus Catatan</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
</div>
@endsection
