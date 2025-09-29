{{-- resources/views/admin/modals/password_karyawan.blade.php --}}

@once
  <style>[x-cloak]{display:none!important}</style>
@endonce

<div
  id="modalPassword"
  x-data="passwordModal()"
  x-cloak
  x-show="open"
  x-transition.opacity
  class="fixed inset-0 z-[9999] flex items-center justify-center bg-black/70"
  role="dialog"
  aria-modal="true"
  aria-labelledby="modalPasswordTitle"
  @open-password.window="openWith($event.detail)"
>
  {{-- Overlay untuk menutup --}}
  <div class="absolute inset-0" @click="close()" aria-hidden="true"></div>

  {{-- Panel --}}
  <div class="relative z-10 w-[96%] max-w-md" @keydown.window.escape="close()">
    <div class="bg-white rounded-2xl shadow-2xl ring-1 ring-black/5 overflow-hidden" x-ref="panel" x-transition.scale.origin.center>

      {{-- Header (sticky) --}}
      <div class="sticky top-0 z-20 flex items-center justify-between px-5 py-3
                  bg-gradient-to-r from-emerald-600 to-emerald-500 text-white">
        <div class="flex items-center gap-3">
          <span class="inline-flex h-9 w-9 items-center justify-center rounded-xl bg-white/20">
            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor">
              <path d="M12 17a2 2 0 002-2v-3a2 2 0 00-2-2V8a4 4 0 10-4 4h4" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
          </span>
          <h3 id="modalPasswordTitle" class="text-base sm:text-lg font-semibold">
            Ubah Password
            <span class="font-normal opacity-90" x-text="form.nama ? `— ${form.nama}` : ''"></span>
          </h3>
        </div>
        <button
          type="button"
          class="inline-flex h-9 w-9 items-center justify-center rounded-lg hover:bg-white/10 focus:outline-none focus:ring-2 focus:ring-white/60"
          aria-label="Tutup modal"
          @click="close()"
        >
          <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor">
            <path d="M6 6l12 12M6 18L18 6" stroke-width="2" stroke-linecap="round"/>
          </svg>
        </button>
      </div>

      {{-- Body --}}
      <div class="max-h-[70vh] overflow-y-auto px-5 py-5">
        <form
          id="formPassword"
          method="POST"
          :action="action"
          class="grid grid-cols-1 gap-4"
          novalidate
        >
          @csrf
          @method('PUT')

          {{-- penanda agar redirect back auto-buka modal password --}}
          <input type="hidden" name="_open" value="password">
          <input type="hidden" name="id" :value="form.id">
          <input type="hidden" name="nama" :value="form.nama">

          {{-- Password baru --}}
          <div>
            <label class="text-sm font-medium text-gray-700">
              Password baru <span class="text-red-600">*</span>
            </label>
            <div class="relative mt-1">
              <input
                :type="showPw ? 'text' : 'password'"
                name="password"
                autocomplete="new-password"
                aria-invalid="{{ $errors->has('password') ? 'true' : 'false' }}"
                @class([
                  'w-full rounded-xl border bg-white/80 px-3 py-2 pr-10 focus:outline-none',
                  'focus:ring-emerald-500 focus:border-emerald-500 border-gray-300' => !$errors->has('password'),
                  'border-red-400 focus:ring-red-500 focus:border-red-500' => $errors->has('password'),
                ])
                placeholder="Min 6, ≥1 huruf besar & ≥1 angka"
              >
              <button
                type="button"
                class="absolute inset-y-0 right-2 my-auto inline-flex h-8 w-8 items-center justify-center rounded-md hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-emerald-500"
                :aria-label="showPw ? 'Sembunyikan password' : 'Tampilkan password'"
                @click="showPw = !showPw"
                tabindex="-1"
              >
                {{-- Saat terlihat (showPw = true) → eye OPEN --}}
                <svg x-show="showPw" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-600" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                  <path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7S1 12 1 12Z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                  <circle cx="12" cy="12" r="3" stroke-width="2"/>
                </svg>
                {{-- Saat tersembunyi (showPw = false) → eye OFF --}}
                <svg x-show="!showPw" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-600" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                  <path d="M3 3l18 18" stroke-width="2" stroke-linecap="round"/>
                  <path d="M10.58 10.58A3 3 0 0 0 13.42 13.4M9.88 4.2A10.94 10.94 0 0 1 12 4c7 0 11 8 11 8a18.7 18.7 0 0 1-5.06 5.94M6.1 6.1A18.36 18.36 0 0 0 1 12s4 8 11 8a10.7 10.7 0 0 0 3.09-.45" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
              </button>
            </div>
            @error('password')
              <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
            @enderror
          </div>

          {{-- Konfirmasi --}}
          <div>
            <label class="text-sm font-medium text-gray-700">
              Konfirmasi password baru <span class="text-red-600">*</span>
            </label>
            <div class="relative mt-1">
              <input
                :type="showPw2 ? 'text' : 'password'"
                name="password_confirmation"
                autocomplete="new-password"
                aria-invalid="{{ $errors->has('password_confirmation') ? 'true' : 'false' }}"
                @class([
                  'w-full rounded-xl border bg-white/80 px-3 py-2 pr-10 focus:outline-none',
                  'focus:ring-emerald-500 focus:border-emerald-500 border-gray-300' => !$errors->has('password_confirmation'),
                  'border-red-400 focus:ring-red-500 focus:border-red-500' => $errors->has('password_confirmation'),
                ])
                placeholder="Ulangi password baru"
              >
              <button
                type="button"
                class="absolute inset-y-0 right-2 my-auto inline-flex h-8 w-8 items-center justify-center rounded-md hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-emerald-500"
                :aria-label="showPw2 ? 'Sembunyikan konfirmasi' : 'Tampilkan konfirmasi'"
                @click="showPw2 = !showPw2"
                tabindex="-1"
              >
                {{-- Saat terlihat (showPw2 = true) → eye OPEN --}}
                <svg x-show="showPw2" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-600" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                  <path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7S1 12 1 12Z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                  <circle cx="12" cy="12" r="3" stroke-width="2"/>
                </svg>
                {{-- Saat tersembunyi (showPw2 = false) → eye OFF --}}
                <svg x-show="!showPw2" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-600" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                  <path d="M3 3l18 18" stroke-width="2" stroke-linecap="round"/>
                  <path d="M10.58 10.58A3 3 0 0 0 13.42 13.4M9.88 4.2A10.94 10.94 0 0 1 12 4c7 0 11 8 11 8a18.7 18.7 0 0 1-5.06 5.94M6.1 6.1A18.36 18.36 0 0 0 1 12s4 8 11 8a10.7 10.7 0 0 0 3.09-.45" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
              </button>
            </div>
            @error('password_confirmation')
              <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
            @enderror
          </div>

          {{-- Footer --}}
          <div class="sticky bottom-0 z-20 mt-2 bg-white px-0 pt-3 border-t border-gray-100 flex items-center justify-end gap-2">
            <button type="button" class="px-4 py-2 rounded-xl border border-gray-300 bg-white hover:bg-gray-50" @click="close()">Batal</button>
            <button type="submit" class="px-4 py-2 rounded-xl bg-emerald-600 text-white hover:bg-emerald-700 shadow-sm">Simpan</button>
          </div>
        </form>
      </div> {{-- /body --}}
    </div>
  </div>
