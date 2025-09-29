<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Carbon;
use App\Models\Presensi;

class FinalizeTodayAttendance extends Command
{
  protected $signature = 'presensi:finalize-today'; // dijalankan 23:59
  protected $description = 'Tandai catatan "Tidak absen pulang" jika jam_pulang masih kosong di akhir hari';

  public function handle(): int
  {
    $tz = config('app.timezone','Asia/Makassar');
    $today = Carbon::now($tz)->toDateString();

    // Kriteria: sudah check-in tapi belum check-out
    $affected = Presensi::whereDate('tanggal', $today)
      ->whereNotNull('jam_masuk')
      ->whereNull('jam_pulang')
      ->update(['catatan' => 'Tidak absen pulang']);

    $this->info("Finalisasi {$today}: {$affected} baris ditandai 'Tidak absen pulang'.");
    return self::SUCCESS;
  }
}
