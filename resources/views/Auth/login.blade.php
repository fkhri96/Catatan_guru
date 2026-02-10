<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Login | Catatan Guru</title>

    <!-- Fonts -->
    <link href="{{ asset('sbadmin2/vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@600;700&family=Roboto:wght@400;500&display=swap" rel="stylesheet">

    <!-- Styles -->
    <link href="{{ asset('sbadmin2/css/sb-admin-2.min.css') }}" rel="stylesheet">

    <style>
        html, body {
            height: 100%;
            font-family: 'Nunito', sans-serif;
            background: linear-gradient(135deg, #4e73df, #1cc88a);
            overflow: hidden;
        }

        body::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: rgba(255, 255, 255, 0.05);
            transform: rotate(25deg);
            pointer-events: none;
        }

        .center-wrapper {
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .card {
            border-radius: 25px;
            box-shadow: 0 15px 40px rgba(0,0,0,0.2);
            overflow: hidden;
            transition: transform 0.3s ease;
        }

        .card:hover {
            transform: translateY(-5px);
        }

        .card-body {
            padding: 3rem;
            background: #fff;
        }

        .logo {
            display: block;
            margin: 0 auto 25px;
            width: 150px;
            animation: float 3s ease-in-out infinite;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }

        .form-control {
            border-radius: 50px !important;
            padding: 0.75rem 1.25rem;
            border: 1px solid #ddd;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            border-color: #1cc88a;
            box-shadow: 0 0 8px rgba(28, 200, 138, 0.3);
        }

        .btn {
            border-radius: 50px !important;
            padding: 0.7rem 1.25rem;
            font-weight: 600;
            background: linear-gradient(90deg, #4e73df, #1cc88a);
            border: none;
            transition: all 0.3s ease;
        }

        .btn:hover {
            opacity: 0.9;
            transform: translateY(-2px);
        }

        .invalid-feedback {
            font-size: 0.875em;
        }

        .text-center p a {
            font-weight: 600;
            color: #4e73df;
            transition: all 0.3s ease;
        }

        .text-center p a:hover {
            color: #1cc88a;
        }

        /* Judul login */
        .login-title {
            font-family: 'Poppins', sans-serif;
            font-weight: 700;
            font-size: 2rem;
            background: linear-gradient(90deg, #4e73df, #1cc88a);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            text-shadow: 1px 1px 5px rgba(0,0,0,0.2);
            letter-spacing: 1px;
            margin-bottom: 10px;
        }

        /* Subjudul login */
        .login-subtitle {
            font-family: 'Roboto', sans-serif;
            font-weight: 500;
            font-size: 1rem;
            color: #6c757d;
            letter-spacing: 0.5px;
            line-height: 1.5;
            margin-bottom: 25px;
        }

        @media (max-width: 767.98px) {
            .card-body { padding: 2rem; }
            .logo { width: 120px; }
            .form-control, .btn { font-size: 0.9rem; }
            .login-title { font-size: 1.5rem; }
            .login-subtitle { font-size: 0.9rem; }
        }
    </style>
</head>
<body>

<div class="container center-wrapper">
    <div class="card shadow border-0">
        <div class="card-body text-center">
            <!-- Judul & Subjudul Login -->
            <h1 class="login-title">Selamat Datang</h1>
            <p class="login-subtitle">Masukkan email dan password.</p>
            <img src="{{ asset('img/download-removebg-preview.png') }}" class="logo" alt="Logo Sekolah">

            <!-- Error -->
            @if(session('error'))
                <div class="alert alert-danger text-center mt-3">
                    {{ session('error') }}
                </div>
            @endif

            <!-- Form Login -->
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
