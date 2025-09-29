<?php

namespace App\Support;

use App\Models\Jadwal;
use Carbon\Carbon;

class AttendanceWindow {

  // Hitung ketersediaan check-in/out untuk HARI INI
  public static function todayAvailability(int $idKaryawan, string $tz='Asia/Makassar'): array {
    $now = Carbon::now($tz);                // waktu saat ini (WITA)
    $tgl = $now->toDateString();            // tanggal hari ini

    // Ambil jadwal hari ini, libur=false, beserta jam kerja
    $jadwal = Jadwal::with('jamKerja')
      ->where('id_karyawan',$idKaryawan)
      ->whereDate('tanggal',$tgl)
      ->where('libur',false)
      ->first();

    if(!$jadwal || !$jadwal->jamKerja) {
      // Jika tidak ada jadwal atau libur → tombol mati
      return ['checkin'=>false,'checkout'=>false,'meta'=>[]];
    }

    $jk = $jadwal->jamKerja;

    // Anchor waktu (mis. 08:00 → 16:00 / 15:00 di Jumat)
    $start = Carbon::parse("$tgl {$jk->jam_masuk}", $tz);
    $end   = Carbon::parse("$tgl {$jk->jam_pulang}", $tz);
    if($end->lte($start)) $end->addDay(); // jaga-jaga shift lintas hari (tidak dipakai disini)

    // Window check-in
    $checkinOpen   = $start->copy()->subMinutes(60); // buka 1 jam sebelum (07:00)
    $checkinClose  = $end->copy();                   // tutup saat jam pulang (16:00/15:00)

    // Telat jika lewat 09:00 (1 jam setelah jam_masuk)
    $lateThreshold = $start->copy()->addMinutes(60); // 09:00

    // Window check-out
    $checkoutOpen  = $end->copy();                  // buka pas jam pulang
    $checkoutClose = $end->copy()->endOfDay();      // tutup 23:59:59

    return [
      'checkin'  => $now->between($checkinOpen,$checkinClose,true),
      'checkout' => $now->between($checkoutOpen,$checkoutClose,true),
      'meta' => [
        'tgl'           => $tgl,
        'id_jadwal'     => $jadwal->id_jadwal,
        'jam_masuk'     => $start,
        'jam_pulang'    => $end,
        'checkinOpen'   => $checkinOpen,
        'checkinClose'  => $checkinClose,
        'checkoutOpen'  => $checkoutOpen,
        'checkoutClose' => $checkoutClose,
        'lateThreshold' => $lateThreshold,
      ],
    ];
  }
}
