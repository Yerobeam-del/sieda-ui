<!-- Success modal -->
<div id="modalAdd" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-success text-white border-0">
                <h6 class="modal-title">FORM DASAWISMA KELUARGA</h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <form action="{{ route('keluarga.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <!-- Form with col -->
                    <div class="row">
                        <div class="col-lg-12 mb-3">
                            <div class="mb-3">
                                <label for="title" class="form-label">Nomor KK</label>
                                <input type="text" class="form-control" id="no_kk" name="no_kk" required>
                            </div>
                            <div class="mb-3">
                                <label for="id_kepala_keluarga" class="form-label">Kepala Keluarga</label>
                                <select class="warga form-control form-control" id="id_kepala_keluarga" name="id_kepala_keluarga" required style="width:100%;">
                                </select>
                            </div>

                            <div class="mb-3">
                                <label for="id_kelompok_dasawisma" class="form-label">Kelompok Dasawisma</label>
                                <select class="kelompok_dasawisma form-control form-control" id="id_kelompok_dasawisma" name="id_kelompok_dasawisma" required style="width:100%;">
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
    </div>
</div>
<!-- /success modal -->
<script type="text/javascript">
    $(document).ready(function() {
        $('#modalAdd').on('shown.bs.modal', function () {
            $('.warga').select2({
                dropdownParent: $('#modalAdd'),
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
                dropdownParent: $('#modalAdd'),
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
        



    });
</script>
                
            

                

