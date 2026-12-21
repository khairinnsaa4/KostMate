<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kost extends Model
{
    protected $table = 'kost';
    protected $primaryKey = 'id_kost';

    protected $fillable = [
        'id_pemilik',
        'nama_kost',
        'alamat',
        'kecamatan',
        'deskripsi',
        'tipe_kost',
        'aturan',
        'no_whatsapp',
        'link_google_maps',
        'status_verifikasi',
        'catatan_admin',
        'status_tayang',
    ];

    public function pemilik()
    {
        return $this->belongsTo(Pengguna::class, 'id_pemilik', 'id_pengguna');
    }

    public function kamars()
    {
        return $this->hasMany(Kamar::class, 'id_kost', 'id_kost');
    }

    public function fotos()
    {
        return $this->hasMany(Foto::class, 'id_kost', 'id_kost');
    }

    public function fasilitas()
    {
        return $this->belongsToMany(Fasilitas::class, 'kost_fasilitas', 'id_kost', 'id_fasilitas');
    }

    public function scopeTayang($query)
    {
        return $query->where('status_verifikasi', 'Terverifikasi')
                     ->where('status_tayang', 'Tayang');
    }

    public function getFotoUtamaAttribute()
    {
        return $this->fotos->firstWhere('jenis_foto', 'utama') ?? $this->fotos->first();
    }

    public function getHargaTerendahAttribute()
    {
        return $this->kamars->min('harga_sewa');
    }
}
