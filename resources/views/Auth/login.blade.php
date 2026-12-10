@php
    $findSchoolAsset = function (string $baseName, array $exts): ?string {
        foreach ($exts as $ext) {
            $rel = "img/sekolah/{$baseName}.{$ext}";
            if (file_exists(public_path($rel))) {
                return asset($rel);
            }
        }
        return null;
    };
    $loginAnim   = $findSchoolAsset('sekolah-1', ['gif', 'webp', 'jpg', 'jpeg', 'png']);
    $loginStatic = $findSchoolAsset('sekolah-1', ['jpg', 'jpeg', 'png', 'webp', 'gif']) ?? $loginAnim;
    $loginHasGif = $loginAnim && str_ends_with(strtolower($loginAnim), '.gif');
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
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="{{ asset('css/catatan-design.css') }}" rel="stylesheet">
    <script src="{{ asset('js/theme-toggle.js') }}"></script>

    <style>
        /*
         * Design Read: halaman masuk untuk guru dan admin Catatan Guru.
         * Mengikuti DESIGN.md dengan aksen biru (#0969DA) dan panel gelap #0F172A.
         * Dial: ENERGY 1 / RHYTHM 1 / MOTION 1.
         */
        .cg-login {
            min-height: 100vh;
            min-height: 100dvh;
            display: grid;
            grid-template-rows: auto 1fr;
            background-color: var(--cg-canvas);
        }

        .cg-login-brand {
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 16px 20px;
            background-color: var(--cg-header-bg);
            color: var(--cg-header-fg);
            border-bottom: 1px solid var(--cg-header-border);
        }

        .cg-login-backdrop {
            position: absolute;
            inset: 0;
            z-index: 0;
        }

        .cg-login-backdrop picture {
            display: block;
            width: 100%;
            height: 100%;
        }

        .cg-login-backdrop img {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: 50% 54%;
            opacity: 0.34;
        }

        .cg-login-backdrop::after {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(180deg, rgba(15, 23, 42, 0.72) 0%, rgba(15, 23, 42, 0.88) 100%);
        }

        .cg-login-brand > *:not(.cg-login-backdrop) {
            position: relative;
            z-index: 1;
        }

        .cg-login-pause {
            margin-top: 8px;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            min-height: 36px;
            padding: 4px 10px;
            background-color: rgba(15, 23, 42, 0.82);
            color: #F8FAFC;
            border: 1px solid rgba(203, 213, 225, 0.45);
            border-radius: var(--cg-radius-xs);
            font-family: var(--cg-font-sans);
            font-size: 12px;
            font-weight: 500;
        }

        .cg-login-pause:hover {
            background-color: #1E293B;
            color: #FFFFFF;
            border-color: #FFFFFF;
        }

        .cg-login-mark {
            flex: none;
            width: 44px;
            height: 44px;
            display: grid;
            place-items: center;
        }

        .cg-login-mark img {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .cg-login-brand-name {
            margin: 0;
            font-size: 20px;
            font-weight: 600;
            line-height: 1.25;
            color: var(--cg-header-fg);
        }

        .cg-login-brand-sub {
            margin: 2px 0 0;
            font-size: 12px;
            color: var(--cg-header-muted);
        }

        .cg-login-panel {
            display: flex;
            flex-direction: column;
            padding: 20px 16px 24px;
            background-color: var(--cg-canvas);
        }

        .cg-login-top {
            display: flex;
            justify-content: flex-end;
            margin-bottom: 16px;
        }

        .cg-login-card {
            width: 100%;
            max-width: 380px;
            margin: auto;
        }

        .cg-login-title {
            margin: 0 0 6px;
            font-size: clamp(24px, 1.3rem + 1vw, 32px);
            font-weight: 600;
            line-height: 1.25;
            color: var(--cg-ink);
        }

        .cg-login-lead {
            margin: 0 0 24px;
            font-size: 14px;
            color: var(--cg-body);
        }

        .cg-form-box {
            padding: 20px;
            background-color: var(--cg-surface);
            border: 1px solid var(--cg-border);
            border-radius: var(--cg-radius-none);
        }

        .cg-alert-error {
            margin: 0 0 16px;
            padding: 12px 14px;
            background-color: var(--cg-danger-bg);
            color: var(--cg-danger-fg);
            border: 1px solid var(--cg-danger-border);
            border-radius: var(--cg-radius-none);
            font-size: 14px;
            font-weight: 500;
        }

        .cg-field {
            margin-bottom: 16px;
        }

        .cg-label {
            display: block;
            margin-bottom: 6px;
            font-size: 14px;
            font-weight: 500;
            color: var(--cg-ink);
        }

        .cg-control {
            position: relative;
        }

        .cg-input {
            display: block;
            width: 100%;
            min-height: 44px;
            padding: 8px 12px;
            font-family: var(--cg-font-sans);
            font-size: 14px;
            line-height: 1.43;
            color: var(--cg-ink);
            background-color: var(--cg-canvas);
            border: 1px solid var(--cg-border);
            border-radius: var(--cg-radius-none);
            transition: border-color 0.15s ease;
        }

        .cg-input:hover {
            border-color: var(--cg-body);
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
            padding-right: 108px;
        }

        .cg-toggle-pw {
            position: absolute;
            top: 0;
            right: 0;
            min-height: 44px;
            min-width: 44px;
            padding: 0 12px;
            font-family: var(--cg-font-sans);
            font-size: 12px;
            font-weight: 600;
            color: var(--cg-link);
            background: transparent;
            border: 0;
            border-left: 1px solid var(--cg-border);
            border-radius: var(--cg-radius-none);
        }

        .cg-toggle-pw:hover {
            background-color: var(--cg-surface-raised);
            color: var(--cg-link-hover);
        }

        .cg-field-error {
            margin: 6px 0 0;
            font-size: 12px;
            font-weight: 500;
            color: var(--cg-danger-fg);
        }

        .cg-submit {
            width: 100%;
            min-height: 44px;
            margin-top: 4px;
        }

        .cg-back-link {
            display: inline-flex;
            align-items: center;
            min-height: 44px;
            margin-top: 12px;
            font-size: 14px;
            font-weight: 500;
            color: var(--cg-link);
            text-decoration: none;
        }

        .cg-back-link:hover {
            color: var(--cg-link-hover);
            text-decoration: underline;
            text-underline-offset: 3px;
        }

        .cg-login-foot {
            margin: 24px 0 0;
            font-size: 12px;
            color: var(--cg-body);
            text-align: center;
        }

        @media (min-width: 768px) {
            .cg-login {
                grid-template-columns: 5fr 7fr;
                grid-template-rows: 1fr;
            }

            .cg-login-brand {
                flex-direction: column;
                justify-content: center;
                text-align: center;
                gap: 16px;
                padding: 40px 32px;
                border-bottom: 0;
                border-right: 1px solid var(--cg-header-border);
            }

            .cg-login-mark {
                width: 128px;
                height: 128px;
            }

            .cg-login-brand-name {
                font-size: 32px;
            }

            .cg-login-brand-sub {
                font-size: 14px;
            }

            .cg-login-panel {
                padding: 24px 32px;
            }
        }
    </style>
</head>
<body>

<div class="cg-login">
    <header class="cg-login-brand">
        @if ($loginAnim)
            <div class="cg-login-backdrop" aria-hidden="true">
                <picture>
                    <source srcset="{{ $loginStatic }}" media="(prefers-reduced-motion: reduce)">
                    <img src="{{ $loginAnim }}"
                         data-anim-src="{{ $loginAnim }}"
                         data-static-src="{{ $loginStatic }}"
                         alt=""
                         id="cg-login-bg-img"
                         width="1280" height="720">
                </picture>
            </div>
        @endif
        <div class="cg-login-mark">
            <img src="{{ asset('img/download-removebg-preview.png') }}"
                 alt="Logo SMK Muhammadiyah 4 Boyolali"
                 width="128" height="128"
                 fetchpriority="high">
        </div>
        <div>
            <p class="cg-login-brand-name">Catatan Guru</p>
            <p class="cg-login-brand-sub">SMK Muhammadiyah 4 Boyolali</p>
            @if ($loginHasGif)
                <button type="button"
                        class="cg-login-pause"
                        id="cg-login-pause-btn"
                        aria-pressed="false"
                        aria-label="Jeda animasi latar gerbang sekolah">
                    <span data-pause-label>Jeda animasi</span>
                </button>
            @endif
        </div>
    </header>

    <div class="cg-login-panel">
        <div class="cg-login-top">
            <button type="button" class="cg-btn cg-btn-secondary cg-btn-sm" data-theme-toggle aria-pressed="false" aria-label="Aktifkan tema gelap">
                <span data-theme-label>Tema Gelap</span>
            </button>
        </div>

        <main class="cg-login-card">
            <h1 class="cg-login-title">Masuk</h1>
            <p class="cg-login-lead">Masukkan email dan password akun sekolah untuk membuka Catatan Guru.</p>

            @if(session('error'))
                <div class="cg-alert-error" role="alert">{{ session('error') }}</div>
            @endif

            <div class="cg-form-box">
                <form id="login-form" method="POST" action="{{ route('login.post') }}">
                    @csrf

                    <div class="cg-field">
                        <label class="cg-label" for="email">Email</label>
                        <input type="email"
                               id="email"
                               name="email"
                               class="cg-input"
                               value="{{ old('email') }}"
                               placeholder="nama@sekolah.sch.id"
                               autocomplete="username"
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
                                   @error('password') aria-invalid="true" aria-describedby="password-error" @enderror>
                            <button type="button"
                                    class="cg-toggle-pw"
                                    id="toggle-password"
                                    aria-controls="password"
                                    aria-label="Tampilkan password">Tampilkan</button>
                        </div>
                        @error('password')
                            <p class="cg-field-error" id="password-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <button type="submit" class="cg-btn cg-btn-primary cg-submit" id="submit-btn">Masuk</button>
                </form>
            </div>

            <a class="cg-back-link" href="{{ url('/') }}">Kembali ke beranda</a>
        </main>

        <footer>
            <p class="cg-login-foot">&copy; {{ date('Y') }} Catatan Guru, SMK Muhammadiyah 4 Boyolali.</p>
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

        form.addEventListener('submit', function () {
            submit.disabled = true;
            submit.textContent = 'Memproses...';
        });

        window.addEventListener('pageshow', function (event) {
            if (event.persisted) {
                submit.disabled = false;
                submit.textContent = 'Masuk';
            }
        });

        var pauseBtn = document.getElementById('cg-login-pause-btn');
        var bgImg = document.getElementById('cg-login-bg-img');
        if (pauseBtn && bgImg) {
            var reduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            var paused = reduced;

            function freezeLoginFrame() {
                var staticSrc = bgImg.getAttribute('data-static-src');
                var animSrc = bgImg.getAttribute('data-anim-src');
                if (staticSrc && staticSrc !== animSrc) {
                    bgImg.setAttribute('src', staticSrc);
                    return;
                }
                if (bgImg.dataset.frozenSrc) {
                    bgImg.setAttribute('src', bgImg.dataset.frozenSrc);
                    return;
                }
                var capture = function () {
                    try {
                        var canvas = document.createElement('canvas');
                        canvas.width = bgImg.naturalWidth || 400;
                        canvas.height = bgImg.naturalHeight || 225;
                        var ctx = canvas.getContext('2d');
                        if (ctx) {
                            ctx.drawImage(bgImg, 0, 0, canvas.width, canvas.height);
                            var frozen = canvas.toDataURL('image/jpeg', 0.9);
                            bgImg.dataset.frozenSrc = frozen;
                            bgImg.setAttribute('src', frozen);
                        }
                    } catch (e) {}
                };
                if (bgImg.complete && bgImg.naturalWidth > 0) {
                    capture();
                } else {
                    bgImg.addEventListener('load', capture, { once: true });
                }
            }

            function syncLoginBg(nextPaused) {
                paused = nextPaused;
                if (paused) {
                    freezeLoginFrame();
                } else {
                    var animSrc = bgImg.getAttribute('data-anim-src');
                    if (animSrc) bgImg.setAttribute('src', animSrc);
                }
                pauseBtn.setAttribute('aria-pressed', paused ? 'true' : 'false');
                pauseBtn.setAttribute('aria-label', paused ? 'Putar animasi latar gerbang sekolah' : 'Jeda animasi latar gerbang sekolah');
                var lbl = pauseBtn.querySelector('[data-pause-label]');
                if (lbl) lbl.textContent = paused ? 'Putar animasi' : 'Jeda animasi';
            }

            if (reduced) syncLoginBg(true);
            pauseBtn.addEventListener('click', function () {
                syncLoginBg(!paused);
            });
        }
    })();
</script>

@if(session('success'))
    <script src="{{ asset('sweetalrt2/dist/sweetalert2.all.min.js') }}"></script>
    <script>
        Swal.fire({
            title: 'Sukses',
            text: @json(session('success')),
            icon: 'success',
            confirmButtonColor: '#0969DA'
        });
    </script>
@endif

</body>
</html>
