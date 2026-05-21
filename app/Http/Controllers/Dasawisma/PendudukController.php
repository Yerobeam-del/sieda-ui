<?php

namespace App\Http\Controllers\Dasawisma;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\RefAgama;
use App\Models\RefJabatanPKK;
use App\Models\RefJenisAkseptorKB;
use App\Models\RefJenisKelompokBelajar;
use App\Models\RefJenisKoperasi;
use App\Models\RefJenisUsahaUP2K;
use App\Models\RefJenjangPendidikan;
use App\Models\RefKegiatanPenduduk;
use App\Models\RefPekerjaan;
use App\Models\RefPeranKeluarga;
use App\Models\RefStatusKeluarga;
use App\Models\RefStatusPerkawinan;
use App\Models\RefKebutuhanKhusus;
use App\Models\SettingDesa;
use Yajra\DataTables\DataTables;
use App\Providers\ConfigService;
use App\Models\Warga;
use App\Http\Controllers\Dasawisma\Exception;
use App\Models\KegiatanWarga;
use App\Models\RefKegiatanPKK;
use Barryvdh\DomPDF\Facade\Pdf;

class PendudukController extends Controller
{
    /**
     * Fungsi untuk menginisialisasi tahun konfigurasi.
     */
    protected $configService;

    public function __construct(ConfigService $configService)
    {
        $this->configService = $configService;
    }

    /**
     * Fungsi untuk menampilkan index penduduk.
     */
    public function index()
    {
        //Index for Penduduk
        $config = $this->configService->getSetting(1);

        return view('penduduk.index', compact('config'));
    }

    /**
     * Fungsi untuk menampilkan data penduduk dengan datatable.
     */
    public function dataIndex()
    {
        // DataTables Penduduk
        $model = Warga::join('ref_agama as agama', 'tp_pkk_warga.id_agama', '=', 'agama.id')
            ->join('ref_pekerjaan as pekerjaan', 'tp_pkk_warga.id_pekerjaan', '=', 'pekerjaan.id')
            ->join('ref_jenjang_pendidikan as jenjang_pendidikan', 'tp_pkk_warga.id_jenjang_pendidikan', '=', 'jenjang_pendidikan.id')
            ->join('ref_status_perkawinan as statusPerkawinan', 'tp_pkk_warga.id_status_perkawinan', '=', 'statusPerkawinan.id')
            ->select('tp_pkk_warga.*', 'agama.nama as agama', 'jenjang_pendidikan.nama as jenjang_pendidikan', 'pekerjaan.nama as pekerjaan', 'statusPerkawinan.nama as status_perkawinan')
            ->orderBy('tp_pkk_warga.updated_at', 'DESC')
            ->get();
        return DataTables::of($model)
            ->addColumn('action', function ($model) {
                $actions = '<a href="' . route('penduduk.show', $model->nik) . '" class="btn btn-primary btn-sm showData" data-nik="' . $model->nik . '" title="Detail"><i class="fa fa-eye fa-sm"></i></a> ';

                // Tombol Print PDF (BARU)
                $actions .= '<a href="' . route('penduduk.print', $model->nik) . '" class="btn btn-info btn-sm" target="_blank" title="Cetak PDF"><i class="fa fa-print fa-sm"></i></a> ';

                $actions .= '<a href="' . route('penduduk.edit', $model->nik) . '" class="btn btn-warning btn-sm editData" data-nik="' . $model->nik . '" title="Edit"><i class="fa fa-edit fa-sm"></i></a> ';

                $actions .= '<form action="' . route('penduduk.destroy', $model->nik) . '" method="POST" style="display:inline;">' .
                    csrf_field() .
                    method_field('DELETE') .
                    '<button type="submit" class="btn btn-sm btn-danger" title="Hapus" onclick="return confirm(\'Yakin ingin menghapus?\')"><i class="fa fa-trash fa-sm"></i></button>' .
                    '</form>';
                return $actions;
            })
            ->rawColumns(['action'])
            ->make(true);
    }

