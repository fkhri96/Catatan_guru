            <!-- Sidebar - Brand -->
            <a class="sidebar-brand d-flex align-items-center justify-content-center" href="{{ route('welcome') }}">
                <div class="sidebar-brand-icon">
                    <i class="fas fa-tasks"></i>
                </div>
                <div class="sidebar-brand-text mx-3">M-Tugas</div>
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


            <!-- Nav Item - Tables -->
            <li class="nav-item {{ isset($menuAdminTugas) ? $menuAdminTugas : '' }}">
                 <a class="nav-link" href="{{ url('tugas') }}">
                    <i class="fas fa-fw fa-tasks"></i>
                    <span>Data Tugas</span></a>


            @else
                      <!-- Heading -->
            <div class="sidebar-heading">
                                MENU SISWA
            </div>


       <!-- Tugas -->
    <li class="nav-item {{ $menuAktif == 'tugas' ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('siswa.tugas.index') }}">
            <i class="fas fa-book"></i>
            <span>Detail Tugas</span>
        </a>
    </li>

    <!-- Akun -->
    <li class="nav-item {{ $menuAktif == 'akun' ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('siswa.akun.index') }}">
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
