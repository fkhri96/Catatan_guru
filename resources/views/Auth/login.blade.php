@php
    $sekarang = now()->locale('id');
    $sapaan = match (true) {
        $sekarang->hour < 11 => 'Selamat pagi',
        $sekarang->hour < 15 => 'Selamat siang',
        $sekarang->hour < 18 => 'Selamat sore',
        default => 'Selamat malam',
    };
    $fotoGerbang = 'img/sekolah/hero-gerbang-poster.jpg';
    $adaFotoGerbang = file_exists(public_path($fotoGerbang));
    $tungguDetik = (int) session('tunggu', 0);
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk | Catatan Guru</title>

    <link href="{{ asset('enno/assets/img/favicon.png') }}" rel="icon">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lora:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="{{ asset('css/catatan-design.css') }}?v={{ filemtime(public_path('css/catatan-design.css')) }}" rel="stylesheet">
    <script src="{{ asset('js/theme-toggle.js') }}"></script>

    <style>
        /*
         * Design Read: halaman masuk untuk guru dan admin, kelanjutan dari gerbang di beranda.
         * Dial: ENERGY 1 / RHYTHM 2 / MOTION 1. Alasan tiap keputusan: docs/keputusan-desain.md nomor 13.
         */
        .cg-login {
            min-height: 100vh;
            min-height: 100dvh;
            display: grid;
            grid-template-columns: minmax(0, 1fr);
            grid-template-rows: auto auto 1fr auto;
            background-color: var(--cg-canvas);
        }

        .cg-login-bar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 10px 16px;
        }

        .cg-login-home {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            min-height: 44px;
            color: var(--cg-ink);
            text-decoration: none;
        }

        .cg-login-home img {
            flex: none;
            width: 34px;
            height: 34px;
            object-fit: contain;
        }

        .cg-login-home strong {
            display: block;
            font-size: 15px;
            font-weight: 700;
            line-height: 1.25;
        }

        .cg-login-home span span {
            display: block;
            font-size: 12px;
            color: var(--cg-body);
        }

        .cg-login-home:hover strong {
            color: var(--cg-link);
        }

        .cg-login-visual {
            display: flex;
            flex-direction: column;
            background-color: #0F172A;
        }

        .cg-login-photo {
            display: block;
            width: 100%;
            height: 132px;
            object-fit: cover;
            object-position: 52% 46%;
        }

        .cg-login-greeting {
            padding: 14px 16px 16px;
            color: #FFFFFF;
            border-top: 3px solid var(--cg-primary);
        }

        .cg-login-greeting p {
            margin: 0;
        }

        .cg-login-greeting .cg-login-hello {
            font-family: var(--cg-font-display);
            font-size: 20px;
            font-weight: 700;
            line-height: 1.3;
        }

        .cg-login-greeting .cg-login-date {
            margin-top: 2px;
            font-size: 13px;
            color: #CBD5E1;
        }

        .cg-login-greeting .cg-login-about {
            display: none;
        }

        .cg-login-main {
            width: 100%;
            max-width: 432px;
            margin: 0 auto;
            padding: 24px 16px;
        }

        .cg-login-title {
            margin: 0 0 6px;
            font-family: var(--cg-font-display);
            font-size: 28px;
            font-weight: 700;
            line-height: 1.2;
            color: var(--cg-ink);
        }

        .cg-login-lead {
            margin: 0 0 22px;
            font-size: 15px;
            color: var(--cg-body);
        }

        .cg-notice {
            margin: 0 0 18px;
            padding: 12px 14px;
            border: 1px solid;
            font-size: 14px;
            font-weight: 500;
        }

        .cg-notice-error {
            background-color: var(--cg-danger-bg);
            color: var(--cg-danger-fg);
            border-color: var(--cg-danger-border);
        }

        .cg-notice-success {
            background-color: var(--cg-success-bg);
            color: var(--cg-success-fg);
            border-color: var(--cg-success-border);
        }

        .cg-field {
            margin-bottom: 18px;
        }

        .cg-label {
            display: block;
            margin-bottom: 6px;
            font-size: 14px;
            font-weight: 600;
            color: var(--cg-ink);
        }

        .cg-control {
            position: relative;
        }

        /* 16px mencegah Safari iPhone memperbesar halaman saat kolom disentuh */
        .cg-input {
            display: block;
            width: 100%;
            min-height: 48px;
            padding: 10px 14px;
            font-family: var(--cg-font-sans);
            font-size: 16px;
            line-height: 1.4;
            color: var(--cg-ink);
            background-color: var(--cg-canvas);
            border: 1px solid #818B98;
            border-radius: var(--cg-radius-none);
            transition: border-color 0.15s ease;
        }

        .cg-input::placeholder {
            color: var(--cg-body);
        }

        .cg-input:hover {
            border-color: var(--cg-ink);
        }

        .cg-input:focus {
            border-color: var(--cg-primary);
            box-shadow: inset 0 0 0 1px var(--cg-primary);
            outline: 2px solid var(--cg-focus);
            outline-offset: 1px;
        }

        .cg-input[aria-invalid="true"] {
            border-color: var(--cg-danger);
        }

        .cg-input-password {
            padding-right: 118px;
        }

        .cg-toggle-pw {
            position: absolute;
            top: 1px;
            right: 1px;
            bottom: 1px;
            min-width: 44px;
            padding: 0 14px;
            font-family: var(--cg-font-sans);
            font-size: 13px;
            font-weight: 600;
            color: var(--cg-link);
            background: transparent;
            border: 0;
        }

        .cg-toggle-pw:hover {
            background-color: var(--cg-surface-raised);
            color: var(--cg-link-hover);
        }

        .cg-field-error,
        .cg-caps {
            margin: 6px 0 0;
            font-size: 13px;
            font-weight: 500;
        }

        .cg-field-error {
            color: var(--cg-danger-fg);
        }

        .cg-caps {
            color: var(--cg-warning-fg);
        }

        .cg-caps[hidden] {
            display: none;
        }

        .cg-remember {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            min-height: 44px;
            padding: 4px 0;
            margin-bottom: 12px;
        }

        .cg-remember input {
            flex: none;
            width: 20px;
            height: 20px;
            margin: 1px 0 0;
            accent-color: var(--cg-primary);
        }

        .cg-remember label {
            font-size: 14px;
            font-weight: 500;
            color: var(--cg-ink);
        }

        .cg-remember small {
            display: block;
            font-size: 13px;
            font-weight: 400;
            color: var(--cg-body);
        }

        .cg-submit {
            width: 100%;
            min-height: 48px;
            font-size: 16px;
            font-weight: 600;
        }

        .cg-help {
            margin-top: 20px;
            border-top: 1px solid var(--cg-border);
            border-bottom: 1px solid var(--cg-border);
        }

        .cg-help summary {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            min-height: 48px;
            font-size: 14px;
            font-weight: 600;
            color: var(--cg-ink);
            list-style: none;
        }

        .cg-help summary::-webkit-details-marker {
            display: none;
        }

        .cg-help summary::after {
            content: "+";
            font-size: 20px;
            font-weight: 400;
            line-height: 1;
            color: var(--cg-body);
        }

        .cg-help[open] summary::after {
            content: "\2212";
        }

        .cg-help summary:hover {
            color: var(--cg-link);
        }

        .cg-help p {
            margin: 0 0 14px;
            font-size: 14px;
            line-height: 1.6;
            color: var(--cg-body);
        }

        .cg-help a {
            font-weight: 600;
            color: var(--cg-link);
        }

        .cg-login-foot {
            margin: 0;
            padding: 12px 16px 20px;
            font-size: 12px;
            color: var(--cg-body);
            text-align: center;
        }

        @media (max-width: 899.98px) and (max-height: 700px) {
            .cg-login-photo {
                height: 92px;
            }
        }

        @media (min-width: 900px) {
            .cg-login {
                grid-template-columns: minmax(0, 11fr) minmax(400px, 9fr);
                grid-template-rows: auto 1fr auto;
            }

            .cg-login-visual {
                grid-column: 1;
                grid-row: 1 / -1;
            }

            .cg-login-bar,
            .cg-login-main,
            .cg-login-foot {
                grid-column: 2;
            }

            .cg-login-bar {
                padding: 18px 32px;
            }

            .cg-login-photo {
                flex: 1 1 0;
                height: auto;
                min-height: 220px;
            }

            .cg-login-greeting {
                padding: 32px 40px 36px;
            }

            .cg-login-greeting .cg-login-hello {
                font-size: clamp(26px, 1rem + 1.4vw, 36px);
            }

            .cg-login-greeting .cg-login-date {
                margin-top: 6px;
                font-size: 15px;
            }

            .cg-login-greeting .cg-login-about {
                display: block;
                max-width: 46ch;
                margin-top: 16px;
                font-size: 15px;
                line-height: 1.6;
                color: #CBD5E1;
            }

            .cg-login-main {
                align-self: center;
                padding: 16px 32px;
            }

            .cg-login-title {
                font-size: 34px;
            }
        }
    </style>
