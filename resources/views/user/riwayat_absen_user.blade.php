{{-- resources/views/user/riwayat_presensi.blade.php --}}
@extends('user.app_user')

@section('content')
@php
  // Ambil bulan aktif dari controller; fallback ke query param / sekarang
  $month = $current_month ?? request('month', now()->format('Y-m'));
@endphp

<div class="p-4">
  <h2 class="text-xl sm:text-2xl font-bold mb-4">Riwayat Presensi</h2>

  {{-- Flash message --}}
  @if (session('success'))
    <div class="mb-3 p-3 rounded bg-emerald-50 text-emerald-700 border border-emerald-200">
      {{ session('success') }}
    </div>
  @endif
  @if (session('error'))
    <div class="mb-3 p-3 rounded bg-red-50 text-red-700 border border-red-200">
      {{ session('error') }}
    </div>
  @endif

  {{-- Filter bulan --}}
  <form method="GET" class="mb-4 flex items-stretch gap-2">
    <input
      type="month"
      name="month"
      value="{{ $month }}"
      class="rounded-l-lg border border-gray-300 px-3 py-2 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500"
    >
    <button
      type="submit"
      class="rounded-r-lg border border-l-0 border-emerald-600 bg-emerald-600 text-white px-3 flex items-center justify-center hover:bg-emerald-700"
    >
      Tampilkan
    </button>
  </form>

  {{-- Tabel Riwayat --}}
  <div class="overflow-x-auto bg-white rounded-xl border border-gray-200 shadow-sm">
    <table class="min-w-full whitespace-nowrap">
      <thead class="bg-gray-50 text-left text-gray-700">
        <tr>
          <th class="px-4 py-3 text-sm font-semibold">Tanggal</th>
          <th class="px-4 py-3 text-sm font-semibold">Jam Masuk</th>
          <th class="px-4 py-3 text-sm font-semibold">Jam Pulang</th>
          <th class="px-4 py-3 text-sm font-semibold">Status</th>
        </tr>
      </thead>

      <tbody class="divide-y divide-gray-100">
        @forelse ($items as $row)
          @php
            $tgl = $row->tanggal ? $row->tanggal->format('Y-m-d') : '-';
            $jm  = $row->jam_masuk ? $row->jam_masuk->format('H:i') : '-';
            $jp  = $row->jam_pulang ? $row->jam_pulang->format('H:i') : '-';
            $st  = $row->status ?? '-';

            // warna badge
            $badge = match ($st) {
              'hadir'        => 'bg-emerald-100 text-emerald-700',
              'terlambat'    => 'bg-orange-100 text-orange-700',
              'izin'         => 'bg-sky-100 text-sky-700',
              'sakit'        => 'bg-violet-100 text-violet-700',
              'tidak hadir'  => 'bg-red-100 text-red-700',
              default        => 'bg-gray-100 text-gray-700',
            };
          @endphp
          <tr class="hover:bg-gray-50">
            <td class="px-4 py-3 text-sm text-gray-800">{{ $tgl }}</td>
            <td class="px-4 py-3 text-sm text-gray-800">{{ $jm }}</td>
            <td class="px-4 py-3 text-sm text-gray-800">{{ $jp }}</td>
            <td class="px-4 py-3 text-sm">
              <span class="inline-block px-2 py-1 rounded-full text-xs font-medium {{ $badge }}">
                {{ ucfirst($st) }}
              </span>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="4" class="px-4 py-6 text-center text-sm text-gray-500">
              Belum ada riwayat pada bulan ini.
            </td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>

  {{-- Pagination (kalau $items paginator) --}}
  @if (method_exists($items, 'links'))
    <div class="mt-3">
      {{ $items->onEachSide(1)->links() }}
    </div>
  @endif
</div>
@endsection
