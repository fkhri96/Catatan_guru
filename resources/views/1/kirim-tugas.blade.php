@extends('layouts.siswa')

@section('content')
<div class="container mt-4">
    <h3>Kirim Tugas</h3>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('siswa.tugas.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="mb-3">
            <label for="deskripsi" class="form-label">Deskripsi</label>
            <textarea name="deskripsi" id="deskripsi" class="form-control" rows="4" required>{{ old('deskripsi') }}</textarea>
        </div>

        <div class="mb-3">
            <label for="media" class="form-label">Upload Media (Foto/Video)</label>
            <input type="file" name="media[]" class="form-control" multiple required accept="image/*,video/*">
        </div>

        <button type="submit" class="btn btn-primary">Kirim Tugas</button>
    </form>
</div>
@endsection
