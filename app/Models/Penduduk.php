<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use App\Models\RefAgama;
use App\Models\RefPekerjaan;
use App\Models\RefJenjangPendidikan;

class Penduduk extends Model
{
    protected $table = 'tp_pkk_warga';

    protected $primaryKey = 'nik';
    public $incrementing = false;

    protected $fillable = ['nik','no_registrasi','nama', 'tempat_lahir', 'tanggal_lahir', 'jenis_kelamin','id_agama', 'id_jenjang_pendidikan', 'id_pekerjaan','id_status_perkawinan' ,'no_hp',
    'id_peran_keluarga','id_status_keluarga','alamat','status_akseptor','status_posyandu','status_pbkb','status_tabungan','status_kelompok_belajar','status_paud','status_kegiatan_koperasi','tanggal_pengisian','status_kebutuhan_khusus',
    ];
    protected $nullable = ['id_jabatan_tp_pkk','id_jenis_akseptor','frekuensi_posyandu','satuan_frekuensi_volume','id_jenis_kelompok_belajar','id_jenis_koperasi','id_kebutuhan_khusus','created_at','updated_at','created_by','updated_by','active'];

    public static function boot()
    {
        parent::boot();
        static::creating(function($model)
        {
            $user = Auth::user();           
            $model->created_by = $user->id;
            $model->updated_by = $user->id;
        });
        static::updating(function($model)
        {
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

    
}
