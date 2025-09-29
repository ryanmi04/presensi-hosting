<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function showLoginForm(Request $request)
    {
        if (Auth::check()) { // <- sudah diperbaiki (hapus satu ')')
            $role = (string) (Auth::user()->role ?? '');

            if ($role === 'admin')   return redirect()->route('admin.mode');
            if ($role === 'karyawan') return redirect()->route('user.home');

            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login');
        }

        return view('auth.login', ['title' => 'Login']);
    }

    public function login(Request $request)
    {
        // Validasi + pesan Indonesia
        $credentials = $request->validate(
            [
                'nik'      => ['required','string','max:100'],
                'password' => ['required','string'],
            ],
            [
                'nik.required'      => 'NIK wajib diisi.',
                'password.required' => 'Password wajib diisi.',
            ]
        );

        $remember = $request->boolean('remember');

        // Opsional: normalkan NIK (hapus spasi)
        $nik = preg_replace('/\s+/', '', $credentials['nik']);

        if (Auth::attempt(['nik' => $nik, 'password' => $credentials['password']], $remember)) {
            $request->session()->regenerate();

            $role = (string) (Auth::user()->role ?? '');
            if ($role === 'admin')   return redirect()->route('admin.mode');
            if ($role === 'karyawan') return redirect()->route('user.home');

            // role tidak valid
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')
                ->withErrors(['auth' => 'Akun Anda belum memiliki role yang valid. Hubungi admin.']);
        }

        // Kredensial salah -> error global (tampil di atas field NIK)
        throw ValidationException::withMessages([
            'auth' => 'NIK atau password salah.',
        ])->redirectTo(route('login'));
        // Alternatif (tanpa exception):
        // return back()->withErrors(['auth' => 'NIK atau password salah.'])->onlyInput('nik');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}
