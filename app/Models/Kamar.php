<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kamar extends Model
{
    protected $table = 'kamar';
    protected $primaryKey = 'id_kamar';

    protected $fillable = [
        'id_kost',
        'tipe_kamar',
        'ukuran_kamar',
        'harga_sewa',
        'deskripsi_singkat',
        'jumlah_kamar',
        'jumlah_tersedia',
        'waktu_pembaruan',
    ];

    protected $casts = [
        'harga_sewa' => 'decimal:2',
        'waktu_pembaruan' => 'datetime',
    ];

    public function kost()
    {
        return $this->belongsTo(Kost::class, 'id_kost', 'id_kost');
    }

    public function fotos()
    {
        return $this->hasMany(Foto::class, 'id_kamar', 'id_kamar');
    }

    public function fasilitas()
    {
        return $this->belongsToMany(Fasilitas::class, 'kamar_fasilitas', 'id_kamar', 'id_fasilitas');
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class, 'id_kamar', 'id_kamar');
    }

    public function cekKetersediaan(): bool
    {
        return $this->jumlah_tersedia > 0;
    }
}
