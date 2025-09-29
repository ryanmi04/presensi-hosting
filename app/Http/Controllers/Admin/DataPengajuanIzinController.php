<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Izin;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Storage;

class DataPengajuanIzinController extends Controller
{
    // GET /pengajuan-izin → daftar izin (dengan pencarian sederhana + paginate)
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q', ''));

        $items = Izin::with(['karyawan'])
            ->when($q !== '', function ($w) use ($q) {
                $w->whereHas('karyawan', function ($k) use ($q) {
                    $k->where('nama', 'like', "%{$q}%")
                      ->orWhere('divisi', 'like', "%{$q}%")
                      ->orWhere('jabatan','like', "%{$q}%");
                })->orWhere('alasan', 'like', "%{$q}%")
                  ->orWhere('jenis',  'like', "%{$q}%")
                  ->orWhere('status', 'like', "%{$q}%");
            })
            ->orderBy('created_at', 'desc')
            ->paginate(20)
            ->withQueryString();

        return view('admin.data_pengajuan_izin', [
            'title' => 'Pengajuan Izin',
            'items' => $items,
            'q'     => $q,
        ]);
    }

    // PUT /izin/{izin}/status → ubah status pending|diterima|ditolak
    public function updateStatus(Request $request, Izin $izin)
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(['pending','diterima','ditolak'])],
        ]);

        $izin->update(['status' => $data['status']]);

        return back()->with('success', 'Status pengajuan izin diperbarui.');
    }

    // GET /izin/{izin}/bukti → stream file privat (image/pdf) ke browser
    public function showBukti(Izin $izin)
    {
        $path = $izin->bukti_path;
        abort_unless($path, 404, 'Bukti tidak tersedia.');

        // Disk 'local' diarahkan ke storage/app/private (lihat config/filesystems.php)
        abort_unless(Storage::disk('local')->exists($path), 404, 'File tidak ditemukan.');

        $abs = Storage::disk('local')->path($path);
        $mime = function_exists('mime_content_type')
            ? (mime_content_type($abs) ?: 'application/octet-stream')
            : 'application/octet-stream';

        // Ditampilkan inline (untuk pdf/gambar biasanya langsung preview di tab)
        return response()->file($abs, [
            'Content-Type'        => $mime,
            'Content-Disposition' => 'inline; filename="'.basename($abs).'"',
            'Cache-Control'       => 'private, max-age=0, no-store, no-cache, must-revalidate',
        ]);
    }
}
