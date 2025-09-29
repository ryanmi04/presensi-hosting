{{-- resources/views/user/riwayat_izin_user.blade.php --}}
@extends('user.app_user')

@section('content')
<div class="p-4">
  <h2 class="text-xl sm:text-2xl font-bold mb-4">Riwayat Izin</h2>

  {{-- Flash message --}}
  @if (session('success'))
    <div class="mb-3 p-3 rounded bg-emerald-50 text-emerald-700 border border-emerald-200">
      {{ session('success') }}
    </div>
  @endif
  @if ($errors->any())
    <div class="mb-3 p-3 rounded bg-red-50 text-red-700 border border-red-200">
      <ul class="list-disc list-inside">
        @foreach ($errors->all() as $e)
          <li>{{ $e }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  <div class="overflow-x-auto bg-white rounded-xl border border-gray-200 shadow-sm">
    <table class="min-w-full whitespace-nowrap">
      <thead class="bg-gray-50 text-left text-gray-700">
        <tr>
          <th class="px-4 py-3 text-sm font-semibold">Tanggal Mulai</th>
          <th class="px-4 py-3 text-sm font-semibold">Tanggal Akhir</th>
          <th class="px-4 py-3 text-sm font-semibold">Status Izin</th>
          <th class="px-4 py-3 text-sm font-semibold">Alasan</th>
          <th class="px-4 py-3 text-sm font-semibold">Status</th>
        </tr>
      </thead>

      <tbody class="divide-y divide-gray-100">
        @forelse ($items as $row)
          @php
            $mulai  = $row->tanggal_mulai ? $row->tanggal_mulai->format('Y-m-d') : '-';
            $akhir  = $row->tanggal_akhir ? $row->tanggal_akhir->format('Y-m-d') : '-';
            $jenis  = $row->jenis ?? '-';      // izin | sakit
            $alasan = $row->alasan ?: '-';
            $status = $row->status ?? '-';     // pending | diterima | ditolak

            $jenisClass = $jenis === 'sakit'
              ? 'bg-violet-100 text-violet-700'
              : 'bg-sky-100 text-sky-700';

            $statusClass = match ($status) {
              'pending'  => 'bg-gray-100 text-gray-700',
              'diterima' => 'bg-emerald-100 text-emerald-700',
              'ditolak'  => 'bg-red-100 text-red-700',
              default    => 'bg-gray-100 text-gray-700',
            };
          @endphp

          <tr class="hover:bg-gray-50">
            <td class="px-4 py-3 text-sm text-gray-700">{{ $mulai }}</td>
            <td class="px-4 py-3 text-sm text-gray-700">{{ $akhir }}</td>
            <td class="px-4 py-3 text-sm">
              <span class="px-2 py-1 rounded-full text-xs font-medium {{ $jenisClass }}">
                {{ ucfirst($jenis) }}
              </span>
            </td>
            <td class="px-4 py-3 text-sm text-gray-700 max-w-[24rem]">
              <span class="line-clamp-2 sm:line-clamp-3">{{ $alasan }}</span>
            </td>
            <td class="px-4 py-3 text-sm">
              <span class="px-2 py-1 rounded-full text-xs font-medium {{ $statusClass }}">
                {{ ucfirst($status) }}
              </span>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="5" class="px-4 py-6 text-center text-sm text-gray-500">
              Belum ada pengajuan izin.
            </td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>

  {{-- Pagination (jika $items adalah paginator) --}}
  @if (method_exists($items, 'links'))
    <div class="mt-3">
      {{ $items->onEachSide(1)->links() }}
    </div>
  @endif
</div>
@endsection