    /**
     * Fungsi untuk menampilkan Form Tambah Penduduk
     */
    public function create()
    {
        $penduduk = Warga::orderBy('created_at', 'DESC')->get();
        $agama = RefAgama::where('active', 1)->get();
        $status_perkawinan = RefStatusPerkawinan::where('active', 1)->get();
        $jabatan_pkk = RefJabatanPKK::where('active', 1)->get();
        $jenis_akseptor_kb = RefJenisAkseptorKB::where('active', 1)->get();
        $jenis_koperasi = RefJenisKoperasi::where('active', 1)->get();
        $jenis_usaha_up2k = RefJenisUsahaUP2K::where('active', 1)->get();
        $jenjang_pendidikan = RefJenjangPendidikan::where('active', 1)->get();
        $pekerjaan = RefPekerjaan::where('active', 1)->get();
        $peran_keluarga = RefPeranKeluarga::where('active', 1)->get();
        $status_keluarga = RefStatusKeluarga::where('active', 1)->get();
        $jenis_kelompok_belajar = RefJenisKelompokBelajar::where('active', 1)->get();
        $kegiatan_penduduk = RefKegiatanPenduduk::where('active', 1)->get();
        $kebutuhan_khusus = RefKebutuhanKhusus::where('active', 1)->get();
        $nama_desa = SettingDesa::where('key', 'nama_desa')->first();
        $kecamatan = SettingDesa::where('key', 'kecamatan')->first();
        $kabupaten = SettingDesa::where('key', 'kabupaten')->first();
        $provinsi = SettingDesa::where('key', 'provinsi')->first();


        return view('penduduk.create', compact(
            'penduduk',
            'agama',
            'status_perkawinan',
            'jabatan_pkk',
            'jenis_akseptor_kb',
            'jenis_koperasi',
            'jenis_usaha_up2k',
            'jenjang_pendidikan',
            'pekerjaan',
            'peran_keluarga',
            'status_keluarga',
            'jenis_kelompok_belajar',
            'kegiatan_penduduk',
            'nama_desa',
            'kecamatan',
            'kabupaten',
            'provinsi',
            'kebutuhan_khusus'
        ));
    }

    /**
     * Fungsi untuk menyimpan data penduduk baru.
     */
    public function store(Request $request)
    {
        try {
            $kode_desa = SettingDesa::where('key', 'kode_desa')->first();
            $penduduk = new Warga();
            $penduduk->nik = $request->nik;
            $penduduk->no_registrasi = $request->no_registrasi;
            $penduduk->nama = $request->nama;
            $penduduk->tempat_lahir = $request->tempat_lahir;
            $penduduk->tanggal_lahir = $request->tanggal_lahir;
            $penduduk->jenis_kelamin = $request->jenis_kelamin;
            $penduduk->id_agama = $request->id_agama;
            $penduduk->id_jenjang_pendidikan = $request->id_jenjang_pendidikan;
            $penduduk->id_pekerjaan = $request->id_pekerjaan;
            $penduduk->id_status_perkawinan = $request->id_status_perkawinan;
            $penduduk->id_peran_keluarga = $request->id_peran_keluarga;
            $penduduk->id_status_keluarga = $request->id_status_keluarga;
            $penduduk->alamat = $request->alamat;
            $penduduk->status_akseptor = $request->status_akseptor;
            $penduduk->status_posyandu = $request->status_posyandu;
            $penduduk->status_pbkb = $request->status_pbkb;
            $penduduk->status_tabungan = $request->status_tabungan;
            $penduduk->status_kelompok_belajar = $request->status_kelompok_belajar;
            $penduduk->status_paud = $request->status_paud;
            $penduduk->status_kegiatan_koperasi = $request->status_kegiatan_koperasi;
            $penduduk->id_jabatan_tp_pkk = $request->id_jabatan_tp_pkk;
            $penduduk->id_jenis_akseptor = $request->id_jenis_akseptor;
            $penduduk->frekuensi_posyandu = $request->frekuensi_posyandu;
            $penduduk->satuan_frekuensi_volume = $request->satuan_frekuensi_volume;
            $penduduk->id_jenis_kelompok_belajar = $request->id_jenis_kelompok_belajar;
            $penduduk->id_jenis_koperasi = $request->id_jenis_koperasi;
            $penduduk->status_kebutuhan_khusus = $request->status_kebutuhan_khusus;
            $penduduk->id_kebutuhan_khusus = $request->id_kebutuhan_khusus;
            $penduduk->save();
            return redirect()->route('penduduk.index')->with('success', 'Warga berhasil ditambahkan');
        } catch (Exception $e) {
            return redirect()->route('penduduk.index')->with('error', $e->getMessage());
        }
    }

