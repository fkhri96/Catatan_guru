<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk | Catatan Guru</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700&display=swap" rel="stylesheet">
    <link href="{{ asset('sbadmin2/css/sb-admin-2.min.css') }}" rel="stylesheet">

    <style>
        /*
         * Arah desain: halaman masuk untuk guru, tenang dan jelas.
         * Dial: ENERGY 1 / RHYTHM 1 / MOTION 1.
         * Warna: satu biru merek (#2e59d9 untuk aksi, #224abe untuk panel) + netral.
         * Nunito dipakai karena sama dengan dashboard SB Admin 2 di aplikasi ini.
         */
        :root {
            --brand: #2e59d9;
            --brand-dark: #224abe;
            --ink: #1f2433;
            --muted: #5a5c69;
            --border: #858796;
            --danger: #b42318;
            --danger-bg: #fdecea;
            --danger-line: #f1b4b0;
        }

        *, *::before, *::after { box-sizing: border-box; }

        html { color-scheme: light; }

        body {
            margin: 0;
            font-family: 'Nunito', system-ui, -apple-system, 'Segoe UI', Roboto, sans-serif;
            font-size: 1rem;
            line-height: 1.5;
            color: var(--ink);
            background: #fff;
        }

        a[href], button, label[for] { cursor: pointer; }
        button:disabled { cursor: not-allowed; }

        :focus-visible {
            outline: 3px solid var(--brand);
            outline-offset: 2px;
        }

        /* Mobile first: pita merek di atas, formulir di bawah */
        .login {
            min-height: 100vh;
            min-height: 100dvh;
            display: grid;
            grid-template-rows: auto 1fr;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 0.875rem;
            padding: 1rem 1.25rem;
            color: #fff;
            background: var(--brand-dark);
        }

        .brand-mark {
            flex: none;
            display: grid;
            place-items: center;
            width: 52px;
            height: 52px;
        }

        .brand-mark img {
            display: block;
            max-width: 100%;
            max-height: 100%;
            height: auto;
        }

        .brand-name {
            margin: 0;
            font-size: 1.25rem;
            font-weight: 700;
            line-height: 1.2;
            overflow-wrap: anywhere;
        }

        .panel {
            display: flex;
            flex-direction: column;
            padding: 2rem 1.25rem 1.25rem;
        }

        .panel-body {
            width: 100%;
            max-width: 25rem;
            margin: auto;
        }

        .title {
            margin: 0 0 0.25rem;
            font-size: clamp(1.5rem, 1.2rem + 1.2vw, 1.875rem);
            font-weight: 700;
            line-height: 1.2;
        }

        .lead {
            margin: 0 0 1.75rem;
            color: var(--muted);
        }

        .alert-error {
            margin: 0 0 1.25rem;
            padding: 0.75rem 1rem;
            color: #8a1c14;
            background: var(--danger-bg);
            border: 1px solid var(--danger-line);
            border-radius: 8px;
            font-weight: 600;
        }

        .field { margin-bottom: 1.25rem; }

        .label {
            display: block;
            margin-bottom: 0.375rem;
            font-size: 0.9375rem;
            font-weight: 600;
        }

        .control { position: relative; }

        .input {
            display: block;
            width: 100%;
            height: 3rem;
            padding: 0 0.875rem;
            font: inherit;
            color: var(--ink);
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 8px;
            transition: border-color 0.15s ease;
        }

        .input:hover { border-color: var(--ink); }
        .input:focus { border-color: var(--brand); }
        .input[aria-invalid="true"] { border-color: var(--danger); }
        .input-password { padding-right: 7rem; }

        .toggle {
            position: absolute;
            top: 0;
            right: 0;
            height: 3rem;
            min-width: 2.75rem;
            padding: 0 0.875rem;
            font: inherit;
            font-size: 0.875rem;
            font-weight: 600;
            color: var(--brand-dark);
            background: transparent;
            border: 0;
            border-radius: 0 8px 8px 0;
            transition: background-color 0.15s ease;
        }

        .toggle:hover { background: #eef2fd; }
        .toggle:active { background: #dfe6fb; }

        .error {
            margin: 0.375rem 0 0;
            font-size: 0.875rem;
            color: var(--danger);
        }

        .submit {
            display: block;
            width: 100%;
            height: 3rem;
            font: inherit;
            font-weight: 700;
            color: #fff;
            background: var(--brand);
            border: 0;
            border-radius: 8px;
            transition: background-color 0.15s ease;
        }

        .submit:hover { background: var(--brand-dark); }
        .submit:active { background: #1b3a9a; }
        .submit:disabled { background: #6c757d; }

        .back {
            display: inline-block;
            margin-top: 1rem;
            padding: 0.75rem 0;
            font-size: 0.9375rem;
            font-weight: 600;
            color: var(--brand-dark);
            text-decoration: underline;
            text-underline-offset: 3px;
        }

        .back:hover { color: var(--ink); }

        .foot {
            margin: 2rem 0 0;
            font-size: 0.875rem;
            color: var(--muted);
            text-align: center;
        }

        /* Desktop: panel merek di kiri, formulir di kanan */
        @media (min-width: 48em) {
            .login {
                grid-template-columns: 5fr 7fr;
                grid-template-rows: 1fr;
            }

            .brand {
                flex-direction: column;
                align-items: center;
                justify-content: center;
                gap: 1.75rem;
                padding: 3rem;
                text-align: center;
            }

            .brand-mark {
                width: clamp(200px, 18vw, 320px);
                height: clamp(200px, 18vw, 320px);
            }

            .brand-mark img { width: 100%; }

            .brand-name { font-size: clamp(1.75rem, 3vw, 2.5rem); }

            .panel { padding: 3rem 2rem 1.5rem; }
        }

        @media (prefers-reduced-motion: reduce) {
            * { transition: none !important; }
        }
    </style>
</head>
<body>

<div class="login">
    <header class="brand">
        <div class="brand-mark">
            <img src="{{ asset('img/download-removebg-preview.png') }}"
                 alt="Logo Sekolah"
                 width="120" height="120"
                 fetchpriority="high">
        </div>
        <p class="brand-name">Catatan Guru</p>
    </header>

    <div class="panel">
        <main class="panel-body">
            <h1 class="title">Selamat Datang</h1>
            <p class="lead">Masukkan email dan password untuk melanjutkan.</p>

            @if(session('error'))
                <div class="alert-error" role="alert">{{ session('error') }}</div>
            @endif

            <form id="login-form" method="POST" action="{{ route('login.post') }}">
                @csrf

                <div class="field">
                    <label class="label" for="email">Email</label>
                    <input type="email"
                           id="email"
                           name="email"
                           class="input"
                           value="{{ old('email') }}"
                           autocomplete="username"
                           @error('email') aria-invalid="true" aria-describedby="email-error" @enderror>
                    @error('email')
                        <p class="error" id="email-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="field">
                    <label class="label" for="password">Password</label>
                    <div class="control">
                        <input type="password"
                               id="password"
                               name="password"
                               class="input input-password"
                               autocomplete="current-password"
                               @error('password') aria-invalid="true" aria-describedby="password-error" @enderror>
                        <button type="button"
                                class="toggle"
                                id="toggle-password"
                                aria-controls="password"
                                aria-label="Tampilkan password">Tampilkan</button>
                    </div>
                    @error('password')
                        <p class="error" id="password-error">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit" class="submit" id="submit-btn">Masuk</button>
            </form>

            <a class="back" href="{{ url('/') }}">Kembali ke beranda</a>
        </main>

        <footer>
            <p class="foot">&copy; {{ date('Y') }} Catatan Guru</p>
        </footer>
    </div>
</div>

<script>
    (function () {
        var form = document.getElementById('login-form');
        var password = document.getElementById('password');
        var toggle = document.getElementById('toggle-password');
        var submit = document.getElementById('submit-btn');

        toggle.addEventListener('click', function () {
            var reveal = password.type === 'password';
            password.type = reveal ? 'text' : 'password';
            toggle.textContent = reveal ? 'Sembunyikan' : 'Tampilkan';
            toggle.setAttribute('aria-label', reveal ? 'Sembunyikan password' : 'Tampilkan password');
        });

        // Cegah klik ganda dan beri tahu bahwa permintaan sedang diproses
        form.addEventListener('submit', function () {
            submit.disabled = true;
            submit.textContent = 'Memproses...';
        });

        // Tombol Back di browser memulihkan halaman dari cache dengan tombol masih nonaktif
        window.addEventListener('pageshow', function (event) {
            if (event.persisted) {
                submit.disabled = false;
                submit.textContent = 'Masuk';
            }
        });
    })();
</script>

@if(session('success'))
    <script src="{{ asset('sweetalrt2/dist/sweetalert2.all.min.js') }}"></script>
    <script>
        Swal.fire({
            title: 'Sukses',
            text: @json(session('success')),
            icon: 'success',
            confirmButtonColor: '#2e59d9'
        });
    </script>
@endif

</body>
</html>