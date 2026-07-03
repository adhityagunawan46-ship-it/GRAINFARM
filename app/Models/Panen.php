<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Panen extends Model
{
    protected $table='panen';
    protected $primaryKey='id_panen';
    public $timestamps=false;

    protected $fillable=[
        'id_petani',
        'periode_panen',
        'varietas_padi',
        'tgl_tanam',
        'estimasi_panen',
        'tgl_panen',
        'hasil_panen',
        'status_panen',
        'harga_gabah'
    ];

    public function petani()
    {
        return $this->belongsTo(Petani::class,'id_petani','id_petani');
    }
}