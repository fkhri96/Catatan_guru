@extends('layouts.app')

@section('content')
<div>
    <div class="cg-page-header">
        <div>
            <h1 class="cg-page-title">Kelola Mata Pelajaran</h1>
            <p class="cg-page-subtitle">Daftar mata pelajaran beserta kelas pengampu dan jumlah jadwal aktif.</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('admin.jadwal.index') }}" class="cg-btn cg-btn-secondary">Lihat Jadwal</a>
            <a href="{{ route('admin.mapel.create') }}" class="cg-btn cg-btn-primary">Tambah Mata Pelajaran</a>
        </div>
    </div>

    <section class="cg-panel" aria-labelledby="heading-daftar-mapel">
        <div class="cg-panel-header">
            <h2 class="cg-panel-title" id="heading-daftar-mapel">Daftar Mata Pelajaran</h2>
            <span style="font-size: 12px; color: var(--cg-body);">Total: {{ $mapel->total() }} mata pelajaran</span>
        </div>

        @if ($mapel->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th scope="col">Mata Pelajaran</th>
                            <th scope="col">Kode</th>
                            <th scope="col">Kelas & Pengampu</th>
                            <th scope="col">Total Jadwal</th>
                            <th scope="col" class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($mapel as $item)
                            <tr>
                                <td>
                                    <div style="font-weight: 600;">{{ $item->nama_mapel }}</div>
                                    @if ($item->deskripsi)
                                        <div style="font-size: 12px; color: var(--cg-body);">{{ \Illuminate\Support\Str::limit($item->deskripsi, 70) }}</div>
                                    @endif
                                </td>
                                <td class="cg-mono">{{ $item->kode_mapel ?? '-' }}</td>
                                <td>
                                    @if ($item->mataPelajaranKelas->count() > 0)
                                        <div class="d-flex flex-wrap gap-1">
                                            @foreach ($item->mataPelajaranKelas as $mpk)
                                                <span class="cg-status-badge cg-status-neutral">
                                                    {{ $mpk->kelas->nama_kelas ?? '-' }} ({{ $mpk->guru->nama ?? '-' }})
                                                </span>
                                            @endforeach
                                        </div>
                                    @else
                                        <span style="font-size: 12px; color: var(--cg-body);">Belum ditugaskan ke kelas</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="cg-status-badge {{ $item->jadwal_details_count > 0 ? 'cg-status-success' : 'cg-status-neutral' }}">
                                        {{ $item->jadwal_details_count }} jadwal
                                    </span>
                                </td>
                                <td class="text-end">
                                    <div class="d-inline-flex flex-wrap justify-content-end gap-1">
                                        <a href="{{ route('admin.jadwal.index', ['mapel_id' => $item->id]) }}"
                                           class="cg-btn cg-btn-secondary cg-btn-sm"
                                           aria-label="Lihat jadwal untuk {{ $item->nama_mapel }}">
                                            Jadwal
                                        </a>
                                        <a href="{{ route('admin.mapel.edit', $item->id) }}"
                                           class="cg-btn cg-btn-secondary cg-btn-sm"
                                           aria-label="Edit mata pelajaran {{ $item->nama_mapel }}">
                                            Edit
                                        </a>
                                        <button type="button"
                                                class="btn btn-danger btn-sm"
                                                data-bs-toggle="modal"
                                                data-bs-target="#deleteMapelModal{{ $item->id }}"
                                                aria-label="Hapus mata pelajaran {{ $item->nama_mapel }}">
                                            Hapus
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if ($mapel->hasPages())
                <div class="cg-panel-header" style="border-top: 1px solid var(--cg-border); border-bottom: 0;">
                    <span style="font-size: 12px; color: var(--cg-body);">
                        Menampilkan {{ $mapel->firstItem() }} sampai {{ $mapel->lastItem() }} dari {{ $mapel->total() }} mata pelajaran
                    </span>
                    <div>{{ $mapel->links() }}</div>
                </div>
            @endif
        @else
            <div class="cg-empty-state">
                <h3>Belum ada mata pelajaran</h3>
                <p>Tambahkan mata pelajaran pertama untuk mulai menyusun jadwal mengajar.</p>
                <a href="{{ route('admin.mapel.create') }}" class="cg-btn cg-btn-primary">Tambah Mata Pelajaran Pertama</a>
            </div>
        @endif
    </section>

    @foreach ($mapel as $item)
        <div class="modal fade" id="deleteMapelModal{{ $item->id }}" tabindex="-1" aria-labelledby="deleteMapelLabel{{ $item->id }}" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h3 class="modal-title" id="deleteMapelLabel{{ $item->id }}">Konfirmasi Hapus Mata Pelajaran</h3>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup dialog"></button>
                    </div>
                    <div class="modal-body">
                        <p class="mb-2">Anda akan menghapus mata pelajaran <strong>{{ $item->nama_mapel }}</strong>{{ $item->kode_mapel ? ' (' . $item->kode_mapel . ')' : '' }}.</p>
                        @if ($item->jadwal_details_count > 0)
                            <div class="alert alert-danger mb-0">
                                Mata pelajaran ini masih terhubung ke {{ $item->jadwal_details_count }} jadwal mengajar. Hapus jadwal terkait terlebih dahulu sebelum menghapus mata pelajaran ini.
                            </div>
                        @else
                            <p class="mb-0" style="font-size: 12px; color: var(--cg-danger-fg);">Tindakan ini tidak dapat dibatalkan.</p>
                        @endif
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="cg-btn cg-btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <form action="{{ route('admin.mapel.destroy', $item->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger" @if($item->jadwal_details_count > 0) disabled @endif>Hapus Mata Pelajaran</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
</div>
@endsection
