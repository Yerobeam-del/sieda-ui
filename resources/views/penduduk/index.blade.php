@extends('layouts.backend.main', ['activePage' => 'penduduk.index', 'titlePage' => __('Penduduk')])
@section('title', 'Penduduk')

@section('content')
    @if (session()->has('success'))
        <div class="alert alert-success alert-icon-start alert-dismissible fade show">
            <span class="alert-icon bg-success text-white">
                <i class="ph-check-circle"></i>
            </span>
            {{ session()->get('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @elseif (session()->has('danger'))
        <div class="alert alert-danger alert-icon-start alert-dismissible fade show">
            <span class="alert-icon bg-danger text-white">
                <i class="ph-x-circle"></i>
            </span>
            {{ session()->get('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row">
        <!-- page penduduk -->
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="mb-0">DATA WARGA</h4>
                <p align="right">
                    <a href="{{ route('penduduk.create') }}" class="btn btn-success btn-xs">Tambah Warga <i
                            class="ph-plus-circle ms-2"></i></a>
                </p>
            </div>


            <table class="table datatable-select-multiple" id="dataIndex" style="width:100%">
                <thead>
                    <tr>
                        <td style="font-weight: bold;">No</td>
                        <td style="font-weight: bold;">NIK</td>
                        <td style="font-weight: bold;">Nama</td>
                        <td style="font-weight: bold;">Jenis Kelamin</td>
                        <td style="font-weight: bold;">Pendidikan</td>
                        <td style="font-weight: bold;">Pekerjaan</td>
                        <td style="font-weight: bold;">Aksi</td>
                    </tr>
                </thead>
            </table>
        </div>
        <!-- /page penduduk -->
    </div>
    <!-- /content area -->

    <!-- JS dependencies -->
    <script src="{{ URL::asset('backend/assets/js/vendor/tables/datatables/datatables.min.js') }}"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.1/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.bootstrap5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.print.min.js"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>
    <script type="text/javascript">
        //Load Data Using DataTables
        var table = $('#dataIndex').DataTable({
            bStateSave: false,
            lengthChange: true,
            ordering: true,
            info: true,
            order: [
                [7, "DESC"]
            ],
            processing: true,
            serverSide: false,
            ajax: {
                url: '{{ route('penduduk.data-index') }}',
                type: 'GET'
            },

            columns: [{
                    "data": 'nik',
                    render: function(data, type, row, meta) {
                        return meta.row + meta.settings._iDisplayStart + 1;
                    }
                },
                {
                    data: 'nik',
                    name: 'nik',
                    className: 'text-left'
                },
                {
                    data: 'nama',
                    name: 'nama',
                    className: 'text-left'
                },
                // {data: 'tempat_lahir', name: 'tempat_lahir',className: 'text-left'},
                // {data: 'tanggal_lahir', name: 'tanggal_lahir',className: 'text-left'},
                {
                    data: 'jenis_kelamin',
                    name: 'jenis_kelamin',
                    className: 'text-left'
                },
                // {data: 'agama', name: 'agama',className: 'text-left'},
                {
                    data: 'jenjang_pendidikan',
                    name: 'jenjang_pendidikan',
                    className: 'text-left'
                },
                {
                    data: 'pekerjaan',
                    name: 'pekerjaan',
                    className: 'text-left'
                },
                // {data: 'status_perkawinan', name: 'status_perkawinan',className: 'text-left'},
                // {data: 'no_hp', name: 'no_hp',className: 'text-left'},
                {
                    data: 'action',
                    name: 'action',
                    className: 'text-left'
                },
                {
                    data: 'updated_at',
                    name: 'updated_at',
                    visible: false
                },

            ],
            autoWidth: false,
            responsive: true,
            dom:
                // Limitless style custom DOM layout
                "<'datatable-header'fB><'datatable-scroll't><'datatable-footer'ip>",
            // "<'row align-items-center mb-2'<'col-md-8'f><'col-md-2'l><'col-md-2 text-end'B>><'datatable-scroll't><'datatable-footer'ip>",
            // dom: "<'row align-items-center mb-2'<'col-auto'l><'col text-end'B>>" +
            //  "<'datatable-scroll't>" +
            //  "<'row mt-2'<'col-md-6'i><'col-md-6'p>>",

            language: {
                search: '<span></span> _INPUT_',
                searchPlaceholder: 'Cari data...',
                lengthMenu: '<span></span> _MENU_',
                paginate: {
                    'first': 'First',
                    'last': 'Last',
                    'next': '→',
                    'previous': '←'
                }
            },
            buttons: [{
                    extend: 'excelHtml5',
                    text: '<i class="ph ph-file-xls me-1"></i> Excel',
                    title: 'DATA WARGA TP-PKK',
                    className: 'btn btn-success btn-sm',
                    filename: 'Data_Penduduk_Export',
                    exportOptions: {
                        modifier: {
                            page: 'all'
                        },
                        columns: [0, 1, 2, 3, 4, 5] // Specify which columns to export
                    }
                },
                {
                    extend: 'pdfHtml5',
                    text: '<i class="ph ph-file-pdf me-1"></i> PDF',
                    title: 'DATA WARGA TP-PKK',
                    orientation: 'landscape',
                    pageSize: 'A4',
                    className: 'btn btn-danger btn-sm',
                    filename: 'Data_Penduduk_Export',
                    exportOptions: {
                        modifier: {
                            page: 'all'
                        },
                        columns: [0, 1, 2, 3, 4, 5] // Specify which columns to export
                    }
                },

            ],



        });

        // View Modal On Datatables : Edit
        $('body').on('click', '.editData', function() {
            var id = $(this).data('id');

            // Set form action dynamically using the ID
            //let updateUrl = "{{ url('letter-archive/update') }}/" + id;

            //$('#modalEdit').attr('action', updateUrl);

            $.get("{{ url('/letter-archive/edit') }}/" + id, function(data) {
                $('#formEdit').trigger("reset");
                jQuery('#modalEdit').modal('show');
                $('#id_edit').val(id);
                $('#title_edit').val(data.title);
                $('#date_edit').val(data.date);
                $('#status_edit').val(data.status);
                $('#letter_type_edit').val(data.letter_type);

            })
        });

        // Update Data
        $('body').on('click', '.updateData', function(e) {
            e.preventDefault();
            var id = $('#id_edit').val();
            var form = $('#formEdit')[0]; // native DOM object
            var formData = new FormData(form);
            // Tambahkan override method karena Laravel tidak menerima PUT secara langsung
            formData.append('_method', 'PUT');

            $.ajax({
                data: formData,
                url: '{{ url('letter-archive/update') }}/' + id,
                type: "POST",
                contentType: false,
                processData: false,
                dataType: 'json',
                success: function(data) {
                    $('#formEdit')[0].reset();
                    $('#modalEdit').modal('hide');
                    table.draw();

                },
                error: function(data) {
                    console.log('Error:', data);
                    $('#modalEdit').modal('hide');
                    alert(
                        "Data Gagal Disimpan! Mungkin sudah ada data sebelumnya atau Form Tidak Lengkap Diisi"
                        );
                }
            });
        });

        // View Modal On Datatables : Edit
        $('body').on('click', '.showData', function() {
            var id = $(this).data('id');


            $.get("{{ url('/letter-archive/show') }}/" + id, function(data) {
                $('#formShow').trigger("reset");
                jQuery('#modalShow').modal('show');
                $('#title_show').html(data.title);
                $('#date_show').html(data.date);
                $('#status_show').html(data.status);
                $('#letter_type_show').html(data.letter_type);

            })
        });
    </script>

@endsection
