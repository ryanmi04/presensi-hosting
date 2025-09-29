<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Karyawan;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\DB; // <— transaksi
use RealRashid\SweetAlert\Facades\Alert; // <— fasad sweetalert

class DataKaryawanController extends Controller
{
    /**
     * List + Search (nik/nama/email/divisi/jabatan)
     */
    public function index(Request $request)
    {
        $q = $request->query('q');

        $karyawans = Karyawan::when($q, function ($query) use ($q) {
            $like = "%{$q}%";
            $query->where(function ($sub) use ($like) {
                $sub->where('nik', 'like', $like)->orWhere('nama', 'like', $like)->orWhere('email', 'like', $like)->orWhere('divisi', 'like', $like)->orWhere('jabatan', 'like', $like);
            });
        })
            ->orderBy('id_karyawan', 'desc')
            ->paginate(10)
            ->withQueryString();

        // ✅ Aktifkan confirm delete bawaan RealRashid utk elemen [data-confirm-delete]
        confirmDelete('Hapus Karyawan?', 'Yakin ingin menghapus data karyawan ini?');

        return view('admin.data_karyawan', [
            'title' => 'Data Karyawan',
            'karyawans' => $karyawans,
            'q' => $q,
        ]);
    }

    /**
     * Simpan data karyawan baru
     */
    public function store(Request $request)
    {
        $rules = [
            'nik' => ['required', 'max:100', 'unique:karyawan,nik'],
            'nama' => ['required', 'max:100'],
            'alamat' => ['required', 'max:255'],
            'email' => ['required', 'email', 'max:150', 'unique:karyawan,email'],
            'password' => ['required', 'min:6', 'regex:/^(?=.*[A-Z])(?=.*\d).{6,}$/', 'confirmed'],
            'divisi' => ['required', 'max:100'],
            'jabatan' => ['required', 'max:100'],
            'role' => ['required', Rule::in(['admin', 'karyawan'])],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];

        $messages = [
            'required' => ':attribute wajib diisi.',
            'unique' => ':attribute sudah terdaftar.',
            'max' => ':attribute maksimal :max karakter.',
            'email' => 'Format email tidak valid.',
            'mimes' => 'Format file harus: :values.',
            'image' => 'File harus berupa gambar.',
            'password.min' => 'Password minimal 6 karakter.',
            'password.regex' => 'Password wajib memiliki ≥1 huruf besar & ≥1 angka.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
            'role.in' => 'Role tidak valid.',
            'foto.max' => 'Ukuran foto maksimal 2 MB.',
        ];

        $attributes = [
            'nik' => 'NIK',
            'nama' => 'Nama',
            'alamat' => 'Alamat',
            'email' => 'Email',
            'password' => 'Password',
            'password_confirmation' => 'Konfirmasi Password',
            'divisi' => 'Divisi',
            'jabatan' => 'Jabatan',
            'role' => 'Role',
            'foto' => 'Foto',
        ];

        // 1) validasi dulu — kalau gagal, Laravel otomatis redirect back + $errors
        $validated = $request->validate($rules, $messages, $attributes);

        // 2) operasi rawan error dibungkus transaksi
        DB::beginTransaction();
        try {
            $validated['password'] = Hash::make($validated['password']);

            if ($request->hasFile('foto')) {
                // simpan file ke storage 'local' sesuai yang sudah kamu pakai
                $validated['foto'] = $request->file('foto')->store('karyawan', 'local');
            }

            Karyawan::create($validated);

            DB::commit();

            // ✅ SweetAlert sukses (OFFLINE karena dari asset lokal hasil publish)
            Alert::success('Berhasil', 'Data karyawan berhasil ditambahkan');

            return redirect()->route('admin.data.karyawan');
        } catch (\Throwable $e) {
            DB::rollBack();

            // (opsional) log error
            report($e);

            // ❌ SweetAlert gagal untuk SEMUA error non-validasi
            Alert::error('Gagal', 'Data karyawan gagal ditambahkan');

            // kembali ke form dengan input tetap terisi
            return back()->withInput();
        }
    }

