<header class="sticky top-0 z-40 w-full h-16 bg-white/90 backdrop-blur border-gray-200 shadow-sm">
  <div class="h-full px-4 sm:px-6 flex items-center justify-between">
    {{-- spacer kiri agar judul benar-benar di tengah --}}
    <div class="w-10 sm:w-12"></div>

    {{-- Judul Tengah --}}
    <h1 class="absolute left-1/2 -translate-x-1/2 font-bold text-base sm:text-lg tracking-wide text-gray-800">
      E-PRESENSI KARYAWAN
    </h1>

    @php
      use Illuminate\Support\Facades\Auth;
      use Illuminate\Support\Facades\Route;

      $user    = Auth::user();
      // Sesuaikan logika admin dengan struktur app Anda
      $isAdmin = $user && (
          ($user->role ?? null) === 'admin' ||
          ($user->is_admin ?? false) ||
          (session('role') === 'admin')
      );

      $adminUrl = Route::has('admin.home')
          ? route('admin.home')
          : (Route::has('admin.dashboard') ? route('admin.dashboard') : url('/admin'));
    @endphp

    {{-- Kanan: Profile Dropdown --}}
    <div class="relative" x-data="{ open: false }">
      <button
        type="button"
        @click="open = !open"
        @keydown.escape.window="open = false"
        class="inline-flex items-center gap-2 rounded-xl border border-gray-200 bg-white px-3 py-1.5 shadow-sm hover:bg-gray-50 focus:outline-none"
        aria-haspopup="menu"
        :aria-expanded="open.toString()"
      >
        <img src="{{ asset('images/user.jpg') }}" alt="User" class="h-8 w-8 rounded-full object-cover ring-1 ring-gray-200">
        <span class="font-medium text-gray-800 max-w-[10rem] truncate">
          {{ Auth::user()->nama ?? Auth::user()->name ?? 'Admin' }}
        </span>
        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m19 9-7 7-7-7"/>
        </svg>
      </button>

      {{-- Dropdown --}}
      <div
        x-cloak
        x-show="open"
        @click.outside="open = false"
        x-transition.opacity
        x-transition.scale.origin.top.right
        class="absolute right-0 mt-2 w-48 bg-white border border-gray-200 rounded-xl shadow-xl py-2 z-50"
        role="menu"
      >
        @if ($isAdmin)
          <a href="{{ $adminUrl }}" class="flex items-center gap-2 px-4 py-2 text-sm text-gray-800 hover:bg-gray-50" role="menuitem">
            <svg class="h-4 w-4 text-emerald-600" viewBox="0 0 24 24" fill="none">
              <path d="M3 12h18M12 3v18" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
            </svg>
            Mode Admin
          </a>
          <div class="my-1 h-px bg-gray-100"></div>
        @endif

        <a href="#" class="flex items-center gap-2 px-4 py-2 text-sm text-gray-800 hover:bg-gray-50" role="menuitem">
          <svg class="h-4 w-4 text-gray-500" viewBox="0 0 24 24" fill="none">
            <path d="M12 14a4 4 0 1 0 0-8 4 4 0 0 0 0 8Z" stroke="currentColor" stroke-width="1.8"/>
            <path d="M6 20a6 6 0 0 1 12 0" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
          </svg>
          Ubah Profil
        </a>

        <a href="#" class="flex items-center gap-2 px-4 py-2 text-sm text-gray-800 hover:bg-gray-50" role="menuitem">
          <svg class="h-4 w-4 text-gray-500" viewBox="0 0 24 24" fill="none">
            <path d="M12 15v-3m0-4h.01M5 21h14a2 2 0 0 0 2-2V9l-7-5H5a2 2 0 0 0-2 2v13a2 2 0 0 0 2 2Z" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
          </svg>
          Ganti Password
        </a>

        <div class="my-1 h-px bg-gray-100"></div>

        <form method="POST" action="{{ route('logout') }}" role="menuitem">
          @csrf
          <button type="submit"
                  class="w-full flex items-center gap-2 px-4 py-2 text-left text-sm text-red-600 hover:bg-red-50">
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none">
              <path d="M15 12H3m12 0-3-3m3 3-3 3M18 21a2 2 0 0 0 2-2V5a2 2 0 0 0-2-2" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
            Logout
          </button>
        </form>
      </div>
    </div>
  </div>
</header>
