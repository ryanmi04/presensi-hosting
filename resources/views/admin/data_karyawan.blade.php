@extends('admin.app_admin')

@php
    // siapkan nilai Blade lebih dulu
    $updateTpl = route('admin.data.karyawan.update', ['id' => '__ID__']);
    $pwTpl = route('admin.data.karyawan.password.update', ['id' => '__ID__']);

    $hasErrors = $errors->any() ? 1 : 0;
    $which = old('_open', '');
    $oldId = old('id', '');

    // fallback q
    $q = $q ?? request('q', '');
@endphp

@if (session('success'))
    <div class="mb-3 p-3 rounded bg-emerald-50 ...">
        {{ session('success') }}
    </div>
@endif

@section('content')
    {{-- Tambahkan x-data di wrapper agar $dispatch bisa bekerja --}}
    <div class="p-4" x-data>
        <h2 class="text-xl sm:text-2xl font-bold mb-4">Data Karyawan</h2>

        {{-- Flash sukses --}}
        @if (session('success'))
            <div class="mb-3 p-3 rounded bg-emerald-50 text-emerald-700 border border-emerald-200">
                {{ session('success') }}
            </div>
        @endif

        <!-- Toolbar -->
        <div class="flex flex-col sm:flex-row gap-3 sm:items-center sm:justify-between mb-4">
            <button id="btnOpenCreate"
                class="inline-flex items-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 rounded-lg shadow-sm">
                Tambah Karyawan
            </button>

            <form id="formSearch" method="GET" action="{{ route('admin.data.karyawan') }}" class="sm:w-80"
                autocomplete="off">
                <div class="relative">
                    <input id="searchInput" type="text" name="q" value="{{ $q }}"
                        {{-- browser akan fokuskan input saat load --}}
                        class="w-full rounded-lg border border-gray-300 px-4 py-2 pr-12 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500"
                        placeholder="Cari Karyawan" />
                    <button type="submit"
                        class="absolute right-1.5 top-1/2 -translate-y-1/2 inline-flex items-center justify-center
             h-8 w-8 rounded-md hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-emerald-500"
                        aria-label="Cari" title="Cari">
                        <!-- ikon kaca pembesar -->
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"
                            class="w-5 h-5 text-gray-600">
                            <path fill-rule="evenodd"
                                d="M10.5 3.75a6.75 6.75 0 1 0 4.26 11.98l3.76 3.76a.75.75 0 1 0 1.06-1.06l-3.76-3.76A6.75 6.75 0 0 0 10.5 3.75Zm-5.25 6.75a5.25 5.25 0 1 1 10.5 0 5.25 5.25 0 0 1-10.5 0Z"
                                clip-rule="evenodd" />
                        </svg>
                    </button>
                </div>
            </form>

        </div>

        <!-- Tabel -->
        <div class="overflow-x-auto bg-white rounded-xl border border-gray-200 shadow-sm">
            <table class="min-w-full whitespace-nowrap">
                <thead class="bg-gray-50 text-left text-gray-700">
                    <tr>
                        <th class="px-4 py-3 text-sm font-semibold">NIK</th>
                        <th class="px-4 py-3 text-sm font-semibold">Nama</th>
                        <th class="px-4 py-3 text-sm font-semibold">Email</th>
                        <th class="px-4 py-3 text-sm font-semibold">Divisi</th>
                        <th class="px-4 py-3 text-sm font-semibold">Jabatan</th>
                        <th class="px-4 py-3 text-sm font-semibold">Role</th>
                        <th class="px-4 py-3 text-sm font-semibold text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100" id="tableBody">
                    @forelse ($karyawans as $k)
                        <tr class="hover:bg-gray-50" data-row-id="{{ $k->id_karyawan }}">
                            <td class="px-4 py-3 text-sm text-gray-700">{{ $k->nik }}</td>
                            <td class="px-4 py-3 text-sm text-gray-700">{{ $k->nama }}</td>
                            <td class="px-4 py-3 text-sm text-gray-700">{{ $k->email }}</td>
                            <td class="px-4 py-3 text-sm text-gray-700">{{ $k->divisi }}</td>
                            <td class="px-4 py-3 text-sm text-gray-700">{{ $k->jabatan }}</td>
                            <td class="px-4 py-3 text-sm text-gray-700">{{ $k->role }}</td>
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-2 justify-end">

                                    {{-- Tombol Ubah Data: dispatch event Alpine --}}
                                    <button type="button"
                                        class="px-3 py-1.5 rounded-lg border border-emerald-600 text-emerald-700 hover:bg-emerald-50 text-sm"
                                        @click="$dispatch('open-edit', {
                    id: '{{ $k->id_karyawan }}',
                    nik: @js($k->nik),
                    nama: @js($k->nama),
                    alamat: @js($k->alamat),
                    email: @js($k->email),
                    divisi: @js($k->divisi),
                    jabatan: @js($k->jabatan),
                    role: @js($k->role)
                  })">Ubah
                                        Data</button>

                                    {{-- (opsional) Tombol Password masih pakai handler lama / modal lain --}}

                                    <button type="button"
                                        class="px-3 py-1.5 rounded-lg border border-amber-600 text-amber-700 hover:bg-amber-50 text-sm"
                                        @click="$dispatch('open-password', { id: '{{ $k->id_karyawan }}', nama: @js($k->nama) })">Ubah
                                        Password</button>

                                    <a href="{{ route('admin.data.karyawan.destroy', $k->id_karyawan) }}"
                                        data-confirm-delete="true"
                                        class="px-3 py-1.5 rounded-lg border border-red-600 text-red-700 hover:bg-red-50 text-sm">
                                        Hapus
                                    </a>



                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="px-4 py-6 text-center text-gray-500">Belum ada data</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $karyawans->links() }}
        </div>
    </div>

    {{-- ======================= MODALS ======================= --}}
    <style>
        .modal {
            display: none;
        }

        .modal.show {
            display: flex;
        }

        [x-cloak] {
            display: none !important;
        }
    </style>

    @include('admin.modals.create_karyawan')
    @include('admin.modals.edit_karyawan') {{-- <= modal edit yang mendengar @open-edit.window --}}
    @include('admin.modals.password_karyawan')

    {{-- State & Template route untuk JS eksternal --}}
    <div id="pageState" data-has-errors="{{ $hasErrors }}" data-which="{{ $which }}"
        data-id="{{ $oldId }}"></div>

    <div id="routeTpl" data-update="{{ $updateTpl }}" data-pw="{{ $pwTpl }}"></div>

    {{-- (Opsional) Jika ada JS halaman lain, pastikan tidak error --}}
    @vite('resources/js/admin/data_karyawan.js')
@endsection
