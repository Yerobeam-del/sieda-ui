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
            <p align="right">
                <button type="button" class="btn btn-success btn-xs" data-bs-toggle="modal" data-bs-target="#modalAdd">Tambah Kelompok Dasawisma <i class="ph-plus-circle ms-2"></i></button>
            </p>
        </div>
        

        <table class="table datatable-select-multiple" id="dataIndex" style="width:100%">
            <thead>
                <tr>
                    <td style="font-weight: bold;">No</td>
                    <td style="font-weight: bold;">Nama Kelompok</td>
                    <td style="font-weight: bold;">Dusun</td>
                    <td style="font-weight: bold;">Aksi</td>
                   
                </tr>
            </thead>
        </table>
    </div>
    <!-- /file name -->
</div>
<!-- /content area -->

@include('kelompok-dasawisma.create') <!-- Modal Add -->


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
            url: '{{ route("kelompok-dasawisma.data-index") }}',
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

   
</script>

@endsection