    /**
     * Fungsi untuk menampilkan detail penduduk.
     */
    public function show($nik)
    {
        $warga = Warga::where('nik', $nik)->first();
        $kegiatan_pkk = RefKegiatanPKK::where('active', 1)->where('jenis_kegiatan', 1)->get();
        $count_kegiatan_pkk = count($kegiatan_pkk);
        $kegiatan_warga = KegiatanWarga::where('id_warga', $nik)->get();

        return view('penduduk.show', compact(
            'warga',
            'kegiatan_pkk',
            'count_kegiatan_pkk',
            'nik',
            'kegiatan_warga'

        ));
    }

    /**
     * Fungsi untuk menampilkan Form Edit Penduduk.
     */
    public function edit($nik)
    {
        $warga = Warga::where('nik', $nik)->first();
        $agama = RefAgama::where('active', 1)->get();
        $status_perkawinan = RefStatusPerkawinan::where('active', 1)->get();
        $jabatan_pkk = RefJabatanPKK::where('active', 1)->get();
        $jenis_akseptor_kb = RefJenisAkseptorKB::where('active', 1)->get();
        $jenis_koperasi = RefJenisKoperasi::where('active', 1)->get();
        $jenis_usaha_up2k = RefJenisUsahaUP2K::where('active', 1)->get();
        $jenjang_pendidikan = RefJenjangPendidikan::where('active', 1)->get();
        $pekerjaan = RefPekerjaan::where('active', 1)->get();
        $peran_keluarga = RefPeranKeluarga::where('active', 1)->get();
        $status_keluarga = RefStatusKeluarga::where('active', 1)->get();
        $jenis_kelompok_belajar = RefJenisKelompokBelajar::where('active', 1)->get();
        $kegiatan_penduduk = RefKegiatanPenduduk::where('active', 1)->get();
        $kebutuhan_khusus = RefKebutuhanKhusus::where('active', 1)->get();
        $nama_desa = SettingDesa::where('key', 'nama_desa')->first();
        $kecamatan = SettingDesa::where('key', 'kecamatan')->first();
        $kabupaten = SettingDesa::where('key', 'kabupaten')->first();
        $provinsi = SettingDesa::where('key', 'provinsi')->first();
        return view('penduduk.edit', compact(
            'warga',
            'agama',
            'status_perkawinan',
            'jabatan_pkk',
            'jenis_akseptor_kb',
            'jenis_koperasi',
            'jenis_usaha_up2k',
            'jenjang_pendidikan',
            'pekerjaan',
            'peran_keluarga',
            'status_keluarga',
            'jenis_kelompok_belajar',
            'kegiatan_penduduk',
            'nama_desa',
            'kecamatan',
            'kabupaten',
            'provinsi',
            'kebutuhan_khusus',
            'nik'
        ));
    }

