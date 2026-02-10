@extends('layouts.app')

@section('content')
<div class="container py-4">

    <h4 class="fw-bold mb-4">
        <i class="fas fa-school me-2 text-primary"></i>
        Pilih Kelas Absensi
    </h4>

    <div class="row">
        @foreach ($kelas as $k)
            <div class="col-md-4 mb-3">
                <div class="card shadow-sm border-0">
                    <div class="card-body text-center">
                        <h5 class="fw-bold">{{ $k->nama_kelas }}</h5>

                        <a href="{{ route('guru.absensi.form', $k->id) }}"
                           class="btn btn-primary btn-sm mt-2">
                            <i class="fas fa-clipboard-check me-1"></i>
                            Isi Absensi
                        </a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

</div>
@endsection
