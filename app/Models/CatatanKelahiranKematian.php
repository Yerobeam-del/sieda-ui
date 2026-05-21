<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class CatatanKelahiranKematian extends Model
{
    //
    protected $table = 'tp_pkk_catatan_kelahiran_kematian';

    protected $primaryKey = 'id';
    public $incrementing = true;

    protected $fillable = ['id', 'bulan', 'tahun','id_kelompok_dasawisma','status_catatan_kelahiran','status_catatan_kematian'];
    protected $nullable = ['id_warga_ibu','id_warga_suami','id_status_reproduksi','kelahiran_nama_bayi','kelahiran_jenis_kelamin','kelahiran_tanggal','kelahiran_status_akte','kematian_status','kematian_nama'
    ,'kematian_jenis_kelamin','kematian_tanggal','kematian_sebab','keterangan','created_at','updated_at','created_by','updated_by','active'];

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

    public function wargaIbu()
    {
        return $this->belongsTo(Warga::class, 'id_warga_ibu','nik');
    }

    public function wargaSuami()
    {
        return $this->belongsTo(Warga::class, 'id_warga_suami','nik');
    }

    public function statusReproduksi()
    {
        return $this->belongsTo(RefStatusReproduksi::class, 'id_status_reproduksi','id');
    }

    
}
