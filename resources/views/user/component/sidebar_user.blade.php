<aside class="w-64 bg-white flex-shrink-0">
  <div class="h-16 flex items-center gap-3 px-6 border-b bg-emerald-600 text-white">
    <img src="{{ asset('images/logo_perusahaan.png') }}" class="h-12 w-12 rounded-full" alt="Logo">
    <span class="font-bold text-lg">PT. ASA</span>
  </div>

  <nav class="p-4 space-y-2">
    <p class="uppercase text-sm text-gray-500 mb-2">Menu</p>

    @php
      $baseLink = 'block px-3 py-2 rounded text-base flex items-center gap-3';
      $hover = 'hover:bg-emerald-100 hover:text-emerald-700';
      $active = 'bg-emerald-50 text-emerald-700 border border-emerald-200';
      $normal = 'text-gray-700';
    @endphp

    <a href="{{ route('user.home') }}"
       class="{{ $baseLink }} {{ request()->routeIs('user.home') ? $active : $normal }} {{ $hover }}">
      <img src="{{ asset('images/icon_dashboard.png') }}" class="h-5 w-5" alt="Home">
      <span>Home</span>
    </a>

    <a href="{{ route('user.presensi') }}"
       class="{{ $baseLink }} {{ request()->routeIs('user.presensi*') ? $active : $normal }} {{ $hover }}">
      <img src="{{ asset('images/icon_karyawan.png') }}" class="h-5 w-5" alt="Presensi">
      <span>Presensi</span>
    </a>

    <a href="{{ route('user.pengajuan_izin') }}"
       class="{{ $baseLink }} {{ request()->routeIs('user.pengajuan_izin*') ? $active : $normal }} {{ $hover }}">
      <img src="{{ asset('images/icon_kehadiran.png') }}" class="h-5 w-5" alt="Pengajuan Izin">
      <span>Pengajuan Izin</span>
    </a>

    <a href="{{ route('user.riwayat_absen') }}"
       class="{{ $baseLink }} {{ request()->routeIs('user.riwayat_absen*') ? $active : $normal }} {{ $hover }}">
      <img src="{{ asset('images/icon_izin.png') }}" class="h-5 w-5" alt="Riwayat Presensi">
      <span>Riwayat Presensi</span>
    </a>

    <a href="{{ route('user.riwayat_izin') }}"
       class="{{ $baseLink }} {{ request()->routeIs('user.riwayat_izin*') ? $active : $normal }} {{ $hover }}">
      <img src="{{ asset('images/icon_izin.png') }}" class="h-5 w-5" alt="Riwayat Izin">
      <span>Riwayat Izin</span>
    </a>
  </nav>
</aside>
