@extends('layoauts/app')

@section('content')
    <h1 class="h3 mb-4 text-gray-800">
        <i class="fas fa-user-alt mr-2"></i>
        {{ $title }}
    </h1>

    <div class="card">
        <div class="card-header row align-items-center flex-column flex-md-row">
            <div class="col-12 col-md-6 mb-2 mb-md-0 text-md-start text-center">
               <a href="{{ route('user.create') }}" class="btn btn-primary">
                    Tambah User
                </a>
            </div>
            <div class="col-12 col-md-6 d-flex justify-content-center justify-content-md-end">
                <a href="{{ route('user.excel') }}" class="btn btn-sm btn-success me-2">
                    <i class="fas fa-file-excel mr-2"></i> Excel
                </a>
                <a href="{{ route('user.pdf') }}" class="btn btn-sm btn-danger">
                    <i class="fas fa-file-pdf mr-2"></i> PDF
                </a>
            </div>
        </div>

        <div class="card-body">
            <div class="table-responsive" style="overflow-x: auto; -webkit-overflow-scrolling: touch;">
                <table class="table table-striped" id="dataTable" style="min-width: 700px;" width="100%" cellspacing="0">
                    <thead class="text-center">
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Status</th>
                            <th><i class="fas fa-cog"></i></th>
                        </tr>
                    </thead>
                    <tbody>
                    @foreach ($users as $item)
                        <tr>
                            <td class="text-center">{{ $loop->iteration }}</td>
                            <td>{{ $item->nama }}</td>
                            <td class="text-center">
                                <span class="badge badge-primary">{{ $item->email }}</span>
                            </td>
                            <td class="text-center">
                                @if ($item->role == 'Admin')
                                    <span class="badge badge-dark">{{ $item->role }}</span>
                                @else
                                    <span class="badge badge-info">{{ $item->role }}</span>
                                @endif
                            </td>
                            <td class="text-center">
                                @if ($item->tugas->count() > 0)
                                    <span class="badge badge-success">Sudah Ditugaskan</span>
                                @else
                                    <span class="badge badge-danger">Belum Ditugaskan</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <a href="{{ route('user.edit', $item->id) }}" class="btn btn-sm btn-warning mb-1" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                {{-- KODE YANG DIPERBAIKI --}}
                                <form action="{{ route('user.destroy', $item->id) }}" method="POST" style="display:inline-block;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" title="Hapus">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </form>
                                {{-- AKHIR KODE YANG DIPERBAIKI --}}
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <style>
        /* Agar kolom tabel tidak terpotong */
        .table-responsive th,
        .table-responsive td {
            white-space: nowrap;
        }

        @media (max-width: 768px) {
            .card-header {
                flex-direction: column !important;
                align-items: stretch;
            }

            .card-header .btn {
                width: 100%;
                margin-bottom: 10px;
            }

            .card-header .col-md-6 {
                text-align: center !important;
            }

            table {
                font-size: 12px;
            }

            .badge {
                font-size: 10px;
                padding: 5px 8px;
            }

            .btn-sm {
                font-size: 10px;
                padding: 4px 6px;
            }
        }
    </style>
@endsection