</head>
<body>

<div class="cg-login">
    <header class="cg-login-bar">
        <a class="cg-login-home" href="{{ route('welcome') }}" aria-label="Catatan Guru, kembali ke beranda">
            <img src="{{ asset('img/download-removebg-preview.png') }}" alt="" width="34" height="34">
            <span>
                <strong>Catatan Guru</strong>
                <span>Kembali ke beranda</span>
            </span>
        </a>
        <button type="button" class="cg-btn cg-btn-secondary" data-theme-toggle aria-pressed="false" aria-label="Aktifkan tema gelap">
            <span data-theme-label>Tema Gelap</span>
        </button>
    </header>

    <section class="cg-login-visual" aria-label="SMK Muhammadiyah 4 Boyolali">
        @if ($adaFotoGerbang)
            <img class="cg-login-photo"
                 src="{{ asset($fotoGerbang) }}?v={{ filemtime(public_path($fotoGerbang)) }}"
                 alt="Tampak depan gedung SMK Muhammadiyah 4 Boyolali"
                 width="1280" height="720"
                 fetchpriority="high">
        @endif
        <div class="cg-login-greeting">
            <p class="cg-login-hello">{{ $sapaan }}, Bapak&nbsp;dan&nbsp;Ibu&nbsp;Guru</p>
            <p class="cg-login-date">{{ $sekarang->translatedFormat('l, j F Y') }}</p>
            <p class="cg-login-about">Jadwal hari ini, catatan materi, dan absensi siswa sudah menunggu di dalam.</p>
        </div>
    </section>

    <main class="cg-login-main">
        <h1 class="cg-login-title">Masuk ke akun Anda</h1>
        <p class="cg-login-lead">Gunakan email dan password yang diberikan admin sekolah.</p>

        @if (session('error'))
            <div class="cg-notice cg-notice-error" role="alert">{{ session('error') }}</div>
        @elseif (session('success'))
            <div class="cg-notice cg-notice-success" role="status">{{ session('success') }}</div>
        @endif

        <form id="login-form" method="POST" action="{{ route('login.post') }}" data-tunggu="{{ $tungguDetik }}">
            @csrf

            <div class="cg-field">
                <label class="cg-label" for="email">Email</label>
                <input type="email"
                       id="email"
                       name="email"
                       class="cg-input"
                       value="{{ old('email') }}"
                       placeholder="nama@email.com"
                       autocomplete="username"
                       autocapitalize="none"
                       spellcheck="false"
                       required
                       @error('email') aria-invalid="true" aria-describedby="email-error" @enderror>
                @error('email')
                    <p class="cg-field-error" id="email-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="cg-field">
                <label class="cg-label" for="password">Password</label>
                <div class="cg-control">
                    <input type="password"
                           id="password"
                           name="password"
                           class="cg-input cg-input-password"
                           autocomplete="current-password"
                           required
                           aria-describedby="caps-hint @error('password') password-error @enderror"
                           @error('password') aria-invalid="true" @enderror>
                    <button type="button"
                            class="cg-toggle-pw"
                            id="toggle-password"
                            aria-controls="password"
                            aria-label="Tampilkan password">Tampilkan</button>
                </div>
                <p class="cg-caps" id="caps-hint" role="status" hidden>Caps Lock sedang aktif.</p>
                @error('password')
                    <p class="cg-field-error" id="password-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="cg-remember">
                <input type="checkbox" id="remember" name="remember" value="1" @checked(old('remember'))>
                <label for="remember">
                    Ingat saya di perangkat ini
                    <small>Jangan dicentang di komputer yang dipakai bersama.</small>
                </label>
            </div>

            <button type="submit" class="cg-btn cg-btn-primary cg-submit" id="submit-btn">Masuk</button>
        </form>

        <details class="cg-help">
            <summary>Lupa password atau belum punya akun?</summary>
            <p>Akun dan password diatur oleh admin sekolah. Temui admin atau telepon sekolah di <a href="tel:0276324016">0276-324016</a>, lalu sebutkan nama dan email Anda. Setelah masuk, password bisa diganti sendiri di menu Pengaturan Akun.</p>
        </details>
    </main>

    <footer class="cg-login-foot">&copy; {{ date('Y') }} Catatan Guru, SMK Muhammadiyah 4 Boyolali.</footer>
