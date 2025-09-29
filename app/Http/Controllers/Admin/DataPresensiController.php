<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Carbon\Carbon;
use App\Models\Presensi;

class DataPresensiController extends Controller
{
    public function index(Request $request)
    {
        $mode = $request->query('mode', 'harian'); // harian|bulanan|tahunan

        $tz = config('app.timezone', 'Asia/Makassar');
        $today = Carbon::now($tz)->toDateString();

        // tentukan rentang tanggal [start, end]
        if ($mode === 'bulanan') {
            $month = $request->query('month');
            $start = $month ? Carbon::parse($month . '-01', $tz)->startOfMonth() : Carbon::now($tz)->startOfMonth();
            $end   = (clone $start)->endOfMonth();
        } elseif ($mode === 'tahunan') {
            $year  = $request->query('year');
            $start = $year ? Carbon::createFromDate($year, 1, 1, $tz)->startOfYear() : Carbon::now($tz)->startOfYear();
            $end   = (clone $start)->endOfYear();
        } else {
            $date  = $request->query('date', $today);
            $start = Carbon::parse($date, $tz)->startOfDay();
            $end   = Carbon::parse($date, $tz)->endOfDay();
        }

        // base query
        $query = Presensi::with('karyawan')
            ->whereBetween('tanggal', [$start->toDateString(), $end->toDateString()]);

        // filter pencarian (nama/divisi/jabatan/status/tanggal/catatan)
        $q = trim((string) $request->query('q', ''));
        if ($q !== '') {
            $query->where(function ($w) use ($q) {
                $w->whereHas('karyawan', function ($k) use ($q) {
                    $k->where('nama', 'like', "%{$q}%")
                      ->orWhere('divisi', 'like', "%{$q}%")
                      ->orWhere('jabatan', 'like', "%{$q}%");
                })
                ->orWhere('status',  'like', "%{$q}%")
                ->orWhere('tanggal', 'like', "%{$q}%")
                ->orWhere('catatan', 'like', "%{$q}%");
            });
        }

        $items = $query->orderBy('tanggal', 'desc')
            ->orderBy('id_karyawan')
            ->get();

        return view('admin.data_presensi', [
            'title'         => 'Presensi',
            'mode'          => $mode,
            'items'         => $items,
            'current_date'  => $mode === 'harian'  ? $start->toDateString() : null,
            'current_month' => $mode === 'bulanan' ? $start->format('Y-m')   : null,
            'current_year'  => $mode === 'tahunan' ? $start->format('Y')     : null,
        ]);
    }

    public function updateStatus(Request $request, Presensi $presensi)
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(['hadir', 'tidak hadir', 'izin', 'sakit'])],
        ]);

        $presensi->update(['status' => $data['status']]);

        return back()->with('success', 'Status kehadiran diperbarui.');
    }

    // STREAM FOTO PRIVAT: /admin/data-presensi/{presensi}/foto/{jenis}
    public function showPhoto(Presensi $presensi, string $jenis)
    {
        $col  = $jenis === 'masuk' ? 'foto_masuk' : 'foto_pulang';
        $path = $presensi->{$col};

        abort_unless($path, 404, 'Foto tidak tersedia.');
        if (!Storage::disk('local')->exists($path)) {
            abort(404, 'Berkas tidak ditemukan.');
        }

        $absolute = storage_path('app/private/' . $path);

        $mime = function_exists('mime_content_type')
            ? (mime_content_type($absolute) ?: 'application/octet-stream')
            : 'application/octet-stream';

        return response()->file($absolute, [
            'Content-Type'        => $mime,
            'Content-Disposition' => 'inline; filename="' . basename($absolute) . '"',
            'Cache-Control'       => 'private, max-age=0, no-store, no-cache, must-revalidate',
        ]);
    }

    // EXPORT CSV: /admin/data-presensi/export
    public function export(Request $request): StreamedResponse
    {
        $mode = $request->query('mode', 'harian');
        $tz   = config('app.timezone', 'Asia/Makassar');
        $today = Carbon::now($tz)->toDateString();

        // Tentukan rentang waktu
        if ($mode === 'bulanan') {
            $month = $request->query('month');
            $start = $month ? Carbon::parse($month . '-01', $tz)->startOfMonth() : Carbon::now($tz)->startOfMonth();
            $end   = (clone $start)->endOfMonth();
            $label = 'bulanan_' . $start->format('Y-m');
        } elseif ($mode === 'tahunan') {
            $year  = $request->query('year');
            $start = $year ? Carbon::createFromDate($year, 1, 1, $tz)->startOfYear() : Carbon::now($tz)->startOfYear();
            $end   = (clone $start)->endOfYear();
            $label = 'tahunan_' . $start->format('Y');
        } else {
            $date  = $request->query('date', $today);
            $start = Carbon::parse($date, $tz)->startOfDay();
            $end   = Carbon::parse($date, $tz)->endOfDay();
            $label = 'harian_' . $start->toDateString();
        }

        // Query sama seperti index()
        $query = Presensi::with('karyawan')
            ->whereBetween('tanggal', [$start->toDateString(), $end->toDateString()]);

        $q = trim((string) $request->query('q', ''));
        if ($q !== '') {
            $query->where(function ($w) use ($q) {
                $w->whereHas('karyawan', function ($k) use ($q) {
                    $k->where('nama', 'like', "%{$q}%")
                      ->orWhere('divisi', 'like', "%{$q}%")
                      ->orWhere('jabatan', 'like', "%{$q}%");
                })
                ->orWhere('status',  'like', "%{$q}%")
                ->orWhere('tanggal', 'like', "%{$q}%")
                ->orWhere('catatan', 'like', "%{$q}%");
            });
        }

        $items = $query->orderBy('tanggal', 'desc')->orderBy('id_karyawan')->get();

        $filename = 'presensi_' . $label . '.csv';

        // Stream CSV supaya hemat memori & kompatibel Excel (pakai BOM UTF-8)
        return response()->streamDownload(function () use ($items) {
            $out = fopen('php://output', 'w');

            // Tulis BOM UTF-8 agar Excel Windows membaca karakter dengan benar
            echo "\xEF\xBB\xBF";

            // Header kolom
            fputcsv($out, [
                'ID Presensi',
                'Nama',
                'Divisi',
                'Jabatan',
                'Tanggal',
                'Jam Masuk',
                'Jam Pulang',
                'Status',
                'Catatan',
                'IP Address',
            ]);

            foreach ($items as $row) {
                $nama   = $row->karyawan->nama    ?? '-';
                $divisi = $row->karyawan->divisi  ?? '-';
                $jab    = $row->karyawan->jabatan ?? '-';

                fputcsv($out, [
                    $row->id_presensi,
                    $nama,
                    $divisi,
                    $jab,
                    optional($row->tanggal)->format('Y-m-d'),
                    optional($row->jam_masuk)->format('H:i:s'),
                    optional($row->jam_pulang)->format('H:i:s'),
                    $row->status,
                    $row->catatan,
                    $row->ip_address,
                ]);
            }

            fclose($out);
        }, $filename, [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
            'Cache-Control'       => 'no-store, no-cache, must-revalidate',
            'Pragma'              => 'no-cache',
            'Expires'             => '0',
        ]);
    }
}
