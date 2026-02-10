@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">

    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold text-dark d-flex align-items-center gap-2">
            <i class="fas fa-school text-info"></i>
            {{ $title }}
        </h4>

        <div class="d-flex gap-2">
            <a href="{{ route('murid.create', $kelas->id) }}"
            class="btn btn-primary px-4">
                <i class="fas fa-user-plus me-1"></i> Tambah Murid
            </a>
            <a href="{{ route('kelas.index') }}" class="btn btn-secondary px-4">
                <i class="fas fa-arrow-left me-1"></i> Kembali
            </a>
        </div>
    </div>

    <!-- Tabel Murid -->
    <div class="card border-0 shadow-sm rounded-3 mt-4">
        <div class="card-header bg-white fw-semibold">
            <i class="fas fa-users me-2 text-primary"></i>
            Daftar Murid
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped table-hover align-middle mb-0">

                    <thead class="table-light">
                        <tr class="text-center text-uppercase small text-muted">
                            <th style="width:60px;">No</th>
                            <th>Nama Murid</th>
                            <th>NIS</th>
                            <th>Jenis Kelamin</th>
                            <th style="width:120px;">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($kelas->murids as $m)
                            <tr>
                                <td class="text-center fw-semibold">
                                    {{ $loop->iteration }}
                                </td>

                                <td class="fw-medium">
                                    {{ $m->nama }}
                                </td>

                                <td class="text-center">
                                    {{ $m->nis }}
                                </td>

                                <td class="text-center">
                                    {{ $m->jenis_kelamin }}
                                </td>

                                <td class="text-center">
                                    <a href="{{ route('murid.edit', $m->id) }}"
                                       class="btn btn-warning btn-sm text-white me-1"
                                       title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>

                                    <form action="{{ route('murid.destroy', $m->id) }}"
                                          method="POST"
                                          class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button onclick="return confirm('Yakin hapus murid ini?')"
                                                class="btn btn-danger btn-sm"
                                                title="Hapus">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">
                                    <i class="fas fa-user-slash fa-2x mb-2 d-block"></i>
                                    Belum ada murid di kelas ini
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>
        </div>
    </div>

</div>
@endsection