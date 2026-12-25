<?php

namespace App\Models;

use App\Services\KostPhotoStorage;
use Illuminate\Database\Eloquent\Model;

class Foto extends Model
{
    protected $table = 'foto';

    protected $primaryKey = 'id_foto';

    protected $fillable = [
        'id_kost',
        'id_kamar',
        'jenis_foto',
        'nama_file',
        'keterangan',
    ];

    public function kost()
    {
        return $this->belongsTo(Kost::class, 'id_kost', 'id_kost');
    }

    public function kamar()
    {
        return $this->belongsTo(Kamar::class, 'id_kamar', 'id_kamar');
    }

    public function getUrlAttribute(): string
    {
        if (str_starts_with($this->nama_file, 'cloudinary://')) {
            return KostPhotoStorage::deliveryUrl($this->nama_file);
        }

        if (str_starts_with($this->nama_file, 'http')) {
            return $this->nama_file;
        }

        return asset('storage/'.$this->nama_file);
    }
}
