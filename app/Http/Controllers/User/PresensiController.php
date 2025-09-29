<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Presensi;
use App\Support\AttendanceWindow;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class PresensiController extends Controller
{
    // // Ambil id_karyawan dari user login
    private function currentKaryawanId(): ?int {
        return optional(Auth::user())->id_karyawan;
    }

    // // API status tombol hari ini (Dipakai UI user)
    public function statusToday() {
        $idK = $this->currentKaryawanId(); abort_unless($idK, 403);
        $a   = AttendanceWindow::todayAvailability($idK);

        $meta = $a['meta'] ?? [];
        $checkinOpen  = isset($meta['checkinOpen']) && $meta['checkinOpen'] instanceof Carbon
                        ? $meta['checkinOpen']->format('H:i') : null;
        $jamMasuk     = isset($meta['jam_masuk']) && $meta['jam_masuk'] instanceof Carbon
                        ? $meta['jam_masuk']->format('H:i') : null;

        return response()->json([
            'checkin_enabled'  => (bool)($a['checkin'] ?? false),
            'checkout_enabled' => (bool)($a['checkout'] ?? false),
            'meta' => [
                'checkin_open'   => $checkinOpen,
                'checkin_close'  => $jamMasuk,
                'checkout_open'  => $jamMasuk,
                'checkout_close' => '23:59',
            ],
        ]);
    }

    // // POST /presensi/check-in (foto wajib) — simpan privat
    public function checkIn(Request $r) {
        $tz  = 'Asia/Makassar';
        $now = Carbon::now($tz);
        $tgl = $now->toDateString();

        $idK = $this->currentKaryawanId(); abort_unless($idK, 403);

        // // VALIDASI: file gambar max 10MB
        $r->validate([
            'foto_masuk' => ['required','file','image','mimes:jpg,jpeg,png,heic,heif','max:10240'],
        ]);

        // // Cek window absen masuk
        $a = AttendanceWindow::todayAvailability($idK);
        if (!($a['checkin'] ?? false)) {
            return back()->with('error', 'Di luar waktu absen masuk.');
        }

        // // Buat/ambil record presensi
        $abs = Presensi::firstOrCreate(
            ['id_karyawan' => $idK, 'tanggal' => $tgl],
            ['id_jadwal'   => $a['meta']['id_jadwal'] ?? null, 'status' => 'hadir']
        );
        if ($abs->jam_masuk) {
            return back()->with('error','Sudah absen masuk.');
        }

        // // SIMPAN FILE privat (storage/app/...)
        $path = $r->file('foto_masuk')->store('presensi_private/foto_masuk/'.$tgl, 'local');

        // // Tentukan status hadir/terlambat
        $checkinOpen = $a['meta']['checkinOpen'] ?? null;
        $status = ($checkinOpen instanceof Carbon && $now->gt($checkinOpen)) ? 'terlambat' : 'hadir';

        // // Update presensi
        $abs->update([
            'jam_masuk'  => $now,
            'status'     => $status,
            'ip_address' => $r->ip(),
            'foto_masuk' => $path,
        ]);

        return back()->with('success','Absen masuk tersimpan.');
    }

    // // POST /presensi/check-out (foto wajib) — simpan privat
    public function checkOut(Request $r) {
        $tz  = 'Asia/Makassar';
        $now = Carbon::now($tz);
        $tgl = $now->toDateString();

        $idK = $this->currentKaryawanId(); abort_unless($idK, 403);

        // // VALIDASI
        $r->validate([
            'foto_pulang' => ['required','file','image','mimes:jpg,jpeg,png,heic,heif','max:10240'],
        ]);

        // // Cek window absen pulang
        $a = AttendanceWindow::todayAvailability($idK);
        if (!($a['checkout'] ?? false)) {
            return back()->with('error','Di luar waktu absen pulang.');
        }

        // // Ambil presensi hari ini
        $abs = Presensi::where('id_karyawan',$idK)->whereDate('tanggal',$tgl)->first();
        if (!$abs || !$abs->jam_masuk) return back()->with('error','Belum absen masuk.');
        if ($abs->jam_pulang)         return back()->with('error','Sudah absen pulang.');

        // // SIMPAN FILE privat
        $path = $r->file('foto_pulang')->store('presensi_private/foto_pulang/'.$tgl, 'local');

        // // Update presensi
        $abs->update([
            'jam_pulang'  => $now,
            'ip_address'  => $r->ip(),
            'foto_pulang' => $path,
        ]);

        return back()->with('success','Absen pulang tersimpan.');
    }


}
