<?php

namespace App\Http\Controllers\Dasawisma;

use App\Http\Controllers\Controller;
use App\Models\KelompokDasawisma;
use App\Models\GroupDasawisma;
use App\Models\RefDusun;
use Illuminate\Http\Request;
use App\Providers\ConfigService;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\DB;


class KelompokDasawismaController extends Controller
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
     * Fungsi untuk menampilkan index Kelompok Dasawisma.
     */
    public function index()
    {
        $config = $this->configService->getSetting(1);
        $dusun = RefDusun::where('active', 1)->get();
        
        return view('kelompok-dasawisma.index', compact('config','dusun'));
    }

    /**
     * Fungsi untuk menampilkan data index Kelompok Dasawisma dalam format DataTables.
     */
    public function dataIndex()
    {
        $config = $this->configService->getSetting(1);
        $model = DB::table('tp_pkk_group_dasawisma as g')
                ->join('ref_dusun as d', 'g.id_dusun', '=', 'd.id')
                //->leftJoin('tp_pkk_kader_dasawisma as k', 'g.id', '=', 'k.id_group_dasawisma')
                ->select(
                    'g.id',
                    'g.nama as kelompok',
                    'd.nama as dusun',
                    'd.id as id_dusun',
                    //DB::raw('COUNT(k.kader) as jumlah_kader')
                )
                ->where('g.config_year', $config->year)
                //->groupBy('g.id', 'g.nama', 'd.nama', 'd.id')
                ->orderBy('d.id', 'ASC')
                ->orderBy('g.nama', 'ASC')
                ->get();
        return DataTables::of($model)
            ->addColumn('action', function ($model) {
                //Show Edit and Delete buttons
                $actions = ' <a href="' . route('kelompok-dasawisma.edit', $model->id) . '" class="btn btn-warning btn-sm editData" data-id="'.$model->id.'"><i class="fa fa-edit fa-sm"></i></a>';
                $actions .= ' <form action="' . route('kelompok-dasawisma.destroy', $model->id) . '" method="POST" style="display:inline;">' .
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
     * Fungsi untuk menampilkan Form Create Kelompok Dasawisma.
     */
    public function create()
    {
        $dusun = RefDusun::where('active', 1)->get();
        
    }

    /**
     * Fungsi untuk menyimpan data Kelompok Dasawisma baru.
     */
    public function store(Request $request)
    {
        //Using Try Catch to handle errors
        try {
            $kelompok = new GroupDasawisma();
            $kelompok->nama = $request->nama;
            $kelompok->id_dusun = $request->id_dusun;
            $kelompok->config_year = $this->configService->getSetting(1)->year;
            $kelompok->save();
            return redirect()->back()->with('success', 'Kelompok Dasawisma berhasil ditambahkan.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
        
    }

    /**
     * Fungsi untuk menampilkan detail Kelompok Dasawisma.
     */
    public function show(string $id)
    {
        $kelompok = GroupDasawisma::find($id);
        $dusun = RefDusun::where('active',1)->get();
        return view('kelompok-dasawisma.show', compact('kelompok','id','dusun'));
    }

    /**
     * Fungsi untuk menampilkan Form Edit Kelompok Dasawisma.
     */
    public function edit($id)
    {
        //Edit Kelompok Dasawisma
        $kelompok = GroupDasawisma::find($id);
        $dusun = RefDusun::where('active',1)->get();
        return view('kelompok-dasawisma.edit', compact('kelompok','id','dusun'));
    }

    /**
     * Fungsi untuk mengupdate data Kelompok Dasawisma.
     */
    public function update(Request $request,$id)
    {
        //try catch to handle errors
        try {
            $kelompok = GroupDasawisma::find($id);
            $kelompok->nama = $request->nama;
            $kelompok->id_dusun = $request->id_dusun;
            $kelompok->save();
            return redirect()->route('kelompok-dasawisma.index')->with('success', 'Kelompok Dasawisma berhasil diupdate.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
        
    }

    /**
     * Fungsi untuk menghapus data Kelompok Dasawisma.
     */
    public function destroy($id)
    {
        GroupDasawisma::where('id', $id)->delete();
        return redirect()->route('kelompok-dasawisma.index')->with('success', 'Kelompok Dasawisma berhasil dihapus');
    }

}
