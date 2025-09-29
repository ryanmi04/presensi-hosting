<header class="relative w-full h-16 bg-white flex items-center justify-end px-6">
  {{-- Judul Tengah --}}
  <h1 class="absolute left-1/2 -translate-x-1/2 font-bold text-lg">
    ADMIN E-PRESENSI
  </h1>

  {{-- Kanan: Profile Dropdown --}}
  <div class="relative" x-data="{ open: false }">
    <button @click="open = !open"
            class="flex items-center gap-2 px-3 py-1 rounded-md hover:bg-gray-100 focus:outline-none">
      <img src="{{ asset('images/user.jpg') }}" alt="User" class="h-8 w-8 rounded-full object-cover">
      <span class="font-medium">{{ Auth::user()->nama ?? Auth::user()->name ?? 'Admin' }}</span>
      <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-gray-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
      </svg>
    </button>

    {{-- Dropdown menu --}}
    <div x-cloak x-show="open" @click.away="open = false"
         class="absolute right-0 mt-2 w-48 bg-white border rounded-lg shadow-lg py-2 z-50">
      {{-- Mode Karyawan --}}
      <a href="{{ route('user.home') }}"
         class="px-4 py-2 text-sm hover:bg-gray-100 flex items-center gap-2">
        {{-- icon user-switch --}}
        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                d="M5.5 20a6.5 6.5 0 0113 0M12 12a4 4 0 100-8 4 4 0 000 8zm6.5-1.5h3m-3-3h3m-3 6h3" />
        </svg>
        <span>Mode Karyawan</span>
      </a>

      <div class="my-1 border-t"></div>

      <a href="#" class="block px-4 py-2 text-sm hover:bg-gray-100">Ubah Profil</a>
      <a href="#" class="block px-4 py-2 text-sm hover:bg-gray-100">Ganti Password</a>

      <div class="my-1 border-t"></div>

      {{-- Logout via POST --}}
      <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit"
                class="w-full text-left px-4 py-2 text-sm hover:bg-gray-100"
                @click="open = false">
          Logout
        </button>
      </form>
    </div>
  </div>
</header>
