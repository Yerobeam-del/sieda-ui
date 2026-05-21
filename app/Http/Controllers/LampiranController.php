<?php

namespace App\Http\Controllers;

use App\Models\AnggotaKeluarga;
use App\Models\DasawismaKeluarga;
use App\Models\GroupDasawisma;
use App\Models\KelompokDasawisma;
use Illuminate\Http\Request;
use PDF;
use App\Models\RefDusun;
use App\Models\RefJenisMakananPokok;
use App\Models\RefJenisUsahaUP2K;
use App\Models\RefSumberAir;
use App\Models\Warga;
use App\Models\Keluarga;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\DB;
use App\Providers\ConfigService;
use App\Models\SettingDesa;
use App\Models\CatatanKelahiranKematian;
use Carbon\Carbon;
use PHPUnit\Framework\Constraint\IsEmpty;

use function PHPUnit\Framework\isEmpty;

class LampiranController extends Controller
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
     * Fungsi untuk konfigurasi desa.
     */
    public function settingDesa($key)
    {
        return SettingDesa::where('key', '=', $key)->first();
    }

    /**
     * Fungsi untuk menampilkan index Catatan Keluarga.
     */
    public function indexCatatanKeluarga()
    {
        //Index for keluarga
        $keluarga = Keluarga::orderBy('updated_at', 'DESC')->get();
        return view('lampiran.index_catatan_keluarga', compact('keluarga'));
    }

    /**
     * Fungsi untuk menampilkan data index Catatan Keluarga dalam format DataTables.
     */
    public function dataIndexCatatanKeluarga()
    {
        // DataTables for Keluarga
        $model = Keluarga::join('tp_pkk_warga', 'tp_pkk_warga.nik', '=', 'tp_pkk_keluarga.id_kepala_keluarga')
                ->join('tp_pkk_group_dasawisma', 'tp_pkk_group_dasawisma.id', '=', 'tp_pkk_keluarga.id_kelompok_dasawisma')
                ->join('ref_dusun', 'ref_dusun.id', '=', 'tp_pkk_group_dasawisma.id_dusun')
                ->join('tp_pkk_dasawisma_keluarga', 'tp_pkk_dasawisma_keluarga.no_kk', '=', 'tp_pkk_keluarga.no_kk')
                ->select('tp_pkk_warga.*','tp_pkk_keluarga.*','tp_pkk_group_dasawisma.nama as kelompok','ref_dusun.nama as dusun')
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
     * Fungsi untuk export Catatan Keluarga ke format PDF.
     */
    public function exportCatatanKeluarga($no_kk)
    {
        $keluarga = Keluarga::where('no_kk',$no_kk)->first();
        $kelompok_dasawisma = GroupDasawisma::where('id', $keluarga->id_kelompok_dasawisma)->first();
        $dasawisma_keluarga = DasawismaKeluarga::where('no_kk',$no_kk)->first();
        $dusun = RefDusun::where('id', $kelompok_dasawisma->id_dusun)->first();
        $kepala_keluarga = Warga::where('nik', $keluarga->id_kepala_keluarga)->first();
        $anggota_keluarga = AnggotaKeluarga::where('no_kk',$no_kk)
                            ->join('tp_pkk_warga', 'tp_pkk_warga.nik', '=', 'tp_pkk_anggota_keluarga.nik')
                            ->orderBy('tp_pkk_warga.id_status_keluarga','ASC')
                            ->get();
        

        $pdf = PDF::loadView('lampiran.lampiran_4_15_catatan_keluarga', compact('keluarga','kelompok_dasawisma','dusun',
        'kepala_keluarga','dasawisma_keluarga','anggota_keluarga'))
                //->setPaper('A4', 'landscape');
                ->setPaper([0, 0, 1000, 600]);

        return $pdf->stream('lampiran_4_15_catatan_keluarga.pdf');
    }

    /**
     * Fungsi untuk menampilkan index Catatan Data Kegiatan Warga.
     */
    public function indexCatatanDataKegiatanWarga()
    {
        $keluarga = Keluarga::orderBy('updated_at', 'DESC')->get();
        return view('lampiran.index_catatan_data_kegiatan_warga', compact('keluarga'));
    }

    /**
     * Fungsi untuk menampilkan data index Catatan Data Kegiatan Warga dalam format DataTables.
     */
    public function dataIndexCatatanDataKegiatanWarga()
    {
        // DataTables for Kelompok Dasawisma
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
     * Fungsi untuk export Catatan Data Kegiatan Warga ke format PDF.
     */
    public function exportCatatanDataKegiatanWarga($id_group_dasawisma)
    {
        $keluarga = Keluarga::where('id_kelompok_dasawisma',$id_group_dasawisma)->get();
        $kelompok_dasawisma = GroupDasawisma::where('id', $id_group_dasawisma)->first();
        
        $dusun = RefDusun::where('id', $kelompok_dasawisma->id_dusun)->first();
        $config = $this->configService->getSetting(1);
        $nama_desa = $this->settingDesa('nama_desa');
        $kecamatan = $this->settingDesa('kecamatan');
        $kabupaten = $this->settingDesa('kabupaten');
       
        $pdf = PDF::loadView('lampiran.lampiran_4_16_rekapitulasi_data_kegiatan_warga', compact('keluarga','kelompok_dasawisma','dusun','config',
        'nama_desa','kecamatan','kabupaten'))
                //->setPaper('A4', 'landscape');
                ->setPaper([0, 0, 1000, 600]);

        return $pdf->stream('lampiran_4_16_rekapitulasi_data_kegiatan_warga.pdf');
    }

}
