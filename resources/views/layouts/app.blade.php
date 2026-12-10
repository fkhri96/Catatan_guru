@include('layouts.header')
@php
    $currentUser = auth()->user();
    $displayName = $currentUser->nama ?? $currentUser->name ?? 'Pengguna';
    $initials = collect(explode(' ', trim($displayName)))
        ->filter()
        ->take(2)
        ->map(fn ($part) => strtoupper(substr($part, 0, 1)))
        ->implode('') ?: 'CG';
@endphp
<body id="page-top">
    <a class="cg-skip-link" href="#konten-utama">Lewati ke konten utama</a>

    <div class="cg-app" id="cg-app">
        @include('layouts.sidebar')

        <div class="cg-sidebar-backdrop" id="cg-sidebar-backdrop" aria-hidden="true"></div>

        <div class="cg-main-wrap">
            <header class="cg-topbar">
                <div class="cg-topbar-left">
                    <button type="button"
                            id="cg-mobile-menu-trigger"
                            class="cg-mobile-menu-btn"
                            aria-expanded="false"
                            aria-controls="cg-sidebar"
                            aria-label="Buka menu navigasi">
                        <i class="fas fa-bars" aria-hidden="true"></i>
                        <span>Menu</span>
                    </button>
                    <span class="cg-topbar-title">{{ $title ?? 'Catatan Guru' }}</span>
                </div>

                <div class="cg-topbar-right">
                    <button type="button"
                            class="cg-btn cg-btn-secondary cg-btn-sm"
                            data-theme-toggle
                            aria-pressed="false"
                            aria-label="Aktifkan tema gelap">
                        <span data-theme-label>Tema Gelap</span>
                    </button>

                    <div class="position-relative" id="cg-user-menu-wrap">
                        <button type="button"
                                class="cg-user-trigger"
                                id="cg-user-menu-btn"
                                aria-haspopup="menu"
                                aria-expanded="false"
                                aria-controls="cg-user-menu">
                            @if (!empty($currentUser->foto_profil_url))
                                <img src="{{ $currentUser->foto_profil_url }}"
                                     alt="Foto profil {{ $displayName }}"
                                     class="cg-avatar-photo"
                                     width="24" height="24">
                            @else
                                <span class="cg-avatar-initial" aria-hidden="true">{{ $initials }}</span>
                            @endif
                            <span class="d-none d-sm-inline">{{ $displayName }}</span>
                            <i class="fas fa-chevron-down" style="font-size: 11px;" aria-hidden="true"></i>
                        </button>

                        <div class="dropdown-menu dropdown-menu-end"
                             id="cg-user-menu"
                             role="menu"
                             aria-labelledby="cg-user-menu-btn"
                             style="right: 0; left: auto; min-width: 210px; margin-top: 6px;">
                            <div class="px-3 py-2">
                                <div style="font-weight: 600; font-size: 14px; color: var(--cg-ink);">{{ $displayName }}</div>
                                <div class="mt-1">
                                    <span class="cg-status-badge cg-status-success">{{ $currentUser->role ?? 'User' }}</span>
                                </div>
                            </div>
                            <div class="dropdown-divider"></div>
                            <a class="dropdown-item" href="{{ route('pengaturan.index') }}" role="menuitem">
                                <i class="fas fa-cog me-2" aria-hidden="true"></i> Pengaturan Akun
                            </a>
                            <div class="dropdown-divider"></div>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="dropdown-item" role="menuitem">
                                    <i class="fas fa-sign-out-alt me-2" aria-hidden="true"></i> Keluar
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </header>

            <main class="cg-content" id="konten-utama">
                @if (session('success'))
                    <div class="alert alert-success mb-3" role="status">{{ session('success') }}</div>
                @endif
                @if (session('warning'))
                    <div class="alert alert-warning mb-3" role="alert">{{ session('warning') }}</div>
                @endif
                @if (session('error'))
                    <div class="alert alert-danger mb-3" role="alert">{{ session('error') }}</div>
                @endif

                @yield('content')
            </main>

            <footer class="cg-footer">
                &copy; {{ date('Y') }} Catatan Guru, SMK Muhammadiyah 4 Boyolali.
            </footer>
        </div>
    </div>

    <script>
        (function () {
            var btn = document.getElementById('cg-user-menu-btn');
            var menu = document.getElementById('cg-user-menu');
            var wrap = document.getElementById('cg-user-menu-wrap');
            if (!btn || !menu || !wrap) return;

            function setOpen(open) {
                menu.classList.toggle('show', open);
                btn.setAttribute('aria-expanded', open ? 'true' : 'false');
            }

            btn.addEventListener('click', function () {
                setOpen(!menu.classList.contains('show'));
            });

            document.addEventListener('click', function (e) {
                if (!wrap.contains(e.target)) {
                    setOpen(false);
                }
            });

            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape' && menu.classList.contains('show')) {
                    setOpen(false);
                    btn.focus();
                }
            });
        })();
    </script>

@include('layouts.footer')
