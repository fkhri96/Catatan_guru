@extends('layouts.app')

@section('content')
<div>
    <div class="cg-page-header">
        <div>
            <h1 class="cg-page-title">Kelas {{ $kelas->nama_kelas }}</h1>
            <p class="cg-page-subtitle">Wali kelas: {{ $kelas->wali_kelas ?? '-' }} &middot; Tahun ajaran {{ $kelas->tahun_ajaran }}</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('kelas.index') }}" class="cg-btn cg-btn-secondary">Kembali ke Data Kelas</a>
            <a href="{{ route('murid.create', $kelas->id) }}" class="cg-btn cg-btn-primary">Tambah Murid</a>
        </div>
    </div>

    <section class="cg-panel" aria-labelledby="heading-daftar-murid">
        <div class="cg-panel-header">
            <h2 class="cg-panel-title" id="heading-daftar-murid">Daftar Murid</h2>
            <span style="font-size: 12px; color: var(--cg-body);">Total: {{ $kelas->murids->count() }} murid</span>
        </div>

        @if ($kelas->murids->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th scope="col" style="width: 48px;">No</th>
                            <th scope="col">Nama Murid</th>
                            <th scope="col">NIS</th>
                            <th scope="col">Jenis Kelamin</th>
                            <th scope="col" class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($kelas->murids as $m)
                            <tr>
                                <td class="cg-mono">{{ $loop->iteration }}</td>
                                <td style="font-weight: 500;">{{ $m->nama }}</td>
                                <td class="cg-mono">{{ $m->nis }}</td>
                                <td>{{ $m->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}</td>
                                <td class="text-end">
                                    <div class="d-inline-flex flex-wrap justify-content-end gap-1">
                                        <a href="{{ route('murid.edit', $m->id) }}"
                                           class="cg-btn cg-btn-secondary cg-btn-sm"
                                           aria-label="Edit murid {{ $m->nama }}">
                                            Edit
                                        </a>
                                        <button type="button"
                                                class="btn btn-danger btn-sm"
                                                data-bs-toggle="modal"
                                                data-bs-target="#deleteMuridModal{{ $m->id }}"
                                                aria-label="Hapus murid {{ $m->nama }}">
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
                <h3>Belum ada murid di kelas {{ $kelas->nama_kelas }}</h3>
                <p>Tambahkan murid pertama agar guru dapat mencatat absensi kelas ini.</p>
                <a href="{{ route('murid.create', $kelas->id) }}" class="cg-btn cg-btn-primary">Tambah Murid Pertama</a>
            </div>
        @endif
    </section>

    @foreach ($kelas->murids as $m)
        <div class="modal fade" id="deleteMuridModal{{ $m->id }}" tabindex="-1" aria-labelledby="deleteMuridLabel{{ $m->id }}" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h3 class="modal-title" id="deleteMuridLabel{{ $m->id }}">Konfirmasi Hapus Murid</h3>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup dialog"></button>
                    </div>
                    <div class="modal-body">
                        <p class="mb-2">Anda akan menghapus murid <strong>{{ $m->nama }}</strong> (NIS: {{ $m->nis }}) dari kelas {{ $kelas->nama_kelas }}.</p>
                        <p class="mb-0" style="font-size: 12px; color: var(--cg-danger-fg);">Tindakan ini tidak dapat dibatalkan.</p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="cg-btn cg-btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <form action="{{ route('murid.destroy', $m->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">Hapus Murid</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
</div>
@endsection
