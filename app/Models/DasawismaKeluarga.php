<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class DasawismaKeluarga extends Model
{
    protected $table = 'tp_pkk_dasawisma_keluarga';

    protected $primaryKey = 'no_kk';
    public $incrementing = false;

    protected $fillable = ['no_kk', 'jumlah_kk','jumlah_balita', 'jumlah_pus', 'jumlah_wus','jumlah_buta','jumlah_ibu_hamil','jumlah_ibu_menyusui',
                        'jumlah_lansia','makanan_pokok','status_jamban','jumlah_gizi_kurang','jumlah_gizi_buruk','jumlah_stunting','jumlah_disabilitas',
                        'id_sumber_air','status_tempat_pembuangan_sampah', 'status_saluran_pembuangan', 'status_sticker_p4k','kriteria_rumah',
                        'status_aktifitas_up2k','status_aktifitas_kukl','config_year'];
    protected $nullable = ['jumlah_jamban','id_jenis_makanan_pokok','id_jenis_usaha_up2k','created_at','updated_at','created_by','updated_by','active'];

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

    public function sumberAir()
    {
        return $this->belongsTo(RefSumberAir::class, 'id_sumber_air');
    }

    public function makananPokok()
    {
        return $this->belongsTo(RefJenisMakananPokok::class, 'id_jenis_makanan_pokok');
    }

    public function jenisUsahaUP2K()
    {
        return $this->belongsTo(RefJenisUsahaUP2K::class, 'id_jenis_usaha_up2k');
    }

    
    
}
