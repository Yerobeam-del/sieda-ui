<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class KegiatanWarga extends Model
{
    protected $table = 'tp_pkk_kegiatan_warga';

    protected $primaryKey = 'id';
    public $incrementing = true;

    protected $fillable = ['id_warga', 'id_kegiatan_pkk','status_aktivitas','config_year'];
    protected $nullable = ['id_kegiatan_pkk_detail','keterangan','created_at','updated_at','created_by','updated_by','active'];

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

    public function kegiatanPKK()
    {
        return $this->belongsTo(RefKegiatanPKK::class, 'id_kegiatan_pkk');
    }

    public function kegiatanPKKDetail()
    {
        return $this->belongsTo(RefKegiatanPKKDetail::class, 'id_kegiatan_pkk_detail');
    }

    public function warga()
    {
        return $this->belongsTo(Warga::class, 'nik', 'id_warga');
    }
}
