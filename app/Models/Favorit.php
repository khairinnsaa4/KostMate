<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Favorit extends Model
{
    protected $table = 'favorits';
    protected $primaryKey = 'id_favorit';

    protected $fillable = [
        'id_mahasiswa',
        'id_kost',
    ];

    public function mahasiswa()
    {
        return $this->belongsTo(Pengguna::class, 'id_mahasiswa', 'id_pengguna');
    }

    public function kost()
    {
        return $this->belongsTo(Kost::class, 'id_kost', 'id_kost');
    }
}
