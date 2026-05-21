@extends('layouts.backend.main', ['activePage' => 'dashboard.index', 'titlePage' => __('Dashboard')])
@section('title','Dashboard')

@section('content')
<!-- /content area -->
<div class="row">
    <!-- File name -->
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="mb-0">JUMLAH PENDUDUK</h4>
            
            </div>
            <div class="card-body">
                    
                    <table class="table">
                        <tr>
                            <th>{{ $total_penduduk->title }}</th>
                            <th>:</th>
                            <th>{{ $total_penduduk->value }}</th>
                        </tr>
                        <tr>
                            <th>{{ $jumlah_kk_laki_laki->title }}</th>
                            <th>:</th>
                            <th>{{ $jumlah_kk_laki_laki->value }}</th>
                        </tr>

                        <tr>
                            <th>{{ $jumlah_kk_perempuan->title }}</th>
                            <th>:</th>
                            <th>{{ $jumlah_kk_perempuan->value }}</th>
                        </tr>
                    </table>
            </div>
        </div>
    </div>
    <!-- /file name -->

    <!-- File name -->
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="mb-0">REKAPITULASI JIWA</h4>
            
            </div>
            <div class="card-body">
                    
                    <table class="table">
                        <tr>
                            <th>{{ $jumlah_jiwa_laki_laki->title }}</th>
                            <th>:</th>
                            <th>{{ $jumlah_jiwa_laki_laki->value }}</th>
                        </tr>
                        <tr>
                            <th>{{ $jumlah_jiwa_perempuan->title }}</th>
                            <th>:</th>
                            <th>{{ $jumlah_jiwa_perempuan->value }}</th>
                        </tr>

                        <tr>
                            <th>{{ $total_jiwa->title }}</th>
                            <th>:</th>
                            <th>{{ $total_jiwa->value }}</th>
                        </tr>
                    </table>
            </div>
        </div>
    </div>
    <!-- /file name -->

    <!-- File name -->
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="mb-0">REKAPITULASI SESUAI DUSUN</h4>
            
            </div>
            <div class="card-body">
                    
                    <table class="table">
                        <tr>
                            <th>{{ $jumlah_kk_dusun_1->title }}</th>
                            <th>:</th>
                            <th>{{ $jumlah_kk_dusun_1->value }}</th>
                        </tr>
                        <tr>
                            <th>{{ $jumlah_kk_dusun_2->title }}</th>
                            <th>:</th>
                            <th>{{ $jumlah_kk_dusun_2->value }}</th>
                        </tr>

                        <tr>
                            <th>{{ $jumlah_kk_dusun_3->title }}</th>
                            <th>:</th>
                            <th>{{ $jumlah_kk_dusun_3->value }}</th>
                        </tr>
                    </table>
            </div>
        </div>
    </div>
    <!-- /file name -->
</div>
<!-- /content area -->
@endsection

