@extends('layouts.backend.main', ['activePage' => 'warga.edit', 'titlePage' => __('Warga TP-PKK')])
@section('title','Warga TP-PKK')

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
        {{session()->get('danger')}}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@section('content')
    <div class="row">
        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 mb-3">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">FORM EDIT DATA WARGA TP-PKK</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('penduduk.update',['nik'=>$nik]) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <!-- Form with col -->
                        <div class="row">
                            <div class="col-lg-6 mb-3">
                                <div class="row mb-3">
                                    <label for="title" class="col-lg-3 col-form-label text-lg-end">Nomor Registrasi<span class="text-danger">*</span></label>
                                    <label class="col-lg-1 col-form-label">:</label>
                                    <div class="col-lg-8">
                                        <input type="text" class="form-control" id="no_registrasi" name="no_registrasi" value="{{ old('no_registrasi', $warga->no_registrasi) }}" required>
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <label for="title" class="col-lg-3 col-form-label text-lg-end">No.KTP / NIK<span class="text-danger">*</span></label>
                                    <label class="col-lg-1 col-form-label">:</label>
                                    <div class="col-lg-8">
                                        <input type="text" class="form-control" id="nik" name="nik" value="{{ old('nik', $warga->nik) }}" required>
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <label for="nama" class="col-lg-3 col-form-label text-lg-end">Nama<span class="text-danger">*</span></label>
                                    <label class="col-lg-1 col-form-label">:</label>
                                    <div class="col-lg-8">
                                        <input type="text" class="form-control" id="nama" name="nama" value="{{ old('nama', $warga->nama) }}" required>
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <label for="nama" class="col-lg-3 col-form-label text-lg-end">Jabatan</label>
                                    <label class="col-lg-1 col-form-label">:</label>
                                    <div class="col-lg-8">
                                        <select class="form-select" id="id_jabatan_tp_pkk" name="id_jabatan_tp_pkk">
                                            <option value="">-- Pilih Jabatan --</option>
                                            @foreach ($jabatan_pkk as $value)
                                                <option value="{{ $value->id }}" {{ old('id_jabatan_tp_pkk', $warga->id_jabatan_tp_pkk) == $value->id ? 'selected' : '-- Pilih Jabatan --' }}>
                                                    {{ $value->nama }}
                                                </option>            
                                            @endforeach
                                        </select>
                                        
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <label for="nama" class="col-lg-3 col-form-label text-lg-end">Jenis Kelamin<span class="text-danger">*</span></label>
                                    <label class="col-lg-1 col-form-label">:</label>
                                    <div class="col-lg-8">
                                        <select class="form-select" id="jenis_kelamin" name="jenis_kelamin" required>
                                            <option value="L" {{ old('jenis_kelamin', $warga->jenis_kelamin) == 'L' ? 'selected' : '' }}>Laki-Laki</option>
                                            <option value="P" {{ old('jenis_kelamin', $warga->jenis_kelamin) == 'P' ? 'selected' : '' }}>Perempuan</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <label for="nama" class="col-lg-3 col-form-label text-lg-end">Tempat Lahir<span class="text-danger">*</span></label>
                                    <label class="col-lg-1 col-form-label">:</label>
                                    <div class="col-lg-8">
                                        <input type="text" class="form-control" id="tempat_lahir" name="tempat_lahir" required value="{{ old('tempat_lahir', $warga->tempat_lahir) }}">
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <label for="nama" class="col-lg-3 col-form-label text-lg-end">Tanggal Lahir<span class="text-danger">*</span></label>
                                    <label class="col-lg-1 col-form-label">:</label>
                                    <div class="col-lg-8">
                                        <input type="date" class="form-control" id="tanggal_lahir" name="tanggal_lahir" required value="{{ old('tanggal_lahir', $warga->tanggal_lahir) }}">
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <label for="nama" class="col-lg-3 col-form-label text-lg-end">Status Perkawinan<span class="text-danger">*</span></label>
                                    <label class="col-lg-1 col-form-label">:</label>
                                    <div class="col-lg-8">
                                        <select class="form-select" id="id_status_perkawinan" name="id_status_perkawinan" required>
                                            <option value="">-- Pilih Status Perkawinan --</option>
                                            @foreach ($status_perkawinan as $value)
                                                <option value="{{ $value->id }}" {{ old('id_status_perkawinan', $warga->id_status_perkawinan) == $value->id ? 'selected' : '' }}>
                                                    {{ $value->nama }}
                                                </option>            
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <label for="nama" class="col-lg-3 col-form-label text-lg-end">Status Dalam Keluarga<span class="text-danger">*</span></label>
                                    <label class="col-lg-1 col-form-label">:</label>
                                    <div class="col-lg-5">
                                        <select class="form-select" id="id_peran_keluarga" name="id_peran_keluarga" required>
                                           
                                            @foreach ($peran_keluarga as $value)
                                                   
                                                <option value="{{ $value->id }}" {{ old('id_peran_keluarga', $warga->id_peran_keluarga) == $value->id ? 'selected' : '' }}>
                                                    {{ $value->nama }}
                                                </option>        
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="col-lg-3">
                                        <select class="form-select" id="id_status_keluarga" name="id_status_keluarga" required>
                                            
                                            @foreach ($status_keluarga as $value)
                                                <option value="{{ $value->id }}" {{ old('id_status_keluarga', $warga->id_status_keluarga) == $value->id ? 'selected' : '' }}>
                                                    {{ $value->nama }}
                                                </option>            
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <label for="nama" class="col-lg-3 col-form-label text-lg-end">Agama<span class="text-danger">*</span></label>
                                    <label class="col-lg-1 col-form-label">:</label>
                                    <div class="col-lg-8">
                                        <select class="form-select" id="id_agama" name="id_agama" required>
                                            
                                            @foreach ($agama as $value)
                                                <option value="{{ $value->id }}" {{ old('id_agama', $warga->id_agama) == $value->id ? 'selected' : '' }}>
                                                    {{ $value->nama }}
                                                </option>            
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <label for="nama" class="col-lg-3 col-form-label text-lg-end">Alamat<span class="text-danger">*</span></label>
                                    <label class="col-lg-1 col-form-label">:</label>
                                    <div class="col-lg-8">
                                       <textarea class="form-control" name="alamat" required>{{ old('alamat', $warga->alamat) }}</textarea>

                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <label for="id_jenjang_pendidikan" class="col-lg-3 col-form-label text-lg-end">Pendidikan<span class="text-danger">*</span></label>
                                    <label class="col-lg-1 col-form-label">:</label>
                                    <div class="col-lg-8">
                                        <select class="form-select" id="id_jenjang_pendidikan" name="id_jenjang_pendidikan" required>
                                            <option value="{{ $warga->id_jenjang_pendidikan }}" {{ old('id_jenjang_pendidikan', $warga->id_jenjang_pendidikan) == $warga->id_jenjang_pendidikan ? 'selected' : '' }}>
                                                {{ $warga->pendidikan->nama }}
                                            </option>
                                            @foreach ($jenjang_pendidikan as $value)
                                                <option value="{{ $value->id }}">{{ $value->nama }}</option>            
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                

                            </div>

                            <div class="col-lg-6 mb-3">
                                <div class="row mb-3">
                                    <label for="id_pekerjaan" class="col-lg-3 col-form-label text-lg-end">Pekerjaan<span class="text-danger">*</span></label>
                                    <label class="col-lg-1 col-form-label">:</label>
                                    <div class="col-lg-8">
                                        <select class="form-select" id="id_pekerjaan" name="id_pekerjaan" required>
                                            @foreach ($pekerjaan as $value)
                                                <option value="{{ $value->id }}" {{ old('id_pekerjaan', $warga->id_pekerjaan) == $value->id ? 'selected' : '' }}>
                                                    {{ $value->nama }}
                                                </option>            
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <label for="nama" class="col-lg-3 col-form-label text-lg-end">Akseptor?<span class="text-danger">*</span></label>
                                    <label class="col-lg-1 col-form-label">:</label>
                                    <div class="col-lg-3">
                                        <select class="form-select" id="status_akseptor" name="status_akseptor" required>
                                            <option value="Ya" {{ old('status_akseptor', $warga->status_akseptor) == 'Ya' ? 'selected' : '' }}>Ya</option>
                                            <option value="Tidak" {{ old('status_akseptor', $warga->status_akseptor) == 'Tidak' ? 'selected' : '' }}>Tidak</option>
                                        </select>
                                    </div>

                                    <div class="col-lg-5" id="id_jenis_akseptor_form">
                                        <select class="form-select" id="id_jenis_akseptor" name="id_jenis_akseptor">
                                            <option value="">-- Jenis Akseptor KB  --</option>
                                            @foreach ($jenis_akseptor_kb as $value)
                                                <option value="{{ $value->id }}">{{ $value->nama }}</option>            
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <label for="nama" class="col-lg-3 col-form-label text-lg-end">Aktif dalam kegiatan Posyandu<span class="text-danger">*</span></label>
                                    <label class="col-lg-1 col-form-label">:</label>
                                    <div class="col-lg-3">
                                        <select class="form-select" id="status_posyandu" name="status_posyandu" required>
                                            <option value="Ya" {{ old('status_posyandu', $warga->status_posyandu) == 'Ya' ? 'selected' : '' }}>Ya</option>
                                            <option value="Tidak" {{ old('status_posyandu', $warga->status_posyandu) == 'Tidak' ? 'selected' : '' }}>Tidak</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="row mb-2" id="frekuensi_posyandu_form">
                                    <label for="nama" class="col-lg-3 col-form-label text-lg-end">Frekuensi volume</label>
                                    <label class="col-lg-1 col-form-label">:</label>
                                    <div class="col-lg-2">
                                        <input type="number" class="form-control" id="frekuensi_posyandu" name="frekuensi_posyandu">
                                    </div>
                                    <label class="col-lg-2 col-form-label">kali/</label>
                                    <div class="col-lg-3">
                                        <input type="text" class="form-control" id="satuan_frekuensi_volume" name="satuan_frekuensi_volume" placeholder="Bulan/Tahun">
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <label for="id_pekerjaan" class="col-lg-3 col-form-label text-lg-end">Mengikuti Program Bina Keluarga Balita<span class="text-danger">*</span></label>
                                    <label class="col-lg-1 col-form-label">:</label>
                                    <div class="col-lg-8">
                                        <select class="form-select" id="status_pbkb" name="status_pbkb" required>
                                            <option value="Ya" {{ old('status_pbkb', $warga->status_pbkb) == 'Ya' ? 'selected' : '' }}>Ya</option>
                                            <option value="Tidak" {{ old('status_pbkb', $warga->status_pbkb) == 'Tidak' ? 'selected' : '' }}>Tidak</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <label for="id_pekerjaan" class="col-lg-3 col-form-label text-lg-end">Memiliki Tabungan<span class="text-danger">*</span></label>
                                    <label class="col-lg-1 col-form-label">:</label>
                                    <div class="col-lg-8">
                                        <select class="form-select" id="status_tabungan" name="status_tabungan" required>
                                            <option value="Ya" {{ old('status_tabungan', $warga->status_tabungan) == 'Ya' ? 'selected' : '' }}>Ya</option>
                                            <option value="Tidak" {{ old('status_tabungan', $warga->status_tabungan) == 'Tidak' ? 'selected' : '' }}>Tidak</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <label for="nama" class="col-lg-3 col-form-label text-lg-end">Mengikuti Kelompok Belajar<span class="text-danger">*</span></label>
                                    <label class="col-lg-1 col-form-label">:</label>
                                    <div class="col-lg-3">
                                        <select class="form-select" id="status_kelompok_belajar" name="status_kelompok_belajar" required>
                                            <option value="Ya" {{ old('status_kelompok_belajar', $warga->status_kelompok_belajar) == 'Ya' ? 'selected' : '' }}>Ya</option>
                                            <option value="Tidak" {{ old('status_kelompok_belajar', $warga->status_kelompok_belajar) == 'Tidak' ? 'selected' : '' }}>Tidak</option>
                                        </select>
                                    </div>

                                    <div class="col-lg-5" id="id_jenis_kelompok_belajar_form">
                                        <select class="form-select" id="id_jenis_kelompok_belajar" name="id_jenis_kelompok_belajar">
                                            <option value="">-- Jenis Kelompok Belajar  --</option>
                                            @foreach ($jenis_kelompok_belajar as $value)
                                                <option value="{{ $value->id }}">{{ $value->nama }}</option>            
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <label for="id_pekerjaan" class="col-lg-3 col-form-label text-lg-end">Mengikuti PAUD/Sejenis<span class="text-danger">*</span></label>
                                    <label class="col-lg-1 col-form-label">:</label>
                                    <div class="col-lg-8">
                                        <select class="form-select" id="status_paud" name="status_paud" required>
                                            <option value="Ya" {{ old('status_paud', $warga->status_paud) == 'Ya' ? 'selected' : '' }}>Ya</option>
                                            <option value="Tidak" {{ old('status_paud', $warga->status_paud) == 'Tidak' ? 'selected' : '' }}>Tidak</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <label for="nama" class="col-lg-3 col-form-label text-lg-end">Ikut dalam Kegiatan Koperasi<span class="text-danger">*</span></label>
                                    <label class="col-lg-1 col-form-label">:</label>
                                    <div class="col-lg-3">
                                        <select class="form-select" id="status_kegiatan_koperasi" name="status_kegiatan_koperasi" required>
                                            <option value="Ya" {{ old('status_kegiatan_koperasi', $warga->status_kegiatan_koperasi) == 'Ya' ? 'selected' : '' }}>Ya</option>
                                            <option value="Tidak" {{ old('status_kegiatan_koperasi', $warga->status_kegiatan_koperasi) == 'Tidak' ? 'selected' : '' }}>Tidak</option>
                                        </select>
                                    </div>

                                    <div class="col-lg-5" id="id_jenis_koperasi_form">
                                        <select class="form-select" id="id_jenis_koperasi" name="id_jenis_koperasi">
                                            <option value="">-- Jenis Koperasi  --</option>
                                            @foreach ($jenis_koperasi as $value)
                                                <option value="{{ $value->id }}">{{ $value->nama }}</option>            
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <label for="nama" class="col-lg-3 col-form-label text-lg-end">Berkebutuhan Khusus?<span class="text-danger">*</span></label>
                                    <label class="col-lg-1 col-form-label">:</label>
                                    <div class="col-lg-3">
                                        <select class="form-select" id="status_kebutuhan_khusus" name="status_kebutuhan_khusus" required>
                                            <option value="Ya" {{ old('status_kebutuhan_khusus', $warga->status_kebutuhan_khusus) == 'Ya' ? 'selected' : '' }}>Ya</option>
                                            <option value="Tidak" {{ old('status_kebutuhan_khusus', $warga->status_kebutuhan_khusus) == 'Tidak' ? 'selected' : '' }}>Tidak</option>
                                        </select>
                                    </div>

                                    <div class="col-lg-5" id="id_kebutuhan_khusus_form">
                                        <select class="form-select" id="id_kebutuhan_khusus" name="id_kebutuhan_khusus">
                                            <option value="">-- Pilih Kebutuhan Khusus --</option>
                                            @foreach ($kebutuhan_khusus as $value)
                                                <option value="{{ $value->id }}">{{ $value->nama }}</option>            
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                            </div>
                        </div>
                        <!-- /form with col -->
                        
                        

                        <center>
                            
                            <button type="submit" class="btn btn-success btn-block"><i class="fa fa-paper-plane ml-4"></i> SIMPAN DATA</button>         
                        </center>
                        
                    </form>
                </div>
            </div>
        </div>
    </div>
    <script type="text/javascript">
        // Show and Hide Jenis Akseptor KB
        $('#id_jenis_akseptor_form').hide();
        $('#status_akseptor').change(function(){
            var status_akseptor = $(this).val();

            if (status_akseptor === "Ya") {
                $('#id_jenis_akseptor_form').show(); // Tampilkan jika "Ya"
            } else {
                $('#id_jenis_akseptor_form').hide(); // Sembunyikan jika "Tidak" atau lainnya
                // Opsional: Reset nilai select jika disembunyikan
                $('#id_jenis_akseptor').val('');
            }
        });

        // Show and Hide Frekuensi Posyandu
        $('#frekuensi_posyandu_form').hide();
        $('#status_posyandu').change(function(){
            var status_posyandu = $(this).val();

            if (status_posyandu === "Ya") {
                $('#frekuensi_posyandu_form').show(); // Tampilkan jika "Ya"
            } else {
                $('#frekuensi_posyandu_form').hide(); // Sembunyikan jika "Tidak" atau lainnya
                // Opsional: Reset nilai select jika disembunyikan
                $('#frekuensi_posyandu').val();
                $('#satuan_frekuensi_volume').val();
            }
        });

        // Show and Hide Kelompok Belajar
        $('#id_jenis_kelompok_belajar_form').hide();
        $('#status_kelompok_belajar').change(function(){
            var status_kelompok_belajar = $(this).val();

            if (status_kelompok_belajar === "Ya") {
                $('#id_jenis_kelompok_belajar_form').show(); // Tampilkan jika "Ya"
            } else {
                $('#id_jenis_kelompok_belajar_form').hide(); // Sembunyikan jika "Tidak" atau lainnya
                // Opsional: Reset nilai select jika disembunyikan
                $('#id_jenis_kelompok_belajar').val('');
            }
        });

        // Show and Hide Jenis Koperasi
        $('#id_jenis_koperasi_form').hide();
        $('#status_kegiatan_koperasi').change(function(){
            var status_kegiatan_koperasi = $(this).val();

            if (status_kegiatan_koperasi === "Ya") {
                $('#id_jenis_koperasi_form').show(); // Tampilkan jika "Ya"
            } else {
                $('#id_jenis_koperasi_form').hide(); // Sembunyikan jika "Tidak" atau lainnya
                // Opsional: Reset nilai select jika disembunyikan
                $('#id_jenis_koperasi').val('');
            }
        });

        // Show and Hide Kebutuhan Khusus
        $('#id_kebutuhan_khusus_form').hide();
        $('#status_kebutuhan_khusus').change(function(){
            var status_kebutuhan_khusus = $(this).val();

            if (status_kebutuhan_khusus === "Ya") {
                $('#id_kebutuhan_khusus_form').show(); // Tampilkan jika "Ya"
            } else {
                $('#id_kebutuhan_khusus_form').hide(); // Sembunyikan jika "Tidak" atau lainnya
                // Opsional: Reset nilai select jika disembunyikan
                $('#id_kebutuhan_khusus').val('');
            }
        });
        
    </script>

@endsection
                
