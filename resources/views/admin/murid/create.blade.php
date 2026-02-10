@extends('layouts.app')

@section('content')
<div class="container">
    <h3>Tambah Murid - {{ $kelas->nama_kelas }}</h3>

    <form action="{{ route('murid.store') }}" method="POST">
        @csrf

        <input type="hidden" name="kelas_id" value="{{ $kelas->id }}">

        <div class="mb-3">
            <label>Nama Murid</label>
            <input type="text" name="nama" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>NIS</label>
            <input type="text" name="nis" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Jenis Kelamin</label>
            <select name="jenis_kelamin" class="form-control" required>
                <option value="">-- Pilih --</option>
                <option value="L">Laki-laki</option>
                <option value="P">Perempuan</option>
            </select>
        </div>  

        <button class="btn btn-success">Simpan</button>
        <a href="{{ route('kelas.show', $kelas->id) }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
