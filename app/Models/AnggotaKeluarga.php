<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class AnggotaKeluarga extends Model
{
    protected $table = 'tp_pkk_anggota_keluarga';

    protected $primaryKey = 'no_kk';
    public $incrementing = false;

    protected $fillable = ['no_kk', 'nik'];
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
        return $this->belongsTo(Warga::class, 'nik');
    }
}
