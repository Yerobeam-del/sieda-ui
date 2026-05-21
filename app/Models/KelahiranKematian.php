<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class KelahiranKematian extends Model
{
    protected $table = 'rekap_kelahiran_kematian';
    protected $primaryKey = 'id';
    public $incrementing = true;

    protected $fillable = [
        'config_year',
        'bulan',
        'id_dusun',
        'jumlah_rw',
        'jumlah_rt',
        'jumlah_dasawisma',
        'jumlah_ibu_hamil',
        'jumlah_ibu_melahirkan',
        'jumlah_ibu_nifas',
        'jumlah_ibu_meninggal',
        'jumlah_bayi_lahir_laki_laki',
        'jumlah_bayi_lahir_perempuan',
        'jumlah_akte_kelahiran_laki_laki',
        'jumlah_akte_kelahiran_perempuan',
        'jumlah_bayi_meninggal_laki_laki',
        'jumlah_bayi_meninggal_perempuan',
        'jumlah_balita_meninggal_laki_laki',
        'jumlah_balita_meninggal_perempuan',
        'keterangan',
    ];

    protected $nullable = ['created_at','updated_at','created_by','updated_by','active'];

    public $timestamps = true;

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

    public function dusun()
    {
        return $this->belongsTo(RefDusun::class, 'id_dusun');
    }
}