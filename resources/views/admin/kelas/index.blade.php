@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">

    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold text-dark d-flex align-items-center gap-2">
            <i class="fas fa-school text-primary"></i>
            {{ $title }}
        </h4>

        <a href="{{ route('kelas.create') }}" class="btn btn-primary px-4">
            <i class="fas fa-plus me-1"></i> Tambah Kelas
        </a>
    </div>

    <!-- Card -->
    <div class="card border-0 shadow-sm rounded-3">
        <div class="card-body p-0">

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">

                    <!-- Header Biru -->
                    <thead class="bg-primary text-white">
                        <tr class="text-center">
                            <th style="width:60px;">No</th>
                            <th>Nama Kelas</th>
                            <th>Wali Kelas</th>
                            <th>Tahun Ajaran</th>
                            <th style="width:150px;">
                                <i class="fas fa-cog"></i>
                            </th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($kelas as $k)
                        <tr class="{{ $loop->odd ? 'bg-light' : '' }}">
                            <td class="text-center fw-semibold">
                                {{ $loop->iteration }}
                            </td>

                            <td class="fw-semibold text-dark">
                                {{ $k->nama_kelas }}
                            </td>

                            <!-- Wali kelas polos -->
                            <td class="text-center">
                                {{ $k->wali_kelas }}
                            </td>

                            <td class="text-center">
                                <span class="badge bg-secondary px-3 py-1">
                                    {{ $k->tahun_ajaran }}
                                </span>
                            </td>

                            <!-- Aksi -->
                            <td class="text-center">
                                <div class="d-flex justify-content-center gap-1">
                                    <a href="{{ route('kelas.show', $k->id) }}"
                                       class="btn btn-info btn-sm text-white"
                                       title="Detail">
                                        <i class="fas fa-eye"></i>
                                    </a>

                                    <a href="{{ route('kelas.edit', $k->id) }}"
                                       class="btn btn-warning btn-sm text-white"
                                       title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>

                                    <form action="{{ route('kelas.destroy', $k->id) }}"
                                          method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button onclick="return confirm('Yakin hapus kelas?')"
                                                class="btn btn-danger btn-sm"
                                                title="Hapus">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-5">
                                <i class="fas fa-folder-open fa-2x mb-2 d-block"></i>
                                Data kelas belum tersedia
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
