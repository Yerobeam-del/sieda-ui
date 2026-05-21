<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class RefKegiatanPKKDetail extends Model
{
    protected $table = 'ref_kegiatan_pkk_detail';

    protected $primaryKey = 'id';
    public $incrementing = true;

    protected $fillable = ['id', 'nama','id_kegiatan_pkk'];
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

    public function kegiatanPKK()
    {
        return $this->belongsTo(RefKegiatanPKK::class, 'id_kegiatan_pkk');
    }
}
