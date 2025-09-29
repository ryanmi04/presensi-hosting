<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>E-Presensi PT. ASA</title>

    {{-- Tailwind via Vite --}}
    @vite(['resources/css/app.css'])
</head>

<body class="min-h-screen bg-gradient-to-br from-emerald-50 via-white to-blue-50 flex items-center justify-center p-4">
    <div class="w-full max-w-md">
        <div class="bg-white/90 backdrop-blur rounded-2xl shadow-xl ring-1 ring-gray-200 p-6 sm:p-8">
            <div class="text-center mb-6">
                <div class="mx-auto h-28 w-28 rounded-full ring-4 ring-emerald-100 grid place-items-center mb-3 bg-emerald-50">
                    <img src="{{ asset('images/logo_perusahaan.png') }}" alt="Logo Perusahaan"
                         class="h-26 w-26 rounded-full object-cover">
                </div>
                <h1 class="text-2xl font-bold tracking-tight text-gray-900">Selamat Datang</h1>
                <p class="text-gray-600 mt-1">Silakan login untuk melakukan absen</p>
            </div>

            <form id="loginForm" method="POST" action="{{ route('login.post') }}" novalidate class="space-y-5">
                @csrf

                @php
                    $nikInvalid = $errors->has('nik');
                    $pwdInvalid = $errors->has('password');
                @endphp

                {{-- ERROR GLOBAL (kredensial salah) - tampil di atas field NIK --}}
                @if ($errors->has('auth'))
                    <div class="flex items-start gap-2 rounded-lg border border-red-200 bg-red-50 px-3 py-2 text-sm text-red-700"
                         role="alert" aria-live="polite">
                        <svg xmlns="http://www.w3.org/2000/svg" class="mt-0.5 h-5 w-5 shrink-0" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd"
                                  d="M10 18a8 8 0 100-16 8 8 0 000 16Zm.75-11.5a.75.75 0 00-1.5 0v4a.75.75 0 001.5 0v-4Zm0 7a.75.75 0 10-1.5 0 .75.75 0 001.5 0Z"
                                  clip-rule="evenodd" />
                        </svg>
                        <span>{{ $errors->first('auth') }}</span>
                    </div>
                @endif

                {{-- NIK --}}
                <div>
                    <label for="nik" class="block text-sm font-medium text-gray-700">NIK</label>
                    <div class="relative mt-1">
                        <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-gray-400">
                            {{-- user icon --}}
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                                 viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                      d="M15.75 7.5a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.5 19.5a8.25 8.25 0 1115 0v.75H4.5v-.75z" />
                            </svg>
                        </span>
                        <input
                            type="text"
                            id="nik"
                            name="nik"
                            required
                            autocomplete="username"
                            inputmode="numeric"
                            pattern="[0-9]*"
                            value="{{ old('nik') }}"
                            placeholder="Masukkan NIK"
                            @class([
                                // base
                                'block w-full rounded-xl border px-10 py-2.5 text-gray-900 placeholder-gray-400 focus:outline-none',
                                // normal
                                'border-gray-300 focus:border-emerald-500 focus:ring-emerald-500' => !$nikInvalid,
                                // error
                                'border-red-300 focus:border-red-500 focus:ring-red-500' => $nikInvalid,
                            ])
                        >
                    </div>
                    @error('nik')
                        <p class="mt-1 text-sm text-red-600" role="alert" aria-live="polite">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Password + Toggle Eye (default: eye-off terlihat) --}}
                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
                    <div class="relative mt-1">
                        <input
                            type="password"
                            id="password"
                            name="password"
                            required
                            autocomplete="current-password"
                            placeholder="Masukkan password"
                            @class([
                                // base
                                'block w-full rounded-xl border pr-10 px-3 py-2.5 text-gray-900 placeholder-gray-400 focus:outline-none',
                                // normal
                                'border-gray-300 focus:border-emerald-500 focus:ring-emerald-500' => !$pwdInvalid,
                                // error
                                'border-red-300 focus:border-red-500 focus:ring-red-500' => $pwdInvalid,
                            ])
                        >
                        <button
                            type="button"
                            id="passwordToggle"
                            class="absolute inset-y-0 right-0 flex items-center pr-3 text-gray-500 hover:text-gray-700"
                            aria-label="Tampilkan password">
                            {{-- eye (lihat) -> default disembunyikan --}}
                            <svg id="icon-eye" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 hidden" fill="none"
                                 viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                      d="M2.036 12.322a1.012 1.012 0 010-.644C3.423 7.51 7.36 5 12 5c4.64 0 8.577 2.51 9.964 6.678.07.21.07.434 0 .644C20.577 16.49 16.64 19 12 19c-4.64 0-8.577-2.51-9.964-6.678z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                      d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            {{-- eye-off (tutup) -> default terlihat --}}
                            <svg id="icon-eye-off" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                                 viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                      d="M3.98 8.223A10.477 10.477 0 001.934 12C3.32 16.168 7.257 18.678 11.897 18.678c1.72 0 3.355-.34 4.853-.96M6.223 6.223A10.477 10.477 0 0111.897 5.322c4.64 0 8.577 2.51 9.964 6.678a10.63 10.63 0 01-3.02 4.18M3 3l18 18" />
                            </svg>
                        </button>
                    </div>
                    @error('password')
                        <p class="mt-1 text-sm text-red-600" role="alert" aria-live="polite">{{ $message }}</p>
                    @enderror
                </div>

                <button
                    type="submit"
                    class="w-full inline-flex items-center justify-center gap-2 rounded-xl bg-emerald-600 text-white px-4 py-3 font-semibold
                           shadow-sm hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-emerald-500 transition">
                    Login
                </button>
            </form>

            <p class="mt-6 text-center text-xs text-gray-500">
                © {{ date('Y') }} PT. Anugerah Sawit Andalan. All rights reserved.
            </p>
        </div>
    </div>

    {{-- Toggle password: default eye-off, klik → eye --}}
    <script>
        (function () {
            const input = document.getElementById('password');
            const btn = document.getElementById('passwordToggle');
            const eye = document.getElementById('icon-eye');
            const eyeOff = document.getElementById('icon-eye-off');

            function setIcons() {
                if (!input || !eye || !eyeOff) return;
                if (input.type === 'password') {
                    eye.classList.add('hidden');     // sembunyikan "eye"
                    eyeOff.classList.remove('hidden'); // tampilkan "eye-off"
                    btn?.setAttribute('aria-label', 'Tampilkan password');
                } else {
                    eye.classList.remove('hidden');  // tampilkan "eye"
                    eyeOff.classList.add('hidden');  // sembunyikan "eye-off"
                    btn?.setAttribute('aria-label', 'Sembunyikan password');
                }
            }

            setIcons();

            btn?.addEventListener('click', () => {
                const willShow = input.type === 'password';
                input.type = willShow ? 'text' : 'password';
                setIcons();
            });
        })();
    </script>
</body>

</html>
