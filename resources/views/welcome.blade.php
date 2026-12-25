@php
    $findSchoolAsset = function (string $baseName, array $exts = ['gif', 'webp', 'jpg', 'jpeg', 'png']): ?string {
        foreach ($exts as $ext) {
            $rel = "img/sekolah/{$baseName}.{$ext}";
            if (file_exists(public_path($rel))) {
                return asset($rel);
            }
        }
        return null;
    };

    // Penanda waktu di URL membuat browser mengambil file baru saat video diganti dengan nama yang sama
    $versionedAsset = function (string $rel): ?string {
        $path = public_path($rel);
        return file_exists($path) ? asset($rel) . '?v=' . filemtime($path) : null;
    };

    $heroVideo = $versionedAsset('img/sekolah/hero-gerbang.mp4');
    $heroVideoMobile = $versionedAsset('img/sekolah/hero-gerbang-mobile.mp4') ?? $heroVideo;
    $heroPoster = $versionedAsset('img/sekolah/hero-gerbang-poster.jpg');
    $heroPosterMobile = $versionedAsset('img/sekolah/hero-gerbang-poster-mobile.jpg') ?? $heroPoster;

    $aboutPhoto = $findSchoolAsset('tentang-sekolah', ['jpg', 'jpeg', 'png', 'webp', 'gif']);
    $aboutPhotoAlt = 'Rombongan SMK Muhammadiyah 4 Boyolali memegang spanduk Kunjungan Industri di depan gedung berdinding kaca biru';
    if (!$aboutPhoto) {
        $aboutPhoto = $versionedAsset('img/sekolah/lorong-sekolah.jpg') ?? asset('enno/assets/img/apaaja.png');
        $aboutPhotoAlt = 'Gerbang dan lorong masuk SMK Muhammadiyah 4 Boyolali menuju halaman tengah sekolah';
    }
    $schoolLogo = $findSchoolAsset('logo-sekolah', ['png', 'webp', 'jpg', 'jpeg']) ?? asset('img/download-removebg-preview.png');
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Beranda | Catatan Guru SMK Muhammadiyah 4 Boyolali</title>
    <meta name="description" content="Catatan Guru, aplikasi pencatatan mengajar, jadwal kelas, dan absensi siswa untuk guru SMK Muhammadiyah 4 Boyolali.">

    <link href="{{ asset('enno/assets/img/favicon.png') }}" rel="icon">
    <link href="{{ asset('enno/assets/img/apple-touch-icon.png') }}" rel="apple-touch-icon">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lora:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="{{ asset('sbadmin2/vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet">
    <link href="{{ asset('css/catatan-design.css') }}" rel="stylesheet">
    <script src="{{ asset('js/theme-toggle.js') }}"></script>

    <style>
        /*
         * Reading this as: halaman beranda publik sekolah untuk guru dan staf SMK Muhammadiyah 4 Boyolali,
         * gaya datar geometris biru-slate dengan koreografi kamera turun dari sudut atas masuk ke area sekolah,
         * dial ENERGY 2 / RHYTHM 2 / MOTION 3.
         */
        html {
            scroll-padding-top: 84px;
        }

        .cg-wrap {
            width: 100%;
            max-width: var(--cg-container-max);
            margin: 0 auto;
            padding: 0 16px;
        }

        /* Pita info sekolah paling atas (#0F172A) */
        .cg-util-bar {
            position: relative;
            z-index: 110;
            background-color: var(--cg-header-bg);
            color: var(--cg-header-muted);
            border-bottom: 1px solid var(--cg-header-border);
            font-size: 12px;
        }

        .cg-util-bar .cg-wrap {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 8px 16px;
            padding-top: 6px;
            padding-bottom: 6px;
        }

        .cg-util-items {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 6px 16px;
        }

        .cg-util-items a {
            color: var(--cg-header-fg);
            text-decoration: none;
        }

        .cg-util-items a:hover {
            text-decoration: underline;
        }

        /* Navbar utama */
        .cg-site-header {
            position: sticky;
            top: 0;
            z-index: 105;
            background-color: var(--cg-canvas);
            border-bottom: 1px solid var(--cg-border);
            box-shadow: var(--cg-shadow-nav);
        }

        .cg-site-header .cg-wrap {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 8px 16px;
            min-height: 64px;
            padding-top: 8px;
            padding-bottom: 8px;
        }

        .cg-brand {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            color: var(--cg-ink);
            min-height: 44px;
        }

        .cg-brand:hover {
            color: var(--cg-ink);
            text-decoration: none;
        }

        .cg-brand img {
            width: 40px;
            height: 40px;
            object-fit: contain;
            display: block;
            flex: none;
        }

        .cg-brand-title {
            display: block;
            font-size: 16px;
            font-weight: 700;
            line-height: 1.2;
            color: var(--cg-ink);
        }

        .cg-brand-sub {
            display: block;
            font-size: 12px;
            color: var(--cg-body);
            line-height: 1.2;
        }

        .cg-nav {
            order: 3;
            width: 100%;
            border-top: 1px solid var(--cg-border-subtle);
            padding-top: 4px;
        }

        .cg-nav ul {
            display: flex;
            flex-wrap: wrap;
            gap: 4px 12px;
            list-style: none;
            margin: 0;
            padding: 0;
        }

        .cg-nav a {
            display: inline-flex;
            align-items: center;
            min-height: 44px;
            padding: 6px 8px;
            color: var(--cg-ink);
            font-size: 14px;
            font-weight: 500;
            text-decoration: none;
            border-radius: var(--cg-radius-xs);
        }

        .cg-nav a:hover {
            background-color: var(--cg-surface);
            text-decoration: underline;
            text-underline-offset: 4px;
        }

        /* ==========================================================================
           Hero Video Scroll Scrubbing (hero-gerbang.mp4)
           Default statis di foto poster (aman untuk non-JS, reduced-motion, dan hemat data);
           sticky scroll scrubbing aktif hanya pada prefers-reduced-motion: no-preference.

           --pan   : geseran bingkai awal 1..0 (hanya layar lebar)
           --header-h : tinggi navbar lengket, diukur JavaScript karena navbar dua baris di HP
           --intro : keterlihatan teks pembuka, --intro-scrim menyusul belakangan agar teks
                     tidak pernah berada di atas fasad terang tanpa lapisan gelap
           --outro : keterlihatan teks penutup, --outro-scrim mendahului dengan alasan sama
           ========================================================================== */

        .cg-camera-track {
            --pan: 1;
            --header-h: 64px;
            --intro: 1;
            --intro-scrim: 1;
            --outro: 0;
            --outro-scrim: 0;
            position: relative;
            background-color: #0B1221;
        }

        .cg-camera-stage {
            position: relative;
            min-height: 520px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            overflow: hidden;
            background-color: #0B1221;
            color: #FFFFFF;
            border-bottom: 1px solid var(--cg-header-border);
        }

        .cg-cam-world {
            position: absolute;
            inset: 0;
            z-index: 0;
        }

        .cg-hero-poster,
        .cg-hero-video {
            position: absolute;
            inset: 0;
            display: block;
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center center;
            pointer-events: none;
        }

        /* Poster tetap terlihat sampai frame video pertama siap, jadi hero tidak pernah kosong */
        .cg-hero-video {
            opacity: 0;
        }

        .cg-hero-video.is-ready {
            opacity: 1;
        }

        /* Cadangan visual arsitektural halaman sekolah bila file video tidak ditemukan */
        .cg-aerial-fallback {
            width: 100%;
            height: 100%;
            background-color: #0B1221;
            background-image:
                linear-gradient(180deg, rgba(11, 18, 33, 0.25) 0%, rgba(11, 18, 33, 0.85) 100%),
                radial-gradient(ellipse at 65% 42%, rgba(9, 105, 218, 0.28) 0%, rgba(11, 18, 33, 0) 62%);
        }

        /* Layar sempit: teks memenuhi lebar layar, jadi lapisan gelap harus rata di seluruh lebar */
        .cg-hero-scrim {
            position: absolute;
            inset: 0;
            z-index: 2;
            background: linear-gradient(180deg, rgba(11, 18, 33, 0.8) 0%, rgba(11, 18, 33, 0.74) 70%, rgba(11, 18, 33, 0.5) 100%);
            opacity: var(--intro-scrim);
            pointer-events: none;
        }

        /* Lapisan gelap dari bawah untuk teks penutup, bagian tengah tetap terbuka ke halaman sekolah */
        .cg-hero-scrim-end {
            position: absolute;
            inset: 0;
            z-index: 2;
            background: linear-gradient(0deg, rgba(11, 18, 33, 0.94) 0%, rgba(11, 18, 33, 0.82) 38%, rgba(11, 18, 33, 0) 78%);
            opacity: var(--outro-scrim);
            pointer-events: none;
        }

        .cg-hero-inner {
            position: relative;
            z-index: 5;
            padding-top: 24px;
            padding-bottom: 152px;
        }

        .cg-hero-content {
            max-width: 600px;
        }

        .cg-hero-kicker {
            margin: 0 0 10px;
            font-size: 13px;
            font-weight: 600;
            color: #E2E8F0;
            letter-spacing: 0.02em;
        }

        .cg-hero-content h1 {
            margin: 0 0 14px;
            font-family: var(--cg-font-display);
            font-size: clamp(30px, 1.6rem + 1.8vw, 44px);
            font-weight: 700;
            line-height: 1.18;
            letter-spacing: -0.01em;
            color: #FFFFFF;
        }

        .cg-hero-content p.cg-hero-lead {
            margin: 0 0 26px;
            font-size: 16px;
            line-height: 1.55;
            color: #E2E8F0;
        }

        .cg-hero-cta {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
        }

        .cg-hero-cta .cg-btn-primary {
            background-color: #0969DA;
            color: #FFFFFF;
            border-color: rgba(255, 255, 255, 0.22);
        }

        .cg-hero-cta .cg-btn-primary:hover {
            background-color: #0550AE;
            color: #FFFFFF;
        }

        .cg-hero-cta .cg-btn-outline-hero {
            background-color: rgba(15, 23, 42, 0.68);
            color: #FFFFFF;
            border: 1px solid #CBD5E1;
        }

        .cg-hero-cta .cg-btn-outline-hero:hover {
            background-color: #1E293B;
            color: #FFFFFF;
            border-color: #FFFFFF;
            text-decoration: none;
        }

        /* Teks penutup saat kamera tiba di ujung lorong; hanya ada bila koreografi scroll aktif */
        .cg-hero-outro {
            display: none;
        }

        .cg-hero-outro h2 {
            margin: 0 0 10px;
            max-width: 20ch;
            font-family: var(--cg-font-display);
            font-size: clamp(26px, 1.4rem + 1.4vw, 38px);
            font-weight: 700;
            line-height: 1.2;
            color: #FFFFFF;
        }

        .cg-hero-outro p {
            margin: 0 0 20px;
            max-width: 52ch;
            font-size: 16px;
            line-height: 1.55;
            color: #E2E8F0;
        }

        .cg-hero-cta .cg-btn-lg {
            min-height: 44px;
        }

        /* Sticky Scroll Scrubbing aktif hanya bila pengguna mengizinkan gerakan */
        @media (prefers-reduced-motion: no-preference) {
            html.has-cam-motion .cg-camera-track {
                height: 280vh;
                height: 280dvh;
            }

            html.has-cam-motion .cg-camera-stage {
                position: sticky;
                top: var(--header-h);
                height: calc(100vh - var(--header-h));
                height: calc(100dvh - var(--header-h));
                min-height: 460px;
            }

            html.has-cam-motion .cg-hero-copy-plane {
                will-change: transform, opacity;
                transform: translate3d(0, calc((1 - var(--intro)) * -36px), 0);
                opacity: var(--intro);
            }

            html.has-cam-motion .cg-hero-outro {
                display: block;
                position: absolute;
                left: 0;
                right: 0;
                bottom: 84px;
                z-index: 5;
                will-change: transform, opacity;
                transform: translate3d(0, calc((1 - var(--outro)) * 28px), 0);
                opacity: var(--outro);
            }

            /* Teks yang sudah pudar ikut keluar dari urutan Tab dan pembaca layar */
            html.has-cam-motion .cg-hero-copy-plane.is-off,
            html.has-cam-motion .cg-hero-outro.is-off {
                visibility: hidden;
            }

            /* Transisi kedalaman satu kali untuk seksi di bawah hero */
            html.has-cam-motion .cg-depth-reveal {
                opacity: 0;
                transform: translate3d(0, 28px, 0) scale(0.985);
                transition:
                    opacity 0.7s cubic-bezier(0.22, 1, 0.36, 1),
                    transform 0.7s cubic-bezier(0.22, 1, 0.36, 1);
            }

            html.has-cam-motion .cg-depth-reveal.is-in {
                opacity: 1;
                transform: translate3d(0, 0, 0) scale(1);
            }
        }

        /* Pita fitur utama sebagai ambang masuk ke dalam ruang kerja sekolah */
        .cg-feature-band {
            position: relative;
            z-index: 5;
            margin-top: -40px;
            margin-bottom: 48px;
        }

        .cg-feature-strip {
            display: grid;
            grid-template-columns: 1fr;
            background-color: var(--cg-border);
            gap: 1px;
            border: 1px solid var(--cg-border);
            box-shadow: var(--cg-shadow-md);
        }

        .cg-feature-item {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            padding: 20px;
            background-color: var(--cg-canvas);
        }

        .cg-feature-icon {
            width: 34px;
            height: 34px;
            flex: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background-color: var(--cg-surface);
            border: 1px solid var(--cg-border);
            color: var(--cg-primary);
            font-size: 14px;
        }

        .cg-feature-item h2 {
            margin: 0 0 4px;
            font-size: 15px;
            font-weight: 700;
            color: var(--cg-ink);
        }

        .cg-feature-item p {
            margin: 0;
            font-size: 14px;
            color: var(--cg-body);
        }

        /* Seksi Ruang Dalam / Tentang Aplikasi */
        .cg-about {
            position: relative;
            z-index: 5;
            padding: 16px 0 56px;
            background-color: var(--cg-canvas);
        }

        .cg-about-grid {
            display: grid;
            gap: 24px 36px;
            align-items: center;
        }

        .cg-photo-frame {
            border: 1px solid var(--cg-border);
            background-color: var(--cg-surface);
            padding: 8px;
        }

        .cg-photo-frame img {
            display: block;
            width: 100%;
            height: auto;
            aspect-ratio: 3 / 2;
            object-fit: cover;
        }

        .cg-section-kicker {
            margin: 0 0 6px;
            font-size: 12px;
            font-weight: 700;
            color: var(--cg-primary);
        }

        .cg-section-title {
            margin: 0 0 12px;
            font-family: var(--cg-font-display);
            font-size: clamp(24px, 1.3rem + 0.8vw, 30px);
            font-weight: 700;
            line-height: 1.25;
            color: var(--cg-ink);
        }

        .cg-about-copy p {
            margin: 0 0 16px;
            font-size: 14px;
            line-height: 1.65;
            color: var(--cg-body);
        }

        /* Seksi Kontak & Peta */
        .cg-contact {
            position: relative;
            z-index: 5;
            padding: 48px 0;
            background-color: var(--cg-surface);
            border-top: 1px solid var(--cg-border);
            border-bottom: 1px solid var(--cg-border);
        }

        .cg-contact-grid {
            display: grid;
            gap: 24px 36px;
            align-items: start;
        }

        .cg-contact-list {
            margin: 16px 0 0;
        }

        .cg-contact-list dt {
            font-size: 12px;
            font-weight: 700;
            color: var(--cg-body);
            margin-bottom: 4px;
        }

        .cg-contact-list dd {
            margin: 0 0 16px;
            font-size: 14px;
            color: var(--cg-ink);
        }

        .cg-contact-list dd a {
            color: var(--cg-link);
            font-weight: 500;
            text-decoration: none;
        }

        .cg-contact-list dd a:hover {
            color: var(--cg-link-hover);
            text-decoration: underline;
        }

        .cg-map {
            display: block;
            width: 100%;
            height: 320px;
            border: 1px solid var(--cg-border);
            background-color: var(--cg-canvas);
        }

        /* Footer gelap #0F172A */
        .cg-site-footer {
            position: relative;
            z-index: 5;
            background-color: var(--cg-header-bg);
            color: var(--cg-header-muted);
            padding: 40px 0 28px;
            font-size: 13px;
        }

        .cg-footer-grid {
            display: grid;
            gap: 24px;
            padding-bottom: 24px;
            border-bottom: 1px solid var(--cg-header-border);
        }

        .cg-footer-heading {
            margin: 0 0 10px;
            font-size: 14px;
            font-weight: 700;
            color: #FFFFFF;
        }

        .cg-footer-links {
            list-style: none;
            margin: 0;
            padding: 0;
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .cg-footer-links a {
            color: #CBD5E1;
            text-decoration: none;
            display: inline-block;
            padding: 2px 0;
        }

        .cg-footer-links a:hover {
            color: #FFFFFF;
            text-decoration: underline;
        }

        .cg-footer-bottom {
            padding-top: 16px;
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            gap: 8px;
            font-size: 12px;
        }

        .cg-footer-bottom p {
            margin: 0;
        }

        @media (min-width: 768px) {
            .cg-wrap {
                padding: 0 24px;
            }

            .cg-site-header .cg-wrap {
                flex-wrap: nowrap;
            }

            .cg-nav {
                order: 0;
                width: auto;
                border-top: 0;
                padding-top: 0;
                margin-left: auto;
                margin-right: 12px;
            }

            .cg-hero-inner {
                padding-top: 48px;
                padding-bottom: 120px;
            }

            @media (prefers-reduced-motion: no-preference) {
                html.has-cam-motion .cg-camera-track {
                    height: 320vh;
                    height: 320dvh;
                }

                html.has-cam-motion .cg-hero-outro {
                    bottom: 104px;
                }
            }

            .cg-feature-band {
                margin-top: -52px;
            }

            .cg-feature-strip {
                grid-template-columns: repeat(3, 1fr);
            }

            .cg-about-grid {
                grid-template-columns: 6fr 6fr;
            }

            .cg-contact-grid {
                grid-template-columns: 5fr 7fr;
            }

            .cg-map {
                height: 360px;
            }

            .cg-footer-grid {
                grid-template-columns: 5fr 3fr 4fr;
            }
        }

        @media (min-width: 1024px) {
            /* Layar lebar: gelap rata sampai tepi kolom teks, lalu terbuka untuk papan nama sekolah.
               --copy-end mengikuti lebar .cg-wrap (1280px) dan .cg-hero-content (600px) */
            .cg-hero-scrim {
                --copy-end: max(624px, calc(50% - 16px));
                background: linear-gradient(90deg, rgba(11, 18, 33, 0.95) 0%, rgba(11, 18, 33, 0.86) var(--copy-end), rgba(11, 18, 33, 0.35) calc(var(--copy-end) + 16%), rgba(11, 18, 33, 0.12) 100%);
            }

            /* Bingkai awal digeser ke kanan supaya logo dan papan nama tidak tertutup judul,
               lalu kembali ke tengah saat kamera mulai maju */
            .cg-cam-world {
                transform: translate3d(calc(var(--pan) * 9.5%), 0, 0) scale(calc(1 + var(--pan) * 0.2));
            }
        }

        /* HP pendek: ruang bawah dipangkas agar teks dan tombol tetap utuh */
        @media (max-width: 767px) and (max-height: 660px) {
            .cg-hero-inner {
                padding-bottom: 32px;
            }
        }
    </style>
</head>
<body>

<a class="cg-skip-link" href="#konten-utama">Lewati ke konten utama</a>

<div class="cg-util-bar">
    <div class="cg-wrap">
        <div class="cg-util-items">
            <span><i class="fas fa-phone me-1" aria-hidden="true"></i> <a href="tel:0276324016">0276-324016</a></span>
            <span><i class="fas fa-map-marker-alt me-1" aria-hidden="true"></i> Jl. Lembayung No.4, Boyolali</span>
        </div>
        <div>
            <button type="button" class="cg-btn cg-btn-outline-dark cg-btn-sm" data-theme-toggle aria-pressed="false" aria-label="Aktifkan tema gelap">
                <span data-theme-label>Tema Gelap</span>
            </button>
        </div>
    </div>
</div>

<header class="cg-site-header">
    <div class="cg-wrap">
        <a class="cg-brand" href="{{ url('/') }}">
            <img src="{{ $schoolLogo }}" alt="Logo SMK Muhammadiyah 4 Boyolali" width="40" height="40">
            <span>
                <span class="cg-brand-title">Catatan Guru</span>
                <span class="cg-brand-sub">SMK Muhammadiyah 4 Boyolali</span>
            </span>
        </a>

        <nav class="cg-nav" aria-label="Navigasi utama">
            <ul>
                <li><a href="#beranda">Beranda</a></li>
                <li><a href="#tentang">Tentang</a></li>
                <li><a href="#kontak">Kontak</a></li>
            </ul>
        </nav>

        @auth
            <a class="cg-btn cg-btn-primary" href="{{ route('dashboard') }}">Buka Dashboard</a>
        @else
            <a class="cg-btn cg-btn-primary" href="{{ route('login') }}">Masuk</a>
        @endauth
    </div>
</header>

<main id="konten-utama">
    <section class="cg-camera-track" id="beranda" aria-label="Pengantar Catatan Guru">
        <div class="cg-camera-stage">
            <div class="cg-cam-world">
                @if ($heroPoster)
                    <picture>
                        <source media="(max-aspect-ratio: 4/5)" srcset="{{ $heroPosterMobile }}">
                        <img class="cg-hero-poster"
                             src="{{ $heroPoster }}"
                             alt="Tampak depan gedung SMK Muhammadiyah 4 Boyolali dari udara"
                             width="1280" height="720"
                             fetchpriority="high">
                    </picture>
                @else
                    <div class="cg-aerial-fallback" aria-hidden="true"></div>
                @endif
                @if ($heroVideo)
                    {{-- src diisi JavaScript agar pengguna reduced-motion dan hemat data tidak mengunduh video --}}
                    <video id="cg-hero-video"
                           class="cg-hero-video"
                           data-src="{{ $heroVideo }}"
                           data-src-mobile="{{ $heroVideoMobile }}"
                           width="1280" height="720"
                           muted
                           playsinline
                           disablepictureinpicture
                           disableremoteplayback
                           preload="none"
                           aria-hidden="true"></video>
                @endif
            </div>

            <div class="cg-hero-scrim" aria-hidden="true"></div>
            <div class="cg-hero-scrim-end" aria-hidden="true"></div>

            <div class="cg-wrap cg-hero-inner">
                <div class="cg-hero-content cg-hero-copy-plane" id="cg-hero-intro">
                    <p class="cg-hero-kicker">SMK Muhammadiyah 4 Boyolali</p>
                    <h1>Portal Catatan Mengajar dan Absensi Guru</h1>
                    <p class="cg-hero-lead">Catat materi pertemuan harian, pantau jadwal mengajar mingguan, dan rekam kehadiran siswa per kelas dalam satu ruang kerja internal sekolah.</p>
                    <div class="cg-hero-cta">
                        @auth
                            <a class="cg-btn cg-btn-primary cg-btn-lg" href="{{ route('dashboard') }}">Buka Dashboard</a>
                        @else
                            <a class="cg-btn cg-btn-primary cg-btn-lg" href="{{ route('login') }}">Masuk ke Akun Anda</a>
                        @endauth
                        <a class="cg-btn cg-btn-outline-hero cg-btn-lg" href="#tentang">Lihat Kegiatan Sekolah</a>
                    </div>
                </div>
            </div>

            <div class="cg-hero-outro is-off" id="cg-hero-outro">
                <div class="cg-wrap">
                    <h2>Selamat datang, Bapak&nbsp;dan&nbsp;Ibu&nbsp;Guru</h2>
                    <p>Buka jadwal mengajar, isi catatan pertemuan, dan rekam kehadiran siswa dari akun Anda.</p>
                    <div class="cg-hero-cta">
                        @auth
                            <a class="cg-btn cg-btn-primary cg-btn-lg" href="{{ route('dashboard') }}">Buka Dashboard</a>
                        @else
                            <a class="cg-btn cg-btn-primary cg-btn-lg" href="{{ route('login') }}">Masuk ke Akun Anda</a>
                        @endauth
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="cg-feature-band" id="fitur-utama" aria-label="Fitur utama aplikasi">
        <div class="cg-wrap">
            <div class="cg-feature-strip cg-depth-reveal">
                <div class="cg-feature-item">
                    <span class="cg-feature-icon" aria-hidden="true"><i class="fas fa-book"></i></span>
                    <div>
                        <h2>Catatan Harian Mengajar</h2>
                        <p>Simpan materi pokok, jumlah siswa hadir, keterangan pembelajaran, dan tugas per sesi jadwal.</p>
                    </div>
                </div>
                <div class="cg-feature-item">
                    <span class="cg-feature-icon" aria-hidden="true"><i class="fas fa-clipboard-check"></i></span>
                    <div>
                        <h2>Absensi Per Kelas</h2>
                        <p>Rekam status hadir, izin, sakit, dan alpa siswa langsung dari daftar murid kelas yang diampu.</p>
                    </div>
                </div>
                <div class="cg-feature-item">
                    <span class="cg-feature-icon" aria-hidden="true"><i class="fas fa-calendar-alt"></i></span>
                    <div>
                        <h2>Jadwal Terstruktur</h2>
                        <p>Lihat jadwal mengajar harian dan mingguan yang dikelola langsung oleh admin sekolah.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="cg-about" id="tentang">
        <div class="cg-wrap">
            <div class="cg-about-grid cg-depth-reveal">
                <div class="cg-photo-frame">
                    <img src="{{ $aboutPhoto }}"
                         alt="{{ $aboutPhotoAlt }}"
                         width="1470" height="975"
                         loading="lazy">
                </div>
                <div class="cg-about-copy">
                    <p class="cg-section-kicker">Kunjungan Industri 2025</p>
                    <h2 class="cg-section-title">Belajar sampai ke dunia kerja, catatannya tetap rapi</h2>
                    <p>Rombongan SMK Muhammadiyah 4 Boyolali saat P5 Kebekerjaan, kunjungan industri ke Semarang, Jakarta, dan Bandung pada 12 sampai 15 Februari 2025.</p>
                    <p>Sepulang dari kegiatan seperti ini, pelajaran kembali berjalan. Di Catatan Guru, setiap guru mencatat materi, tugas, dan kehadiran siswa dari akunnya sendiri.</p>
                    @auth
                        <a class="cg-btn cg-btn-primary" href="{{ route('dashboard') }}">Buka Dashboard Anda</a>
                    @else
                        <a class="cg-btn cg-btn-primary" href="{{ route('login') }}">Masuk Sekarang</a>
                    @endauth
                </div>
            </div>
        </div>
    </section>

    <section class="cg-contact" id="kontak">
        <div class="cg-wrap">
            <div class="cg-contact-grid cg-depth-reveal">
                <div>
                    <p class="cg-section-kicker">Lokasi & Kontak</p>
                    <h2 class="cg-section-title">SMK Muhammadiyah 4 Boyolali</h2>
                    <dl class="cg-contact-list">
                        <dt>Alamat</dt>
                        <dd>Jl. Lembayung No.4, Sidoharjo, Pulisen, Boyolali, Jawa Tengah 57316</dd>

                        <dt>Telepon</dt>
                        <dd><a href="tel:0276324016">0276-324016</a></dd>

                        <dt>Instagram</dt>
                        <dd><a href="https://www.instagram.com/smkmuhammadiyah04boyolali/" target="_blank" rel="noopener noreferrer">@smkmuhammadiyah04boyolali</a></dd>
                    </dl>
                </div>
                <iframe class="cg-map"
                        title="Peta lokasi SMK Muhammadiyah 4 Boyolali"
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3955.4066154699835!2d110.5938850740453!3d-7.530551874321053!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e7a6eb6fddaa7bb%3A0x94f51cc0049817d8!2sSMK%20Muhammadiyah%204%20Boyolali!5e0!3m2!1sid!2sid!4v1751937356294!5m2!1sid!2sid"
                        width="600" height="360"
                        loading="lazy"
                        allowfullscreen
                        referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
        </div>
    </section>
</main>

<footer class="cg-site-footer">
    <div class="cg-wrap">
        <div class="cg-footer-grid">
            <div>
                <h2 class="cg-footer-heading">Catatan Guru</h2>
                <p class="mb-0">Portal internal pencatatan harian mengajar dan absensi siswa SMK Muhammadiyah 4 Boyolali.</p>
            </div>
            <div>
                <h2 class="cg-footer-heading">Navigasi</h2>
                <ul class="cg-footer-links">
                    <li><a href="#beranda">Beranda</a></li>
                    <li><a href="#tentang">Tentang</a></li>
                    <li><a href="#kontak">Kontak Sekolah</a></li>
                    @auth
                        <li><a href="{{ route('dashboard') }}">Dashboard</a></li>
                    @else
                        <li><a href="{{ route('login') }}">Masuk Akun</a></li>
                    @endauth
                </ul>
            </div>
            <div>
                <h2 class="cg-footer-heading">Kontak</h2>
                <ul class="cg-footer-links">
                    <li>Jl. Lembayung No.4, Pulisen, Boyolali</li>
                    <li><a href="tel:0276324016">Telepon: 0276-324016</a></li>
                    <li><a href="https://www.instagram.com/smkmuhammadiyah04boyolali/" target="_blank" rel="noopener noreferrer">Instagram: @smkmuhammadiyah04boyolali</a></li>
                </ul>
            </div>
        </div>
        <div class="cg-footer-bottom">
            <p>&copy; {{ date('Y') }} Catatan Guru, SMK Muhammadiyah 4 Boyolali.</p>
            <p>Semua hak dilindungi.</p>
        </div>
    </div>
</footer>

<script>
    (function () {
        var reducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        var root = document.documentElement;
        var track = document.getElementById('beranda');
        var video = document.getElementById('cg-hero-video');
        var intro = document.getElementById('cg-hero-intro');
        var outro = document.getElementById('cg-hero-outro');
        var saveData = !!(navigator.connection && navigator.connection.saveData);

        // Tanpa video atau tanpa izin gerak, hero tetap statis: poster, teks, dan tombol
        if (reducedMotion || saveData || !track || !video) {
            return;
        }

        root.classList.add('has-cam-motion');

        var stage = track.querySelector('.cg-camera-stage');
        var header = document.querySelector('.cg-site-header');
        var headerHeight = 0;
        var targetProgress = 0;
        var currentProgress = 0;
        var rafId = null;
        var lastTick = 0;
        var initialized = false;
        var SMOOTHING_MS = 130;

        // Layar tegak memakai potongan video yang lebih kecil dan berpusat di gerbang
        var portrait = window.matchMedia('(max-aspect-ratio: 4/5)');

        var sourceUrl = '';
        var blobUrl = '';

        function loadVideoSource() {
            video.classList.remove('is-ready');
            if (blobUrl) {
                URL.revokeObjectURL(blobUrl);
                blobUrl = '';
            }
            sourceUrl = portrait.matches ? video.dataset.srcMobile : video.dataset.src;
            video.src = sourceUrl;
            video.preload = 'auto';
            video.load();
        }

        // Video gagal dimuat: kembali ke hero statis daripada menyisakan scroll panjang yang diam
        function useStaticHero() {
            root.classList.remove('has-cam-motion');
        }

        // Server tanpa dukungan Range (misalnya php artisan serve) membuat video tidak bisa di-seek,
        // jadi berkasnya diunduh utuh lalu dibaca dari memori
        function loadFromMemory() {
            var requestedUrl = sourceUrl;
            fetch(requestedUrl).then(function (response) {
                if (!response.ok) throw new Error('HTTP ' + response.status);
                return response.blob();
            }).then(function (blob) {
                if (requestedUrl !== sourceUrl) return;
                blobUrl = URL.createObjectURL(blob);
                video.src = blobUrl;
                video.load();
            }).catch(useStaticHero);
        }

        video.addEventListener('loadeddata', function () {
            var seekable = video.seekable.length > 0 && video.seekable.end(0) > 0;
            if (!seekable && !blobUrl) {
                loadFromMemory();
                return;
            }
            video.classList.add('is-ready');
            requestTick();
        });

        video.addEventListener('error', useStaticHero);

        if (portrait.addEventListener) {
            portrait.addEventListener('change', loadVideoSource);
        }

        // iOS baru menggambar frame hasil seek setelah video pernah diputar lewat sentuhan pengguna
        window.addEventListener('touchstart', function () {
            var played = video.play();
            if (played && played.then) {
                played.then(function () {
                    video.pause();
                    requestTick();
                }).catch(function () {});
            }
        }, { once: true, passive: true });

        // Transisi halus 0..1 ketika p bergerak dari a ke b
        function ramp(a, b, p) {
            var t = Math.min(1, Math.max(0, (p - a) / (b - a)));
            return t * t * (3 - 2 * t);
        }

        function updateStage(p) {
            var introVisibility = 1 - ramp(0.08, 0.2, p);
            var outroVisibility = ramp(0.86, 0.95, p);

            track.style.setProperty('--pan', (1 - ramp(0.04, 0.34, p)).toFixed(4));
            track.style.setProperty('--intro', introVisibility.toFixed(3));
            track.style.setProperty('--intro-scrim', (1 - ramp(0.16, 0.32, p)).toFixed(3));
            track.style.setProperty('--outro', outroVisibility.toFixed(3));
            track.style.setProperty('--outro-scrim', ramp(0.78, 0.88, p).toFixed(3));

            if (intro) intro.classList.toggle('is-off', introVisibility < 0.02);
            if (outro) outro.classList.toggle('is-off', outroVisibility < 0.02);
        }

        function computeScrollProgress() {
            var rect = track.getBoundingClientRect();
            var travel = Math.max(1, track.offsetHeight - stage.offsetHeight);
            var scrolled = Math.min(Math.max(0, headerHeight - rect.top), travel);
            return scrolled / travel;
        }

        function measureHeader() {
            headerHeight = header ? header.offsetHeight : 0;
            track.style.setProperty('--header-h', headerHeight + 'px');
            requestTick();
        }

        function tick(now) {
            rafId = null;

            if (!initialized) {
                currentProgress = targetProgress;
                initialized = true;
            } else {
                // Dihitung dari selisih waktu agar kehalusannya sama di layar 60 Hz dan 120 Hz
                var elapsed = Math.min(64, Math.max(1, now - lastTick));
                currentProgress += (targetProgress - currentProgress) * (1 - Math.exp(-elapsed / SMOOTHING_MS));
                if (Math.abs(targetProgress - currentProgress) < 0.0005) {
                    currentProgress = targetProgress;
                }
            }
            lastTick = now;

            updateStage(currentProgress);

            var needsMoreFrames = Math.abs(targetProgress - currentProgress) >= 0.0005;

            if (video.readyState >= 1 && isFinite(video.duration) && video.duration > 0) {
                var maxTime = Math.max(0, video.duration - 0.04);
                var targetTime = Math.min(maxTime, Math.max(0.001, currentProgress * maxTime));
                var diff = Math.abs(video.currentTime - targetTime);

                if (diff > 0.012) {
                    if (!video.seeking) {
                        try {
                            video.currentTime = targetTime;
                        } catch (e) {}
                    }
                    needsMoreFrames = true;
                }
            }

            if (needsMoreFrames) {
                rafId = window.requestAnimationFrame(tick);
            }
        }

        function requestTick() {
            targetProgress = computeScrollProgress();
            if (rafId === null) {
                rafId = window.requestAnimationFrame(tick);
            }
        }

        window.addEventListener('scroll', requestTick, { passive: true });
        window.addEventListener('resize', measureHeader, { passive: true });

        measureHeader();
        loadVideoSource();

        // Transisi kedalaman satu kali untuk seksi ruang dalam
        var reveals = document.querySelectorAll('.cg-depth-reveal');
        if (!('IntersectionObserver' in window)) {
            reveals.forEach(function (el) { el.classList.add('is-in'); });
            return;
        }

        var observer = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-in');
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.12 });

        reveals.forEach(function (el) { observer.observe(el); });
    })();
</script>

</body>
</html>
