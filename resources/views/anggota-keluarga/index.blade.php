@extends('layouts.backend.main', ['activePage' => 'anggota-keluarga.index', 'titlePage' => __('Anggota Keluarga')])
@section('title','Anggota Keluarga')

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
    <!-- File name -->
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4 class="mb-0">DATA ANGGOTA KELUARGA (NAMA KELUARGA)</h4>
            <p align="right">
                <button type="button" class="btn btn-success btn-xs" data-bs-toggle="modal" data-bs-target="#modalAdd">Tambah Anggota Keluarga <i class="ph-plus-circle ms-2"></i></button>
            </p>
        </div>
        

        <table class="table datatable-select-multiple" id="dataIndex" style="width:100%">
            <thead>
                <tr>
                    <td style="font-weight: bold;">No</td>
                    <td style="font-weight: bold;">NIK</td>
                    <td style="font-weight: bold;">Nama</td>
                    <td style="font-weight: bold;">Status</td>
                    <td style="font-weight: bold;">Aksi</td>
                </tr>
            </thead>
        </table>
    </div>
    <!-- /file name -->
</div>
<!-- /content area -->

@include('anggota-keluarga.create') <!-- Modal Add -->
@include('anggota-keluarga.edit') <!-- Modal Edit -->
@include('anggota-keluarga.show') <!-- Modal Show -->


<script src="{{ URL::asset('backend/assets/js/vendor/tables/datatables/datatables.min.js') }}"></script>
<script type="text/javascript">
    var id_keluarga = {{ Js::from($id_keluarga) }};
    
    //Load Data Using DataTables
    var table = $('#dataIndex').DataTable( {
        bStateSave: false,
        lengthChange: true,
        ordering: true,
        info:     true,
        order:  [[3, "DESC" ]],
        processing: true,
        serverSide: true,
        ajax: {
            url: '{{ url("anggota-keluarga/data-index") }}/'+ id_keluarga,
            type: 'GET'
        },

        columns: [
            {
                    "data": 'nik',
                    render: function (data, type, row, meta) {
                        return meta.row + meta.settings._iDisplayStart + 1;
                    }
                },
                {data: 'id_penduduk', name: 'id_penduduk',className: 'text-left'},
                {data: 'nama', name: 'nama',className: 'text-left'},
                {data: 'status_keluarga', name: 'status_keluarga',className: 'text-left'},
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

    // View Modal On Datatables : Edit
    $('body').on('click', '.editData', function () {
        var id = $(this).data('id');

        // Set form action dynamically using the ID
        //let updateUrl = "{{ url('letter-archive/update') }}/" + id;

        //$('#modalEdit').attr('action', updateUrl);

        $.get("{{ url("/letter-archive/edit") }}/"+id, function (data) {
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
    $('body').on('click', '.updateData', function (e){
        e.preventDefault();
        var id = $('#id_edit').val();
        var form = $('#formEdit')[0]; // native DOM object
        var formData = new FormData(form);
        // Tambahkan override method karena Laravel tidak menerima PUT secara langsung
        formData.append('_method', 'PUT');

        $.ajax({
          data: formData,
          url: '{{ url("letter-archive/update") }}/'+ id,
          type: "POST",
          contentType: false,  
          processData: false, 
          dataType: 'json',
          success: function (data) {
            $('#formEdit')[0].reset();
            $('#modalEdit').modal('hide');
            table.draw();
              
          },
          error: function (data) {
              console.log('Error:', data);
              $('#modalEdit').modal('hide');
              alert("Data Gagal Disimpan! Mungkin sudah ada data sebelumnya atau Form Tidak Lengkap Diisi");
          }
        });  
    });

    // View Modal On Datatables : Edit
    $('body').on('click', '.showData', function () {
        var id = $(this).data('id');
        

        $.get("{{ url("/letter-archive/show") }}/"+id, function (data) {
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

