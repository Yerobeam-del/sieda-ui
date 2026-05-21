<!-- Primary modal -->
<div id="modalAdd" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-success text-white border-0">
                <h6 class="modal-title" id="modalTitle">Form Tambah Anggota Keluarga</h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="modalBody">
                
                <form action="{{ route('anggota-keluarga.store',['no_kk'=>$no_kk]) }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <!-- Form with col -->
                    <div class="row">
                        <div class="col-lg-12 mb-3">
                            
                            <div class="mb-3">
                                
                                <div class="mb-3">
                                    <label for="id_kepala_keluarga" class="form-label">Anggota Keluarga</label>
                                    <select class="warga form-control form-control" id="nik" name="nik" required style="width:100%;">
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

            </div>
        </div>
    </div>
</div>

<!-- /primary modal -->
<script type="text/javascript">
    $(document).ready(function() {
        $('#modalAdd').on('shown.bs.modal', function () {
            $('.warga').select2({
                dropdownParent: $('#modalAdd'),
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
        



    });
</script>