    /**
     * Fungsi untuk mengupdate data penduduk.
     */
    public function update(Request $request, $nik)
    {
        try {

            $penduduk = Warga::where('nik', $nik)->first();
            $penduduk->nik = $request->nik;
            $penduduk->no_registrasi = $request->no_registrasi;
            $penduduk->nama = $request->nama;
            $penduduk->tempat_lahir = $request->tempat_lahir;
            $penduduk->tanggal_lahir = $request->tanggal_lahir;
            $penduduk->jenis_kelamin = $request->jenis_kelamin;
            $penduduk->id_agama = $request->id_agama;
            $penduduk->id_jenjang_pendidikan = $request->id_jenjang_pendidikan;
            $penduduk->id_pekerjaan = $request->id_pekerjaan;
            $penduduk->id_status_perkawinan = $request->id_status_perkawinan;
            $penduduk->id_peran_keluarga = $request->id_peran_keluarga;
            $penduduk->id_status_keluarga = $request->id_status_keluarga;
            $penduduk->alamat = $request->alamat;
            $penduduk->status_akseptor = $request->status_akseptor;
            $penduduk->status_posyandu = $request->status_posyandu;
            $penduduk->status_pbkb = $request->status_pbkb;
            $penduduk->status_tabungan = $request->status_tabungan;
            $penduduk->status_kelompok_belajar = $request->status_kelompok_belajar;
            $penduduk->status_paud = $request->status_paud;
            $penduduk->status_kegiatan_koperasi = $request->status_kegiatan_koperasi;
            $penduduk->id_jabatan_tp_pkk = $request->id_jabatan_tp_pkk;
            $penduduk->id_jenis_akseptor = $request->id_jenis_akseptor;
            $penduduk->frekuensi_posyandu = $request->frekuensi_posyandu;
            $penduduk->satuan_frekuensi_volume = $request->satuan_frekuensi_volume;
            $penduduk->id_jenis_kelompok_belajar = $request->id_jenis_kelompok_belajar;
            $penduduk->id_jenis_koperasi = $request->id_jenis_koperasi;
            $penduduk->status_kebutuhan_khusus = $request->status_kebutuhan_khusus;
            $penduduk->id_kebutuhan_khusus = $request->id_kebutuhan_khusus;
            $penduduk->save();
            return redirect()->route('penduduk.index')->with('success', 'Warga berhasil diupdate');
        } catch (Exception $e) {
            return redirect()->route('penduduk.index')->with('error', $e->getMessage());
        }
    }

    /**
     * Fungsi untuk menghapus data penduduk.
     */
    public function destroy($nik)
    {
        Warga::where('nik', $nik)->delete();
        return redirect()->route('penduduk.index')->with('success', 'Warga berhasil dihapus');
    }

    /**
     * Fungsi untuk mencetak/mendownload PDF data warga
     */
    public function printPDF($nik)
    {
        $warga = Warga::with([
            'agama',
            'pekerjaan',
            'pendidikan',
            'statusPerkawinan',
            'peranKeluarga',
            'statusKeluarga',
            'kebutuhanKhusus',
            'jenisKelompokBelajar',
            'jenisKoperasi'
        ])->where('nik', $nik)->first();

        if (!$warga) {
            return redirect()->route('penduduk.index')
                ->with('danger', 'Data warga tidak ditemukan!');
        }

        // Get data desa
        $nama_desa = SettingDesa::where('key', 'nama_desa')->first();
        $kecamatan = SettingDesa::where('key', 'kecamatan')->first();
        $kabupaten = SettingDesa::where('key', 'kabupaten')->first();
        $provinsi = SettingDesa::where('key', 'provinsi')->first();
        $tahun = SettingDesa::where('key', 'tahun')->first();

        // Get kegiatan warga
        $kegiatan_pkk = RefKegiatanPKK::where('active', 1)->where('jenis_kegiatan', 1)->get();
        $kegiatan_warga = KegiatanWarga::where('id_warga', $nik)->get();

        // Map kegiatan yang sudah diikuti
        $kegiatan_map = [];
        foreach ($kegiatan_warga as $kw) {
            $kegiatan_map[$kw->id_kegiatan_pkk] = $kw;
        }

        $data = compact(
            'warga',
            'nama_desa',
            'kecamatan',
            'kabupaten',
            'provinsi',
            'tahun',
            'kegiatan_pkk',
            'kegiatan_map'
        );

        $pdf = Pdf::loadView('penduduk.print-pdf', $data);

        // Set paper size dan orientation
        $pdf->setPaper('A4', 'portrait');

        // Download atau stream
        $filename = 'DATA_WARGA_' . str_replace(' ', '_', $warga->nama) . '_' . $nik . '.pdf';

        return $pdf->download($filename);
        // atau return $pdf->stream($filename); untuk preview di browser
    }
}