</div>

<script>
    (function () {
        var form = document.getElementById('login-form');
        var email = document.getElementById('email');
        var password = document.getElementById('password');
        var toggle = document.getElementById('toggle-password');
        var submit = document.getElementById('submit-btn');
        var caps = document.getElementById('caps-hint');
        var wait = parseInt(form.dataset.tunggu, 10) || 0;

        toggle.addEventListener('click', function () {
            var reveal = password.type === 'password';
            password.type = reveal ? 'text' : 'password';
            toggle.textContent = reveal ? 'Sembunyikan' : 'Tampilkan';
            toggle.setAttribute('aria-label', reveal ? 'Sembunyikan password' : 'Tampilkan password');
        });

        function updateCaps(event) {
            if (typeof event.getModifierState === 'function') {
                caps.hidden = !event.getModifierState('CapsLock');
            }
        }
        password.addEventListener('keydown', updateCaps);
        password.addEventListener('keyup', updateCaps);
        password.addEventListener('blur', function () { caps.hidden = true; });

        function ready() {
            submit.disabled = false;
            submit.textContent = 'Masuk';
        }

        form.addEventListener('submit', function () {
            submit.disabled = true;
            submit.textContent = 'Memeriksa akun...';
        });

        window.addEventListener('pageshow', function (event) {
            if (event.persisted) ready();
        });

        // Batas sebenarnya ada di server; hitung mundur ini hanya memberi tahu kapan bisa mencoba lagi
        if (wait > 0) {
            var until = Date.now() + wait * 1000;
            submit.disabled = true;
            (function tick() {
                var left = Math.ceil((until - Date.now()) / 1000);
                if (left <= 0) {
                    ready();
                    return;
                }
                submit.textContent = 'Coba lagi dalam ' + left + ' detik';
                setTimeout(tick, 250);
            })();
        }

        // Di HP fokus otomatis membuka keyboard dan menutupi halaman, jadi hanya untuk mouse
        if (window.matchMedia('(pointer: fine)').matches) {
            (email.value ? password : email).focus({ preventScroll: true });
        }
    })();
</script>

</body>
</html>
