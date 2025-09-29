{{-- resources/views/admin/modals/create_karyawan.blade.php --}}
{{-- Livewire modal — UI diperbarui sesuai desain baru, TANPA Alpine. --}}

{{-- Selalu ada satu root element --}}
<div wire:ignore.self>
  @if ($open)
    {{-- Overlay Modal --}}
    <div
      id="modalCreate"
      class="fixed inset-0 z-[9999] flex items-center justify-center bg-black/70"
      role="dialog" aria-modal="true" aria-labelledby="modalCreateTitle"
      @keydown.escape.window="$wire.close()"
    >
      {{-- Klik area gelap untuk menutup --}}
      <div class="absolute inset-0" role="presentation" aria-hidden="true" wire:click="close"></div>

      {{-- Panel Modal --}}
      <div class="relative z-10 w-[96%] max-w-2xl" @click.stop tabindex="-1" data-modal-panel>
        <div class="bg-white rounded-2xl shadow-2xl ring-1 ring-black/5 overflow-hidden">

          {{-- Header --}}
          <div class="sticky top-0 z-20 flex items-center justify-between px-5 py-3
                      bg-gradient-to-r from-emerald-600 to-emerald-500 text-white">
            <div class="flex items-center gap-3">
              <span class="inline-flex h-9 w-9 items-center justify-center rounded-xl bg-white/20">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                  <path d="M12 6v12M6 12h12" stroke-width="2" stroke-linecap="round" />
                </svg>
              </span>
              <h3 id="modalCreateTitle" class="text-base sm:text-lg font-semibold">
                Tambah Karyawan
              </h3>
            </div>

            <button type="button"
                    class="inline-flex h-9 w-9 items-center justify-center rounded-lg
                           hover:bg-white/10 focus:outline-none focus:ring-2 focus:ring-white/60"
                    aria-label="Tutup modal" wire:click="close">
              <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                <path d="M6 6l12 12M6 18L18 6" stroke-width="2" stroke-linecap="round" />
              </svg>
            </button>
          </div>

          {{-- Body (scrollable) --}}
          <div class="max-h-[70vh] overflow-y-auto px-5 py-5">
            <form wire:submit.prevent="store"
                  class="grid grid-cols-1 sm:grid-cols-2 gap-4"
                  novalidate>
              {{-- Info kecil --}}
              <div class="sm:col-span-2 -mt-1 -mb-1 text-sm text-gray-600">
                <span>Kolom bertanda <span class="text-red-600">*</span> wajib diisi.</span>
              </div>

              {{-- NIK --}}
              <div class="sm:col-span-1">
                <label class="text-sm font-medium text-gray-700">
                  NIK <span class="text-red-600">*</span>
                </label>
                <div class="relative mt-1">
                  <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                    <svg class="h-4 w-4 text-gray-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                      <path d="M3 5h18M3 12h18M3 19h18" stroke-width="2" stroke-linecap="round" />
                    </svg>
                  </span>
                  <input type="text" wire:model.defer="nik"
                         aria-invalid="{{ $errors->has('nik') ? 'true' : 'false' }}"
                         @class([
                           'w-full rounded-xl border bg-white/80 px-3 py-2 pl-10 focus:outline-none',
                           'focus:ring-emerald-500 focus:border-emerald-500 border-gray-300' => !$errors->has('nik'),
                           'border-red-400 focus:ring-red-500 focus:border-red-500' => $errors->has('nik'),
                         ])
                         placeholder="Masukkan NIK" autofocus>
                </div>
                @error('nik')
                  <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
              </div>

              {{-- Nama --}}
              <div class="sm:col-span-1 sm:col-start-2">
                <label class="text-sm font-medium text-gray-700">
                  Nama <span class="text-red-600">*</span>
                </label>
                <input type="text" wire:model.defer="nama"
                       aria-invalid="{{ $errors->has('nama') ? 'true' : 'false' }}"
                       @class([
                         'mt-1 w-full rounded-xl border bg-white/80 px-3 py-2 focus:outline-none',
                         'focus:ring-emerald-500 focus:border-emerald-500 border-gray-300' => !$errors->has('nama'),
                         'border-red-400 focus:ring-red-500 focus:border-red-500' => $errors->has('nama'),
                       ])
                       placeholder="Nama lengkap">
                @error('nama')
                  <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
              </div>

              {{-- Alamat --}}
              <div class="sm:col-span-2">
                <label class="text-sm font-medium text-gray-700">
                  Alamat <span class="text-red-600">*</span>
                </label>
                <input type="text" wire:model.defer="alamat"
                       aria-invalid="{{ $errors->has('alamat') ? 'true' : 'false' }}"
                       @class([
                         'mt-1 w-full rounded-xl border bg-white/80 px-3 py-2 focus:outline-none',
                         'focus:ring-emerald-500 focus:border-emerald-500 border-gray-300' => !$errors->has('alamat'),
                         'border-red-400 focus:ring-red-500 focus:border-red-500' => $errors->has('alamat'),
                       ])
                       placeholder="Jl. Contoh No. 123, Kota">
                @error('alamat')
                  <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
              </div>

              {{-- Email --}}
              <div class="sm:col-span-1">
                <label class="text-sm font-medium text-gray-700">
                  Email <span class="text-red-600">*</span>
                </label>
                <div class="relative mt-1">
                  <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                    <svg class="h-4 w-4 text-gray-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                      <path d="M4 6l8 6 8-6" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                      <rect x="4" y="6" width="16" height="12" rx="2" ry="2" stroke-width="2" />
                    </svg>
                  </span>
                  <input type="email" wire:model.defer="email" autocomplete="email"
                         aria-invalid="{{ $errors->has('email') ? 'true' : 'false' }}"
                         @class([
                           'w-full rounded-xl border bg-white/80 px-3 py-2 pl-10 focus:outline-none',
                           'focus:ring-emerald-500 focus:border-emerald-500 border-gray-300' => !$errors->has('email'),
                           'border-red-400 focus:ring-red-500 focus:border-red-500' => $errors->has('email'),
                         ])
                         placeholder="nama@perusahaan.com">
                </div>
                @error('email')
                  <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
              </div>

              {{-- Password + Konfirmasi (pakai properti Livewire: new_password & new_password_confirmation) --}}
              <fieldset class="sm:col-span-2">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                  <div>
                    <label class="text-sm font-medium text-gray-700">
                      Password <span class="text-red-600">*</span>
                    </label>
                    <div class="relative mt-1">
                      <input type="password" wire:model.defer="new_password" autocomplete="new-password"
                             id="createPass"
                             aria-invalid="{{ $errors->has('new_password') ? 'true' : 'false' }}"
                             @class([
                               'w-full rounded-xl border bg-white/80 px-3 py-2 pr-10 focus:outline-none',
                               'focus:ring-emerald-500 focus:border-emerald-500 border-gray-300' => !$errors->has('new_password'),
                               'border-red-400 focus:ring-red-500 focus:border-red-500' => $errors->has('new_password'),
                             ])
                             placeholder="Minimal 6 karakter">
                      <button type="button"
                              class="absolute inset-y-0 right-0 px-3 text-gray-500 hover:text-gray-700"
                              aria-label="Tampilkan password" data-toggle-password="#createPass">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                          <path d="M2.458 12C3.732 7.943 7.523 5 12 5s8.268 2.943 9.542 7c-1.274 4.057-5.065 7-9.542 7S3.732 16.057 2.458 12z" stroke-width="2" />
                          <circle cx="12" cy="12" r="3" stroke-width="2" />
                        </svg>
                      </button>
                    </div>
                    <p class="mt-1 text-xs text-gray-500">
                      Minimal 6 karakter, wajib 1 huruf besar & 1 angka.
                    </p>
                    @error('new_password')
                      <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                  </div>

                  <div>
                    <label class="text-sm font-medium text-gray-700">
                      Konfirmasi Password <span class="text-red-600">*</span>
                    </label>
                    <div class="relative mt-1">
                      <input type="password" wire:model.defer="new_password_confirmation" autocomplete="new-password"
                             id="createPassConfirm"
                             aria-invalid="{{ $errors->has('new_password_confirmation') ? 'true' : 'false' }}"
                             @class([
                               'w-full rounded-xl border bg-white/80 px-3 py-2 pr-10 focus:outline-none',
                               'focus:ring-emerald-500 focus:border-emerald-500 border-gray-300' => !$errors->has('new_password_confirmation'),
                               'border-red-400 focus:ring-red-500 focus:border-red-500' => $errors->has('new_password_confirmation'),
                             ])
                             placeholder="Ulangi password">
                      <button type="button"
                              class="absolute inset-y-0 right-0 px-3 text-gray-500 hover:text-gray-700"
                              aria-label="Tampilkan password" data-toggle-password="#createPassConfirm">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                          <path d="M2.458 12C3.732 7.943 7.523 5 12 5s8.268 2.943 9.542 7c-1.274 4.057-5.065 7-9.542 7S3.732 16.057 2.458 12z" stroke-width="2" />
                          <circle cx="12" cy="12" r="3" stroke-width="2" />
                        </svg>
                      </button>
                    </div>
                    @error('new_password_confirmation')
                      <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                  </div>
                </div>
              </fieldset>

              {{-- Foto + preview (pakai Livewire temporaryUrl) --}}
              <div class="sm:col-span-2">
                <label class="text-sm font-medium text-gray-700">Foto (opsional)</label>
                <div class="mt-1 grid grid-cols-1 sm:grid-cols-3 gap-3">
                  <div class="sm:col-span-2">
                    <input type="file" wire:model="foto" accept=".jpg,.jpeg,.png,.webp"
                           aria-invalid="{{ $errors->has('foto') ? 'true' : 'false' }}"
                           @class([
                             'w-full rounded-xl border border-dashed bg-white/60 px-3 py-2 file:mr-3 file:rounded-lg file:border-0 file:bg-emerald-600 file:px-3 file:py-1.5 file:text-white hover:border-emerald-300 focus:outline-none',
                             'border-gray-300 focus:ring-emerald-500 focus:border-emerald-500' => !$errors->has('foto'),
                             'border-red-400 focus:ring-red-500 focus:border-red-500' => $errors->has('foto'),
                           ])>
                    <p class="mt-1 text-xs text-gray-500">Maks 2 MB • JPG/PNG/WebP.</p>
                    @error('foto')
                      <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                  </div>
                  <div class="sm:col-span-1">
                    <div class="aspect-square rounded-xl border border-gray-200 bg-gray-50 overflow-hidden grid place-items-center">
                      @if ($foto)
                        <img src="{{ $foto->temporaryUrl() }}" alt="Preview foto baru" class="h-full w-full object-cover" />
                      @else
                        <span class="text-xs text-gray-400">Preview</span>
                      @endif
                    </div>
                  </div>
                </div>
              </div>

              {{-- Divisi --}}
              <div class="sm:col-span-1">
                <label class="text-sm font-medium text-gray-700">
                  Divisi <span class="text-red-600">*</span>
                </label>
                <input type="text" wire:model.defer="divisi"
                       aria-invalid="{{ $errors->has('divisi') ? 'true' : 'false' }}"
                       @class([
                         'mt-1 w-full rounded-xl border bg-white/80 px-3 py-2 focus:outline-none',
                         'focus:ring-emerald-500 focus:border-emerald-500 border-gray-300' => !$errors->has('divisi'),
                         'border-red-400 focus:ring-red-500 focus:border-red-500' => $errors->has('divisi'),
                       ])
                       placeholder="Mis. Operasional">
                @error('divisi')
                  <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
              </div>

              {{-- Jabatan --}}
              <div class="sm:col-span-1">
                <label class="text-sm font-medium text-gray-700">
                  Jabatan <span class="text-red-600">*</span>
                </label>
                <input type="text" wire:model.defer="jabatan"
                       aria-invalid="{{ $errors->has('jabatan') ? 'true' : 'false' }}"
                       @class([
                         'mt-1 w-full rounded-xl border bg-white/80 px-3 py-2 focus:outline-none',
                         'focus:ring-emerald-500 focus:border-emerald-500 border-gray-300' => !$errors->has('jabatan'),
                         'border-red-400 focus:ring-red-500 focus:border-red-500' => $errors->has('jabatan'),
                       ])
                       placeholder="Mis. Supervisor">
                @error('jabatan')
                  <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
              </div>

              {{-- Role --}}
              <div class="sm:col-span-2">
                <label class="text-sm font-medium text-gray-700">Role <span class="text-red-600">*</span></label>
                <select wire:model.defer="role"
                        aria-invalid="{{ $errors->has('role') ? 'true' : 'false' }}"
                        @class([
                          'mt-1 w-full rounded-xl border bg-white/80 px-3 py-2 focus:outline-none',
                          'focus:ring-emerald-500 focus:border-emerald-500 border-gray-300' => !$errors->has('role'),
                          'border-red-400 focus:ring-red-500 focus:border-red-500' => $errors->has('role'),
                        ])>
                  <option value="">— Pilih Role —</option>
                  <option value="admin">Admin</option>
                  <option value="karyawan">Karyawan</option>
                </select>
                @error('role')
                  <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
              </div>

              {{-- Footer (sticky) --}}
              <div class="sm:col-span-2">
                <div class="sticky bottom-0 z-20 mt-2 bg-white px-5 py-3 border-t border-gray-100
                            flex items-center justify-end gap-2">
                  {{-- Hapus isi form (reset) TANPA menutup modal --}}
                  <button type="button"
                          class="px-4 py-2 rounded-xl border border-gray-300 bg-white hover:bg-gray-50"
                          wire:click="resetForm">
                    Hapus
                  </button>

                  {{-- Simpan --}}
                  <button type="submit"
                          class="px-4 py-2 rounded-xl bg-emerald-600 text-white hover:bg-emerald-700 shadow-sm"
                          wire:loading.attr="disabled">
                    <span wire:loading.remove>Simpan</span>
                    <span wire:loading>Memproses…</span>
                  </button>
                </div>
              </div>
            </form>
          </div> {{-- /Body --}}
        </div>
      </div>
    </div>

    {{-- Script ringan: toggle password (delegasi event, tanpa Alpine) --}}
    <script>
      (function () {
        // Delegasi click untuk tombol show/hide password
        document.addEventListener('click', function (e) {
          const btn = e.target.closest('[data-toggle-password]');
          if (!btn) return;
          const sel = btn.getAttribute('data-toggle-password');
          const input = document.querySelector(sel);
          if (!input) return;

          input.type = input.type === 'password' ? 'text' : 'password';
          btn.setAttribute('aria-label', input.type === 'password' ? 'Tampilkan password' : 'Sembunyikan password');
        }, { passive: true });
      })();
    </script>
  @endif
</div>
