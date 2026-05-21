<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class GroupDasawisma extends Model
{
    protected $table = 'tp_pkk_group_dasawisma';

    protected $primaryKey = 'id';
    public $incrementing = true;

    protected $fillable = ['nama','id_dusun','config_year'];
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
        return $this->belongsTo(Warga::class, 'kader');
    }
    public function dusun()
    {
        return $this->belongsTo(RefDusun::class, 'id_dusun');
    }
}
