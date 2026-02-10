@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">

    <h4 class="mb-4">
        <i class="fas fa-calendar-check me-2"></i>
        {{ $title }}
    </h4>

    <div class="card shadow-sm">
        <div class="card-body">

            {{-- Info Kelas --}}
            <div class="mb-3">
                <strong>Kelas :</strong> {{ $kelas->nama_kelas }}
            </div>

            {{-- Form Absensi --}}
            <form action="{{ route('guru.absensi.store') }}" method="POST">
                @csrf

                {{-- hidden kelas_id --}}
                <input type="hidden" name="kelas_id" value="{{ $kelas->id }}">

                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle">
                        <thead class="table-dark">
                            <tr>
                                <th width="5%">No</th>
                                <th>Nama Murid</th>
                                <th width="20%">Status</th>
                                <th>Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>

                        @if ($murids->count())
                            @foreach ($murids as $no => $murid)
                                <tr>
                                    <td>{{ $no + 1 }}</td>
                                    <td>{{ $murid->nama }}</td>

                                    <td>
                                        <select name="status[{{ $murid->id }}]"
                                                class="form-control"
                                                required>
                                            <option value="">-- Pilih --</option>
                                            <option value="hadir">Hadir</option>
                                            <option value="izin">Izin</option>
                                            <option value="sakit">Sakit</option>
                                            <option value="alpa">Alpa</option>
                                        </select>
                                    </td>

                                    <td>
                                        <input type="text"
                                               name="keterangan[{{ $murid->id }}]"
                                               class="form-control"
                                               placeholder="Opsional">
                                    </td>
                                </tr>
                            @endforeach
                        @else
                            <tr>
                                <td colspan="4"
                                    class="text-center text-muted py-4">
                                    Tidak ada murid di kelas ini
                                </td>
                            </tr>
                        @endif

                        </tbody>
                    </table>
                </div>

                <div class="d-flex justify-content-between mt-4">
                    <a href="{{ route('guru.absensi.kelas') }}"
                       class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Kembali
                    </a>

                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Simpan Absensi
                    </button>
                </div>

            </form>

        </div>
    </div>

</div>
@endsection
