<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\JamKerja;

class JamKerjaSeeder extends Seeder {
  public function run(): void {
    // Senin–Kamis 08–16
    JamKerja::firstOrCreate(
      ['nama_jam_kerja' => 'Senin-Kamis 08-16'],
      [
        'jam_masuk' => '08:00:00',
        'jam_pulang'=> '16:00:00',
        'masuk_buka_sebelum' => 60, // buka 1 jam sebelum
      ]
    );

    // Jumat 08–15
    JamKerja::firstOrCreate(
      ['nama_jam_kerja' => 'Jumat 08-15'],
      [
        'jam_masuk' => '08:00:00',
        'jam_pulang'=> '15:00:00',
        'masuk_buka_sebelum' => 60,
      ]
    );
  }
}
