@extends('layoauts.app')

@section('content')
<h1 class="h3 mb-4 text-gray-800">
    <i class="fas fa-tasks me-2"></i> {{ $title }}
</h1>

<div class="card">
    <div class="card-header row align-items-center flex-column flex-md-row">
        <div class="col-12 col-md-6 mb-2 mb-md-0 text-md-start text-center">
            <a href="{{ route('tugas.create') }}" class="btn btn-sm btn-primary">
                <i class="fas fa-plus me-2"></i> Tambah Tugas
            </a>
        </div>
        <div class="col-12 col-md-6 d-flex justify-content-center justify-content-md-end">
    <a href="{{ route('tugas.excel') }}" class="btn btn-sm btn-success me-2">
        <i class="fas fa-file-excel me-2"></i> Excel
    </a>
    <a href="{{ route('tugas.pdf') }}" class="btn btn-sm btn-danger">
        <i class="fas fa-file-pdf me-2"></i> PDF
    </a>
</div>
    </div>

    <div class="card-body">
        <div class="table-responsive" style="overflow-x: auto;">
            <table class="table table-striped" id="dataTable" style="min-width: 700px;" width="100%">
                <thead class="text-center">
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Tugas</th>
                        <th>Tanggal Mulai</th>
                        <th>Tanggal Selesai</th>
                        <th><i class="fas fa-cog"></i></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($tugas as $item)
                    <tr>
                        <td class="text-center">{{ $loop->iteration }}</td>
                        <td>{{ $item->user->nama ?? 'User tidak ditemukan' }}</td>
                        <td class="text-center">{{ $item->nama_tugas ?? '-' }}</td> {{-- If 'tugas' is a property, use it here --}}
                        <td class="text-center">
                            <span class="badge badge-info">
                                {{ \Carbon\Carbon::parse($item->tanggal_mulai)->format('Y-m-d H:i') }}
                            </span>
                        </td>
                        <td class="text-center">
                            <span class="badge badge-info">
                                {{ \Carbon\Carbon::parse($item->tanggal_selesai)->format('Y-m-d H:i') }}
                            </span>
                        </td>
                        <td class="text-center">
                            <div class="d-flex justify-content-center flex-wrap gap-1">
                                <a href="{{ route('tugas.show', $item->id) }}" class="btn btn-sm btn-info" title="Lihat Detail">
                                    <i class="fas fa-question-circle"></i>
                                </a>

                                <a href="{{ route('tugas.edit', $item->id) }}" class="btn btn-sm btn-warning" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>

                                     <form action="{{ route('tugas.destroy', $item->id) }}" method="POST" style="display:inline-block;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" title="Hapus">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- CSS Tambahan -->
<style>
    .table-responsive th,
    .table-responsive td {
        white-space: nowrap;
    }

    .gap-1 > * {
        margin-right: 4px;
        margin-bottom: 4px;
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

        .gap-1 {
            display: flex;
            flex-direction: row;
            flex-wrap: wrap;
            justify-content: center;
        }
    }
</style>
@endsection
