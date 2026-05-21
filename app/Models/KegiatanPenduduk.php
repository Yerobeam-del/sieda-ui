<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Auth;


class KegiatanPenduduk extends Model
{
    protected $table = 'tp_pkk_kegiatan_penduduk';

    protected $primaryKey = 'id';
    public $incrementing = true;

    protected $fillable = ['id', 'id_penduduk', 'id_kegiatan_penduduk','status_aktivitas'];
    protected $nullable = ['keterangan','created_at','updated_at','created_by','updated_by','active'];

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

    public function warga()
    {
        return $this->belongsTo(Warga::class, 'id_penduduk');
    }
    public function kegiatanPenduduk()
    {
        return $this->belongsTo(RefKegiatanPenduduk::class, 'id_kegiatan_penduduk');
    }
}
