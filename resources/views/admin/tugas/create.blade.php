@extends('layoauts/app')

@section('content')
    <h1 class="h3 mb-4 text-gray-800 fw-bold">
        <i class="fas fa-plus me-2"></i> {{ $title }}
    </h1>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-warning d-flex justify-content-between align-items-center">
            <a href="{{ route('tugas.index') }}" class="btn btn-sm btn-success">
                <i class="fas fa-arrow-left me-2"></i> Kembali
            </a>
        </div>

        <div class="card-body px-4 py-4">
            <form action="{{ route('tugas.store') }}" method="POST">
                @csrf

                <div class="mb-4">
                    <label class="form-label fw-semibold">
                        <i class="fas fa-user text-primary me-1"></i> <span class="text-danger">*</span> Nama Siswa
                    </label>
                    <select name="user_id" class="form-select @error('user_id') is-invalid @enderror" required>
                        <option disabled selected>-- Pilih Nama --</option>
                        @foreach ($murid as $user)
                            <option value="{{ $user->id }}" {{ old('user_id') == $user->id ? 'selected' : '' }}>
                                {{ $user->nama }}
                            </option>
                        @endforeach
                    </select>
                    @error('user_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">
                        <i class="fas fa-book text-primary me-1"></i> <span class="text-danger">*</span> Nama Matapelajaran
                    </label>
                    <input type="text"
                           name="nama_tugas"
                           class="form-control @error('nama_tugas') is-invalid @enderror"
                           value="{{ old('nama_tugas') }}"
                           placeholder="Contoh: Rangkuman Bab 3"
                           required>
                    @error('nama_tugas')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">
                        <i class="fas fa-tasks text-primary me-1"></i> <span class="text-danger">*</span> Deskripsi Tugas
                    </label>
                    <textarea name="deskripsi"
                              class="form-control @error('deskripsi') is-invalid @enderror"
                              rows="4"
                              placeholder="Contoh: Buat rangkuman Bab 3..."
                              required>{{ old('deskripsi') }}</textarea>
                    @error('deskripsi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="row">
                    <div class="col-md-6 mb-4">
                        <label class="form-label fw-semibold">
                            <i class="fas fa-calendar-alt text-primary me-1"></i> <span class="text-danger">*</span> Tanggal Mulai
                        </label>
                        <input type="date"
                               name="tanggal_mulai"
                               class="form-control @error('tanggal_mulai') is-invalid @enderror"
                               value="{{ old('tanggal_mulai', date('Y-m-d')) }}"
                               required>
                        @error('tanggal_mulai')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-4">
                        <label class="form-label fw-semibold">
                            <i class="fas fa-calendar-check text-primary me-1"></i> <span class="text-danger">*</span> Tanggal Selesai
                        </label>
                        <input type="date"
                               name="tanggal_selesai"
                               class="form-control @error('tanggal_selesai') is-invalid @enderror"
                               value="{{ old('tanggal_selesai') }}"
                               required>
                        @error('tanggal_selesai')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="d-flex justify-content-between">
                    <button type="reset" class="btn btn-secondary btn-sm px-4 fw-semibold rounded-3">
                        <i class="fas fa-undo me-2"></i> Reset
                    </button>

                    <button type="submit" class="btn btn-primary btn-sm px-4 fw-semibold rounded-3">
                        <i class="fas fa-save me-2"></i> Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection 
