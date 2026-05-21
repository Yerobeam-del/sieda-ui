@extends('layouts.backend.main', ['activePage' => 'kelompok-dasawisma.index', 'titlePage' => __('Kelompok Dasawisma')])
@section('title','Kelompok Dasawisma')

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
            <h4 class="mb-0">DATA KELOMPOK DASAWISMA</h4>
            
        </div>
        

        <table class="table datatable-select-multiple" id="dataIndex" style="width:100%">
            <thead>
                <tr>
                    <td style="font-weight: bold;">No</td>
                    <td style="font-weight: bold;">Nama Kelompok</td>
                    <td style="font-weight: bold;">Dusun</td>
                    <td style="font-weight: bold;">View Catatan Kelahiran - Kematian</td>
                    
                   
                   
                </tr>
            </thead>
        </table>
    </div>
    <!-- /file name -->
</div>
<!-- /content area -->

<script src="{{ URL::asset('backend/assets/js/vendor/tables/datatables/datatables.min.js') }}"></script>
<script type="text/javascript">

    //Load Data Using DataTables
    var table = $('#dataIndex').DataTable( {
        bStateSave: false,
        lengthChange: true,
        ordering: true,
        info:     true,
        //order:  [[2, "ASC" ]],
        processing: true,
        serverSide: true,
        ajax: {
            url: '{{ route("lampiran.data-index-catatan-data-kegiatan-warga") }}',
            type: 'GET'
        },

        columns: [
            {
                    "data": 'id',
                    render: function (data, type, row, meta) {
                        return meta.row + meta.settings._iDisplayStart + 1;
                    }
                },
                {data: 'kelompok', name: 'kelompok',className: 'text-left'},
                {data: 'dusun', name: 'dusun',className: 'text-left'},
                // {data: 'jumlah_kader', name: 'jumlah_kader',className: 'text-center'},
                {data: 'id', name: 'id',className: 'text-center',
                    render: function(data, type, row, meta){
                        if(type === 'display'){
                            data = '<a href="{{ url("lampiran/index-catatan-kelahiran-kematian-bulan-tahun") }}/' + row.id + '" class="btn btn-outline-primary btn-sm" target="_blank">'+'<i class="ph-device-tablet-speaker me-2"></i> View Catatan Kelahiran-Kematian'+'</a>';
                        }

                        return data;
                    }
                },
                
                
              

                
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

