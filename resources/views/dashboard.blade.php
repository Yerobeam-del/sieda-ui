@extends('layouts.backend.main', ['activePage' => 'dashboard.index', 'titlePage' => __('Dashboard')])
@section('title','Dashboard')

@section('content')
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard - Sistem Informasi e-Dasawisma</title>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <link href="{{ URL::asset('backend/assets/css/glass-theme.css') }}" rel="stylesheet" type="text/css">

</head>

<body>

    <!-- Overlay untuk mobile -->
    <div class="sidebar-overlay" id="sidebarOverlay" onclick="closeSidebarMobile()"></div>

    <!-- Popup Menu Container -->
    <div class="popup-menu-container" id="popupMenuContainer"></div>

    <!-- Sidebar -->
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <a href="#" class="sidebar-brand">
                <img src="{{ URL::asset('/backend/assets/images/logo_toba.png') }}" alt="Logo">
                <span>DESA SIMANOBAK</span>
            </a>
        </div>

        <div class="menu-label">Main</div>
        
        <ul class="sidebar-menu" id="sidebarMenu">
            <!-- Menu Dashboard -->
            <li>
                <a href="{{ route('dashboard') }}" class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" data-title="Dashboard">
                    <i class="fas fa-home"></i>
                    <span>Dashboard</span>
                </a>
            </li>

            <!-- Menu Dasawisma -->
            <li class="has-submenu" data-menu="dasawisma">
                <a href="javascript:void(0)" class="sidebar-link toggle-submenu" data-title="Dasawisma">
                    <i class="fas fa-th-large"></i>
                    <span>Dasawisma</span>
                    <i class="fas fa-chevron-down arrow-icon"></i>
                </a>
                <ul class="sidebar-submenu">
                    <li>
                        <a href="{{ route('penduduk.index') }}">
                            <i class="fas fa-users"></i>
                            <span>Data Warga</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('kelompok-dasawisma.index') }}">
                            <i class="fas fa-folder"></i>
                            <span>Kelompok Dasawisma</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('keluarga.index') }}">
                            <i class="fas fa-users-cog"></i>
                            <span>Data Keluarga</span>
                        </a>
                    </li>
                </ul>
            </li>

            <!-- Menu Lampiran -->
            <li class="has-submenu" data-menu="lampiran">
                <a href="javascript:void(0)" class="sidebar-link toggle-submenu" data-title="Lampiran">
                    <i class="fas fa-paperclip"></i>
                    <span>Lampiran</span>
                    <i class="fas fa-chevron-down arrow-icon"></i>
                </a>
                <ul class="sidebar-submenu">
                    <li>
                        <a href="{{ route('lampiran.index-catatan-keluarga', ['no_kk' => '']) }}">
                            <i class="fas fa-file-alt"></i>
                            <span>Catatan Keluarga - C.4.15</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('lampiran.index-catatan-data-kegiatan-warga', ['id_group_dasawisma' => '']) }}">
                            <i class="fas fa-file-alt"></i>
                            <span>Kelompok Dasawisma - C.4.16</span>
                        </a>
                    </li>
                </ul>
            </li>
        </ul>
    </aside>

    <!-- Main Content -->
    <main class="main-content" id="mainContent">
        <!-- Top Bar -->
        <div class="top-bar">
            <div class="top-bar-left">
                <button class="sidebar-toggle" id="sidebarToggle" onclick="toggleSidebar()">
                    <i class="fas fa-bars"></i>
                </button>
                <div class="breadcrumb">
                    <i class="fas fa-home"></i>
                    <span>/ Dashboard</span>
                </div>
            </div>
            
            <!-- USER PROFILE DROPDOWN -->
            <div class="user-profile" id="userProfile">
                <div class="user-profile-trigger" onclick="toggleDropdown()">
                    <div class="user-avatar">AD</div>
                    <span class="user-name">Admin Desa Simanobak</span>
                    <i class="fas fa-chevron-down user-chevron"></i>
                </div>
                
                <div class="dropdown-menu" id="dropdownMenu">
                    <div class="dropdown-header">
                        <div class="dropdown-header-name">Admin Desa Simanobak</div>
                        <div class="dropdown-header-email">admin@simanobak.go.id</div>
                    </div>
                    <a href="#">
                        <i class="fas fa-user-circle"></i>
                        <span>Profil Saya</span>
                    </a>
                    <a href="#">
                        <i class="fas fa-cog"></i>
                        <span>Pengaturan</span>
                    </a>
                    <div class="dropdown-divider"></div>
                    <a href="{{ route('logout') }}" class="logout" 
                       onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                        <i class="fas fa-sign-out-alt"></i>
                        <span>Keluar</span>
                    </a>
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                        @csrf
                    </form>
                </div>
            </div>
        </div>

        <!-- Stats Grid -->
        <div class="stats-grid">
            <!-- Card 1: Jumlah Penduduk -->
            <div class="stat-card">
                <div class="stat-header">
                    <h3 class="stat-title">Jumlah Penduduk</h3>
                    <div class="stat-icon">
                        <i class="fas fa-users"></i>
                    </div>
                </div>
                <div class="stat-item">
                    <span class="stat-label">Jumlah Penduduk</span>
                    <span class="stat-value">{{ $total_penduduk->value }}</span>
                </div>
                <div class="stat-item">
                    <span class="stat-label">Kepala Keluarga Laki-Laki</span>
                    <span class="stat-value">{{ $jumlah_kk_laki_laki->value }}</span>
                </div>
                <div class="stat-item">
                    <span class="stat-label">Kepala Keluarga Perempuan</span>
                    <span class="stat-value">{{ $jumlah_kk_perempuan->value }}</span>
                </div>
            </div>

            <!-- Card 2: Rekapitulasi Jiwa -->
            <div class="stat-card">
                <div class="stat-header">
                    <h3 class="stat-title">Rekapitulasi Jiwa</h3>
                    <div class="stat-icon">
                        <i class="fas fa-user-friends"></i>
                    </div>
                </div>
                <div class="stat-item">
                    <span class="stat-label">Laki-Laki</span>
                    <span class="stat-value">{{ $jumlah_jiwa_laki_laki->value }}</span>
                </div>
                <div class="stat-item">
                    <span class="stat-label">Perempuan</span>
                    <span class="stat-value">{{ $jumlah_jiwa_perempuan->value }}</span>
                </div>
                <div class="stat-item">
                    <span class="stat-label">Jumlah Jiwa</span>
                    <span class="stat-value highlight">{{ $total_jiwa->value }}</span>
                </div>
            </div>

            <!-- Card 3: Rekapitulasi Dusun -->
            <div class="stat-card">
                <div class="stat-header">
                    <h3 class="stat-title">Rekapitulasi Sesuai Dusun</h3>
                    <div class="stat-icon">
                        <i class="fas fa-map-marker-alt"></i>
                    </div>
                </div>
                <div class="stat-item">
                    <span class="stat-label">{{ $jumlah_kk_dusun_1->title }}</span>
                    <span class="stat-value">{{ $jumlah_kk_dusun_1->value }}</span>
                </div>
                <div class="stat-item">
                    <span class="stat-label">{{ $jumlah_kk_dusun_2->title }}</span>
                    <span class="stat-value">{{ $jumlah_kk_dusun_2->value }}</span>
                </div>
                <div class="stat-item">
                    <span class="stat-label">{{ $jumlah_kk_dusun_3->title }}</span>
                    <span class="stat-value">{{ $jumlah_kk_dusun_3->value }}</span>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <footer class="footer">
            <div class="footer-text">
                © 2026 <a href="#">Official Website Digital Desa</a>
            </div>
            <div class="footer-text">
                <i class="fas fa-code" style="margin-right: 5px;"></i>
                Developed By Kelompok 21 TA-RPL IT Del
            </div>
        </footer>
    </main>

    <script src="{{ URL::asset('backend/assets/js/glass-sidebar.js') }}"></script>
</body>
</html>
@endsection

