@extends('layouts.app')

@section('content')
<div>
    <div class="cg-page-header">
        <div>
            <h1 class="cg-page-title">{{ $title }}</h1>
            <p class="cg-page-subtitle">Daftar rombongan belajar beserta wali kelas dan jumlah murid.</p>
        </div>
        <a href="{{ route('kelas.create') }}" class="cg-btn cg-btn-primary">Tambah Kelas</a>
    </div>

    <section class="cg-panel" aria-labelledby="heading-kelas-index">
        <div class="cg-panel-header">
            <h2 class="cg-panel-title" id="heading-kelas-index">Daftar Kelas</h2>
            <span style="font-size: 12px; color: var(--cg-body);">Total: {{ $kelas->count() }} kelas</span>
        </div>

        @if ($kelas->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th scope="col" style="width: 48px;">No</th>
                            <th scope="col">Nama Kelas</th>
                            <th scope="col">Wali Kelas</th>
                            <th scope="col">Jumlah Murid</th>
                            <th scope="col">Tahun Ajaran</th>
                            <th scope="col" class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($kelas as $k)
                            <tr>
                                <td class="cg-mono">{{ $loop->iteration }}</td>
                                <td style="font-weight: 600;">{{ $k->nama_kelas }}</td>
                                <td>{{ $k->wali_kelas ?? '-' }}</td>
                                <td class="cg-mono">{{ $k->murids_count ?? 0 }} siswa</td>
                                <td><span class="cg-status-badge cg-status-neutral cg-mono">{{ $k->tahun_ajaran }}</span></td>
                                <td class="text-end">
                                    <div class="d-inline-flex flex-wrap justify-content-end gap-1">
                                        <a href="{{ route('kelas.show', $k->id) }}"
                                           class="cg-btn cg-btn-secondary cg-btn-sm"
                                           aria-label="Lihat murid di kelas {{ $k->nama_kelas }}">
                                            Murid
                                        </a>
                                        <a href="{{ route('kelas.edit', $k->id) }}"
                                           class="cg-btn cg-btn-secondary cg-btn-sm"
                                           aria-label="Edit kelas {{ $k->nama_kelas }}">
                                            Edit
                                        </a>
                                        <button type="button"
                                                class="btn btn-danger btn-sm"
                                                data-bs-toggle="modal"
                                                data-bs-target="#deleteKelasModal{{ $k->id }}"
                                                aria-label="Hapus kelas {{ $k->nama_kelas }}">
                                            Hapus
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="cg-empty-state">
                <h3>Belum ada data kelas</h3>
                <p>Tambahkan kelas pertama agar data murid dan jadwal dapat diatur.</p>
                <a href="{{ route('kelas.create') }}" class="cg-btn cg-btn-primary">Tambah Kelas Pertama</a>
            </div>
        @endif
    </section>

    @foreach ($kelas as $k)
        <div class="modal fade" id="deleteKelasModal{{ $k->id }}" tabindex="-1" aria-labelledby="deleteKelasLabel{{ $k->id }}" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h3 class="modal-title" id="deleteKelasLabel{{ $k->id }}">Konfirmasi Hapus Kelas</h3>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup dialog"></button>
                    </div>
                    <div class="modal-body">
                        <p class="mb-2">Anda akan menghapus kelas <strong>{{ $k->nama_kelas }}</strong> (Tahun Ajaran {{ $k->tahun_ajaran }}).</p>
                        @if (($k->murids_count ?? 0) > 0)
                            <div class="alert alert-warning mb-2">
                                Kelas ini memiliki {{ $k->murids_count }} murid terdaftar yang ikut terhapus bersama kelas ini.
                            </div>
                        @endif
                        <p class="mb-0" style="font-size: 12px; color: var(--cg-danger-fg);">Tindakan ini tidak dapat dibatalkan.</p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="cg-btn cg-btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <form action="{{ route('kelas.destroy', $k->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">Hapus Kelas</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
</div>
@endsection
