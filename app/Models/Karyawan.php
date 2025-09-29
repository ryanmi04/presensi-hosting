<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Karyawan extends Authenticatable
{
    use HasFactory, Notifiable;

    // Tabel & PK kustom
    protected $table = 'karyawan';
    protected $primaryKey = 'id_karyawan';
    public $incrementing = true;
    protected $keyType = 'int';

    // Mass assignment (tanpa 'nip' & tanpa 'remember_token')
    protected $fillable = [
        'nik','nama','alamat','email','password','divisi','jabatan','foto','role',
    ];

    // Sembunyikan sensitif
    protected $hidden = ['password','remember_token'];

    // Otomatis hash password saat diset (Laravel 10+)
    protected $casts = [
        'password' => 'hashed',
    ];

    // Relasi
    public function jadwal(): HasMany
    {
        return $this->hasMany(Jadwal::class, 'id_karyawan');
    }

    public function presensi(): HasMany
    {
        return $this->hasMany(Presensi::class, 'id_karyawan');
    }
}
