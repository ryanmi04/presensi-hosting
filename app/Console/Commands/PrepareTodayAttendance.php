<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Carbon;
use App\Models\Karyawan;
use App\Models\JamKerja;
use App\Models\Jadwal;
use App\Models\Presensi;

class PrepareTodayAttendance extends Command
{
  protected $signature = 'presensi:prepare-today'; // dijalankan 00:59
  protected $description = 'Generate jadwal & presensi default (tidak hadir) untuk semua karyawan hari ini';

  public function handle(): int
  {
    $tz = config('app.timezone','Asia/Makassar');
    $today = Carbon::now($tz)->toDateString();
    $dow   = Carbon::now($tz)->dayOfWeekIso; // 1=Senin ... 7=Minggu

    // Ambil jam kerja dari seeder
    $jkWeek   = JamKerja::where('nama_jam_kerja','Senin-Kamis 08-16')->first();
    $jkFriday = JamKerja::where('nama_jam_kerja','Jumat 08-15')->first();

    if(!$jkWeek || !$jkFriday){
      $this->error('JamKerja belum tersedia. Jalankan JamKerjaSeeder.');
      return self::FAILURE;
    }

    $isWeekend = in_array($dow, [6,7]); // Sabtu/Minggu
    $isFriday  = $dow === 5;

    $karyawans = Karyawan::all();
    foreach ($karyawans as $kr) {
      // Pilih jam_kerja sesuai hari
      $libur = $isWeekend;
      $idJamKerja = $libur ? $jkWeek->id_jam_kerja : ($isFriday ? $jkFriday->id_jam_kerja : $jkWeek->id_jam_kerja);

      // 1) Buat/ambil jadwal hari ini
      $jadwal = Jadwal::firstOrCreate(
        ['id_karyawan'=>$kr->id_karyawan,'tanggal'=>$today],
        ['id_jam_kerja'=>$idJamKerja,'libur'=>$libur]
      );

      // 2) Buat/ambil presensi default (status "tidak hadir")
      Presensi::firstOrCreate(
        ['id_karyawan'=>$kr->id_karyawan,'tanggal'=>$today],
        ['id_jadwal'=>$jadwal->id_jadwal,'status'=>'tidak hadir']
      );
    }

    $this->info("Disiapkan presensi & jadwal untuk {$today}.");
    return self::SUCCESS;
  }
}
