@extends('layouts.backend.main', ['activePage' => 'lampiran.index-catatan-keluarga', 'titlePage' => __('Catatan Keluarga')])
@section('title','Catatan Keluarga')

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
            <h4 class="mb-0">DATA CATATAN KELUARGA</h4>
        </div>
        

        <table class="table datatable-select-multiple" id="dataIndex" style="width:100%">
            <thead>
                <tr>
                    <td style="font-weight: bold;">No</td>
                    <td style="font-weight: bold;">Nomor KK</td>
                    <td style="font-weight: bold;">Kepala Keluarga</td>
                    <td style="font-weight: bold;">Dasawisma</td>
                    <td style="font-weight: bold;">Dusun</td>
                    <td style="font-weight: bold;">File</td>
                </tr>
            </thead>
        </table>
    </div>
    <!-- /file name -->
</div>
<!-- /content area -->
<script type="text/javascript">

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
            url: '{{ route("lampiran.data-index-catatan-keluarga") }}',
            type: 'GET'
        },

        columns: [
            {
                    "data": 'nik',
                    render: function (data, type, row, meta) {
                        return meta.row + meta.settings._iDisplayStart + 1;
                    }
                },
                {data: 'no_kk', name: 'no_kk',className: 'text-left'},
                {data: 'nama', name: 'nama',className: 'text-left'},
                {data: 'kelompok', name: 'kelompok',className: 'text-left'},
                {data: 'dusun', name: 'dusun',className: 'text-left'},
                {data: 'no_kk', name: 'no_kk',className: 'text-center',
                    render: function(data, type, row, meta){
                        if(type === 'display'){
                            data = '<a href="{{ url("lampiran/export-catatan-keluarga") }}/' + row.no_kk + '" class="btn btn-success btn-sm" target="_blank">'+'<i class="ph-file-pdf"></i> C.4.15'+'</a>';
                            // data += '<a href="{{ url("lampiran/export-kegiatan-warga") }}/' + row.no_kk + '" class="btn btn-primary btn-sm" target="_blank">'+'<i class="ph-file-pdf"></i> C.4.16'+'</a>';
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

    
</script>

@endsection

