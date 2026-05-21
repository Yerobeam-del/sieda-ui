<!-- Success modal -->
<div id="modalAdd" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-success text-white border-0">
                <h6 class="modal-title">FORM DASAWISMA KELUARGA</h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <form action="{{ route('kelompok-dasawisma.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <!-- Form with col -->
                    <div class="row">
                        <div class="col-lg-12 mb-3">
                            <div class="mb-3">
                                <label for="title" class="form-label">Nama Dasawisma</label>
                                <input type="text" class="form-control" id="nama" name="nama" required>
                            </div>
                            <div class="mb-3">
                                <label for="id_dusun" class="form-label">Dusun</label>
                                <select class="form-select" id="id_dusun" name="id_dusun" required>
                                    <option value="">-- Pilih Dusun --</option>
                                    @foreach ($dusun as $value)
                                        <option value="{{ $value->id }}">{{ $value->nama }}</option>            
                                    @endforeach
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
                
            

                

