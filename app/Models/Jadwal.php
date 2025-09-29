<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Jadwal extends Model {
  protected $table = 'jadwal';
  protected $primaryKey = 'id_jadwal';
  protected $fillable = ['id_karyawan','id_jam_kerja','tanggal','libur'];

  public function jamKerja(): BelongsTo {
    return $this->belongsTo(JamKerja::class,'id_jam_kerja');
  }

  public function karyawan(): BelongsTo {
    return $this->belongsTo(Karyawan::class,'id_karyawan','id_karyawan');
  }

  public function presensi(): HasOne {
    return $this->hasOne(Presensi::class,'id_jadwal');
  }
}