    /**
     * Update data karyawan (tanpa ubah password)
     */
    public function update(Request $request, $id)
    {
        $karyawan = Karyawan::findOrFail($id);

        $rules = [
            'nik' => ['required', 'max:100', Rule::unique('karyawan', 'nik')->ignore($karyawan->id_karyawan, 'id_karyawan')],
            'nama' => ['required', 'max:100'],
            'alamat' => ['required', 'max:255'],
            'email' => ['required', 'email', 'max:150', Rule::unique('karyawan', 'email')->ignore($karyawan->id_karyawan, 'id_karyawan')],
            'divisi' => ['required', 'max:100'],
            'jabatan' => ['required', 'max:100'],
            'role' => ['required', Rule::in(['admin', 'karyawan'])],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];

        $messages = [
            'required' => ':attribute wajib diisi.',
            'unique' => ':attribute sudah terdaftar.',
            'max' => ':attribute maksimal :max karakter.',
            'email' => 'Format email tidak valid.',
            'mimes' => 'Format file harus: :values.',
            'image' => 'File harus berupa gambar.',
            'role.in' => 'Role tidak valid.',
        ];

        $attributes = [
            'nik' => 'NIK',
            'nama' => 'Nama',
            'alamat' => 'Alamat',
            'email' => 'Email',
            'divisi' => 'Divisi',
            'jabatan' => 'Jabatan',
            'role' => 'Role',
            'foto' => 'Foto',
        ];

        // Validasi (kalau gagal: redirect back + $errors)
        $validated = $request->validate($rules, $messages, $attributes);

        DB::beginTransaction();
        try {
            // handle foto baru
            if ($request->hasFile('foto')) {
                if ($karyawan->foto && Storage::disk('local')->exists($karyawan->foto)) {
                    Storage::disk('local')->delete($karyawan->foto);
                }
                $validated['foto'] = $request->file('foto')->store('karyawan', 'local');
            }

            $karyawan->update($validated);

            DB::commit();

            // ✅ SweetAlert sukses
            Alert::success('Berhasil', 'Data karyawan berhasil diupdate');

            return redirect()->route('admin.data.karyawan');
        } catch (\Throwable $e) {
            DB::rollBack();
            report($e);

            // ❌ SweetAlert error umum (exception)
            Alert::error('Gagal', 'Data karyawan gagal diupdate');

            // kembalikan ke halaman sebelumnya dengan modal EDIT tetap terbuka
            // pastikan old('id') dan old('_open') = 'edit' ikut dibawa
            return back()->withInput(
                $request->all() + [
                    '_open' => 'edit',
                    'id' => $id,
                ],
            );
        }
    }

    /**
     * Update password karyawan (form terpisah)
     */

    public function updatePassword(Request $request, $id)
    {
        $karyawan = Karyawan::findOrFail($id);

        $rules = [
            'password' => ['required', 'min:6', 'regex:/^(?=.*[A-Z])(?=.*\d).{6,}$/', 'confirmed'],
        ];

        $messages = [
            'password.min' => 'Password minimal 6 karakter.',
            'password.regex' => 'Password wajib memiliki ≥1 huruf besar & ≥1 angka.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
            'required' => ':attribute wajib diisi.',
        ];

        $attributes = [
            'password' => 'Password',
            'password_confirmation' => 'Konfirmasi Password',
        ];

        // Validasi (kalau gagal: redirect back + $errors + old inputs, termasuk _open=password dari form)
        $validated = $request->validate($rules, $messages, $attributes);

        DB::beginTransaction();
        try {
            $karyawan->password = Hash::make($validated['password']);
            $karyawan->save();

            DB::commit();

            // ✅ SweetAlert sukses
            Alert::success('Berhasil', 'Password karyawan berhasil diubah');

            return redirect()->route('admin.data.karyawan');
        } catch (\Throwable $e) {
            DB::rollBack();
            report($e);

            // ❌ SweetAlert error umum
            Alert::error('Gagal', 'Password karyawan gagal diubah');

            // Kembalikan ke halaman sebelumnya dengan modal PASSWORD tetap terbuka
            return back()->withInput(
                $request->all() + [
                    '_open' => 'password',
                    'id' => $id,
                    'nama' => $karyawan->nama,
                ],
            );
        }
    }

    public function destroy($id)
    {
        try {
            $karyawan = Karyawan::findOrFail($id);

            $nama = $karyawan->nama;

            if ($karyawan->foto && Storage::disk('local')->exists($karyawan->foto)) {
                Storage::disk('local')->delete($karyawan->foto);
            }

            $karyawan->delete();

            // ✅ SweetAlert sukses
            Alert::success('Berhasil', "Karyawan {$nama} berhasil dihapus");
        } catch (\Throwable $e) {
            report($e);

            // ❌ SweetAlert error
            Alert::error('Gagal', 'Karyawan gagal dihapus');
        }

        return redirect()->route('admin.data.karyawan');
    }

    /**
     * Streaming foto privat (inline)
     */
    public function photo($id)
    {
        $karyawan = Karyawan::findOrFail($id);

        if (!$karyawan->foto || !Storage::disk('local')->exists($karyawan->foto)) {
            abort(Response::HTTP_NOT_FOUND);
        }

        $path = Storage::disk('local')->path($karyawan->foto);

        return response()->file($path, [
            'Content-Type' => mime_content_type($path),
            'Content-Disposition' => 'inline; filename="' . basename($path) . '"',
        ]);
    }
}
