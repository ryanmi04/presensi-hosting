@extends('admin.app_admin')

@section('content')
@php
  use Illuminate\Support\Facades\Storage;
@endphp

<div class="p-4">
  <h2 class="text-xl sm:text-2xl font-bold mb-4">Pengajuan Izin</h2>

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

  {{-- Filter pencarian sederhana --}}
  <form method="GET" class="mb-4 flex items-stretch gap-2">
    <input type="text" name="q" value="{{ $q ?? request('q') }}" placeholder="Cari nama/divisi/jabatan/jenis/status/alasan"
           class="rounded-l-lg border border-gray-300 px-3 py-2 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 w-80">
    <button type="submit"
            class="rounded-r-lg border border-l-0 border-emerald-600 bg-emerald-600 text-white px-3 flex items-center justify-center hover:bg-emerald-700">
      <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="M21 21l-4.35-4.35M10 18a8 8 0 100-16 8 8 0 000 16z" />
      </svg>
    </button>
  </form>

  {{-- Tabel --}}
  <div class="overflow-x-auto bg-white rounded-xl border border-gray-200 shadow-sm">
    <table class="min-w-full whitespace-nowrap">
      <thead class="bg-gray-50 text-left text-gray-700">
        <tr>
          <th class="px-4 py-3 text-sm font-semibold">ID</th>
          <th class="px-4 py-3 text-sm font-semibold">Nama</th>
          <th class="px-4 py-3 text-sm font-semibold">Jabatan</th>
          <th class="px-4 py-3 text-sm font-semibold">Divisi</th>
          <th class="px-4 py-3 text-sm font-semibold">Status Izin</th>
          <th class="px-4 py-3 text-sm font-semibold">Tanggal Mulai</th>
          <th class="px-4 py-3 text-sm font-semibold">Tanggal Akhir</th>
          <th class="px-4 py-3 text-sm font-semibold">Alasan</th>
          <th class="px-4 py-3 text-sm font-semibold">Bukti</th>
          <th class="px-4 py-3 text-sm font-semibold">Status</th>
        </tr>
      </thead>

      <tbody class="divide-y divide-gray-100">
        @forelse ($items as $row)
          @php
            $nama    = $row->karyawan->nama    ?? '-';
            $jabatan = $row->karyawan->jabatan ?? '-';
            $divisi  = $row->karyawan->divisi  ?? '-';

            $mulai   = $row->tanggal_mulai? $row->tanggal_mulai->format('Y-m-d') : '-';
            $akhir   = $row->tanggal_akhir? $row->tanggal_akhir->format('Y-m-d') : '-';
            $alasan  = $row->alasan ?: '-';

            $jenis   = $row->jenis;   // izin | sakit
            $status  = $row->status;  // pending | diterima | ditolak

            $hasFile = $row->bukti_path && Storage::disk('local')->exists($row->bukti_path);
            $buktiUrl = $hasFile ? route('admin.izin.bukti.show', $row->id_izin) : '';
          @endphp
          <tr class="hover:bg-gray-50">
            <td class="px-4 py-3 text-sm text-gray-700">{{ $row->id_izin }}</td>
            <td class="px-4 py-3 text-sm font-medium text-gray-900">{{ $nama }}</td>
            <td class="px-4 py-3 text-sm text-gray-700">{{ $jabatan }}</td>
            <td class="px-4 py-3 text-sm text-gray-700">{{ $divisi }}</td>

            <td class="px-4 py-3 text-sm">
              <span class="px-2 py-1 rounded-full text-xs font-medium
                {{ $jenis==='sakit' ? 'bg-violet-100 text-violet-700' : 'bg-sky-100 text-sky-700' }}">
                {{ ucfirst($jenis) }}
              </span>
            </td>

            <td class="px-4 py-3 text-sm text-gray-700">{{ $mulai }}</td>
            <td class="px-4 py-3 text-sm text-gray-700">{{ $akhir }}</td>
            <td class="px-4 py-3 text-sm text-gray-700">{{ $alasan }}</td>

            <td class="px-4 py-3 text-sm">
              <button type="button"
                      class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg border hover:bg-gray-50 disabled:opacity-50"
                      title="Lihat bukti"
                      onclick="openBukti(this)"
                      data-url="{{ $buktiUrl }}"
                      {{ $hasFile ? '' : 'disabled' }}>
                {{-- Icon eye --}}
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-gray-700" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                        d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                  <circle cx="12" cy="12" r="3" />
                </svg>
                <span class="text-xs text-gray-700">View</span>
              </button>
            </td>

            <td class="px-4 py-3 text-sm">
              <form method="POST" action="{{ route('admin.izin.status.update', $row->id_izin) }}" class="flex items-center gap-2">
                @csrf
                @method('PUT')
                <select name="status"
                  class="status-select rounded-lg px-3 py-1.5 text-sm font-medium border border-gray-300">
                  <option value="pending"  {{ $status==='pending' ? 'selected' : '' }}>Pending</option>
                  <option value="diterima" {{ $status==='diterima' ? 'selected' : '' }}>Diterima</option>
                  <option value="ditolak"  {{ $status==='ditolak' ? 'selected' : '' }}>Ditolak</option>
                </select>
                <button type="submit"
                        class="px-3 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-sm">
                  Simpan
                </button>
              </form>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="10" class="px-4 py-6 text-center text-sm text-gray-500">
              Belum ada pengajuan.
            </td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>

  {{-- Pagination --}}
  <div class="mt-3">
    {{ $items->onEachSide(1)->links() }}
  </div>
