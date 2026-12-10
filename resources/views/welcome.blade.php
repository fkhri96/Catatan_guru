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

    $school1Anim   = $findSchoolAsset('sekolah-1', ['gif', 'webp', 'jpg', 'jpeg', 'png']) ?? $findSchoolAsset('hero-sekolah');
    $school1Static = $findSchoolAsset('sekolah-1', ['jpg', 'jpeg', 'png', 'webp', 'gif']) ?? $school1Anim;

    $school2Anim   = $findSchoolAsset('sekolah-2', ['gif', 'webp', 'jpg', 'jpeg', 'png']) ?? $school1Anim;
    $school2Static = $findSchoolAsset('sekolah-2', ['jpg', 'jpeg', 'png', 'webp', 'gif']) ?? $school2Anim;

    $hasAnimatedGate = ($school1Anim && str_ends_with(strtolower($school1Anim), '.gif'))
        || ($school2Anim && str_ends_with(strtolower($school2Anim), '.gif'));

    $aboutPhoto = $findSchoolAsset('tentang-sekolah', ['jpg', 'jpeg', 'png', 'webp', 'gif']) ?? asset('enno/assets/img/apaaja.png');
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
           Panggung Kamera Hero: "Dari Atas Masuk ke Dalam"
           Default tanpa gerak (aman untuk non-JS & reduced-motion);
           koreografi kamera aktif hanya pada prefers-reduced-motion: no-preference.
           ========================================================================== */

        .cg-camera-track {
            --cam-p: 0;
            --cam-outer-o: 1;
            --cam-inner-o: 0;
            position: relative;
            background-color: #0F172A;
        }

        .cg-camera-stage {
            position: relative;
            min-height: 500px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            overflow: hidden;
            background-color: #0F172A;
            color: #FFFFFF;
            border-bottom: 1px solid var(--cg-header-border);
        }

        .cg-cam-world {
            position: absolute;
            inset: 0;
            z-index: 0;
            transform-origin: 50% 52%;
        }

        .cg-cam-layer {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
        }

        .cg-cam-layer picture {
            display: block;
            width: 100%;
            height: 100%;
        }

        .cg-cam-layer--outer {
            z-index: 1;
            opacity: var(--cam-outer-o);
            transform-origin: 48% 58%;
        }

        .cg-cam-layer--inner {
            z-index: 2;
            opacity: var(--cam-inner-o);
            transform-origin: 48% 56%;
            pointer-events: none;
        }

        .cg-hero-bg {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: 50% 52%;
            filter: contrast(1.04) saturate(1.03);
        }

        /* Cadangan visual arsitektural halaman sekolah bila file media tidak ada */
        .cg-aerial-fallback {
            width: 100%;
            height: 100%;
            background-color: #0F172A;
            background-image:
                linear-gradient(180deg, rgba(15, 23, 42, 0.25) 0%, rgba(15, 23, 42, 0.8) 100%),
                radial-gradient(ellipse at 65% 42%, rgba(9, 105, 218, 0.28) 0%, rgba(15, 23, 42, 0) 62%);
        }

        /* Scrim terkalibrasi: kontras teks putih >= 8.36:1 bahkan di atas fasad terang */
        .cg-hero-scrim {
            position: absolute;
            inset: 0;
            z-index: 3;
            background:
                linear-gradient(180deg, rgba(15, 23, 42, 0.58) 0%, rgba(15, 23, 42, 0.22) 38%, rgba(15, 23, 42, 0.82) 100%),
                linear-gradient(100deg, rgba(15, 23, 42, 0.90) 0%, rgba(15, 23, 42, 0.78) 48%, rgba(15, 23, 42, 0.34) 100%);
        }

        /* Bingkai bidik arsitektural tipis sebagai penanda perspektif kamera */
        .cg-cam-frame {
            position: absolute;
            inset: 20px;
            z-index: 4;
            pointer-events: none;
            border: 1px solid rgba(203, 213, 225, 0.18);
        }

        .cg-cam-frame::before,
        .cg-cam-frame::after {
            content: "";
            position: absolute;
            width: 18px;
            height: 18px;
            border-color: rgba(203, 213, 225, 0.55);
            border-style: solid;
        }

        .cg-cam-frame::before {
            top: -1px;
            left: -1px;
            border-width: 2px 0 0 2px;
        }

        .cg-cam-frame::after {
            bottom: -1px;
            right: -1px;
            border-width: 0 2px 2px 0;
        }

        .cg-hero-inner {
            position: relative;
            z-index: 5;
            padding: 56px 0 96px;
            width: 100%;
        }

        .cg-hero-content {
            max-width: 640px;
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

        /* Penanda arah masuk dan tombol jeda animasi di bagian bawah frame kamera */
        .cg-cam-cue-wrap {
            position: absolute;
            left: 0;
            right: 0;
            bottom: 52px;
            z-index: 5;
            pointer-events: none;
        }

        .cg-cam-bar {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 8px 12px;
        }

        .cg-cam-cue,
        .cg-cam-pause {
            pointer-events: auto;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            min-height: 40px;
            padding: 6px 12px;
            background-color: rgba(15, 23, 42, 0.84);
            border: 1px solid rgba(203, 213, 225, 0.42);
            border-radius: var(--cg-radius-xs);
            color: #F8FAFC;
            font-family: var(--cg-font-sans);
            font-size: 12px;
            font-weight: 500;
            text-decoration: none;
        }

        .cg-cam-cue:hover,
        .cg-cam-pause:hover {
            background-color: #1E293B;
            color: #FFFFFF;
            border-color: #FFFFFF;
            text-decoration: none;
        }

        /* Koreografi kamera 2-tahap (Sekolah 1 -> scroll masuk gerbang Sekolah 2) */
        @media (prefers-reduced-motion: no-preference) {
            html.has-cam-motion .cg-camera-track {
                height: 152dvh;
            }

            html.has-cam-motion .cg-camera-stage {
                position: sticky;
                top: 64px;
                height: calc(100dvh - 64px);
                min-height: 480px;
                perspective: 1400px;
            }

            /* Tahap 1: Tampilan luar sekolah (sekolah-1.gif) turun lalu dolly menuju gerbang */
            html.has-cam-motion .cg-cam-layer--outer {
                will-change: transform, opacity;
                transform:
                    translate3d(0, calc(var(--cam-p) * 1.5%), 0)
                    scale(calc(1.03 + var(--cam-p) * 0.42))
                    rotateX(calc(2deg - var(--cam-p) * 2deg));
                transition: transform 0.08s linear;
            }

            /* Tahap 2: Saat di-scroll masuk melewati gerbang (sekolah-2.gif) */
            html.has-cam-motion .cg-cam-layer--inner {
                will-change: transform, opacity;
                transform:
                    translate3d(0, calc((1 - var(--cam-p)) * 1.5%), 0)
                    scale(calc(0.96 + var(--cam-p) * 0.38));
                transition: transform 0.08s linear;
            }

            html.has-cam-motion.cam-entering .cg-cam-world {
                animation: cgAerialDescent 1.45s cubic-bezier(0.16, 1, 0.3, 1) both;
            }

            @keyframes cgAerialDescent {
                0% {
                    transform: translate3d(0, -6%, 0) scale(1.18) rotateX(6deg);
                    filter: brightness(1.06);
                }
                100% {
                    transform: translate3d(0, 0%, 0) scale(1) rotateX(0deg);
                    filter: brightness(1);
                }
            }

            html.has-cam-motion .cg-cam-frame {
                will-change: transform, opacity;
                transform: scale(calc(1 + var(--cam-p) * 0.14));
                opacity: calc(1 - var(--cam-p) * 0.85);
            }

            html.has-cam-motion.cam-entering .cg-cam-frame {
                animation: cgFrameSettle 1.25s cubic-bezier(0.16, 1, 0.3, 1) both;
            }

            @keyframes cgFrameSettle {
                0% {
                    opacity: 0;
                    transform: scale(1.06);
                }
                100% {
                    opacity: 1;
                    transform: scale(1);
                }
            }

            html.has-cam-motion .cg-hero-copy-plane {
                will-change: transform, opacity;
                transform:
                    translate3d(0, calc(var(--cam-p) * -36px), 0)
                    scale(calc(1 + var(--cam-p) * 0.03));
                opacity: calc(1 - var(--cam-p) * 0.82);
            }

            html.has-cam-motion.cam-entering .cg-hero-copy-plane {
                animation: cgCopyArrive 1.0s cubic-bezier(0.22, 1, 0.36, 1) 0.18s both;
            }

            @keyframes cgCopyArrive {
                0% {
                    opacity: 0;
                    transform: translate3d(0, 22px, 0) scale(0.98);
                }
                100% {
                    opacity: 1;
                    transform: translate3d(0, 0, 0) scale(1);
                }
            }

            html.has-cam-motion .cg-cam-cue-wrap {
                opacity: calc(1 - min(1, var(--cam-p) * 1.4));
                transform: translate3d(0, calc(var(--cam-p) * 10px), 0);
            }

            /* Transisi masuk ke ruang dalam saat seksi berikutnya muncul */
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

            .cg-cam-frame {
                inset: 28px;
            }

            .cg-hero-inner {
                padding: 84px 0 112px;
            }

            @media (prefers-reduced-motion: no-preference) {
                html.has-cam-motion .cg-camera-track {
                    height: 176dvh;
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
                @if ($school1Anim)
                    <div class="cg-cam-layer cg-cam-layer--outer">
                        <picture>
                            <source srcset="{{ $school1Static }}" media="(prefers-reduced-motion: reduce)">
                            <img src="{{ $school1Anim }}"
                                 data-anim-src="{{ $school1Anim }}"
                                 data-static-src="{{ $school1Static }}"
                                 alt="Tampilan depan gerbang SMK Muhammadiyah 4 Boyolali"
                                 class="cg-hero-bg cg-cam-img-outer"
                                 width="1280" height="720"
                                 fetchpriority="high">
                        </picture>
                    </div>
                    @if ($school2Anim)
                        <div class="cg-cam-layer cg-cam-layer--inner" aria-hidden="true">
                            <picture>
                                <source srcset="{{ $school2Static }}" media="(prefers-reduced-motion: reduce)">
                                <img src="{{ $school2Anim }}"
                                     data-anim-src="{{ $school2Anim }}"
                                     data-static-src="{{ $school2Static }}"
                                     alt=""
                                     class="cg-hero-bg cg-cam-img-inner"
                                     width="1280" height="720">
                            </picture>
                        </div>
                    @endif
                @else
                    <div class="cg-aerial-fallback" aria-hidden="true"></div>
                @endif
            </div>

            <div class="cg-hero-scrim" aria-hidden="true"></div>
            <div class="cg-cam-frame" aria-hidden="true"></div>

            <div class="cg-wrap cg-hero-inner">
                <div class="cg-hero-content cg-hero-copy-plane">
                    <p class="cg-hero-kicker">SMK Muhammadiyah 4 Boyolali</p>
                    <h1>Portal Catatan Mengajar dan Absensi Guru</h1>
                    <p class="cg-hero-lead">Catat materi pertemuan harian, pantau jadwal mengajar mingguan, dan rekam kehadiran siswa per kelas dalam satu ruang kerja internal sekolah.</p>
                    <div class="cg-hero-cta">
                        @auth
                            <a class="cg-btn cg-btn-primary cg-btn-lg" href="{{ route('dashboard') }}">Buka Dashboard</a>
                        @else
                            <a class="cg-btn cg-btn-primary cg-btn-lg" href="{{ route('login') }}">Masuk ke Akun Anda</a>
                        @endauth
                        <a class="cg-btn cg-btn-outline-hero cg-btn-lg" href="#tentang">Masuk ke Ruang Kelas</a>
                    </div>
                </div>
            </div>

            <div class="cg-cam-cue-wrap">
                <div class="cg-wrap">
                    <div class="cg-cam-bar">
                        <a href="#fitur-utama" class="cg-cam-cue">
                            <i class="fas fa-arrow-down" aria-hidden="true"></i>
                            <span id="cg-cam-cue-label">Gulir untuk masuk ke gerbang</span>
                        </a>
                        @if ($hasAnimatedGate)
                            <button type="button"
                                    class="cg-cam-pause"
                                    id="cg-hero-pause"
                                    aria-pressed="false"
                                    aria-label="Jeda animasi gerbang sekolah">
                                <i class="fas fa-pause" aria-hidden="true"></i>
                                <span data-pause-label>Jeda animasi</span>
                            </button>
                        @endif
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
                         alt="Ilustrasi pintu masuk ruang kelas dengan buku catatan mengajar di meja"
                         width="1248" height="832"
                         @if(!$school1Anim) fetchpriority="high" @endif>
                </div>
                <div class="cg-about-copy">
                    <p class="cg-section-kicker">Di Dalam Ruang Kelas</p>
                    <h2 class="cg-section-title">Catatan mengajar yang tersimpan rapi dan pribadi</h2>
                    <p>Catatan Guru digunakan secara internal oleh guru dan administrator SMK Muhammadiyah 4 Boyolali untuk mendokumentasikan kegiatan belajar mengajar harian langsung dari meja kelas.</p>
                    <p>Setiap guru hanya mengakses jadwal, catatan harian, dan absensi sesuai akunnya setelah masuk menggunakan email dan password sekolah.</p>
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
        var pauseBtn = document.getElementById('cg-hero-pause');
        var outerImg = document.querySelector('.cg-cam-img-outer');
        var innerImg = document.querySelector('.cg-cam-img-inner');
        var isPaused = reducedMotion;

        function freezeImageFrame(img) {
            var staticSrc = img.getAttribute('data-static-src');
            var animSrc = img.getAttribute('data-anim-src');
            if (staticSrc && staticSrc !== animSrc) {
                img.setAttribute('src', staticSrc);
                return;
            }
            if (img.dataset.frozenSrc) {
                img.setAttribute('src', img.dataset.frozenSrc);
                return;
            }
            var capture = function () {
                try {
                    var canvas = document.createElement('canvas');
                    canvas.width = img.naturalWidth || 400;
                    canvas.height = img.naturalHeight || 225;
                    var ctx = canvas.getContext('2d');
                    if (ctx) {
                        ctx.drawImage(img, 0, 0, canvas.width, canvas.height);
                        var frozen = canvas.toDataURL('image/jpeg', 0.9);
                        img.dataset.frozenSrc = frozen;
                        img.setAttribute('src', frozen);
                    }
                } catch (e) {}
            };
            if (img.complete && img.naturalWidth > 0) {
                capture();
            } else {
                img.addEventListener('load', capture, { once: true });
            }
        }

        function applyMediaMode(paused) {
            isPaused = paused;
            [outerImg, innerImg].forEach(function (img) {
                if (!img) return;
                if (paused) {
                    freezeImageFrame(img);
                } else {
                    var animSrc = img.getAttribute('data-anim-src');
                    if (animSrc) {
                        img.setAttribute('src', animSrc);
                    }
                }
            });
            if (pauseBtn) {
                pauseBtn.setAttribute('aria-pressed', paused ? 'true' : 'false');
                pauseBtn.setAttribute('aria-label', paused ? 'Putar animasi gerbang sekolah' : 'Jeda animasi gerbang sekolah');
                var label = pauseBtn.querySelector('[data-pause-label]');
                var icon = pauseBtn.querySelector('i');
                if (label) label.textContent = paused ? 'Putar animasi' : 'Jeda animasi';
                if (icon) icon.className = paused ? 'fas fa-play' : 'fas fa-pause';
            }
        }

        if (pauseBtn) {
            if (reducedMotion) {
                applyMediaMode(true);
            }
            pauseBtn.addEventListener('click', function () {
                applyMediaMode(!isPaused);
            });
        }

        if (reducedMotion) {
            return;
        }

        var root = document.documentElement;
        var track = document.getElementById('beranda');
        if (!track) return;

        root.classList.add('has-cam-motion', 'cam-entering');

        // Lepas kelas animasi turun awal setelah selesai agar scroll masuk gerbang mengambil alih mulus
        window.setTimeout(function () {
            root.classList.remove('cam-entering');
        }, 1500);

        var cueLabel = document.getElementById('cg-cam-cue-label');
        var gateEntered = false;
        var ticking = false;

        function updateCamera() {
            ticking = false;
            var rect = track.getBoundingClientRect();
            var stage = track.querySelector('.cg-camera-stage');
            var stageH = stage ? stage.offsetHeight : window.innerHeight;
            var travel = Math.max(1, track.offsetHeight - stageH);
            var scrolled = Math.min(Math.max(0, -rect.top), travel);
            var p = scrolled / travel;

            // Crossfade halus: 0..0.18 murni Sekolah 1 -> 0.18..0.54 transisi masuk -> >=0.54 murni Sekolah 2 masuk gerbang
            var outerO = 1 - Math.min(1, Math.max(0, (p - 0.18) / 0.36));
            var innerO = Math.min(1, Math.max(0, (p - 0.14) / 0.34));

            track.style.setProperty('--cam-p', p.toFixed(4));
            track.style.setProperty('--cam-outer-o', outerO.toFixed(4));
            track.style.setProperty('--cam-inner-o', innerO.toFixed(4));

            if (cueLabel) {
                cueLabel.textContent = p > 0.32 ? 'Masuk melewati gerbang sekolah' : 'Gulir untuk masuk ke gerbang';
            }

            // Mulai ulang GIF gerbang (sekolah-2.gif) tepat saat pengguna baru masuk ke fase gerbang
            if (p >= 0.22 && !gateEntered && !isPaused && innerImg) {
                gateEntered = true;
                var animSrc = innerImg.getAttribute('data-anim-src');
                if (animSrc && animSrc.toLowerCase().indexOf('.gif') !== -1) {
                    innerImg.setAttribute('src', animSrc + '?play=' + Date.now());
                }
            } else if (p < 0.08 && gateEntered) {
                gateEntered = false;
            }
        }

        window.addEventListener('scroll', function () {
            if (!ticking) {
                ticking = true;
                window.requestAnimationFrame(updateCamera);
            }
        }, { passive: true });

        window.addEventListener('resize', updateCamera, { passive: true });
        updateCamera();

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
