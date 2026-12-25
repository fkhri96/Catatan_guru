@php
    $isAdmin = auth()->check() && auth()->user()->role === 'Admin';
    $aktif = $menuAktif ?? '';
@endphp

<aside class="cg-sidebar" id="cg-sidebar" aria-label="Navigasi samping">
    <a class="cg-sidebar-brand" href="{{ route('welcome') }}" aria-label="Catatan Guru, buka beranda">
        <img src="{{ asset('img/download-removebg-preview.png') }}" alt="" width="40" height="40">
        <span class="cg-sidebar-label">
            <strong>Catatan Guru</strong>
            <small>SMK Muhammadiyah 4</small>
        </span>
    </a>

    <nav class="cg-sidebar-nav" aria-label="Menu utama">
        <div class="cg-nav-group-label">Utama</div>
        <ul class="cg-nav-list">
            <li>
                <a class="cg-nav-link {{ request()->routeIs('dashboard') || request()->routeIs('guru.dashboard') || $aktif === 'dashboard' || !empty($menuDashboard) ? 'is-active' : '' }}"
                   href="{{ $isAdmin ? route('dashboard') : route('guru.dashboard') }}"
                   aria-label="Dashboard"
                   @if(request()->routeIs('dashboard') || request()->routeIs('guru.dashboard')) aria-current="page" @endif>
                    <i class="fas fa-home" aria-hidden="true"></i>
                    <span class="cg-sidebar-label">Dashboard</span>
                </a>
            </li>
        </ul>

        @if ($isAdmin)
            <div class="cg-nav-group-label">Administrasi</div>
            <ul class="cg-nav-list">
                <li>
                    <a class="cg-nav-link {{ request()->routeIs('user.*') || !empty($menuAdminUser) ? 'is-active' : '' }}"
                       href="{{ route('user.index') }}"
                       aria-label="Data User"
                       @if(request()->routeIs('user.*')) aria-current="page" @endif>
                        <i class="fas fa-users" aria-hidden="true"></i>
                        <span class="cg-sidebar-label">Data User</span>
                    </a>
                </li>
                <li>
                    <a class="cg-nav-link {{ request()->routeIs('kelas.*') || request()->routeIs('murid.*') || !empty($menuAdminKelas) ? 'is-active' : '' }}"
                       href="{{ route('kelas.index') }}"
                       aria-label="Data Kelas"
                       @if(request()->routeIs('kelas.*') || request()->routeIs('murid.*')) aria-current="page" @endif>
                        <i class="fas fa-chalkboard" aria-hidden="true"></i>
                        <span class="cg-sidebar-label">Data Kelas</span>
                    </a>
                </li>
                <li>
                    <a class="cg-nav-link {{ request()->routeIs('admin.mapel.*') || !empty($menuAdminMapel) ? 'is-active' : '' }}"
                       href="{{ route('admin.mapel.index') }}"
                       aria-label="Mata Pelajaran"
                       @if(request()->routeIs('admin.mapel.*')) aria-current="page" @endif>
                        <i class="fas fa-book-open" aria-hidden="true"></i>
                        <span class="cg-sidebar-label">Mata Pelajaran</span>
                    </a>
                </li>
                <li>
                    <a class="cg-nav-link {{ request()->routeIs('admin.jadwal.*') || !empty($menuAdminJadwal) ? 'is-active' : '' }}"
                       href="{{ route('admin.jadwal.index') }}"
                       aria-label="Data Jadwal"
                       @if(request()->routeIs('admin.jadwal.*')) aria-current="page" @endif>
                        <i class="fas fa-calendar-alt" aria-hidden="true"></i>
                        <span class="cg-sidebar-label">Data Jadwal</span>
                    </a>
                </li>
            </ul>
        @else
            <div class="cg-nav-group-label">Kegiatan Mengajar</div>
            <ul class="cg-nav-list">
                <li>
                    <a class="cg-nav-link {{ request()->routeIs('guru.jadwal') || $aktif === 'jadwal' ? 'is-active' : '' }}"
                       href="{{ route('guru.jadwal') }}"
                       aria-label="Jadwal Mengajar"
                       @if(request()->routeIs('guru.jadwal')) aria-current="page" @endif>
                        <i class="fas fa-calendar-alt" aria-hidden="true"></i>
                        <span class="cg-sidebar-label">Jadwal Mengajar</span>
                    </a>
                </li>
                <li>
                    <a class="cg-nav-link {{ request()->routeIs('guru.catatan.*') || $aktif === 'catatan' ? 'is-active' : '' }}"
                       href="{{ route('guru.catatan.index') }}"
                       aria-label="Catatan Harian"
                       @if(request()->routeIs('guru.catatan.*')) aria-current="page" @endif>
                        <i class="fas fa-book" aria-hidden="true"></i>
                        <span class="cg-sidebar-label">Catatan Harian</span>
                    </a>
                </li>
                <li>
                    <a class="cg-nav-link {{ $aktif === 'absensi' ? 'is-active' : '' }}"
                       href="{{ route('guru.absensi.kelas') }}"
                       aria-label="Absensi Siswa"
                       @if($aktif === 'absensi') aria-current="page" @endif>
                        <i class="fas fa-clipboard-check" aria-hidden="true"></i>
                        <span class="cg-sidebar-label">Absensi Siswa</span>
                    </a>
                </li>
                <li>
                    <a class="cg-nav-link {{ $aktif === 'rekap' ? 'is-active' : '' }}"
                       href="{{ route('guru.absensi.rekap') }}"
                       aria-label="Rekap Absensi"
                       @if($aktif === 'rekap') aria-current="page" @endif>
                        <i class="fas fa-table" aria-hidden="true"></i>
                        <span class="cg-sidebar-label">Rekap Absensi</span>
                    </a>
                </li>
                <li>
                    <a class="cg-nav-link {{ request()->routeIs('guru.akun.*') || $aktif === 'akun' ? 'is-active' : '' }}"
                       href="{{ route('guru.akun.index') }}"
                       aria-label="Detail Akun"
                       @if(request()->routeIs('guru.akun.*')) aria-current="page" @endif>
                        <i class="fas fa-user" aria-hidden="true"></i>
                        <span class="cg-sidebar-label">Detail Akun</span>
                    </a>
                </li>
            </ul>
        @endif
    </nav>

    <div class="cg-sidebar-footer">
        <button type="button"
                id="cg-sidebar-collapse"
                class="cg-collapse-btn"
                aria-expanded="true"
                aria-controls="cg-sidebar"
                aria-label="Ciutkan atau lebarkan sidebar">
            <i class="fas fa-bars" aria-hidden="true"></i>
            <span class="cg-sidebar-label">Ciutkan menu</span>
        </button>
    </div>
</aside>
