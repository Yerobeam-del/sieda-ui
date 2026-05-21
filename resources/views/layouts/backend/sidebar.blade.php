<!-- Main sidebar -->
<div class="sidebar sidebar-dark sidebar-main sidebar-expand-lg">

    <!-- Sidebar content -->
    <div class="sidebar-content">

        <!-- Sidebar header -->
        <div class="sidebar-section">
            <div class="sidebar-section-body d-flex justify-content-center">
                <h5 class="sidebar-resize-hide flex-grow-1 my-auto">Dasawisma Desa</h5>

                <div>
                    <button type="button" class="btn btn-flat-white btn-icon btn-sm rounded-pill border-transparent sidebar-control sidebar-main-resize d-none d-lg-inline-flex">
                        <i class="ph-arrows-left-right"></i>
                    </button>

                    <button type="button" class="btn btn-flat-white btn-icon btn-sm rounded-pill border-transparent sidebar-mobile-main-toggle d-lg-none">
                        <i class="ph-x"></i>
                    </button>
                </div>
            </div>
        </div>
        <!-- /sidebar header -->

        <?php
            $user = Auth::user();
            $ref_jenis_lembaga = DB::table('ref_jenis_lembaga')->where('active',1)->get();
            $array_year = DB::table('configs')->get();


        ?>
        <!-- Main navigation -->
        <div class="sidebar-section">
            <ul class="nav nav-sidebar" data-nav-type="accordion">

                    <!-- Main -->
                    <li class="nav-item-header pt-0">
                        <div class="text-uppercase fs-sm lh-sm opacity-50 sidebar-resize-hide">Main</div>
                        <i class="ph-dots-three sidebar-resize-show"></i>
                    </li>

                    <li class="nav-item">
                        <a href="{{route('dashboard')}}" class="nav-link {{ $activePage == 'dashboard.index' ? ' active' : '' }}">
                            <i class="ph-house"></i>
                            <span>Dashboard</span>
                        </a>
                    </li>

                    <li class="nav-item nav-item-submenu">
                        <a href="#" class="nav-link">
                            <i class="ph-layout"></i>
                            <span>Dasawisma</span>
                        </a>
                        <ul class="nav-group-sub collapse">
                            <li class="nav-item"><a href="{{route('penduduk.index')}}" class="nav-link {{ $activePage == 'penduduk.index' ? ' active' : '' }}"><i class="ph-user-list ms-2"></i>Data Warga</a></li>
                             <li class="nav-item"><a href="{{route('kelompok-dasawisma.index')}}" class="nav-link {{ $activePage == 'kelompok-dasawisma.index' ? ' active' : '' }}"><i class="ph-folder-user ms-2"></i>Kelompok Dasawisma</a></li>
                            <li class="nav-item"><a href="{{route('keluarga.index')}}" class="nav-link {{ $activePage == 'keluarga.index' ? ' active' : '' }}"><i class="ph-users-four ms-2"></i>Data Keluarga</a></li>
                        </ul>
                    </li>


                    <li class="nav-item nav-item-submenu">
                        <a href="#" class="nav-link">
                            <i class="ph-file"></i>
                            <span>Lampiran</span>
                        </a>
                        <ul class="nav-group-sub collapse">
                            <li class="nav-item"><a href="{{route('lampiran.index-catatan-keluarga')}}" class="nav-link {{ $activePage == 'lampiran.index-catatan-keluarga' ? ' active' : '' }}"><i class="ph-file-arrow-down ms-2"></i>CATATAN KELUARGA - C.4.15 </a></li>
                            <li class="nav-item"><a href="{{route('lampiran.index-catatan-data-kegiatan-warga')}}" class="nav-link {{ $activePage == 'lampiran.index-catatan-data-kegiatan-warga' ? ' active' : '' }}"><i class="ph-file-arrow-down ms-2"></i>DASAWISMA KELUARGA - C.4.16 </a></li>

                        </ul>
                    </li>
            </ul>
        </div>
        <!-- /main navigation -->

    </div>
    <!-- /sidebar content -->

</div>
<!-- /main sidebar -->
