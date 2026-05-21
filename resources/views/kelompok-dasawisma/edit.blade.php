@extends('layouts.backend.main', ['activePage' => 'keluarga.edit', 'titlePage' => __('Edit Kelompok Dasawisma')])
@section('title','Edit Kelompok Dasawisma')

@section('content')
    <div class="row">
        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 mb-3">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">FORM UPDATE KELOMPOK DASAWISMA</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('kelompok-dasawisma.update',['id'=>$id]) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <!-- Form with col -->
                        <div class="row">
                            <div class="col-lg-12 mb-3">
                                <div class="mb-3">
                                    <label for="title" class="form-label">Nama Dasawisma</label>
                                    <input type="text" class="form-control" id="nama" name="nama" required value="{{ $kelompok->nama }}">
                                </div>

                                <div class="mb-3">
                                    <label for="id_dusun" class="form-label">Dusun</label>
                                    <select class="form-select" id="id_dusun" name="id_dusun" required>
                                        
                                        @foreach ($dusun as $value)
                                            <option value="{{ $value->id }}" {{ old('id_dusun', $kelompok->id_dusun) == $value->id ? 'selected' : '' }}>
                                                {{ $value->nama }}
                                            </option>            
                                        @endforeach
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
                    url: '{{ route('load-data.warga') }}',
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

            
        });
    </script>
@endsection