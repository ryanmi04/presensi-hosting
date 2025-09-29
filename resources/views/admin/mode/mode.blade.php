{{-- resources/views/admin/mode/mode.blade.php --}}
@extends('admin.mode.app')

@section('content')
<div class="relative min-h-[75vh] w-full overflow-hidden">
  {{-- Background gradient + subtle pattern --}}
  <div class="absolute inset-0 bg-gradient-to-br from-emerald-50 via-white to-sky-50"></div>
  <div class="absolute inset-0 opacity-[0.035] pointer-events-none select-none"
       style="background-image: radial-gradient(circle at 1px 1px, #000 1px, transparent 1px); background-size: 24px 24px;"></div>

  <div class="relative mx-auto max-w-4xl px-6 py-16">
    {{-- Heading --}}
    <div class="text-center mb-10">
      <span class="inline-flex items-center gap-2 rounded-full border bg-white/60 backdrop-blur px-3 py-1 text-xs font-medium text-emerald-700 border-emerald-100 shadow-sm">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-4 h-4">
          <path d="M12 2.25c-2.9 0-5.25 2.35-5.25 5.25S9.1 12.75 12 12.75s5.25-2.35 5.25-5.25S14.9 2.25 12 2.25zM3 20.25a8.99 8.99 0 0 1 9-9 8.99 8.99 0 0 1 9 9v.75H3v-.75z"/>
        </svg>
        Mode Pemilihan Halaman
      </span>
      <h2 class="mt-4 text-2xl sm:text-3xl font-bold tracking-tight text-gray-900">
        Selamat datang <span class="text-emerald-700">{{ Auth::user()->nama ?? 'Admin' }}</span>
      </h2>
      <p class="mt-2 text-gray-600 max-w-2xl mx-auto">Silakan pilih peran untuk melanjutkan ke dashboard yang sesuai.</p>
    </div>

    {{-- Choice cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 sm:gap-8">
      {{-- Karyawan Card --}}
      <a href="{{ route('user.home') }}"
         class="group relative overflow-hidden rounded-2xl bg-white/70 backdrop-blur border border-emerald-100 shadow-sm transition duration-300 focus:outline-none focus-visible:ring-4 focus-visible:ring-emerald-300/60 hover:shadow-md">
        {{-- Accent --}}
        <div class="absolute -right-10 -top-10 h-40 w-40 rounded-full bg-emerald-100/70 blur-2xl transition-all duration-500 group-hover:scale-110"></div>
        <div class="relative p-6 sm:p-8 flex h-full flex-col">
          <div class="flex items-center justify-between">
            <div class="inline-flex items-center justify-center rounded-xl border border-emerald-200 bg-emerald-50 p-3">
              {{-- Users icon --}}
              <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="h-6 w-6 text-emerald-600">
                <path d="M7.5 6.75a3.75 3.75 0 1 0 7.5 0 3.75 3.75 0 0 0-7.5 0zM2.25 18a5.25 5.25 0 0 1 10.5 0v.75H2.25V18zM14.25 11.25a2.25 2.25 0 1 1 4.5 0 2.25 2.25 0 0 1-4.5 0zM15.75 18.75V18a4.5 4.5 0 0 1 7.5 3.375V18.75h-7.5z" />
              </svg>
            </div>
            <span class="text-xs font-medium text-emerald-700/80 bg-emerald-50 border border-emerald-100 rounded-full px-2 py-1">Akses Karyawan</span>
          </div>

          <div class="mt-6">
            <h3 class="text-xl font-semibold text-gray-900">Karyawan</h3>
            <p class="mt-1 text-sm leading-6 text-gray-600">Masuk ke beranda karyawan untuk presensi, riwayat, dan pengajuan izin.</p>
          </div>

          <div class="mt-8 flex items-center gap-2 text-sm font-semibold text-emerald-700">
            Masuk
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="h-4 w-4 transition-transform group-hover:translate-x-0.5">
              <path fill-rule="evenodd" d="M4.5 12a.75.75 0 0 1 .75-.75h11.19l-3.22-3.22a.75.75 0 1 1 1.06-1.06l4.5 4.5a.75.75 0 0 1 0 1.06l-4.5 4.5a.75.75 0 0 1-1.06-1.06l3.22-3.22H5.25A.75.75 0 0 1 4.5 12z" clip-rule="evenodd" />
            </svg>
          </div>
        </div>
      </a>

      {{-- Admin Card --}}
      <a href="{{ route('admin.dashboard') }}"
         class="group relative overflow-hidden rounded-2xl bg-white/70 backdrop-blur border border-sky-100 shadow-sm transition duration-300 focus:outline-none focus-visible:ring-4 focus-visible:ring-sky-300/60 hover:shadow-md">
        <div class="absolute -left-10 -bottom-10 h-40 w-40 rounded-full bg-sky-100/70 blur-2xl transition-all duration-500 group-hover:scale-110"></div>
        <div class="relative p-6 sm:p-8 flex h-full flex-col">
          <div class="flex items-center justify-between">
            <div class="inline-flex items-center justify-center rounded-xl border border-sky-200 bg-sky-50 p-3">
              {{-- Dashboard icon --}}
              <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="h-6 w-6 text-sky-600">
                <path d="M3 5.25A2.25 2.25 0 0 1 5.25 3h4.5A2.25 2.25 0 0 1 12 5.25v4.5A2.25 2.25 0 0 1 9.75 12h-4.5A2.25 2.25 0 0 1 3 9.75v-4.5zM12 14.25A2.25 2.25 0 0 1 14.25 12h4.5A2.25 2.25 0 0 1 21 14.25v4.5A2.25 2.25 0 0 1 18.75 21h-4.5A2.25 2.25 0 0 1 12 18.75v-4.5zM3 14.25A2.25 2.25 0 0 1 5.25 12h4.5A2.25 2.25 0 0 1 12 14.25v4.5A2.25 2.25 0 0 1 9.75 21h-4.5A2.25 2.25 0 0 1 3 18.75v-4.5zM14.25 3A2.25 2.25 0 0 0 12 5.25v1.5A2.25 2.25 0 0 0 14.25 9h4.5A2.25 2.25 0 0 0 21 6.75v-1.5A2.25 2.25 0 0 0 18.75 3h-4.5z" />
              </svg>
            </div>
            <span class="text-xs font-medium text-sky-700/80 bg-sky-50 border border-sky-100 rounded-full px-2 py-1">Akses Admin</span>
          </div>

          <div class="mt-6">
            <h3 class="text-xl font-semibold text-gray-900">Admin</h3>
            <p class="mt-1 text-sm leading-6 text-gray-600">Kelola data karyawan, presensi, izin, dan pantau statistik operasional.</p>
          </div>

          <div class="mt-8 flex items-center gap-2 text-sm font-semibold text-sky-700">
            Buka Dashboard
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="h-4 w-4 transition-transform group-hover:translate-x-0.5">
              <path fill-rule="evenodd" d="M4.5 12a.75.75 0 0 1 .75-.75h11.19l-3.22-3.22a.75.75 0 1 1 1.06-1.06l4.5 4.5a.75.75 0 0 1 0 1.06l-4.5 4.5a.75.75 0 0 1-1.06-1.06l3.22-3.22H5.25A.75.75 0 0 1 4.5 12z" clip-rule="evenodd" />
            </svg>
          </div>
        </div>
      </a>
    </div>
  </div>
</div>
@endsection
