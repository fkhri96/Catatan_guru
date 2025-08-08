@extends('layoauts.app')

@section('content')
<div class="container-fluid py-4 bg-gray-50 min-h-screen">
    <div class="row">
        <div class="col-12 col-md-8 col-lg-6">
            <div class="card border-0 shadow-sm rounded-xl overflow-hidden">
                <div class="card-header bg-primary text-white py-4 d-flex align-items-center">
                    <i class="fas fa-user-circle fa-2x me-3"></i>
                    <h1 class="h4 font-weight-bold mb-0 text-white">DETAIL AKUN</h1>
                </div>

                <div class="card-body p-4 p-md-5">
                    <div class="list-group">
                        <div class="list-group-item list-group-item-action py-3">
                            <small class="text-muted text-uppercase d-block">Nama Lengkap</small>
                            <p class="font-weight-bold mb-0">Yanto</p>
                        </div>
                        <div class="list-group-item list-group-item-action py-3">
                            <small class="text-muted text-uppercase d-block">Email</small>
                            <p class="font-weight-bold mb-0">yanto@gmail.com</p>
                        </div>
                    </div>

                    <div class="mt-5">
                        <a href="{{ route('pengaturan.index') }}" class="btn btn-primary btn-block text-white py-2 shadow-sm">
                            <i class="fas fa-key me-2"></i> Edit Sandi
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
