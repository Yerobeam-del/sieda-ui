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
            <h4 class="mb-0">DATA EXPORT CATATAN KELAHIRAN KEMATIAN KELOMPOK DASAWISMA - <b class="text-success">{{ $kelompok_dasawisma->nama }}</b></h4>
            
        </div>
        

        <table class="table datatable-select-multiple" id="dataIndex" style="width:100%">
            <thead>
                <tr>
                    <td style="font-weight: bold;">No</td>
                    <td style="font-weight: bold;">Tahun</td>
                    <td style="font-weight: bold;">Bulan</td>
                    <td style="font-weight: bold;">Export File C.4.18</td>
                    
                   
                </tr>
            </thead>
            <tbody>
                @for ($bulan = 1; $bulan <= 12; $bulan++)
                    <tr>
                        <td>{{ $bulan }}</td>
                        <td>{{ $config->year }}</td>
                        <td>{{ date('F', mktime(0, 0, 0, $bulan, 1)) }}</td>
                        <td>
                            <a href="{{ route('lampiran.export-catatan-kelahiran-kematian',['id_group_dasawisma'=>$id_group_dasawisma,'tahun'=>$config->year,'bulan'=>$bulan]) }}" class="btn btn-success btn-sm" target="_blank" ><i class="ph-file-pdf me-2"></i>Export File C.4.18 - {{ date('F', mktime(0, 0, 0, $bulan, 1)) }} {{ $config->year }}</a>
                        </td>
                    </tr>
                @endfor
                
            </tbody>
        </table>
    </div>
    <!-- /file name -->
</div>
<!-- /content area -->


@endsection

