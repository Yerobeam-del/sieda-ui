@extends('layouts.backend.main', ['activePage' => 'potential.index', 'titlePage' => __('Potensi')])
@section('title','Potensi')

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
        <!-- Card -->
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="mb-0">DATA {{$title}}</h4>
                <p align="right">
                    <a href="{{route('profile.create')}}" class="btn btn-success btn-xs">TAMBAH {{$title}} <i class="ph-plus-circle ms-2"></i></a>
                </p>
            </div>
            

            <table class="table datatable-select-multiple" id="dataIndex" style="width:100%">
                <thead>
                    <tr>
                        <td style="font-weight: bold;">No</td>
                        <td style="font-weight: bold;">Judul</td>
                        <td style="font-weight: bold;">File Gambar</td>
                        <td style="font-weight: bold;">Aksi</td>
                    </tr>
                </thead>
            </table>
        </div>
        <!-- /Card -->
    </div>

    <script type="text/javascript">

        //Load Data Using DataTables
        var table = $('#dataIndex').DataTable( {
            bStateSave: false,
            lengthChange: true,
            ordering: true,
            info:     true,
            order:  [[0, "DESC" ]],
            processing: true,
            serverSide: true,
            ajax: {
                url: '{{ route("profile.data-index") }}',
                type: 'GET'
            },

            columns: [
                {
                        "data": 'id',
                        render: function (data, type, row, meta) {
                            return meta.row + meta.settings._iDisplayStart + 1;
                        }
                    },
                    {data: 'title', name: 'title',className: 'text-left'},
                    
                    {data: 'file', name: 'file',className: 'text-left'},
                    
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

