@extends('layouts.backend.main', ['activePage' => 'keluarga.edit', 'titlePage' => __('Edit Keluarga')])
@section('title','Edit Keluarga')

@section('content')
    <div class="row">
        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 mb-3">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">FORM UPDATE KELUARGA</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('keluarga.update',['no_kk'=>$no_kk]) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <!-- Form with col -->
                        <div class="row">
                            <div class="col-lg-12 mb-3">
                                <div class="mb-3">
                                    <label for="title" class="form-label">Nomor KK</label>
                                    <input type="text" class="form-control" id="no_kk" name="no_kk" required value="{{$keluarga->no_kk}}">
                                </div>
                                <div class="mb-3">
                                    <label for="id_kepala_keluarga" class="form-label">Kepala Keluarga</label>
                                    <select class="warga form-control form-control" id="id_kepala_keluarga" name="id_kepala_keluarga" required style="width:100%;">
                                        <option value="{{ $keluarga->id_kepala_keluarga }}">
                                            {{ $keluarga->warga->nama }}
                                        </option>
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label for="id_kelompok_dasawisma" class="form-label">Kelompok Dasawisma</label>
                                    <select class="kelompok_dasawisma form-control form-control" id="id_kelompok_dasawisma" name="id_kelompok_dasawisma" required style="width:100%;">
                                        <option value="{{ $keluarga->id_kelompok_dasawisma }}">
                                            {{ $keluarga->kelompokDasawisma->nama }}
                                        </option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <!-- /form with col -->

                        <center>
                            <button type="submit" class="btn btn-success btn-block">UPDATE DATA</button>
                        </center>

                    </form>
                </div>
            </div>
        </div>
    </div>
    <script type="text/javascript">
        $(document).ready(function() {
            $('.warga').select2({
                
                placeholder: 'Pilih NIK/Nama Kepala Keluarga',
                ajax: {
                    url: '{{ route('load-data.kepala-keluarga') }}',
                    dataType: 'json',
                    delay: 250,
                    data: function(params) {
                        return {
                            term: params.term
                        }
                    },

                    processResults: function(data) {
                        return {
                            results: $.map(data, function(item) {
                                return {
                                    text: item.nama + ' (' + item.nik + ')',
                                    id: item.nik
                                }
                            })
                        };
                    },
                    cache: true
                }
            });

            $('.kelompok_dasawisma').select2({
                
                placeholder: 'Pilih Kelompok Dasawisma',
                ajax: {
                    url: '{{ route('load-data.kelompok-dasawisma') }}',
                    dataType: 'json',
                    delay: 250,
                    data: function(params) {
                        return {
                            term: params.term
                        }
                    },

                    processResults: function(data) {
                        return {
                            results: $.map(data, function(item) {
                                return {
                                    text: item.nama,
                                    id: item.id
                                }
                            })
                        };
                    },
                    cache: true
                }
            });

            

            
            



        });
    </script>
@endsection