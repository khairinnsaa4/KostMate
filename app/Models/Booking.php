<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $table = 'booking';
    protected $primaryKey = 'id_booking';

    protected $fillable = [
        'id_mahasiswa',
        'id_kamar',
        'waktu_booking',
        'tanggal_masuk',
        'durasi_sewa',
        'nama_penyewa',
        'no_hp_penyewa',
        'status_booking',
    ];

    protected $casts = [
        'waktu_booking' => 'datetime',
        'tanggal_masuk' => 'date',
    ];

    public function mahasiswa()
    {
        return $this->belongsTo(Pengguna::class, 'id_mahasiswa', 'id_pengguna');
    }

    public function kamar()
    {
        return $this->belongsTo(Kamar::class, 'id_kamar', 'id_kamar');
    }
}
