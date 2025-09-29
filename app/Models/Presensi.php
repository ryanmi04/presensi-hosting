<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Presensi extends Model {
  protected $table = 'presensi';
  protected $primaryKey = 'id_presensi';
  protected $fillable = [
    'id_karyawan','id_jadwal','tanggal',
    'jam_masuk','jam_pulang','status','catatan',
    'foto_masuk','foto_pulang','ip_address'
  ];
  protected $casts = [
    'tanggal'    => 'date',
    'jam_masuk'  => 'datetime',
    'jam_pulang' => 'datetime',
  ];

  public function karyawan(): BelongsTo {
    return $this->belongsTo(Karyawan::class,'id_karyawan','id_karyawan');
  }

  public function jadwal(): BelongsTo {
    return $this->belongsTo(Jadwal::class,'id_jadwal');
  }

  public function getRouteKeyName(): string {
    return 'id_presensi';
  }
  
}
