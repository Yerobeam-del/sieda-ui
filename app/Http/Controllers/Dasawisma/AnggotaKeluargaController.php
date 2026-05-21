<?php

namespace App\Http\Controllers\Dasawisma;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\AnggotaKeluarga;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\DB;

class AnggotaKeluargaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index($id_keluarga)
    {
        //Index for keluarga
        $keluarga = AnggotaKeluarga::where('id_keluarga',$id_keluarga)->orderBy('updated_at', 'DESC')->get();
        $penduduk = DB::table('tp_pkk_penduduk')->get();
        $status_keluarga = DB::table('master_status_keluarga')->get();
        return view('anggota-keluarga.index', compact('penduduk', 'keluarga','status_keluarga','id_keluarga'));
    }

    public function dataIndex($no_kk)
    {
        // DataTables for Keluarga
        $model = AnggotaKeluarga::join('tp_pkk_warga', 'tp_pkk_warga.nik', '=', 'tp_pkk_anggota_keluarga.nik')
                ->join('ref_status_keluarga', 'tp_pkk_warga.id_status_keluarga', '=', 'ref_status_keluarga.id')
                ->join('ref_status_perkawinan', 'tp_pkk_warga.id_status_perkawinan', '=', 'ref_status_perkawinan.id')
                ->join('ref_jenjang_pendidikan', 'tp_pkk_warga.id_jenjang_pendidikan', '=', 'ref_jenjang_pendidikan.id')
                ->join('ref_pekerjaan', 'tp_pkk_warga.id_pekerjaan', '=', 'ref_pekerjaan.id')
                ->select('tp_pkk_anggota_keluarga.*','tp_pkk_warga.no_registrasi','tp_pkk_warga.nik','tp_pkk_warga.nama','tp_pkk_warga.jenis_kelamin','tp_pkk_warga.tanggal_lahir',
                'ref_status_keluarga.nama as status_keluarga','ref_status_perkawinan.nama as status_perkawinan','ref_jenjang_pendidikan.nama as jenjang_pendidikan',
                'ref_pekerjaan.nama as pekerjaan')
                ->where('no_kk',$no_kk)
                ->orderBy('tp_pkk_anggota_keluarga.nik','ASC')
                ->get();
        return DataTables::of($model)
            ->addColumn('action', function ($model) {
                //Show Edit and Delete buttons
                // $actions = '<a href="javascript:void(0)" class="btn btn-primary btn-sm showData" data-id="'.$model->id.'"><i class="fa fa-eye fa-sm"></i></a>';
                // $actions .= ' <a href="javascript:void(0)" class="btn btn-warning btn-sm editData" data-id="'.$model->id.'"><i class="fa fa-edit fa-sm"></i></a>';
                $actions = ' <form action="' . route('anggota-keluarga.destroy', $model->id) . '" method="POST" style="display:inline;">' .
                    csrf_field() .
                    method_field('DELETE') .
                    '<button type="submit" class="btn btn-sm btn-danger"><i class="fa fa-trash fa-sm"></i></button>' .
                    '</form>';
                return $actions;    

            })
             ->rawColumns(['action'])
            ->make(true);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request,$no_kk)
    {
        //Store New Anggota Keluarga
        AnggotaKeluarga::create([
            'no_kk' => $no_kk,
            'nik' => $request->nik,
            
        ]);
        return redirect()->route('dasawisma-keluarga.show',$no_kk)->with('success', 'Anggota Keluarga berhasil ditambahkan.');

    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        //Delete Anggota Keluarga
        $anggota_keluarga = AnggotaKeluarga::where('id',$id)->first();
        AnggotaKeluarga::where('id', $id)->delete();
        return redirect()->route('dasawisma-keluarga.show',['no_kk'=>$anggota_keluarga->no_kk])->with('success', 'Anggota Keluarga berhasil dihapus.');
    }
}
