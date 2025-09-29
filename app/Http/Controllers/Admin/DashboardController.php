<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Presensi;
use App\Models\Izin;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Halaman hanya butuh title; angka diambil via fetch() (stats()) agar realtime.
        return view('admin.dashboard', [
            'title' => 'Dashboard',
        ]);
    }

    /**
     * GET /dashboard/stats → JSON angka realtime (dipolling dari Blade)
     */
    public function stats(Request $request)
    {
        $tz    = config('app.timezone', 'Asia/Makassar');
        $today = Carbon::now($tz)->toDateString();

        // Definisi:
        // - Kehadiran Hari Ini: status 'hadir' + 'terlambat' untuk tanggal hari ini
        // - Terlambat: status 'terlambat' untuk hari ini
        // - Tidak Hadir: status 'tidak hadir' untuk hari ini
        // - Izin Pending: semua permohonan izin berstatus 'pending' (global)
        $hadirHariIni = Presensi::whereDate('tanggal', $today)
            ->whereIn('status', ['hadir', 'terlambat'])
            ->count();

        $terlambat = Presensi::whereDate('tanggal', $today)
            ->where('status', 'terlambat')
            ->count();

        $tidakHadir = Presensi::whereDate('tanggal', $today)
            ->where('status', 'tidak hadir')
            ->count();

        $izinPending = Izin::where('status', 'pending')->count();

        return response()->json([
            'date'         => $today,
            'hadir'        => $hadirHariIni,
            'terlambat'    => $terlambat,
            'tidak_hadir'  => $tidakHadir,
            'izin_pending' => $izinPending,
        ]);
    }
}
