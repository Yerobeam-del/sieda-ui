<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use App\Models\RefAgama;
use App\Models\RefPekerjaan;
use App\Models\RefJenjangPendidikan;

class Warga extends Model
{
    protected $table = 'tp_pkk_warga';

    protected $primaryKey = 'nik';
    public $incrementing = false;

    protected $fillable = [
        'nik',
        'no_registrasi',
        'nama',
        'tempat_lahir',
        'tanggal_lahir',
        'jenis_kelamin',
        'id_agama',
        'id_jenjang_pendidikan',
        'id_pekerjaan',
        'id_status_perkawinan',
        'no_hp',
        'id_peran_keluarga',
        'id_status_keluarga',
        'alamat',
        'status_akseptor',
        'status_posyandu',
        'status_pbkb',
        'status_tabungan',
        'status_kelompok_belajar',
        'status_paud',
        'status_kegiatan_koperasi',
        'status_kebutuhan_khusus',
        'id_jabatan_tp_pkk'
    ];
    protected $nullable = ['tanggal_pengisian', 'id_jenis_akseptor', 'frekuensi_posyandu', 'satuan_frekuensi_volume', 'id_jenis_kelompok_belajar', 'id_jenis_koperasi', 'id_kebutuhan_khusus', 'created_at', 'updated_at', 'created_by', 'updated_by', 'active'];

    public static function boot()
    {
        parent::boot();
        static::creating(function ($model) {
            $user = Auth::user();
            $model->created_by = $user->id;
            $model->updated_by = $user->id;
        });
        static::updating(function ($model) {
            $user = Auth::user();
            $model->updated_by = $user->id;
        });
    }

    public function agama()
    {
        return $this->belongsTo(RefAgama::class, 'id_agama');
    }

    public function pekerjaan()
    {
        return $this->belongsTo(RefPekerjaan::class, 'id_pekerjaan');
    }

    public function pendidikan()
    {
        return $this->belongsTo(RefJenjangPendidikan::class, 'id_jenjang_pendidikan');
    }
    public function statusPerkawinan()
    {
        return $this->belongsTo(RefStatusPerkawinan::class, 'id_status_perkawinan');
    }
    public function peranKeluarga()
    {
        return $this->belongsTo(RefPeranKeluarga::class, 'id_peran_keluarga');
    }
    public function statusKeluarga()
    {
        return $this->belongsTo(RefStatusKeluarga::class, 'id_status_keluarga');
    }
    public function kebutuhanKhusus()
    {
        return $this->belongsTo(RefKebutuhanKhusus::class, 'id_kebutuhan_khusus');
    }
    public function jenisKelompokBelajar()
    {
        return $this->belongsTo(RefJenisKelompokBelajar::class, 'id_jenis_kelompok_belajar');
    }
    public function jenisKoperasi()
    {
        return $this->belongsTo(RefJenisKoperasi::class, 'id_jenis_koperasi');
    }

    public function kegiatanWarga()
    {
        return $this->hasMany(KegiatanWarga::class, 'id_warga', 'nik');
    }

    public function catatanKelahiranKematian()
    {
        return $this->belongsTo(CatatanKelahiranKematian::class, 'id_warga_ibu', 'nik');
    }
    public function jenisAkseptor()
    {
        return $this->belongsTo(RefJenisAkseptorKB::class, 'id_jenis_akseptor');
    }
}
