<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Izin extends Model
{
    protected $table = 'izin';
    protected $primaryKey = 'id_izin';

    // // kolom yang boleh diisi mass-assignment
    protected $fillable = [
        'id_karyawan',
        'jenis',
        'tanggal_mulai',
        'tanggal_akhir',
        'alasan',
        'bukti_path',
        'status',
    ];

    // // casting tanggal
    protected $casts = [
        'tanggal_mulai' => 'date',
        'tanggal_akhir' => 'date',
    ];

    // // relasi ke karyawan
    public function karyawan(): BelongsTo {
        return $this->belongsTo(Karyawan::class, 'id_karyawan', 'id_karyawan');
    }
}
