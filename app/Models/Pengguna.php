<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Pengguna extends Authenticatable
{
    use Notifiable;

    protected $table = 'pengguna';
    protected $primaryKey = 'id_pengguna';

    protected $fillable = [
        'nama',
        'email',
        'no_hp',
        'foto_profil',
        'password_hash',
        'peran',
        'status_akun',
    ];

    protected $hidden = [
        'password_hash',
        'remember_token',
    ];

    public function getAuthPassword(): string
    {
        return $this->password_hash;
    }

    public function kosts()
    {
        return $this->hasMany(Kost::class, 'id_pemilik', 'id_pengguna');
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class, 'id_mahasiswa', 'id_pengguna');
    }

    public function isAdmin(): bool
    {
        return $this->peran === 'admin';
    }

    public function isPemilik(): bool
    {
        return $this->peran === 'pemilik';
    }

    public function isMahasiswa(): bool
    {
        return $this->peran === 'mahasiswa';
    }
}