</div>

{{-- Modal untuk preview bukti (gambar) atau fallback ke tab baru (PDF) --}}
<div id="buktiModal" class="fixed inset-0 z-50 hidden">
  <div class="absolute inset-0 bg-black/50" onclick="closeBukti()"></div>
  <div class="relative mx-auto my-8 w-[95%] max-w-4xl bg-white rounded-2xl shadow-xl overflow-hidden">
    <div class="px-5 py-3 flex items-center justify-between">
      <h3 class="font-semibold">Bukti Pengajuan</h3>
      <button class="p-2 rounded-lg hover:bg-gray-100" onclick="closeBukti()">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
        </svg>
      </button>
    </div>
    <div class="p-5">
      <div class="aspect-video bg-gray-50 border rounded-xl flex items-center justify-center overflow-hidden">
        <img id="buktiImg" alt="Bukti" class="hidden w-full h-full object-contain">
        <div id="buktiEmpty" class="text-sm text-gray-500">Tidak dapat menampilkan pratinjau.</div>
      </div>
      <div class="mt-3 text-right">
        <a id="buktiOpenNew" href="#" target="_blank" class="text-sm text-emerald-700 hover:underline">Buka di tab baru</a>
      </div>
    </div>
  </div>
</div>

<script>
  function openBukti(btn) {
    const url = btn.getAttribute('data-url') || '';
    if (!url) return;

    // kalau PDF: langsung tab baru (browser handle pdf viewer)
    if (url.toLowerCase().endsWith('.pdf')) {
      window.open(url, '_blank');
      return;
    }

    // coba load sebagai image dalam modal
    const modal = document.getElementById('buktiModal');
    const img   = document.getElementById('buktiImg');
    const empty = document.getElementById('buktiEmpty');
    const open  = document.getElementById('buktiOpenNew');

    img.src = '';
    img.classList.add('hidden');
    empty.classList.remove('hidden');

    img.onload = () => { img.classList.remove('hidden'); empty.classList.add('hidden'); };
    img.onerror = () => { img.classList.add('hidden'); empty.classList.remove('hidden'); };

    img.src = url;
    open.href = url;

    modal.classList.remove('hidden');
  }

  function closeBukti() {
    document.getElementById('buktiModal').classList.add('hidden');
  }

  // Warna select status
  function updateSelectColor(select) {
    select.classList.remove(
      'bg-gray-100','text-gray-700',
      'bg-emerald-100','text-emerald-700',
      'bg-red-100','text-red-700'
    );
    if (select.value === 'pending') {
      select.classList.add('bg-gray-100','text-gray-700');
    } else if (select.value === 'diterima') {
      select.classList.add('bg-emerald-100','text-emerald-700');
    } else if (select.value === 'ditolak') {
      select.classList.add('bg-red-100','text-red-700');
    }
  }

  document.querySelectorAll('.status-select').forEach(sel => {
    updateSelectColor(sel);
    sel.addEventListener('change', () => updateSelectColor(sel));
  });
</script>
@endsection
