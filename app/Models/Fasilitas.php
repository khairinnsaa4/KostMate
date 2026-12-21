<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Fasilitas extends Model
{
    protected $table = 'fasilitas';
    protected $primaryKey = 'id_fasilitas';

    protected $fillable = [
        'nama_fasilitas',
    ];

    public function kosts()
    {
        return $this->belongsToMany(Kost::class, 'kost_fasilitas', 'id_fasilitas', 'id_kost');
    }

    public function kamars()
    {
        return $this->belongsToMany(Kamar::class, 'kamar_fasilitas', 'id_fasilitas', 'id_kamar');
    }
}
