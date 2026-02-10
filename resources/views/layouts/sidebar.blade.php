            <!-- Sidebar - Brand -->
            <a class="sidebar-brand d-flex align-items-center justify-content-center" href="{{ route('welcome') }}">
                <div class="sidebar-brand-icon">
                    <i class="fas fa-tasks"></i>
                </div>
                <div class="sidebar-brand-text mx-2">Catatan Guru</div>
            </a>
                <!-- Divider -->
            <hr class="sidebar-divider my-0">

            <!-- Nav Item - Dashboard -->
            <li class="nav-item {{ $menuDashboard ?? '' }}">
                <a class="nav-link" href="{{ url('dashboard') }}">
                    <i class="fas fa-fw fa-tachometer-alt"></i>
                    <span>Dashboard</span>
                </a>
            </li>


            <!-- Divider -->
            <hr class="sidebar-divider">
           @if (auth()->check() && auth()->user()->role == 'Admin')
            <div class="sidebar-heading">
                MENU ADMIN
            </div>
            <!-- Nav Item - Charts -->
           <li class="nav-item {{ isset($menuAdminUser) ? $menuAdminUser : '' }}">
                <a class="nav-link" href="{{ url('user') }}">
                        <i class="fas fa-fw fa-user"></i>
                    <span>Data User</span>
                </a>
            </li>
              <li class="nav-item {{ isset($menuAdminKelas) ? $menuAdminKelas : '' }}">
                <a class="nav-link" href="{{ route('kelas.index') }}">
                    <i class="fas fa-fw fa-tasks"></i>
                    <span>Data Kelas</span>
                </a>

            <li class="nav-item {{ isset($menuAdminJadwal) ? $menuAdminJadwal : '' }}">
                <a class="nav-link" href="{{ route('admin.jadwal.index') }}">
                    <i class="fas fa-fw fa-calendar-alt"></i>
                    <span>Data Jadwal</span>
                </a>
            </li>

            @else
                      <!-- Heading -->
            <div class="sidebar-heading">
                                MENU GURU
            </div>



            <li class="nav-item {{ $menuAktif == 'catatan' ? 'active' : '' }}">
            <a class="nav-link" href="{{ route('guru.dashboard') }}">
                <i class="fas fa-book"></i>
                <span>Catatanku</span>
            </a>
            </li>

            <li class="nav-item {{ ($menuAktif ?? '') == 'absensi' ? 'active' : '' }}">
                <a href="{{ route('guru.absensi.kelas') }}" class="nav-link">
                    <i class="fas fa-calendar-check"></i>
                    <span>Absensi</span>
                </a>
            </li>


            <li class="nav-item {{ $menuAktif == 'akun' ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('guru.akun.index') }}">
                    <i class="fas fa-user"></i>
                    <span>Detail Akun</span>
                </a>
            </li>

            <!-- Divider -->
            <hr class="sidebar-divider d-none d-md-block">

            <!-- Sidebar Toggler (Sidebar) -->
            <div class="text-center d-none d-md-inline">
                <button class="rounded-circle border-0" id="sidebarToggle"></button>
            </div>

            @endif
        </ul>
        <!-- End of Sidebar -->
