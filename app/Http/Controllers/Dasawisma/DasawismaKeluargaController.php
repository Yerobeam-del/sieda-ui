<?php

namespace App\Http\Controllers\Dasawisma;

use App\Http\Controllers\Controller;
use App\Models\AnggotaKeluarga;
use Illuminate\Http\Request;
use App\Models\DasawismaKeluarga;
use App\Models\GroupDasawisma;
use App\Models\KelompokDasawisma;
use App\Models\Keluarga;
use App\Models\RefDusun;
use App\Models\RefJenisMakananPokok;
use App\Models\RefJenisUsahaUP2K;
use App\Models\RefSumberAir;
use App\Models\Warga;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use App\Providers\ConfigService;


class DasawismaKeluargaController extends Controller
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
     * Fungsi menampilkan index for dasawisma keluarga
     */
    public function index()
    {
        $model = DasawismaKeluarga::orderBy('updated_at', 'DESC')->get();
        return view('dasawisma-keluarga.index', compact('model'));
    }

    /**
     * Fungsi untuk menampilkan data index Dasawisma Keluarga dalam format DataTables.
     */
    public function dataIndex()
    {
        $model = DB::table('tp_pkk_keluarga')
                ->join('tp_pkk_penduduk', 'tp_pkk_penduduk.nik', '=', 'tp_pkk_keluarga.id_kepala_keluarga')
                ->join('master_dusun', 'master_dusun.id', '=', 'tp_pkk_keluarga.id_dusun')
                ->select('tp_pkk_penduduk.*','tp_pkk_keluarga.*','master_dusun.nama as dusun')
                ->orderBy('tp_pkk_keluarga.updated_at','DESC')
                ->get();
                
        return DataTables::of($model)
            ->addColumn('action', function ($model) {
                //Show Edit and Delete buttons
                $actions = '<a href="javascript:void(0)" class="btn btn-primary btn-sm showData" data-no_kk="'.$model->no_kk.'"><i class="fa fa-eye fa-sm"></i></a>';
                $actions .= ' <a href="javascript:void(0)" class="btn btn-warning btn-sm editData" data-no_kk="'.$model->no_kk.'"><i class="fa fa-edit fa-sm"></i></a>';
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
     * Fungsi untuk menampilkan form create dasawisma keluarga
     */
    public function create()
    {
        $dusun = DB::table('master_dusun')->get();
        $jenisMakananPokok = DB::table('master_jenis_makanan_pokok')->get();
        $sumberAir = DB::table('master_sumber_air')->get();
        $jenisUsahaUp2k = DB::table('master_jenis_usaha_up2k')->get();
        $kelompok_dasawisma = DB::table('tp_pkk_kelompok_dasawisma')->get();
        $keluarga = DB::table('tp_pkk_keluarga')
                ->join('tp_pkk_penduduk', 'tp_pkk_penduduk.nik', '=', 'tp_pkk_keluarga.id_kepala_keluarga')
                ->select('tp_pkk_keluarga.no_kk','tp_pkk_penduduk.nik','tp_pkk_penduduk.nama',)
                ->orderBy('tp_pkk_keluarga.updated_at','DESC')
                ->get();
        return view('dasawisma-keluarga.create', compact('dusun', 'jenisMakananPokok', 'sumberAir', 'jenisUsahaUp2k',
            'kelompok_dasawisma', 'keluarga'));
    }

    /**
     * Fungsi untuk menyimpan Dasawisma Keluarga baru ke database.
     */
    public function store(Request $request,$no_kk)
    {
        try {
            $config = $this->configService->getSetting(1);
        
            $model = new DasawismaKeluarga();
            $model->no_kk = $no_kk;
            $model->jumlah_kk = $request->jumlah_kk;
            $model->jumlah_balita_laki_laki = $request->jumlah_balita_laki_laki;
            $model->jumlah_balita_perempuan = $request->jumlah_balita_perempuan;
            $model->jumlah_balita = $request->jumlah_balita_laki_laki + $request->jumlah_balita_perempuan;
            $model->jumlah_pus = $request->jumlah_pus;
            $model->jumlah_wus = $request->jumlah_wus;
            $model->jumlah_buta = $request->jumlah_buta;
            $model->jumlah_ibu_hamil = $request->jumlah_ibu_hamil;
            $model->jumlah_ibu_menyusui = $request->jumlah_ibu_menyusui;
            $model->jumlah_lansia = $request->jumlah_lansia;
            $model->jumlah_gizi_kurang = $request->jumlah_gizi_kurang;
            $model->jumlah_gizi_buruk = $request->jumlah_gizi_buruk;
            $model->jumlah_stunting = $request->jumlah_stunting;
            $model->jumlah_disabilitas = $request->jumlah_disabilitas;
            $model->makanan_pokok = $request->makanan_pokok;
            $model->status_jamban = $request->status_jamban;
            $model->jumlah_jamban = $request->jumlah_jamban;
            $model->id_sumber_air = $request->id_sumber_air;
            $model->status_tempat_pembuangan_sampah = $request->status_tempat_pembuangan_sampah;
            $model->status_saluran_pembuangan = $request->status_saluran_pembuangan;
            $model->status_sticker_p4k = $request->status_sticker_p4k;
            $model->status_aktifitas_up2k = $request->status_aktifitas_up2k;
            $model->status_aktifitas_kukl = $request->status_aktifitas_kukl;
            $model->kriteria_rumah = $request->kriteria_rumah;
            $model->id_jenis_usaha_up2k = $request->id_jenis_usaha_up2k;
            $model->id_jenis_makanan_pokok = $request->id_jenis_makanan_pokok;
            $model->config_year = $config->year;
            $model->save();
        return redirect()->route('dasawisma-keluarga.show',['no_kk'=>$no_kk])->with('success', 'Keluarga berhasil ditambahkan.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
        
    }

    /**
     * Fungsi untuk menampilkan detail Dasawisma Keluarga tertentu.
     */
    public function show($no_kk)
    {
        $keluarga = Keluarga::where('no_kk',$no_kk)->first();
        $kelompok_dasawisma = GroupDasawisma::where('id', $keluarga->id_kelompok_dasawisma)->first();
        $dusun = RefDusun::where('id', $kelompok_dasawisma->id_dusun)->first();
        $kepala_keluarga = Warga::where('nik', $keluarga->id_kepala_keluarga)->first();
        $jumlah_anggota = AnggotaKeluarga::where('no_kk', $no_kk)->count();
        $jumlah_laki_laki = AnggotaKeluarga::where('no_kk', $no_kk)
                            ->join('tp_pkk_warga', 'tp_pkk_warga.nik', '=', 'tp_pkk_anggota_keluarga.nik')
                            ->where('tp_pkk_warga.jenis_kelamin', 'L')
                            ->count();
        $jumlah_perempuan = AnggotaKeluarga::where('no_kk', $no_kk)
                            ->join('tp_pkk_warga', 'tp_pkk_warga.nik', '=', 'tp_pkk_anggota_keluarga.nik')
                            ->where('tp_pkk_warga.jenis_kelamin', 'P')
                            ->count();
        
        $sumber_air = RefSumberAir::where('active', 1)->get();
        $jenis_makanan_pokok = RefJenisMakananPokok::where('active', 1)->get();
        $jenis_usaha_up2k = RefJenisUsahaUP2K::where('active', 1)->get();

        $dasawisma_keluarga = DasawismaKeluarga::where('no_kk',$no_kk)->first();

        return view('dasawisma-keluarga.show', compact('keluarga', 'kelompok_dasawisma', 'dusun', 'kepala_keluarga', 
            'jumlah_anggota', 'jumlah_laki_laki', 'jumlah_perempuan','sumber_air', 'jenis_makanan_pokok', 'jenis_usaha_up2k','no_kk','dasawisma_keluarga'));
    }

    /**
     * Fungsi untuk menghapus Dasawisma Keluarga tertentu dari database.
     */
    public function destroy($no_kk)
    {
        DasawismaKeluarga::where('no_kk', $no_kk)->delete();
        return redirect()->route('dasawisma-keluarga.show',['no_kk'=>$no_kk])->with('success', 'Form Isian Keluarga berhasil dihapus, silahkan update kembali');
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

    
}
