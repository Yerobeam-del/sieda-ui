<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use App\Models\Warga;

class Keluarga extends Model
{
    protected $table = 'tp_pkk_keluarga';

    protected $primaryKey = 'no_kk';
    public $incrementing = false;

    protected $fillable = ['no_kk', 'id_kepala_keluarga', 'id_kelompok_dasawisma','desa_id','config_year'];
    protected $nullable = ['created_at','updated_at','created_by','updated_by','active'];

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
        return $this->belongsTo(Warga::class, 'id_kepala_keluarga');
    }
    public function kelompokDasawisma()
    {
        return $this->belongsTo(GroupDasawisma::class, 'id_kelompok_dasawisma');
    }

    public function dasawismaKeluarga()
    {
        return $this->belongsTo(DasawismaKeluarga::class, 'no_kk');
    }

    public function anggotaKeluarga()
    {
        return $this->hasMany(AnggotaKeluarga::class, 'no_kk', 'no_kk');
    }

    // Relationship ke warga (kepala keluarga/suami)
    public function suami()
    {
        return $this->belongsTo(Warga::class, 'nik', 'nik')
                ->where('id_status_keluarga', 2); // Tambahkan kondisi status
    }

    // Relationship khusus untuk istri (status 1)
    public function istri()
    {
        return $this->hasOneThrough(
            Warga::class,
            AnggotaKeluarga::class,
            'no_kk', // Foreign key on anggota_keluarga
            'nik',   // Foreign key on warga  
            'no_kk', // Local key on keluarga
            'nik'    // Local key on anggota_keluarga
        )->where('warga.id_status_keluarga', 1);
    }
}