</div>

{{-- Alpine component (SATU versi saja) --}}
<script>
  function passwordModal() {
    return {
      open: false,
      action: '',
      form: { id: '', nama: '' },
      showPw: false,
      showPw2: false,

      // Ambil template route dari elemen #routeTpl (halaman induk)
      $routeTpl() {
        return document.getElementById('routeTpl')?.dataset?.pw || '';
      },

      openWith(p) {
        this.form.id = p?.id || '';
        this.form.nama = p?.nama || '';
        this.action = (this.$routeTpl() || '').replace('__ID__', this.form.id);

        this.open = true;
        this.$nextTick(() => {
          this.$refs.panel?.animate?.(
            [{ transform: 'scale(0.98)', opacity: 0 }, { transform: 'scale(1)', opacity: 1 }],
            { duration: 160, easing: 'cubic-bezier(.2,.8,.2,1)' }
          );
          document.querySelector('#formPassword input[name="password"]')?.focus?.();
        });
      },

      close() { this.open = false; }
    }
  }
</script>

{{-- Auto-open + SweetAlert saat validasi gagal --}}
@if ($errors->any() && old('_open') === 'password')
  <script>
    window.addEventListener('DOMContentLoaded', () => {
      window.dispatchEvent(new CustomEvent('open-password', {
        detail: {
          id: @json(old('id')),
          nama: @json(old('nama') ?? ''),
        }
      }));
    });
  </script>
  <script>
    if (window.Swal) {
      Swal.fire({
        icon: 'error',
        title: 'Validasi gagal',
        html: `{!! implode('<br>', $errors->all()) !!}`,
        confirmButtonText: 'Periksa kolom'
      });
    }
  </script>
@endif
