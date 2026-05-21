@extends('layouts.backend.main', ['activePage' => 'anggota-keluarga.index', 'titlePage' => __('Anggota Keluarga')])
@section('title','Anggota Keluarga')

@section('content')
    <div class="row">
        <!-- File name -->
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="mb-0">FORM DASAWISMA KELUARGA</h4>
            </div>
            <div class="card-body">
                <form action="{{ route('dasawisma-keluarga.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <!-- Form with col -->
                    <div class="row">
                        <div class="col-lg-6 mb-3">
                            <div class="mb-3">
                                <label for="id_dusun" class="form-label">Nama Dasawisma</label>
                                <select class="form-select" id="id_status_keluarga" name="id_status_keluarga" required>
                                    @foreach ($kelompok_dasawisma as $value)
                                        <option value="{{ $value->id }}">{{ $value->nama }}</option>            
                                    @endforeach
                                </select>
                            </div>

                            <div class="mb-3">
                                <label for="id_dusun" class="form-label">a) Jumlah Balita </label>
                                <input type="number" class="form-control" id="jumlah_balita" name="jumlah_balita" required>
                            </div>
                            <div class="mb-3">
                                <label for="id_dusun" class="form-label">b) PUS </label>
                                <input type="number" class="form-control" id="jumlah_pus" name="jumlah_pus" required>
                            </div>
                            <div class="mb-3">
                                <label for="id_dusun" class="form-label">c) WUS  </label>
                                <input type="number" class="form-control" id="jumlah_wus" name="jumlah_wus" required>
                            </div>
                            <div class="mb-3">
                                <label for="id_dusun" class="form-label">d) Buta </label>
                                <input type="number" class="form-control" id="jumlah_buta" name="jumlah_buta" required>
                            </div>
                            <div class="mb-3">
                                <label for="id_dusun" class="form-label">e) Ibu Hamil </label>
                                <input type="number" class="form-control" id="jumlah_ibu_hamil" name="jumlah_ibu_hamil" required>
                            </div>
                            <div class="mb-3">
                                <label for="id_dusun" class="form-label">f) Ibu Menyusui </label>
                                <input type="number" class="form-control" id="jumlah_ibu_menyusui" name="jumlah_ibu_menyusui" required>
                            </div>
                            <div class="mb-3">
                                <label for="id_dusun" class="form-label">g) Lansia </label>
                                <input type="number" class="form-control" id="jumlah_lansia" name="jumlah_lansia" required>
                            </div>

                            
                        </div>

                        <div class="col-lg-6 mb-3">
                            <div class="mb-3">
                                <label for="id_agama" class="form-label">Kepala Keluarga</label>
                                <select class="form-control select" id="keluarga" name="keluarga" required data-placeholder="Pilih NIK/Nama Kepala Keluarga...">
                                    <option></option>
                                    @foreach ($keluarga as $value)
                                        <option value="{{ $value->nik }}">{{ $value->nama }}</option>            
                                    @endforeach
                                </select>
                            </div>

                            <div class="mb-3">
                                <label for="id_agama" class="form-label">Kepala Keluarga</label>
                                <select class="form-control select" id="keluarga" name="keluarga" required data-placeholder="Pilih NIK/Nama Kepala Keluarga...">
                                    <option></option>
                                    @foreach ($keluarga as $value)
                                        <option value="{{ $value->nik }}">{{ $value->nama }}</option>            
                                    @endforeach
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="id_agama" class="form-label">a)	Makanan Pokok Sehari-hari</label>
                                <select class="form-select" id="keluarga" name="keluarga" required>
                                    <option value="Ya">Ya</option>
                                    <option value="Tidak">Tidak</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="id_agama" class="form-label">b)	Mempunyai Jamban Keluarga</label>
                                <select class="form-select" id="keluarga" name="keluarga" required>
                                    <option value="Ya">Ya</option>
                                    <option value="Tidak">Tidak</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="id_agama" class="form-label">d)	Memiliki Tempat Pembuangan Sampah</label>
                                <select class="form-select" id="keluarga" name="keluarga" required>
                                    <option value="Ya">Ya</option>
                                    <option value="Tidak">Tidak</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="id_agama" class="form-label">e)	Mempunyai Saluran Pembuangan Air Limbah</label>
                                <select class="form-select" id="keluarga" name="keluarga" required>
                                    <option value="Ya">Ya</option>
                                    <option value="Tidak">Tidak</option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label for="id_agama" class="form-label">f)	Menempel Stiker P4K</label>
                                <select class="form-select" id="keluarga" name="keluarga" required>
                                    <option value="Ya">Ya</option>
                                    <option value="Tidak">Tidak</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="id_agama" class="form-label">h)	Aktivitas UP2K</label>
                                <select class="form-select" id="keluarga" name="keluarga" required>
                                    <option value="Ya">Ya</option>
                                    <option value="Tidak">Tidak</option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label for="id_agama" class="form-label">i)	Aktivitas Kegiatan Usaha Kesehatan Lingkungan</label>
                                <select class="form-select" id="keluarga" name="keluarga" required>
                                    <option value="Ya">Ya</option>
                                    <option value="Tidak">Tidak</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <!-- /form with col -->
                    
                    

                    <center>
                        <button type="submit" class="btn btn-success btn-block">SIMPAN DATA</button>         
                    </center>
                    
                </form>
            </div>
        </div>
        <!-- /file name -->
    </div>
    <!-- /content area -->
@endsection

<!-- Primary modal -->
<div id="modalAdd" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-success text-white border-0">
                <h6 class="modal-title" id="modalTitle">Form Tambah Dasawisma Keluarga</h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="modalBody">
                
                

            </div>
        </div>
    </div>
</div>

<!-- /primary modal -->