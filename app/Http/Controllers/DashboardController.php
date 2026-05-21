<?php

namespace App\Http\Controllers;


use App\Models\SettingDesa;
use App\Providers\ConfigService;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    protected $configService;

    public function __construct(ConfigService $configService)
    {
        $this->configService = $configService;
    }

    public function settingDesa($key)
    {
        return SettingDesa::where('key', '=', $key)->first();
    }

    public function index()
    {

        $total_penduduk = $this->settingDesa('total_penduduk');
        $jumlah_kk_laki_laki = $this->settingDesa('jumlah_kk_laki_laki');
        $jumlah_kk_perempuan = $this->settingDesa('jumlah_kk_perempuan');
        $total_jiwa = $this->settingDesa('total_jiwa');
        $jumlah_jiwa_laki_laki = $this->settingDesa('jumlah_jiwa_laki_laki');
        $jumlah_jiwa_perempuan = $this->settingDesa('jumlah_jiwa_perempuan');
        $jumlah_kk_dusun_1 = $this->settingDesa('jumlah_kk_dusun_1');
        $jumlah_kk_dusun_2 = $this->settingDesa('jumlah_kk_dusun_2');
        $jumlah_kk_dusun_3 = $this->settingDesa('jumlah_kk_dusun_3');

        return view('dashboard', compact('total_penduduk', 'jumlah_kk_laki_laki', 'jumlah_kk_perempuan', 'total_jiwa', 'jumlah_jiwa_laki_laki', 'jumlah_jiwa_perempuan', 'jumlah_kk_dusun_1', 'jumlah_kk_dusun_2', 'jumlah_kk_dusun_3'));
    }

    public function apbdDesa($config_year)
    {
        $total_penduduk = $this->settingDesa('total_penduduk');
        $jumlah_kk_laki_laki = $this->settingDesa('jumlah_kk_laki_laki');
        $jumlah_kk_perempuan = $this->settingDesa('jumlah_kk_perempuan');
        $total_jiwa = $this->settingDesa('total_jiwa');
        $jumlah_jiwa_laki_laki = $this->settingDesa('jumlah_jiwa_laki_laki');
        $jumlah_jiwa_perempuan = $this->settingDesa('jumlah_jiwa_perempuan');
        $jumlah_kk_dusun_1 = $this->settingDesa('jumlah_kk_dusun_1');
        $jumlah_kk_dusun_2 = $this->settingDesa('jumlah_kk_dusun_2');
        $jumlah_kk_dusun_3 = $this->settingDesa('jumlah_kk_dusun_3');

        $apbd = DB::table('apbd_categories')
            ->join('apbd_recapitulations', 'apbd_recapitulations.category_id', '=', 'apbd_categories.id')
            ->select('apbd_categories.*', 'apbd_recapitulations.value')
            ->where('config_year', $config_year)
            ->get();

        $apbd_detail = DB::table('apbd_categories')
            ->join('apbd_detail_categories', 'apbd_detail_categories.category_id', '=', 'apbd_categories.id')
            ->join('apbd_transactions', 'apbd_transactions.detail_categori_id', '=', 'apbd_detail_categories.id')
            ->select('apbd_categories.id', 'apbd_categories.name', 'apbd_categories.jenis_chart_id', 'apbd_detail_categories.name as detail_kategori', 'apbd_transactions.cost_realization as cost')
            ->get()
            ->groupBy('id')
            ->map(function ($items) {
                return [
                    'id' => $items[0]->id,
                    'name' => $items[0]->name,
                    'jenis_chart_id' => $items[0]->jenis_chart_id,
                    'detail_kategori' => $items->pluck('detail_kategori')->toArray(),
                    'cost' => $items->pluck('cost')->toArray()
                ];
            })
            ->values();



        //dd($apbd_detail);

        return view('infografis.apbd_desa', compact('apbd', 'apbd_detail', 'config_year', 'total_penduduk', 'jumlah_kk_laki_laki', 'jumlah_kk_perempuan', 'total_jiwa', 'jumlah_jiwa_laki_laki', 'jumlah_jiwa_perempuan', 'jumlah_kk_dusun_1', 'jumlah_kk_dusun_2', 'jumlah_kk_dusun_3'));
    }

    public function demografiDesa($config_year)
    {

        $demography_detail = DB::table('demography_categories')
            ->join('demography_detail_categories', 'demography_detail_categories.category_id', '=', 'demography_categories.id')
            ->join('demography_recapitulation', 'demography_recapitulation.detail_category_id', '=', 'demography_detail_categories.id')
            ->select('demography_categories.id', 'demography_categories.name', 'demography_categories.jenis_chart_id', 'demography_detail_categories.name as detail_kategori', 'demography_recapitulation.value as value')
            ->get()
            ->groupBy('id')
            ->map(function ($items) {
                return [
                    'id' => $items[0]->id,
                    'name' => $items[0]->name,
                    'jenis_chart_id' => $items[0]->jenis_chart_id,
                    'detail_kategori' => $items->pluck('detail_kategori')->toArray(),
                    'value' => $items->pluck('value')->toArray()
                ];
            })
            ->values();
            
        //dd($apbd_detail);

        return view('infografis.demografi_desa', compact('demography_detail'));
    }
}
