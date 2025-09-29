@extends('admin.app_admin')

@section('content')
@php
use Illuminate\Support\Facades\Storage; // <-- untuk cek file eksis
  $mode=$mode ?? request('mode','harian');
  @endphp

  <div class="p-4">
  <h2 class="text-xl sm:text-2xl font-bold mb-4">Data Presensi</h2>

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

  {{-- Filter --}}
  <div class="mb-4 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
    <div class="flex w-full sm:w-auto rounded-lg border border-gray-200 overflow-hidden">
      <a href="{{ request()->fullUrlWithQuery(['mode' => 'harian']) }}"
        class="px-4 py-2 text-sm font-medium {{ $mode==='harian' ? 'bg-emerald-600 text-white' : 'bg-white text-gray-700 hover:bg-gray-50' }}">
        Hari
      </a>
      <a href="{{ request()->fullUrlWithQuery(['mode' => 'bulanan']) }}"
        class="px-4 py-2 text-sm font-medium border-l border-gray-200 {{ $mode==='bulanan' ? 'bg-emerald-600 text-white' : 'bg-white text-gray-700 hover:bg-gray-50' }}">
        Bulan
      </a>
      <a href="{{ request()->fullUrlWithQuery(['mode' => 'tahunan']) }}"
        class="px-4 py-2 text-sm font-medium border-l border-gray-200 {{ $mode==='tahunan' ? 'bg-emerald-600 text-white' : 'bg-white text-gray-700 hover:bg-gray-50' }}">
        Tahun
      </a>
    </div>

    <div class="flex items-center gap-2">
      {{-- ✅ Tambahkan id="filterForm" agar bisa auto-submit --}}
      <form method="GET" class="flex flex-wrap items-center gap-2" id="filterForm">
        <input type="hidden" name="mode" value="{{ $mode }}">

        @if($mode==='harian')
        {{-- ✅ id="filterDate" untuk auto-submit --}}
        <input type="date" name="date" id="filterDate"
          value="{{ $current_date ?? request('date') }}"
          class="rounded-lg border border-gray-300 px-3 py-2 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
        @elseif($mode==='bulanan')
        {{-- ✅ id="filterMonth" untuk auto-submit --}}
        <input type="month" name="month" id="filterMonth"
          value="{{ $current_month ?? request('month') }}"
          class="rounded-lg border border-gray-300 px-3 py-2 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
        @else
        {{-- ✅ id="filterYear" untuk auto-submit --}}
        <select name="year" id="filterYear"
          class="rounded-lg border border-gray-300 px-3 py-2 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
          @php $yr = (int)($current_year ?? request('year') ?? now()->year); @endphp
          @for($y = now()->year; $y >= now()->year - 5; $y--)
          <option value="{{ $y }}" {{ $y === $yr ? 'selected' : '' }}>{{ $y }}</option>
          @endfor
        </select>
        @endif

        <div class="flex items-stretch">
          <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama/divisi/jabatan/status/tanggal/catatan"
            class="rounded-l-lg border border-gray-300 px-3 py-2 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 w-64">
          <button type="submit"
            class="rounded-r-lg border border-l-0 border-emerald-600 bg-emerald-600 text-white px-3 flex items-center justify-center hover:bg-emerald-700"
            title="Cari" aria-label="Cari">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M21 21l-4.35-4.35M10 18a8 8 0 100-16 8 8 0 000 16z" />
            </svg>
          </button>
        </div>
      </form>

      {{-- Tombol Export CSV (ikut query aktif) --}}
      <a
        href="{{ route('admin.data.presensi.export') . (request()->getQueryString() ? ('?' . request()->getQueryString()) : '') }}"
        class="inline-flex items-center gap-2 rounded-lg border border-emerald-600 text-emerald-700 px-3 py-2 hover:bg-emerald-50"
        title="Export CSV sesuai filter saat ini">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
            d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M7 10l5 5m0 0l5-5m-5 5V4" />
        </svg>
        Export
      </a>
    </div>
  </div>

  <div class="mt-3 text-sm text-gray-600">
    Total data: <span class="font-medium">{{ $items->count() }}</span>
  </div>
  {{-- Tabel (scroll only di panel ini) --}}
  <div class="rounded-xl border border-gray-200 shadow-sm overflow-hidden">
    <div class="max-h-[70vh] overflow-y-auto overflow-x-auto">
      <table class="min-w-full whitespace-nowrap">
        <thead class="bg-gray-50 text-left text-gray-700 sticky top-0 z-10">
          <tr>
            <th class="px-4 py-3 text-sm font-semibold">NIK</th> {{-- ganti ID -> NIK --}}
            <th class="px-4 py-3 text-sm font-semibold">Nama</th>
            <th class="px-4 py-3 text-sm font-semibold">Divisi</th>
            <th class="px-4 py-3 text-sm font-semibold">Jabatan</th>
            <th class="px-4 py-3 text-sm font-semibold">Jam Masuk</th>
            <th class="px-4 py-3 text-sm font-semibold">Jam Pulang</th>
            <th class="px-4 py-3 text-sm font-semibold">Tanggal</th>
            <th class="px-4 py-3 text-sm font-semibold">Status Presensi</th>
            <th class="px-4 py-3 text-sm font-semibold">Catatan</th>
            <th class="px-4 py-3 text-sm font-semibold">Foto</th>
            <th class="px-4 py-3 text-sm font-semibold text-center">Aksi</th>
          </tr>
        </thead>

        <tbody class="divide-y divide-gray-100">
          @forelse($items as $row)
          @php
          $nama = $row->karyawan->nama ?? '-';
          $divisi = $row->karyawan->divisi ?? '-';
          $jabatan = $row->karyawan->jabatan ?? '-';
          $nik = $row->karyawan->nik ?? '-';
          $jm = $row->jam_masuk ? $row->jam_masuk->format('H:i') : '-';
          $jp = $row->jam_pulang ? $row->jam_pulang->format('H:i') : '-';
          $tgl = $row->tanggal ? $row->tanggal->format('Y-m-d') : '-';
          $status = $row->status;

          $badgeClass = match ($status) {
          'hadir' => 'bg-emerald-100 text-emerald-700',
          'izin' => 'bg-sky-100 text-sky-700',
          'sakit' => 'bg-violet-100 text-violet-700',
          'tidak hadir' => 'bg-red-100 text-red-700',
          default => 'bg-gray-100 text-gray-700',
          };

          $pathMasuk = $row->foto_masuk ?: null;
          $pathPulang = $row->foto_pulang ?: null;
          $hasMasuk = !empty($pathMasuk);
          $hasPulang = !empty($pathPulang);
          $urlMasuk = $hasMasuk ? route('admin.data.presensi.foto.show', ['presensi'=>$row->id_presensi, 'jenis'=>'masuk']) : '';
          $urlPulang = $hasPulang ? route('admin.data.presensi.foto.show', ['presensi'=>$row->id_presensi, 'jenis'=>'pulang']) : '';
          @endphp

          <tr class="hover:bg-gray-50">
            <td class="px-4 py-3 text-sm text-gray-700">{{ $nik }}</td>
            <td class="px-4 py-3 text-sm font-medium text-gray-900">{{ $nama }}</td>
            <td class="px-4 py-3 text-sm text-gray-700">{{ $divisi }}</td>
            <td class="px-4 py-3 text-sm text-gray-700">{{ $jabatan }}</td>
            <td class="px-4 py-3 text-sm text-gray-700">{{ $jm }}</td>
            <td class="px-4 py-3 text-sm text-gray-700">{{ $jp }}</td>
            <td class="px-4 py-3 text-sm text-gray-700">{{ $tgl }}</td>
            <td class="px-4 py-3 text-sm">
              <span class="px-2 py-1 rounded-full text-xs font-medium {{ $badgeClass }}">
                {{ ucfirst($status) }}
              </span>
            </td>
            <td class="px-4 py-3 text-sm text-gray-700">
              {{ $row->catatan ?: '-' }}
            </td>
            <td class="px-4 py-3 text-sm">
              <button type="button"
                class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg border hover:bg-gray-50 disabled:opacity-50"
                title="Lihat Foto Absen"
                data-url-masuk="{{ $urlMasuk }}"
                data-url-pulang="{{ $urlPulang }}"
                data-has-masuk="{{ $hasMasuk ? '1' : '0' }}"
                data-has-pulang="{{ $hasPulang ? '1' : '0' }}"
                onclick="openPhotoModal(this)"
                {{ !$hasMasuk && !$hasPulang ? 'disabled' : '' }}>
                {{-- icon eye --}}
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-gray-700" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                    d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                  <circle cx="12" cy="12" r="3" />
                </svg>
                <span class="text-xs text-gray-700">View</span>
              </button>
            </td>
            <td class="px-4 py-3">
              <form method="POST"
                action="{{ route('admin.data.presensi.status.update', $row->id_presensi) }}"
                class="flex items-center gap-2 justify-center">
                @csrf
                @method('PUT')
                <select name="status"
                  class="text-sm rounded border border-gray-300 px-2 py-1 focus:outline-none focus:ring-2 focus:ring-emerald-500">
                  @foreach(['hadir','tidak hadir','izin','sakit'] as $opt)
                  <option value="{{ $opt }}" {{ $opt===$status ? 'selected' : '' }}>
                    {{ ucfirst($opt) }}
                  </option>
                  @endforeach
                </select>
                {{-- ganti teks "Simpan" -> ikon save saja --}}
                <button type="submit"
                  class="px-3 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-sm"
                  title="Simpan" aria-label="Simpan">
                  <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mx-auto" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M17 3H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V7z" />
                    <path d="M17 3v6H7V3" />
                    <path d="M7 13h10v8H7z" />
                  </svg>
                </button>
              </form>
            </td>
          </tr>
          @empty
          <tr>
            <td colspan="11" class="px-4 py-6 text-center text-sm text-gray-500">
              Belum ada data presensi pada rentang ini.
            </td>
          </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
  </div>

  {{-- Modal Foto --}}
  <div id="photoModal" class="fixed inset-0 z-[60] hidden">
    <div class="absolute inset-0 bg-black/50" onclick="closePhotoModal()"></div>
    <div class="relative mx-auto my-8 w-[95%] max-w-4xl bg-white rounded-2xl shadow-xl overflow-hidden">
      <div class="px-5 py-3  flex items-center justify-between">
        <h3 class="font-semibold">Foto Absen</h3>
        <button class="p-2 rounded-lg hover:bg-gray-100" onclick="closePhotoModal()">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
          </svg>
        </button>
      </div>

      <div class="p-5 grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
          <div class="mb-2 font-medium">Absen Masuk</div>
          <div class="aspect-video bg-gray-50 border rounded-xl flex items-center justify-center overflow-hidden">
            <img id="imgMasuk" alt="Foto Absen Masuk" class="hidden w-full h-full object-contain">
            <div id="emptyMasuk" class="text-sm text-gray-500">Belum ada foto</div>
          </div>
        </div>
        <div>
          <div class="mb-2 font-medium">Absen Pulang</div>
          <div class="aspect-video bg-gray-50 border rounded-xl flex items-center justify-center overflow-hidden">
            <img id="imgPulang" alt="Foto Absen Pulang" class="hidden w-full h-full object-contain">
            <div id="emptyPulang" class="text-sm text-gray-500">Belum ada foto</div>
          </div>
        </div>
      </div>

      <div class="px-5 pb-5 flex justify-end">
        <button class="px-4 py-2 rounded-xl border bg-white hover:bg-gray-50" onclick="closePhotoModal()">Tutup</button>
      </div>
    </div>
  </div>

  {{-- Script --}}
  <script>
    // Batasi scroll body agar panel tabel yang scroll
    (function() {
      const prev = document.body.style.overflow;
      document.body.style.overflow = 'hidden';
      window.addEventListener('beforeunload', function() {
        document.body.style.overflow = prev;
      });
    })();

    // Modal foto
    function openPhotoModal(btn) {
      const urlMasuk = btn.getAttribute('data-url-masuk') || '';
      const urlPulang = btn.getAttribute('data-url-pulang') || '';
      const hasMasuk = btn.getAttribute('data-has-masuk') === '1';
      const hasPulang = btn.getAttribute('data-has-pulang') === '1';

      const modal = document.getElementById('photoModal');
      const imgMasuk = document.getElementById('imgMasuk');
      const imgPulang = document.getElementById('imgPulang');
      const emptyMasuk = document.getElementById('emptyMasuk');
      const emptyPulang = document.getElementById('emptyPulang');

      // reset
      imgMasuk.src = '';
      imgMasuk.classList.add('hidden');
      emptyMasuk.classList.remove('hidden');
      imgPulang.src = '';
      imgPulang.classList.add('hidden');
      emptyPulang.classList.remove('hidden');

      if (hasMasuk && urlMasuk) {
        imgMasuk.src = urlMasuk;
        imgMasuk.onload = () => {
          imgMasuk.classList.remove('hidden');
          emptyMasuk.classList.add('hidden');
        };
        imgMasuk.onerror = () => {
          imgMasuk.classList.add('hidden');
          emptyMasuk.classList.remove('hidden');
        };
      }
      if (hasPulang && urlPulang) {
        imgPulang.src = urlPulang;
        imgPulang.onload = () => {
          imgPulang.classList.remove('hidden');
          emptyPulang.classList.add('hidden');
        };
        imgPulang.onerror = () => {
          imgPulang.classList.add('hidden');
          emptyPulang.classList.remove('hidden');
        };
      }

      modal.classList.remove('hidden');
    }

    function closePhotoModal() {
      document.getElementById('photoModal').classList.add('hidden');
    }

    // ✅ Auto-submit saat tanggal/bulan/tahun diubah
    (function() {
      const form = document.getElementById('filterForm');
      if (!form) return;
      const submitNow = () => form.submit();

      const dateInput = document.getElementById('filterDate');
      const monthInput = document.getElementById('filterMonth');
      const yearSelect = document.getElementById('filterYear');

      if (dateInput) {
        dateInput.addEventListener('change', submitNow);
        dateInput.addEventListener('input', () => {
          if (dateInput.value) submitNow();
        });
      }
      if (monthInput) {
        monthInput.addEventListener('change', submitNow);
        monthInput.addEventListener('input', () => {
          if (monthInput.value) submitNow();
        });
      }
      if (yearSelect) {
        yearSelect.addEventListener('change', submitNow);
      }
    })();
  </script>
  @endsection