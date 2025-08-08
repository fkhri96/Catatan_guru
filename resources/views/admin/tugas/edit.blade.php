@extends('layoauts.app')

@section('content')
    <h1 class="h3 mb-4 text-gray-800 fw-bold">
        <i class="fas fa-tugas me-2"></i> {{ $title }}
    </h1>

    <div class="card shadow-sm border-0">
        <div class="card-body p-4">
           <form action="{{ route('tugas.update', $tugas->id) }}" method="POST">
                @csrf
                @method('PUT')

                {{-- Nama Murid --}}
                <div class="mb-4">
                    <label for="user_id" class="form-label fw-semibold">
                        <i class="fas fa-user-graduate me-1 text-primary"></i> Nama Murid
                    </label>
                    <select name="user_id" id="user_id" class="form-select @error('user_id') is-invalid @enderror" required>
                        <option disabled selected>-- Pilih Murid --</option>
                        @foreach ($murid as $user)
                            <option value="{{ $user->id }}" {{ $tugas->user_id == $user->id ? 'selected' : '' }}>
                                {{ $user->name ?? $user->nama }}
                            </option>
                        @endforeach
                    </select>
                    @error('user_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Nama Tugas --}}
                <div class="mb-4">
                    <label for="nama_tugas" class="form-label fw-semibold">
                        <i class="fas fa-book me-1 text-primary"></i> Nama Tugas
                    </label>
                    <input type="text" name="nama_tugas" id="nama_tugas"
                        class="form-control @error('nama_tugas') is-invalid @enderror"
                        value="{{ old('nama_tugas', $tugas->nama_tugas) }}" placeholder="Masukkan nama tugas" required>
                    @error('nama_tugas')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Deskripsi Tugas --}}
                <div class="mb-4">
                    <label for="deskripsi" class="form-label fw-semibold">
                        <i class="fas fa-book me-1 text-primary"></i> Deskripsi Tugas
                    </label>
                    <input type="text" name="deskripsi" id="deskripsi"
                        class="form-control @error('deskripsi') is-invalid @enderror"
                        value="{{ old('deskripsi', $tugas->deskripsi) }}" placeholder="Masukkan deskripsi tugas" required>
                    @error('deskripsi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Tanggal Mulai dan Selesai --}}
                <div class="mb-4 row">
                    <div class="col-md-6">
                        <label for="tanggal_mulai" class="form-label fw-semibold">
                            <i class="fas fa-calendar-alt me-1 text-primary"></i> Tanggal Mulai
                        </label>
                        <input type="date" name="tanggal_mulai" id="tanggal_mulai"
                            class="form-control @error('tanggal_mulai') is-invalid @enderror"
                            value="{{ old('tanggal_mulai', \Carbon\Carbon::parse($tugas->tanggal_mulai)->format('Y-m-d')) }}" required>
                        @error('tanggal_mulai')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label for="tanggal_selesai" class="form-label fw-semibold">
                            <i class="fas fa-calendar-check me-1 text-primary"></i> Tanggal Selesai
                        </label>
                        <input type="date" name="tanggal_selesai" id="tanggal_selesai"
                            class="form-control @error('tanggal_selesai') is-invalid @enderror"
                            value="{{ old('tanggal_selesai', \Carbon\Carbon::parse($tugas->tanggal_selesai)->format('Y-m-d')) }}" required>
                        @error('tanggal_selesai')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                {{-- Status --}}
                <div class="mb-4">
                    <label for="status" class="form-label fw-semibold">
                        <i class="fas fa-check-circle me-1 text-primary"></i> Status Tugas
                    </label>
                    <select name="status" id="status" class="form-select @error('status') is-invalid @enderror" required>
                        <option value="belum" {{ $tugas->status == 'belum' ? 'selected' : '' }}>Belum Selesai</option>
                        <option value="selesai" {{ $tugas->status == 'selesai' ? 'selected' : '' }}>Selesai</option>
                    </select>
                    @error('status')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Tombol Aksi --}}
                <div class="d-flex justify-content-between mt-4">
                <a href="{{ route('tugas.index') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-left me-2"></i> Kembali
                    </a>
                    <button type="submit" class="btn btn-warning fw-semibold text-dark">
                        <i class="fas fa-save me-2"></i> Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
