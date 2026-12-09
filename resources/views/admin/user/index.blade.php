@extends('layouts.app')

@section('content')
<div>
    <div class="cg-page-header">
        <div>
            <h1 class="cg-page-title">{{ $title }}</h1>
            <p class="cg-page-subtitle">Kelola akun admin dan guru yang dapat mengakses Catatan Guru.</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('user.excel') }}" class="cg-btn cg-btn-secondary">Ekspor Excel</a>
            <a href="{{ route('user.pdf') }}" class="cg-btn cg-btn-secondary">Ekspor PDF</a>
            <a href="{{ route('user.create') }}" class="cg-btn cg-btn-primary">Tambah User</a>
        </div>
    </div>

    <section class="cg-panel" aria-labelledby="heading-data-user">
        <div class="cg-panel-header">
            <h2 class="cg-panel-title" id="heading-data-user">Daftar Pengguna</h2>
            <span style="font-size: 12px; color: var(--cg-body);">Total: {{ $users->count() }} akun</span>
        </div>

        @if ($users->count() > 0)
            <div class="cg-panel-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0" id="dataTable">
                        <thead>
                            <tr>
                                <th scope="col" style="width: 48px;">No</th>
                                <th scope="col">Nama</th>
                                <th scope="col">Email</th>
                                <th scope="col">Peran</th>
                                <th scope="col" class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($users as $item)
                                <tr>
                                    <td class="cg-mono">{{ $loop->iteration }}</td>
                                    <td style="font-weight: 500;">
                                        {{ $item->nama }}
                                        @if ((int) $item->id === (int) auth()->id())
                                            <span class="cg-status-badge cg-status-neutral ms-1">Akun Anda</span>
                                        @endif
                                    </td>
                                    <td class="cg-mono">{{ $item->email }}</td>
                                    <td>
                                        <span class="cg-status-badge {{ $item->role === 'Admin' ? 'cg-status-info' : 'cg-status-success' }}">
                                            {{ $item->role }}
                                        </span>
                                    </td>
                                    <td class="text-end">
                                        <div class="d-inline-flex flex-wrap justify-content-end gap-1">
                                            <a href="{{ route('user.edit', $item->id) }}"
                                               class="cg-btn cg-btn-secondary cg-btn-sm"
                                               aria-label="Edit user {{ $item->nama }}">
                                                Edit
                                            </a>
                                            @if ((int) $item->id !== (int) auth()->id())
                                                <button type="button"
                                                        class="btn btn-danger btn-sm"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#deleteUserModal{{ $item->id }}"
                                                        aria-label="Hapus user {{ $item->nama }}">
                                                    Hapus
                                                </button>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @else
            <div class="cg-empty-state">
                <h3>Belum ada akun pengguna</h3>
                <p>Tambahkan akun guru atau admin pertama untuk mulai menggunakan sistem.</p>
                <a href="{{ route('user.create') }}" class="cg-btn cg-btn-primary">Tambah User Pertama</a>
            </div>
        @endif
    </section>

    @foreach ($users as $item)
        @if ((int) $item->id !== (int) auth()->id())
            <div class="modal fade" id="deleteUserModal{{ $item->id }}" tabindex="-1" aria-labelledby="deleteUserLabel{{ $item->id }}" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h3 class="modal-title" id="deleteUserLabel{{ $item->id }}">Konfirmasi Hapus User</h3>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup dialog"></button>
                        </div>
                        <div class="modal-body">
                            <p class="mb-2">Anda akan menghapus akun pengguna berikut:</p>
                            <div class="alert alert-warning mb-2">
                                <strong>{{ $item->nama }}</strong> ({{ $item->role }})<br>
                                Email: {{ $item->email }}
                            </div>
                            <p class="mb-0" style="font-size: 12px; color: var(--cg-danger-fg);">Tindakan ini tidak dapat dibatalkan.</p>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="cg-btn cg-btn-secondary" data-bs-dismiss="modal">Batal</button>
                            <form action="{{ route('user.destroy', $item->id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger">Hapus User</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    @endforeach
</div>
@endsection
