<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Login | M-Tugas</title>

    <!-- Fonts -->
    <link href="{{ asset('sbadmin2/vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,300,400,700" rel="stylesheet">

    <!-- Styles -->
    <link href="{{ asset('sbadmin2/css/sb-admin-2.min.css') }}" rel="stylesheet">

    <style>
        html, body { height: 100%; }
        .center-wrapper {
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .logo {
            display: block;
            margin: 10px auto 20px;
            width: 120px;
            max-width: 100%;
            height: auto;
        }
        .form-control {
            border-radius: 50px !important;
            padding: 0.75rem 1.25rem;
        }
        .btn {
            border-radius: 50px !important;
            padding: 0.6rem 1.25rem;
        }
        .invalid-feedback {
            font-size: 0.875em;
        }
        .card {
            border-radius: 20px;
        }
        .text-center p a {
            font-weight: 600;
        }
        .card-body {
            padding: 2rem;
        }
        @media (min-width: 768px) {
            .card { width: 500px; }
            .logo { width: 180px; }
            .card-body { padding: 3rem; }
        }
        @media (min-width: 1200px) {
            .logo { width: 200px; }
        }
        @media (max-width: 767.98px) and (orientation: landscape) {
            .card-body { padding: 1.5rem; }
            .logo { width: 100px; }
            .form-control, .btn { font-size: 0.9rem; }
            h1.h4 { font-size: 1.2rem; }
        }
    </style>
</head>
<body class="bg-gradient-primary">

    <div class="container center-wrapper">
        <div class="card shadow border-0">
            <div class="card-body">
                <div class="text-center">
                    <h1 class="h4 text-gray-900 mb-2">M-Tugas Login</h1>
                    <img src="{{ asset('img/download-removebg-preview.png') }}" class="logo" alt="Logo Sekolah">
                </div>

                @if(session('error'))
                    <div class="alert alert-danger text-center mt-3">
                        {{ session('error') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login.post') }}">
                    @csrf

                    <div class="form-group mb-3">
                        <input type="email"
                            class="form-control @error('email') is-invalid @enderror"
                            name="email"
                            placeholder="Masukkan Email"
                            value="{{ old('email') }}"
                            autofocus>
                        @error('email')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group mb-4">
                        <input type="password"
                            class="form-control @error('password') is-invalid @enderror"
                            name="password"
                            placeholder="Masukkan Password">
                        @error('password')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-primary btn-user btn-block">
                        Login
                    </button>
                </form>

                <div class="text-center mt-4">
                    <p class="small">Kembali ke beranda? <a href="{{ url('/') }}">Klik Di sini</a></p>
                </div>
            </div>
        </div>
    </div>

    <!-- JS -->
    <script src="{{ asset('sbadmin2/vendor/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('sbadmin2/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('sbadmin2/vendor/jquery-easing/jquery.easing.min.js') }}"></script>
    <script src="{{ asset('sbadmin2/js/sb-admin-2.min.js') }}"></script>
    <script src="{{ asset('sweetalrt2/dist/sweetalert2.all.min.js') }}"></script>

    @if(session('success'))
    <script>
        Swal.fire({
            title: "Sukses",
            text: "{{ session('success') }}",
            icon: "success"
        });
    </script>
    @endif

    @if(session('error'))
    <script>
        Swal.fire({
            title: "Gagal",
            text: "{{ session('error') }}",
            icon: "error"
        });
    </script>
    @endif
</body>
</html>
