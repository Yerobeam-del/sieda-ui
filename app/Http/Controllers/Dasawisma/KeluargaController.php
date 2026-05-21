<?php

namespace App\Http\Controllers\Dasawisma;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Keluarga;
use App\Models\RefDusun;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\DB;
use App\Models\Warga;
use App\Providers\ConfigService;

class KeluargaController extends Controller
{
    protected $configService;

    /**
     * Fungsi untuk menginisialisasi tahun konfigurasi.
     */
    public function __construct(ConfigService $configService)
    {
        $this->configService = $configService;
    }

    /**
     * Fungsi untuk menampilkan index Keluarga.
     */
    public function index()
    {
        //Index for keluarga
        $keluarga = Keluarga::orderBy('updated_at', 'DESC')->get();
        $penduduk = Warga::where('id_peran_keluarga', 1)->get();
        $dusun = RefDusun::where('active', 1)->get();
        return view('keluarga.index', compact('penduduk', 'keluarga','dusun'));
    }

    /**
     * Fungsi untuk menampilkan data index Keluarga dalam format DataTables.
     */
    public function dataIndex()
    {
        $model = Keluarga::join('tp_pkk_warga', 'tp_pkk_warga.nik', '=', 'tp_pkk_keluarga.id_kepala_keluarga')
                ->join('tp_pkk_group_dasawisma', 'tp_pkk_group_dasawisma.id', '=', 'tp_pkk_keluarga.id_kelompok_dasawisma')
                ->join('ref_dusun', 'ref_dusun.id', '=', 'tp_pkk_group_dasawisma.id_dusun')
                ->select('tp_pkk_warga.*','tp_pkk_keluarga.*','tp_pkk_group_dasawisma.nama as kelompok','ref_dusun.nama as dusun')
                ->orderBy('tp_pkk_keluarga.updated_at','DESC')
                ->get();
        return DataTables::of($model)
            ->addColumn('action', function ($model) {
                //Show Edit and Delete buttons
                $actions = ' <a href="' . route('keluarga.edit', $model->no_kk) . '" class="btn btn-warning btn-sm editData" data-no_kk="'.$model->no_kk.'"><i class="fa fa-edit fa-sm"></i></a>';
                $actions .= ' <form action="' . route('keluarga.destroy', $model->no_kk) . '" method="POST" style="display:inline;">' .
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
     * Fungsi untuk menampilkan form pembuatan Keluarga baru.
     */
    public function create()
    {
        $penduduk = Warga::where('id_peran_keluarga', 1)->get();
        $dusun = RefDusun::where('active', 1)->get();
        return view('keluarga.create', compact('penduduk','dusun'));
    }

    /**
     * Fungsi untuk menyimpan Keluarga baru ke database.
     */
    public function store(Request $request)
    {
        try {
            $id_desa =  "12.02.04.2002";
            $config = $this->configService->getSetting(1);
        
            Keluarga::create([
                'no_kk' => $request->no_kk,
                'id_kepala_keluarga' => $request->id_kepala_keluarga,
                'id_kelompok_dasawisma' => $request->id_kelompok_dasawisma,
                'desa_id' => $id_desa,
                'config_year' => $config->year
            ]);
            return redirect()->route('keluarga.index')->with('success', 'Keluarga berhasil ditambahkan.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
        

    }

    /**
     * Fungsi untuk menampilkan detail Keluarga tertentu.
     */
    public function show($no_kk)
    {
        $keluarga = Keluarga::where('no_kk', $no_kk)->first();

        return view('keluarga.show', compact(
            'keluarga',
            'no_kk'
            
        ));
    }

    /**
     * Fungsi untuk menampilkan form edit Keluarga tertentu.
     */
    public function edit($no_kk)
    {
        $keluarga = Keluarga::where('no_kk', $no_kk)->first();

        return view('keluarga.edit', compact(
            'keluarga',
            'no_kk'
            
        ));
    }

    /**
     * Fungsi untuk memperbarui data Keluarga tertentu di database.
     */
    public function update(Request $request, $no_kk)
    {
        try {
            $keluarga = Keluarga::where('no_kk', $no_kk)->first();
            $keluarga->no_kk = $request->no_kk;
            $keluarga->id_kepala_keluarga = $request->id_kepala_keluarga;
            $keluarga->id_kelompok_dasawisma = $request->id_kelompok_dasawisma;
            $keluarga->save();
            return redirect()->route('keluarga.index')->with('success', 'Keluarga berhasil diupdate.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Fungsi untuk menghapus Keluarga tertentu dari database.
     */
    public function destroy($no_kk)
    {
        Keluarga::where('no_kk', $no_kk)->delete();
        return redirect()->route('keluarga.index')->with('success', 'Keluarga berhasil dihapus');
    }
}
