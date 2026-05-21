@extends('layouts.backend.main', ['activePage' => 'anggota-keluarga.index', 'titlePage' => __('Anggota Keluarga')])
@section('title','Anggota Keluarga')

@section('content')
    <!-- content area -->
    <div class="row">
        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 mb-3">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">DATA DASAWISMA KELUARGA {{$no_kk}}</h4>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-xl-6 col-lg-6 col-md-6 col-sm-6">
                            <table class="table" style="width:100%">
                                <tr>
                                    <td>Dasa Wisma</</td>
                                    <td>:</td>
                                    <td style="font-weight: bold;">{{ $kelompok_dasawisma->nama }}</td>
                                </tr>
                                <tr>
                                    <td>Dusun/Lingkungan</</td>
                                    <td>:</td>
                                    <td style="font-weight: bold;">{{ $dusun->nama }}</td>
                                </tr>
                                <tr>
                                    <td>Nama Kepala Rumah Tangga</</td>
                                    <td>:</td>
                                    <td style="font-weight: bold;">{{ $kepala_keluarga->nama }}</td>
                                </tr>
                                
                            </table>
                        </div>

                        <div class="col-xl-6 col-lg-6 col-md-6 col-sm-6">
                            <table class="table" style="width:100%">
                                <tr>
                                    <td>Jumlah Anggota Keluarga</</td>
                                    <td>:</td>
                                    <td><b>{{ $jumlah_anggota }}</b>  orang</td>
                                </tr>
                                <tr>
                                    <td>Laki-Laki</</td>
                                    <td>:</td>
                                    <td><b>{{ $jumlah_laki_laki }}</b>  orang</td>
                                </tr>
                                <tr>
                                    <td>Perempuan</</td>
                                    <td>:</td>
                                    <td><b>{{ $jumlah_perempuan }}</b>  orang</td>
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
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">ANGGOTA KELUARGA</h4>
                    <p align="right">
                        <button type="button" class="btn btn-success btn-xs" data-bs-toggle="modal" data-bs-target="#modalAdd">Tambah Anggota Keluarga <i class="ph-plus-circle ms-2"></i></button>
                    </p>
                </div>
                <div class="card-body">
                    <table class="table datatable-select-multiple" id="dataIndex" style="width:100%">
                        <thead>
                            <tr>
                                <td style="font-weight: bold;">NO</td>
                                <td style="font-weight: bold;">NO REG.</td>
                                <td style="font-weight: bold;">NIK</td>
                                <td style="font-weight: bold;">NAMA <br>ANGGOTA<br> KELUARGA</td>
                                <td style="font-weight: bold;">STATUS<br>DALAM<br>KELUARGA</td>
                                <td style="font-weight: bold;">STATUS<br>DALAM<br>PERKAWINAN</td>
                                <td style="font-weight: bold;">JENIS<br>KELAMIN</td>
                                <td style="font-weight: bold;">TANGGAL<br>LAHIR<br>/UMUR</td>
                                <td style="font-weight: bold;">PENDIDIKAN</td>
                                <td style="font-weight: bold;">PEKERJAAN</td>
                                <td style="font-weight: bold;">AKSI</td>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>
            @include('anggota-keluarga.create') <!-- Modal Add -->
        </div>
    </div>

    <div class="row">
        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 mb-3">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">FORM DASAWISMA KELUARGA</h4>
                    @if (!is_null($dasawisma_keluarga))
                    <p align="right">
                        <a href="{{route('dasawisma-keluarga.destroy',['no_kk'=>$no_kk])}}" class="btn btn-danger btn-xs">Update Dasawisma Keluarga <i class="ph-trash ms-2"></i></a>
                    </p>
                    @endif
                </div>
                <div class="card-body">
                    @if (!is_null($dasawisma_keluarga))
                        <!-- Form with col -->
                        <div class="row">
                            <div class="col-lg-6 mb-3">
                                <div class="row mb-3">
                                    <label for="title" class="col-lg-3 col-form-label">Jumlah KK<span class="text-danger">*</span></label>
                                    <label class="col-lg-1 col-form-label">:</label>
                                    <label class="col-lg-5 col-form-label"><b>{{$dasawisma_keluarga->jumlah_kk}}</b> KK</label>
                                    
                                </div>

                                <div class="row mb-3">
                                    <label for="title" class="col-lg-3 col-form-label">a) Jumlah Balita<span class="text-danger">*</span></label>
                                    <label class="col-lg-1 col-form-label">:</label>
                                    <label class="col-lg-8 col-form-label"><b>{{$dasawisma_keluarga->jumlah_balita}}</b> orang</label>
                                   
                                </div>

                                <div class="row mb-3">
                                    <label for="title" class="col-lg-3 col-form-label">b) PUS<span class="text-danger">*</span></label>
                                    <label class="col-lg-1 col-form-label">:</label>
                                    <label class="col-lg-8 col-form-label"><b>{{$dasawisma_keluarga->jumlah_pus}}</b> orang</label>
                                </div>

                                <div class="row mb-3">
                                    <label for="title" class="col-lg-3 col-form-label">b) WUS<span class="text-danger">*</span></label>
                                    <label class="col-lg-1 col-form-label">:</label>
                                    <label class="col-lg-8 col-form-label"><b>{{$dasawisma_keluarga->jumlah_wus}}</b> orang</label>
                                </div>
                                

                                <div class="row mb-3">
                                    <label for="title" class="col-lg-3 col-form-label">d) Buta<span class="text-danger">*</span></label>
                                    <label class="col-lg-1 col-form-label">:</label>
                                    <label class="col-lg-8 col-form-label"><b>{{$dasawisma_keluarga->jumlah_buta}}</b> orang</label>
                                </div>

                                <div class="row mb-3">
                                    <label for="title" class="col-lg-3 col-form-label">e) Ibu Hamil<span class="text-danger">*</span></label>
                                    <label class="col-lg-1 col-form-label">:</label>
                                    <label class="col-lg-8 col-form-label"><b>{{$dasawisma_keluarga->jumlah_ibu_hamil}}</b> orang</label>
                                </div>

                                <div class="row mb-3">
                                    <label for="title" class="col-lg-3 col-form-label">f) Ibu Menyusui<span class="text-danger">*</span></label>
                                    <label class="col-lg-1 col-form-label">:</label>
                                    <label class="col-lg-8 col-form-label"><b>{{$dasawisma_keluarga->jumlah_ibu_menyusui}}</b> orang</label>
                                </div>

                                <div class="row mb-3">
                                    <label for="title" class="col-lg-3 col-form-label">g) Lansia<span class="text-danger">*</span></label>
                                    <label class="col-lg-1 col-form-label">:</label>
                                    <label class="col-lg-8 col-form-label"><b>{{$dasawisma_keluarga->jumlah_lansia}}</b> orang</label>
                                </div>

                                <div class="row mb-3">
                                    <label for="title" class="col-lg-3 col-form-label">h) Gizi Kurang<span class="text-danger">*</span></label>
                                    <label class="col-lg-1 col-form-label">:</label>
                                    <label class="col-lg-8 col-form-label"><b>{{$dasawisma_keluarga->jumlah_gizi_kurang}}</b> orang</label>
                                </div>

                                <div class="row mb-3">
                                    <label for="title" class="col-lg-3 col-form-label">i) Gizi Buruk<span class="text-danger">*</span></label>
                                    <label class="col-lg-1 col-form-label">:</label>
                                    <label class="col-lg-8 col-form-label"><b>{{$dasawisma_keluarga->jumlah_gizi_buruk}}</b> orang</label>
                                </div>

                                <div class="row mb-3">
                                    <label for="title" class="col-lg-3 col-form-label">j) Stunting<span class="text-danger">*</span></label>
                                    <label class="col-lg-1 col-form-label">:</label>
                                    <label class="col-lg-8 col-form-label"><b>{{$dasawisma_keluarga->jumlah_stunting}}</b> orang</label>
                                </div>

                                <div class="row mb-3">
                                    <label for="title" class="col-lg-3 col-form-label">k) Disabilitas<span class="text-danger">*</span></label>
                                    <label class="col-lg-1 col-form-label">:</label>
                                    <label class="col-lg-8 col-form-label"><b>{{$dasawisma_keluarga->jumlah_disabilitas}}</b> orang</label>
                                </div>
                            </div>

                            <div class="col-lg-6 mb-3">
                                <div class="row mb-3">
                                    <label for="title" class="col-lg-5 col-form-label">a) Makanan Pokok Sehari-hari<span class="text-danger">*</span></label>
                                    <label class="col-lg-1 col-form-label">:</label>
                                    <label class="col-lg-6 col-form-label"><b>{{$dasawisma_keluarga->makanan_pokok}} / {{ optional($dasawisma_keluarga->makananPokok)->nama ?? '-' }}</b></label>
                                    
                                </div>

                                <div class="row mb-3">
                                    <label for="title" class="col-lg-5 col-form-label">b) Mempunyai Jamban Keluarga<span class="text-danger">*</span></label>
                                    <label class="col-lg-1 col-form-label">:</label>
                                    <label class="col-lg-6 col-form-label"><b>{{$dasawisma_keluarga->status_jamban}} / {{$dasawisma_keluarga->jumlah_jamban}}</b> buah</label>

                                   
                                </div>

                                <div class="row mb-3">
                                    <label for="title" class="col-lg-5 col-form-label">c) Sumber Air Keluarga<span class="text-danger">*</span></label>
                                    <label class="col-lg-1 col-form-label">:</label>
                                    <label class="col-lg-6 col-form-label"><b>{{$dasawisma_keluarga->sumberAir->nama}}</b></label>
                                    
                                </div>

                                <div class="row mb-3">
                                    <label for="title" class="col-lg-5 col-form-label">d) Memiliki Tempat Pembuangan Sampah<span class="text-danger">*</span></label>
                                    <label class="col-lg-1 col-form-label">:</label>
                                    <label class="col-lg-6 col-form-label"><b>{{$dasawisma_keluarga->status_tempat_pembuangan_sampah}}</b></label>
                                    
                                </div>

                                <div class="row mb-3">
                                    <label for="title" class="col-lg-5 col-form-label">e) Mempunyai Saluran Pembuangan Air Limbah<span class="text-danger">*</span></label>
                                    <label class="col-lg-1 col-form-label">:</label>
                                    <label class="col-lg-6 col-form-label"><b>{{$dasawisma_keluarga->status_saluran_pembuangan}}</b></label>
                                    
                                </div>

                                <div class="row mb-3">
                                    <label for="title" class="col-lg-5 col-form-label">f) Menempel Stiker P4K<span class="text-danger">*</span></label>
                                    <label class="col-lg-1 col-form-label">:</label>
                                    <label class="col-lg-6 col-form-label"><b>{{$dasawisma_keluarga->status_sticker_p4k}}</b></label>
                                    
                                </div>

                                <div class="row mb-3">
                                    <label for="title" class="col-lg-5 col-form-label">g) Kriteria Rumah<span class="text-danger">*</span></label>
                                    <label class="col-lg-1 col-form-label">:</label>
                                    <label class="col-lg-6 col-form-label"><b>{{$dasawisma_keluarga->kriteria_rumah}}</b></label>
                                </div>

                                <div class="row mb-3">
                                    <label for="title" class="col-lg-5 col-form-label">h) Aktivitas UP2K<span class="text-danger">*</span></label>
                                    <label class="col-lg-1 col-form-label">:</label>
                                    <label class="col-lg-6 col-form-label"><b>{{$dasawisma_keluarga->status_aktifitas_up2k}} / {{ optional($dasawisma_keluarga->jenisUsahaUP2K)->nama ?? '-' }}</b></label>
                                </div>

                                <div class="row mb-3">
                                    <label for="title" class="col-lg-5 col-form-label">i) Aktivitas Kegiatan Usaha Kesehatan Lingkungan<span class="text-danger">*</span></label>
                                    <label class="col-lg-1 col-form-label">:</label>
                                    <label class="col-lg-6 col-form-label"><b>{{$dasawisma_keluarga->status_aktifitas_kukl}}</b></label>
                                    
                                </div>

                                
                            </div>
                        </div>
                        <!-- /form with col -->
                    @else
                    <form action="{{ route('dasawisma-keluarga.store',['no_kk'=>$no_kk]) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <!-- Form with col -->
                        <div class="row">
                            <div class="col-lg-6 mb-3">
                                <div class="row mb-3">
                                    <label for="title" class="col-lg-3 col-form-label">Jumlah KK<span class="text-danger">*</span></label>
                                    <label class="col-lg-1 col-form-label">:</label>
                                    <div class="col-lg-5">
                                        <input type="number" class="form-control" id="jumlah_kk" name="jumlah_kk" required>
                                    </div>
                                    <label class="col-lg-3 col-form-label">KK</label>
                                </div>

                                <div class="row mb-3">
                                    <label for="title" class="col-lg-3 col-form-label">a) Jumlah Balita</label>
                                    
                                    
                                </div>

                                <div class="row mb-3">
                                    <label for="title" class="col-lg-3 col-form-label"> &nbsp;&nbsp;&nbsp;Laki-Laki<span class="text-danger">*</span></label>
                                    <label class="col-lg-1 col-form-label">:</label>
                                    <div class="col-lg-5">
                                        <input type="number" class="form-control" id="jumlah_balita_laki_laki" name="jumlah_balita_laki_laki" required>
                                    </div>
                                    <label class="col-lg-3 col-form-label">orang</label>
                                </div>

                                <div class="row mb-3">
                                    <label for="title" class="col-lg-3 col-form-label"> &nbsp;&nbsp;&nbsp;Perempuan<span class="text-danger">*</span></label>
                                    <label class="col-lg-1 col-form-label">:</label>
                                    <div class="col-lg-5">
                                        <input type="number" class="form-control" id="jumlah_balita_perempuan" name="jumlah_balita_perempuan" required>
                                    </div>
                                    <label class="col-lg-3 col-form-label">orang</label>
                                </div>

                                <div class="row mb-3">
                                    <label for="title" class="col-lg-3 col-form-label">b) PUS<span class="text-danger">*</span></label>
                                    <label class="col-lg-1 col-form-label">:</label>
                                    <div class="col-lg-5">
                                        <input type="number" class="form-control" id="jumlah_pus" name="jumlah_pus" required>
                                    </div>
                                    <label class="col-lg-3 col-form-label">orang</label>
                                </div>

                                <div class="row mb-3">
                                    <label for="title" class="col-lg-3 col-form-label">b) WUS<span class="text-danger">*</span></label>
                                    <label class="col-lg-1 col-form-label">:</label>
                                    <div class="col-lg-5">
                                        <input type="number" class="form-control" id="jumlah_wus" name="jumlah_wus" required>
                                    </div>
                                    <label class="col-lg-3 col-form-label">orang</label>
                                </div>
                                

                                <div class="row mb-3">
                                    <label for="title" class="col-lg-3 col-form-label">d) Buta<span class="text-danger">*</span></label>
                                    <label class="col-lg-1 col-form-label">:</label>
                                    <div class="col-lg-5">
                                        <input type="number" class="form-control" id="jumlah_buta" name="jumlah_buta" required>
                                    </div>
                                    <label class="col-lg-3 col-form-label">orang</label>
                                </div>

                                <div class="row mb-3">
                                    <label for="title" class="col-lg-3 col-form-label">e) Ibu Hamil<span class="text-danger">*</span></label>
                                    <label class="col-lg-1 col-form-label">:</label>
                                    <div class="col-lg-5">
                                        <input type="number" class="form-control" id="jumlah_ibu_hamil" name="jumlah_ibu_hamil" required>
                                    </div>
                                    <label class="col-lg-3 col-form-label">orang</label>
                                </div>

                                <div class="row mb-3">
                                    <label for="title" class="col-lg-3 col-form-label">f) Ibu Menyusui<span class="text-danger">*</span></label>
                                    <label class="col-lg-1 col-form-label">:</label>
                                    <div class="col-lg-5">
                                        <input type="number" class="form-control" id="jumlah_ibu_menyusui" name="jumlah_ibu_menyusui" required>
                                    </div>
                                    <label class="col-lg-3 col-form-label">orang</label>
                                </div>

                                <div class="row mb-3">
                                    <label for="title" class="col-lg-3 col-form-label">g) Lansia<span class="text-danger">*</span></label>
                                    <label class="col-lg-1 col-form-label">:</label>
                                    <div class="col-lg-5">
                                        <input type="number" class="form-control" id="jumlah_lansia" name="jumlah_lansia" required>
                                    </div>
                                    <label class="col-lg-3 col-form-label">orang</label>
                                </div>

                                <div class="row mb-3">
                                    <label for="title" class="col-lg-3 col-form-label">h) Gizi Kurang<span class="text-danger">*</span></label>
                                    <label class="col-lg-1 col-form-label">:</label>
                                    <div class="col-lg-5">
                                        <input type="number" class="form-control" id="jumlah_gizi_kurang" name="jumlah_gizi_kurang" required>
                                    </div>
                                    <label class="col-lg-3 col-form-label">orang</label>
                                </div>

                                <div class="row mb-3">
                                    <label for="title" class="col-lg-3 col-form-label">i) Gizi Buruk<span class="text-danger">*</span></label>
                                    <label class="col-lg-1 col-form-label">:</label>
                                    <div class="col-lg-5">
                                        <input type="number" class="form-control" id="jumlah_gizi_buruk" name="jumlah_gizi_buruk" required>
                                    </div>
                                    <label class="col-lg-3 col-form-label">orang</label>
                                </div>

                                <div class="row mb-3">
                                    <label for="title" class="col-lg-3 col-form-label">j) Stunting<span class="text-danger">*</span></label>
                                    <label class="col-lg-1 col-form-label">:</label>
                                    <div class="col-lg-5">
                                        <input type="number" class="form-control" id="jumlah_stunting" name="jumlah_stunting" required>
                                    </div>
                                    <label class="col-lg-3 col-form-label">orang</label>
                                </div>

                                <div class="row mb-3">
                                    <label for="title" class="col-lg-3 col-form-label">k) Disabilitas<span class="text-danger">*</span></label>
                                    <label class="col-lg-1 col-form-label">:</label>
                                    <div class="col-lg-5">
                                        <input type="number" class="form-control" id="jumlah_disabilitas" name="jumlah_disabilitas" required>
                                    </div>
                                    <label class="col-lg-3 col-form-label">orang</label>
                                </div>
                            </div>

                            <div class="col-lg-6 mb-3">
                                <div class="row mb-3">
                                    <label for="title" class="col-lg-5 col-form-label">a) Makanan Pokok Sehari-hari<span class="text-danger">*</span></label>
                                    <label class="col-lg-1 col-form-label">:</label>
                                    <div class="col-lg-3">
                                        <select class="form-select" id="makanan_pokok" name="makanan_pokok" required>
                                            <option value="">-- Pilih Makanan Pokok --</option>
                                            <option value="Beras">Beras</option>
                                            <option value="Non Beras">Non Beras</option>
                                        </select>
                                    </div>
                                    <div class="col-lg-3" id="id_jenis_makanan_pokok_form">
                                        <select class="form-select" id="id_jenis_makanan_pokok" name="id_jenis_makanan_pokok">
                                            <option value="">Pilih Jenis</option>
                                            @foreach ($jenis_makanan_pokok as $value)
                                                <option value="{{ $value->id }}">{{ $value->nama }}</option>            
                                            @endforeach
                                        </select>
                                    </div>
                                    
                                </div>

                                <div class="row mb-3">
                                    <label for="title" class="col-lg-5 col-form-label">b) Mempunyai Jamban Keluarga<span class="text-danger">*</span></label>
                                    <label class="col-lg-1 col-form-label">:</label>
                                    <div class="col-lg-6">
                                        <select class="form-select" id="status_jamban" name="status_jamban" required>
                                            <option value="">-- Pilih Status --</option>
                                            <option value="Ya">Ya</option>
                                            <option value="Tidak">Tidak</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="row mb-3" id="jumlah_jamban_form">
                                    <label for="title" class="col-lg-5 col-form-label">&nbsp;&nbsp;&nbsp;&nbsp;Jumlah Jamban</label>
                                    <label class="col-lg-1 col-form-label">:</label>
                                    <div class="col-lg-3">
                                        <input type="number" class="form-control" id="jumlah_jamban" name="jumlah_jamban">
                                    </div>
                                    <label class="col-lg-2 col-form-label">Buah</label>
                                </div>

                               

                                <div class="row mb-3">
                                    <label for="title" class="col-lg-5 col-form-label">c) Sumber Air Keluarga<span class="text-danger">*</span></label>
                                    <label class="col-lg-1 col-form-label">:</label>
                                    <div class="col-lg-6">
                                        <select class="form-select" id="id_sumber_air" name="id_sumber_air" required>
                                            <option value="">-- Pilih Sumber Air --</option>
                                            @foreach ($sumber_air as $value)
                                                <option value="{{ $value->id }}">{{ $value->nama }}</option>            
                                            @endforeach
                                        </select>
                                    </div>
                                    
                                </div>

                                <div class="row mb-3">
                                    <label for="title" class="col-lg-5 col-form-label">d) Memiliki Tempat Pembuangan Sampah<span class="text-danger">*</span></label>
                                    <label class="col-lg-1 col-form-label">:</label>
                                    <div class="col-lg-6">
                                        <select class="form-select" id="status_tempat_pembuangan_sampah" name="status_tempat_pembuangan_sampah" required>
                                            <option value="">-- Pilih Status --</option>
                                            <option value="Ya">Ya</option>
                                            <option value="Tidak">Tidak</option>
                                        </select>
                                    </div>
                                    
                                </div>

                                <div class="row mb-3">
                                    <label for="title" class="col-lg-5 col-form-label">e) Mempunyai Saluran Pembuangan Air Limbah<span class="text-danger">*</span></label>
                                    <label class="col-lg-1 col-form-label">:</label>
                                    <div class="col-lg-6">
                                        <select class="form-select" id="status_saluran_pembuangan" name="status_saluran_pembuangan" required>
                                            <option value="">-- Pilih Status --</option>
                                            <option value="Ya">Ya</option>
                                            <option value="Tidak">Tidak</option>
                                        </select>
                                    </div>
                                    
                                </div>

                                <div class="row mb-3">
                                    <label for="title" class="col-lg-5 col-form-label">f) Menempel Stiker P4K<span class="text-danger">*</span></label>
                                    <label class="col-lg-1 col-form-label">:</label>
                                    <div class="col-lg-6">
                                        <select class="form-select" id="status_sticker_p4k" name="status_sticker_p4k" required>
                                            <option value="">-- Pilih Status --</option>
                                            <option value="Ya">Ya</option>
                                            <option value="Tidak">Tidak</option>
                                        </select>
                                    </div>
                                    
                                </div>

                                <div class="row mb-3">
                                    <label for="title" class="col-lg-5 col-form-label">g) Kriteria Rumah<span class="text-danger">*</span></label>
                                    <label class="col-lg-1 col-form-label">:</label>
                                    <div class="col-lg-6">
                                        <select class="form-select" id="kriteria_rumah" name="kriteria_rumah" required>
                                            <option value="">-- Pilih Kriteria --</option>
                                            <option value="Sehat">Sehat</option>
                                            <option value="Kurang Sehat">Kurang Sehat</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <label for="title" class="col-lg-5 col-form-label">h) Aktivitas UP2K<span class="text-danger">*</span></label>
                                    <label class="col-lg-1 col-form-label">:</label>
                                    <div class="col-lg-3">
                                        <select class="form-select" id="status_aktifitas_up2k" name="status_aktifitas_up2k" required>
                                            <option value="">-- Pilih Status --</option>
                                            <option value="Ya">Ya</option>
                                            <option value="Tidak">Tidak</option>
                                        </select>
                                    </div>
                                    <div class="col-lg-3" id="id_jenis_usaha_up2k_form">
                                        <select class="form-select" id="id_jenis_usaha_up2k" name="id_jenis_usaha_up2k">
                                            <option value="">-- Jenis Usaha --</option>
                                            @foreach ($jenis_usaha_up2k as $value)
                                                <option value="{{ $value->id }}">{{ $value->nama }}</option>            
                                            @endforeach
                                        </select>
                                    </div>
                                    
                                </div>

                                <div class="row mb-3">
                                    <label for="title" class="col-lg-5 col-form-label">i) Aktivitas Kegiatan Usaha Kesehatan Lingkungan<span class="text-danger">*</span></label>
                                    <label class="col-lg-1 col-form-label">:</label>
                                    <div class="col-lg-6">
                                        <select class="form-select" id="status_aktifitas_kukl" name="status_aktifitas_kukl" required>
                                            <option value="">-- Pilih Status --</option>
                                            <option value="Ya">Ya</option>
                                            <option value="Tidak">Tidak</option>
                                        </select>
                                    </div>
                                    
                                </div>

                                
                            </div>
                        </div>
                        <!-- /form with col -->
        
                        <center>
                            <button type="submit" class="btn btn-success btn-block">SIMPAN DATA</button>         
                        </center>
                        
                    </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
    <!-- /content area -->
    <script type="text/javascript">
        var no_kk = {{ Js::from($no_kk) }};
        //Load Data Using DataTables
        var table = $('#dataIndex').DataTable( {
            bStateSave: false,
            lengthChange: true,
            ordering: true,
            info:     true,
            order:  [[4, "DESC" ]],
            processing: true,
            serverSide: true,
            ajax: {
                url: '{{ url("anggota-keluarga/data-index") }}/'+ no_kk,
                type: 'GET'
            },

            columns: [
                {
                        "data": 'id',
                        render: function (data, type, row, meta) {
                            return meta.row + meta.settings._iDisplayStart + 1;
                        }
                    },
                    {data: 'no_registrasi', name: 'no_registrasi',className: 'text-left'},
                    {data: 'nik', name: 'nik',className: 'text-left'},
                    {data: 'nama', name: 'nama',className: 'text-left'},
                    {data: 'status_keluarga', name: 'status_keluarga',className: 'text-left'},
                    {data: 'status_perkawinan', name: 'status_perkawinan',className: 'text-left'},
                    {data: 'jenis_kelamin', name: 'jenis_kelamin',className: 'text-left'},
                    {data: 'tanggal_lahir', name: 'tanggal_lahir',className: 'text-left'},
                    {data: 'jenjang_pendidikan', name: 'jenjang_pendidikan',className: 'text-left'},
                    {data: 'pekerjaan', name: 'pekerjaan',className: 'text-left'},
                    {data: 'action', name: 'action',className: 'text-left'},
                    
            ],
            autoWidth: false,
            responsive: true,
            dom:
                // Limitless style custom DOM layout
                "<'datatable-header'fl><'datatable-scroll't><'datatable-footer'ip>",
            language: {
                search: '<span></span> _INPUT_',
                searchPlaceholder: 'Cari data...',
                lengthMenu: '<span></span> _MENU_',
                paginate: { 'first': 'First', 'last': 'Last', 'next': '→', 'previous': '←' }
            }

        });

        // Show and Hide Jumlah Jamban
        $('#jumlah_jamban_form').hide();
        $('#status_jamban').change(function(){
            var status_jamban = $(this).val();

            if (status_jamban === "Ya") {
                $('#jumlah_jamban_form').show(); // Tampilkan jika "Ya"
            } else {
                $('#jumlah_jamban_form').hide(); // Sembunyikan jika "Tidak" atau lainnya
                
            }
        });

        // Show and Hide Jenis Beras
        $('#id_jenis_makanan_pokok_form').hide();
        $('#makanan_pokok').change(function(){
            var makanan_pokok = $(this).val();

            if (makanan_pokok === "Non Beras") {
                $('#id_jenis_makanan_pokok_form').show(); // Tampilkan jika "Ya"
                $('#id_jenis_makanan_pokok').val('');
            } else {
                $('#id_jenis_makanan_pokok_form').hide(); // Sembunyikan jika "Tidak" atau lainnya
                // Opsional: Reset nilai select jika disembunyikan
                
            }
        });

        // Show and Hide Jenis Usaha U2PK
        $('#id_jenis_usaha_up2k_form').hide();
        $('#status_aktifitas_up2k').change(function(){
            var status_aktifitas_up2k = $(this).val();

            if (status_aktifitas_up2k === "Ya") {
                $('#id_jenis_usaha_up2k_form').show(); // Tampilkan jika "Ya"
            } else {
                $('#id_jenis_usaha_up2k_form').hide(); // Sembunyikan jika "Tidak" atau lainnya
                // Opsional: Reset nilai select jika disembunyikan
                $('#id_jenis_usaha_up2k').val('');
            }
        });
    </script>
@endsection