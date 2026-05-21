<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RefLayanan extends Model
{
    protected $table = 'ref_layanan';

    protected $primaryKey = 'id';
    public $incrementing = true;

    protected $fillable = ['id', 'name'];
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
}
