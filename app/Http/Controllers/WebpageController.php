<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\DB;
use App\Providers\ConfigService;
use App\Models\Profile;
use App\Models\SettingDesa;

class WebpageController extends Controller
{
    protected $configService;

    public function __construct(ConfigService $configService)
    {
        $this->configService = $configService;
    }

    /**
     * Show the frontend welcome page.
     */
    public function index()
    {
        // current active config (year)
        $config = $this->configService->getSetting(1);

        // slider (front sliders) - fallback to empty collection if table missing
        try {
            $slider = DB::table('front_sliders')->where('active', 1)->orderBy('sequence', 'asc')->get();
        } catch (\Throwable $e) {
            $slider = collect();
        }

        // profiles (about / profil)
        try {
            $profile = Profile::orderBy('id', 'asc')->get();
        } catch (\Throwable $e) {
            $profile = collect();
        }

        // APBD data for the selected config year
        try {
            $apbd = DB::table('apbd_categories')
                ->join('apbd_recapitulations', 'apbd_recapitulations.category_id', '=', 'apbd_categories.id')
                ->select('apbd_categories.*', 'apbd_recapitulations.value')
                ->when($config, function ($q) use ($config) {
                    return $q->where('config_year', $config->year);
                })
                ->get();
        } catch (\Throwable $e) {
            $apbd = collect();
        }

        // Potensi (front potentials) - table may be named differently; fallback to empty
        try {
            $potensi = DB::table('front_potentials')->orderBy('id', 'desc')->limit(6)->get();
        } catch (\Throwable $e) {
            $potensi = collect();
        }

        // Dasawisma / Pokja data: the welcome view can handle empty collection — keep empty if not available
        $data_pokja_satu = collect();

        // village name
        try {
            $nama_desa = SettingDesa::where('key', 'nama_desa')->first();
        } catch (\Throwable $e) {
            $nama_desa = null;
        }

        // recent news (frontend) - fallback to empty
        try {
            $news = DB::table('front_news')->orderBy('updated_at', 'desc')->limit(6)->get();
        } catch (\Throwable $e) {
            $news = collect();
        }

        return view('welcome', compact('slider', 'profile', 'apbd', 'config', 'potensi', 'data_pokja_satu', 'nama_desa', 'news'));
    }
}
