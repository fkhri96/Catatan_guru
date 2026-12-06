<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <script>document.documentElement.classList.add('js');</script>
    <title>Beranda | Catatan Guru</title>
    <meta name="description" content="Catatan Guru, buku catatan pribadi untuk guru SMK Muhammadiyah 4 Boyolali.">

    <link href="{{ asset('enno/assets/img/favicon.png') }}" rel="icon">
    <link href="{{ asset('enno/assets/img/apple-touch-icon.png') }}" rel="apple-touch-icon">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700&display=swap" rel="stylesheet">

    <style>
        /*
         * Arah desain: beranda publik untuk guru, satu halaman, tenang.
         * Dial: ENERGY 2 / RHYTHM 2 / MOTION 2.
         * Palet dan font sama dengan halaman masuk supaya terasa satu aplikasi.
         */
        :root {
            --brand: #2e59d9;
            --brand-dark: #224abe;
            --tint: #eef2fd;
            --ink: #1f2433;
            --muted: #5a5c69;
            --line: #d5dbee;
        }

        *, *::before, *::after { box-sizing: border-box; }

        html {
            color-scheme: light;
            scroll-behavior: smooth;
            scroll-padding-top: 7rem;
        }

        body {
            margin: 0;
            font-family: 'Nunito', system-ui, -apple-system, 'Segoe UI', Roboto, sans-serif;
            font-size: 1rem;
            line-height: 1.6;
            color: var(--ink);
            background: #fff;
        }

        a[href], button { cursor: pointer; }

        :focus-visible {
            outline: 3px solid var(--brand);
            outline-offset: 2px;
        }

        .wrap {
            width: 100%;
            max-width: 72rem;
            margin: 0 auto;
            padding: 0 1.25rem;
        }

        /* Header */
        .site-header {
            position: sticky;
            top: 0;
            z-index: 10;
            background: #fff;
            border-bottom: 1px solid var(--line);
        }

        .site-header .wrap {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 0 1rem;
            padding-top: 0.5rem;
            padding-bottom: 0.25rem;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 0.625rem;
            margin-right: auto;
            color: var(--ink);
            font-weight: 700;
            font-size: 1.125rem;
            text-decoration: none;
        }

        .brand img {
            display: block;
            width: 40px;
            height: auto;
        }

        .nav {
            order: 3;
            width: 100%;
        }

        .nav ul {
            display: flex;
            gap: 1.25rem;
            margin: 0;
            padding: 0;
            list-style: none;
        }

        .nav a {
            display: inline-block;
            padding: 0.625rem 0;
            color: var(--muted);
            font-weight: 600;
            text-decoration: none;
        }

        .nav a:hover { color: var(--brand-dark); text-decoration: underline; text-underline-offset: 4px; }

        /* Tombol */
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 2.75rem;
            padding: 0 1.25rem;
            color: #fff;
            background: var(--brand);
            border-radius: 8px;
            font-weight: 700;
            text-decoration: none;
            transition: background-color 0.15s ease;
        }

        .btn:hover { background: var(--brand-dark); }
        .btn:active { background: #1b3a9a; }
        .btn-lg { min-height: 3rem; padding: 0 1.5rem; }

        .link {
            display: inline-block;
            padding: 0.75rem 0;
            color: var(--brand-dark);
            font-weight: 600;
            text-decoration: underline;
            text-underline-offset: 3px;
        }

        .link:hover { color: var(--ink); }

        /* Hero */
        .hero { padding: 2.5rem 0 3.5rem; }

        .hero .wrap {
            display: grid;
            gap: 2rem;
        }

        .hero h1 {
            margin: 0 0 1rem;
            font-size: clamp(2.25rem, 1.5rem + 3vw, 3.5rem);
            font-weight: 700;
            line-height: 1.1;
        }

        .hero-lead {
            max-width: 30rem;
            margin: 0 0 1.75rem;
            font-size: 1.125rem;
            color: var(--muted);
        }

        .hero-actions {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 0.5rem 1.5rem;
        }

        .hero-art {
            display: grid;
            place-items: center;
            padding: 1.5rem;
            background: var(--tint);
            border-radius: 16px;
        }

        .hero-art img {
            display: block;
            max-width: 100%;
            height: auto;
        }

        /* Tentang */
        .about {
            padding: 3.5rem 0;
            background: var(--tint);
        }

        .about .wrap {
            display: grid;
            gap: 1rem 3rem;
        }

        .about h2 {
            margin: 0;
            font-size: clamp(1.5rem, 1.2rem + 1.2vw, 2rem);
            line-height: 1.2;
        }

        .about p { margin: 0 0 0.5rem; max-width: 34rem; }

        /* Kontak */
        .contact { padding: 3.5rem 0; }

        .contact .wrap {
            display: grid;
            gap: 2rem 3rem;
        }

        .contact h2 {
            margin: 0 0 1.5rem;
            font-size: clamp(1.5rem, 1.2rem + 1.2vw, 2rem);
            line-height: 1.2;
        }

        .contact dt {
            font-size: 0.9375rem;
            font-weight: 700;
            color: var(--muted);
        }

        .contact dd { margin: 0 0 1.25rem; }

        .contact dd a {
            color: var(--brand-dark);
            font-weight: 600;
            text-underline-offset: 3px;
        }

        .contact dd a:hover { color: var(--ink); }

        .map {
            display: block;
            width: 100%;
            height: 320px;
            border: 0;
            border-radius: 12px;
        }

        /* Footer */
        .site-footer {
            padding: 1.5rem 0;
            color: #e3e9fb;
            background: var(--brand-dark);
            text-align: center;
            font-size: 0.9375rem;
        }

        .site-footer p { margin: 0; }

        @media (min-width: 48em) {
            .site-header .wrap { flex-wrap: nowrap; padding-top: 0.625rem; padding-bottom: 0.625rem; }
            .nav { order: 0; width: auto; }
            .brand { margin-right: 2rem; }
            .site-header .nav { margin-right: auto; }
            .hero { padding: 4.5rem 0 5rem; }
            .hero .wrap { grid-template-columns: 6fr 5fr; align-items: center; gap: 3rem; }
            .about { padding: 4.5rem 0; }
            .about .wrap { grid-template-columns: 4fr 7fr; align-items: start; }
            .contact { padding: 4.5rem 0; }
            .contact .wrap { grid-template-columns: 5fr 7fr; align-items: start; }
            .map { height: 360px; }
        }

        /*
         * Animasi masuk: bagian naik pelan saat pertama terlihat, sekali saja.
         * Tujuannya mengarahkan mata ke hero lalu ke bagian berikutnya.
         * Tanpa JavaScript, kelas .js tidak ada sehingga semua konten langsung tampil.
         */
        .js .reveal {
            opacity: 0;
            transform: translateY(24px);
            transition: opacity 0.7s ease, transform 0.7s ease;
            transition-delay: var(--d, 0ms);
        }

        .js .reveal-zoom { transform: scale(1.08); }

        .js .reveal.in {
            opacity: 1;
            transform: none;
        }

        @media (prefers-reduced-motion: reduce) {
            html { scroll-behavior: auto; }
            * { transition: none !important; }
            .js .reveal { opacity: 1; transform: none; }
        }
    </style>
</head>
<body>

<header class="site-header">
    <div class="wrap">
        <a class="brand" href="{{ url('/') }}">
            <img src="{{ asset('img/download-removebg-preview.png') }}" alt="Logo Sekolah" width="40" height="40">
            <span>Catatan Guru</span>
        </a>

        <nav class="nav" aria-label="Navigasi utama">
            <ul>
                <li><a href="#tentang">Tentang</a></li>
                <li><a href="#kontak">Kontak</a></li>
            </ul>
        </nav>

        @auth
            <a class="btn" href="{{ route('dashboard') }}">Dashboard</a>
        @else
            <a class="btn" href="{{ route('login') }}">Masuk</a>
        @endauth
    </div>
</header>

<main>
    <section class="hero" id="beranda">
        <div class="wrap">
            <div class="reveal">
                <h1>Catatan Guru</h1>
                <p class="hero-lead">Buku catatan pribadi untuk guru SMK Muhammadiyah 4 Boyolali. Masuk dengan akun Anda untuk membukanya.</p>
                <div class="hero-actions">
                    @auth
                        <a class="btn btn-lg" href="{{ route('dashboard') }}">Buka Dashboard</a>
                    @else
                        <a class="btn btn-lg" href="{{ route('login') }}">Masuk ke akun Anda</a>
                    @endauth
                    <a class="link" href="#kontak">Kontak sekolah</a>
                </div>
            </div>
            <div class="hero-art reveal reveal-zoom" style="--d: 150ms">
                <img src="{{ asset('enno/assets/img/apaaja.png') }}"
                     alt="Gambar utama Catatan Guru"
                     width="600" height="500"
                     fetchpriority="high">
            </div>
        </div>
    </section>

    <section class="about" id="tentang">
        <div class="wrap">
            <h2 class="reveal">Catatan yang tetap pribadi</h2>
            <div class="reveal" style="--d: 120ms">
                <p>Catatan Guru adalah buku catatan digital untuk guru. Isinya bersifat pribadi dan hanya bisa dibuka setelah masuk dengan email dan password.</p>
                @auth
                    <a class="link" href="{{ route('dashboard') }}">Buka Dashboard</a>
                @else
                    <a class="link" href="{{ route('login') }}">Masuk ke akun Anda</a>
                @endauth
            </div>
        </div>
    </section>

    <section class="contact" id="kontak">
        <div class="wrap">
            <div class="reveal">
                <h2>Kontak sekolah</h2>
                <dl>
                    <dt>Alamat</dt>
                    <dd>Jl. Lembayung No.4, Sidoharjo, Pulisen, Boyolali, Jawa Tengah 57316</dd>

                    <dt>Telepon</dt>
                    <dd><a href="tel:0276324016">0276-324016</a></dd>

                    <dt>Instagram</dt>
                    <dd><a href="https://www.instagram.com/smkmuhammadiyah04boyolali/" target="_blank" rel="noopener">@smkmuhammadiyah04boyolali</a></dd>
                </dl>
            </div>
            <iframe class="map reveal" style="--d: 120ms"
                    title="Peta lokasi SMK Muhammadiyah 4 Boyolali"
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3955.4066154699835!2d110.5938850740453!3d-7.530551874321053!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e7a6eb6fddaa7bb%3A0x94f51cc0049817d8!2sSMK%20Muhammadiyah%204%20Boyolali!5e0!3m2!1sid!2sid!4v1751937356294!5m2!1sid!2sid"
                    width="600" height="320"
                    loading="lazy"
                    allowfullscreen
                    referrerpolicy="no-referrer-when-downgrade"></iframe>
        </div>
    </section>
</main>

<footer class="site-footer">
    <div class="wrap">
        <p>&copy; {{ date('Y') }} Catatan Guru. Semua hak dilindungi.</p>
    </div>
</footer>

<script>
    (function () {
        var items = document.querySelectorAll('.reveal');

        if (!('IntersectionObserver' in window)) {
            items.forEach(function (el) { el.classList.add('in'); });
            return;
        }

        var observer = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('in');
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.15 });

        items.forEach(function (el) { observer.observe(el); });
    })();
</script>

</body>
</html>