<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Izin;
use App\Models\Karyawan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage; // simpan file privat (storage/app/private)
use Illuminate\Validation\Rule;
use Carbon\Carbon;

class IzinController extends Controller
{
    // helper ambil model karyawan dari user login
    private function currentKaryawan(): ?Karyawan
    {
        $user = Auth::user();
        if (!$user || !$user->id_karyawan) return null;
        return Karyawan::find($user->id_karyawan);
    }

    // GET /Izin → tampilkan form pengajuan (view: user/pengajuan_izin_user.blade.php)
    public function create()
    {
        $karyawan = $this->currentKaryawan();
        abort_unless($karyawan, 403);

        return view('user.pengajuan_izin_user', [ // pastikan nama view ini ada
            'title'     => 'Pengajuan Izin',
            'karyawan'  => $karyawan,
        ]);
    }

    // POST /izin → simpan pengajuan
    public function store(Request $r)
    {
        $karyawan = $this->currentKaryawan();
        abort_unless($karyawan, 403);

        // validasi input
        $data = $r->validate([
            'jenis'          => ['required', Rule::in(['izin','sakit'])], // enum jenis
            'tanggal_mulai'  => ['required', 'date'],
            'tanggal_akhir'  => ['required', 'date', 'after_or_equal:tanggal_mulai'],
            'alasan'         => ['nullable', 'string', 'max:255'],
            // izinkan bukti: gambar atau PDF, max 10MB
            'bukti'          => ['required','file','mimes:jpg,jpeg,png,heic,heif,pdf','max:10240'],
        ]);

        // batasi 1x pengajuan per hari per karyawan (berdasarkan created_at)
        $tz    = config('app.timezone','Asia/Makassar');
        $now   = Carbon::now($tz);
        $today = $now->toDateString();

        $sudahAdaHariIni = Izin::where('id_karyawan', $karyawan->id_karyawan)
            ->whereDate('created_at', $today)
            ->exists();

        if ($sudahAdaHariIni) {
            return back()
                ->withErrors(['bukti' => 'Anda sudah mengajukan izin hari ini. Coba lagi besok.'])
                ->withInput();
        }

        // simpan bukti ke disk private (config/filesystems.php → disk 'local' = storage/app/private)
        $folder = 'izin_private/'.$now->format('Y-m'); // contoh: izin_private/2025-09
        $ext    = $r->file('bukti')->getClientOriginalExtension();
        $fname  = 'bukti_'.$karyawan->id_karyawan.'_'.$now->format('Ymd_His').'.'.$ext;

        // simpan privat → akan tersimpan di: storage/app/private/izin_private/...
        $path   = $r->file('bukti')->storeAs($folder, $fname, 'local');

        // buat record izin (status default: pending)
        Izin::create([
            'id_karyawan'   => $karyawan->id_karyawan,
            'jenis'         => $data['jenis'],
            'tanggal_mulai' => $data['tanggal_mulai'],
            'tanggal_akhir' => $data['tanggal_akhir'],
            'alasan'        => $data['alasan'] ?? null,
            'bukti_path'    => $path,         // simpan path relatif di disk 'local'
            'status'        => 'pending',     // enum: pending|diterima|ditolak
        ]);

        return back()->with('success', 'Pengajuan izin berhasil dikirim & menunggu persetujuan.');
    }

    // (opsional) GET /izin/bukti/{izin} → stream bukti privat (hanya owner/admin)
    public function showBukti(Izin $izin)
    {
        $user = Auth::user();
        $isOwner = $user && $user->id_karyawan == $izin->id_karyawan;
        $isAdmin = $user && $user->role === 'admin';
        abort_unless($isOwner || $isAdmin, 403);

        $path = $izin->bukti_path;
        abort_unless($path && Storage::disk('local')->exists($path), 404, 'Bukti tidak ditemukan.');

        $absolutePath = storage_path('app/private/'.$path); // karena root disk 'local' = storage/app/private
        $mime = function_exists('mime_content_type')
            ? (mime_content_type($absolutePath) ?: 'application/octet-stream')
            : 'application/octet-stream';

        // tampilkan inline (gambar/pdf)
        return response()->file($absolutePath, [
            'Content-Type'        => $mime,
            'Content-Disposition' => 'inline; filename="'.basename($absolutePath).'"',
            'Cache-Control'       => 'private, max-age=0, no-store, no-cache, must-revalidate',
        ]);
    }

    public function history(Request $request)
    {
        $user = Auth::user();
        $karyawan = $user ? Karyawan::find($user->id_karyawan) : null;
        abort_unless($karyawan, 403);

        // Paginate 20/baris, urut terbaru dulu (tanggal_mulai desc, lalu created_at desc)
        $items = Izin::where('id_karyawan', $karyawan->id_karyawan)
            ->orderBy('tanggal_mulai', 'desc')
            ->orderBy('created_at', 'desc')
            ->paginate(20)
            ->withQueryString();

        return view('user.riwayat_izin_user', [
            'title'  => 'Riwayat Izin',
            'items'  => $items,
            'user'   => $user,
            'karyawan' => $karyawan,
        ]);
    }
}
