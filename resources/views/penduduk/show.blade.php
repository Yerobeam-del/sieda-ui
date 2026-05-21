@php
    use App\Models\RefKegiatanPKKDetail;
@endphp
@extends('layouts.backend.main', ['activePage' => 'penduduk.show', 'titlePage' => __('Detail Warga')])
@section('title','Detail Warga')

@section('content')
    @if (session()->has('success'))
        <div class="alert alert-success alert-icon-start alert-dismissible fade show">
            <span class="alert-icon bg-success text-white">
                <i class="ph-check-circle"></i>
            </span>
            {{session()->get('success')}}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>

    @elseif (session()->has('danger'))
        <div class="alert alert-danger alert-icon-start alert-dismissible fade show">
            <span class="alert-icon bg-danger text-white">
                <i class="ph-x-circle"></i>
            </span>
            {{session()->get('success')}}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>

    @endif

<div class="row">
    <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 mb-3">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="mb-0">DETAIL INFORMASI WARGA</h4>
                <p align="right">
                    <a href="{{route('penduduk.index')}}" class="btn btn-light btn-xs">Kembali <i class="ph-arrow-u-up-left ms-2"></i></a>
                </p>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 mb-3">
                        <table class="table">
                            <tr>
                                <th width="30%">NIK</th>
                                <td>: {{ $warga->nik }}</td>
                            </tr>
                            <tr>
                                <th>No Registrasi</th>
                                <td>: {{ $warga->no_registrasi }}</td>
                            </tr>
                            <tr>
                                <th>Nama</th>
                                <td>: {{ $warga->nama }}</td>
                            </tr>
                            <tr>
                                <th>Tempat, Tanggal Lahir</th>
                                <td>: {{ $warga->tempat_lahir }}, {{ \Carbon\Carbon::parse($warga->tanggal_lahir)->format('d-m-Y') }}</td>
                            </tr>
                            <tr>
                                <th>Jenis Kelamin</th>
                                <td>: {{ $warga->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}</td>
                            </tr>
                            
                            
                        </table>
                    </div>

                    <div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 mb-3">
                        <table class="table">
                            <tr>
                                <th>Agama</th>
                                <td>: {{ optional($warga->agama)->nama ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th>Pendidikan</th>
                                <td>: {{ optional($warga->pendidikan)->nama ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th>Pekerjaan</th>
                                <td>: {{ optional($warga->pekerjaan)->nama ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th>Status Perkawinan</th>
                                <td>: {{ optional($warga->statusPerkawinan)->nama ?? '-' }}</td>
                            </tr>

                            <tr>
                                <th>Status dalam Keluarga</th>
                                <td>: {{ optional($warga->peranKeluarga)->nama ?? '-' }} / {{ optional($warga->statusKeluarga)->nama ?? '-' }}</td>
                            </tr>
                            
                        </table>
                    </div>
                </div>
                
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 mb-3">
        <div class="card">
            <div class="card-header">
                <ul class="nav nav-tabs nav-tabs-overline nav-justified wmin-lg-200 me-lg-3 mb-3 mb-lg-0">
                    <li class="nav-item">
                        <a href="#tab1-pkk-warga" class="nav-link active" data-bs-toggle="tab">
                            <i class="ph-user-circle me-1"></i>
                            <div class="fw-semibold">INFORMASI PKK WARGA</div>
                        </a>
                    </li>
                                       
                </ul>
            </div>
            <div class="card-body">
                <div class="tab-content">
                    <div class="tab-pane fade show active" id="tab1-pkk-warga">
                        <table class="table">
                           
                            <tr>
                                <th>Akseptor</th>
                                <td>: {{ $warga->status_akseptor == 'Ya' ? 'Ya' : 'Tidak' }} / {{ $warga->jenisAkseptor ? $warga->jenisAkseptor->nama : '-' }}</td>
                            </tr>
                            <tr>
                                <th>Aktif dalam kegiatan Posyandu</th>
                                <td>: {{ $warga->status_posyandu == 'Ya' ? 'Ya' : 'Tidak' }} /  Frekuensi volume: <b>{{ $warga->frekuensi_posyandu  ? $warga->frekuensi_posyandu.'/'.$warga->satuan_frekuensi_volume : '-' }}</b></td>
                            </tr>
                           
                            <tr>
                                <th>Memiliki Tabungan</th>
                                <td>: {{ $warga->status_tabungan == 'Ya' ? 'Ya' : 'Tidak' }}</td>
                            </tr>
                            <tr>
                                <th>Mengikuti Program Bina Keluarga Balita</th>
                                <td>: {{ $warga->status_pbkb == 'Ya' ? 'Ya' : 'Tidak' }}</td>
                            </tr>
                            <tr>
                                <th>Mengikuti Kelompok Belajar</th>
                                <td>: {{ $warga->status_kelompok_belajar == 'Ya' ? 'Ya' : 'Tidak' }} / <b>{{ $warga->id_jenis_kelompok_belajar  ? $warga->jenisKelompokBelajar->nama: '-' }}</b></td>
                            </tr>
                            <tr>
                                <th>Mengikuti PAUD/Sejenis</th>
                                <td>: {{ $warga->status_paud == 'Ya' ? 'Ya' : 'Tidak' }}</td>
                            </tr>
                            <tr>
                                <th>Ikut dalam Kegiatan Koperasi</th>
                                <td>: {{ $warga->status_kegiatan_koperasi == 'Ya' ? 'Ya' : 'Tidak' }} / :  <b>{{ $warga->id_jenis_koperasi  ? $warga->jenisKoperasi->nama: '-' }}</b></td>
                            </tr>
                            <tr>
                                <th>Memiliki Kebutuhan Khusus</th>
                                <td>: {{ $warga->status_kebutuhan_khusus == 'Ya' ? 'Ya' : 'Tidak' }} / <b>{{ $warga->id_kebutuhan_khusus  ? $warga->kebutuhanKhusus->nama: '-' }}</td>
                            </tr>

                            <tr>
                                <th>Alamat</th>
                                <td>: {{ $warga->alamat }}</td>
                            </tr>
                        </table>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

<script>
    var count_kegiatan_pkk = {{ Js::from($count_kegiatan_pkk) }};
    // Show and Hide Jenis Kegiatan Penduduk Detail
    for (let i = 0; i < count_kegiatan_pkk; i++) {
        
        $('.form_id_kegiatan_pkk_detail_'+i).next('.select2').show();
        $('.form_keterangan_'+i).show();
        $('.form_status_aktivitas_'+i).change(function(){
            var status = $(this).val();
            if (status == '1') {
                    
                $('.form_id_kegiatan_pkk_detail_'+i).next('.select2').show(); // Tampilkan jika "Ya"
                $('.form_keterangan_'+i).show(); // Tampilkan jika "Ya"
            } else {
                $('.form_id_kegiatan_pkk_detail_'+i).next('.select2').hide(); // Tampilkan jika "Tidak"
                $('.form_keterangan_'+i).hide(); // Tampilkan jika "Tidak"
            }

       
        });

       
        
    }

    // Refresh Tab
    document.addEventListener("DOMContentLoaded", function() {
        var hash = window.location.hash;
        if (hash) {
            var tabTriggerEl = document.querySelector(`a[href="${hash}"]`);
            if (tabTriggerEl) {
                new bootstrap.Tab(tabTriggerEl).show();
            }
        }

        // Update hash saat tab diklik
        const tabLinks = document.querySelectorAll('a[data-bs-toggle="tab"]');
        tabLinks.forEach(link => {
            link.addEventListener("shown.bs.tab", function(e) {
                history.pushState(null, null, e.target.getAttribute("href"));
            });
        });
    });
    
</script>
@endsection
