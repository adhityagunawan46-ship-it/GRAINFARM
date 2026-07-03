<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Petani extends Model
{
    protected $table = 'petani';
    protected $primaryKey = 'id_petani';
    public $timestamps = false;
    protected $fillable=[
        'nama_petani',
        'jenis_kelamin',
        'notelp',
        'alamat',
        'lokasi_sawah',
        'luas_lahan'
    ];

    public function panen()
    {
        return $this->hasMany(Panen::class,'id_petani','id_petani');
    }
}