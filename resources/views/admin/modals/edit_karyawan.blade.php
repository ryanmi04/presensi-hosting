{{-- resources/views/admin/modals/edit_karyawan.blade.php --}}

<div
  id="modalEdit"
  x-data="editModal()"
  x-cloak
  x-show="open"
  x-transition.opacity
  class="fixed inset-0 z-[9999] flex items-center justify-center bg-black/70"
  role="dialog"
  aria-modal="true"
  aria-labelledby="modalEditTitle"
  @open-edit.window="openWith($event.detail)"
>
  {{-- Overlay untuk menutup --}}
  <div class="absolute inset-0" @click="close()" aria-hidden="true"></div>

  {{-- Panel Modal --}}
  <div class="relative z-10 w-[96%] max-w-2xl" @keydown.window.escape="close()">
    <div class="bg-white rounded-2xl shadow-2xl ring-1 ring-black/5 overflow-hidden" x-ref="panel" x-transition.scale.origin.center>

      {{-- Header --}}
      <div class="sticky top-0 z-20 flex items-center justify-between px-5 py-3 bg-gradient-to-r from-emerald-600 to-emerald-500 text-white">
        <div class="flex items-center gap-3">
          <span class="inline-flex h-9 w-9 items-center justify-center rounded-xl bg-white/20">
            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor">
              <path d="M12 6v12M6 12h12" stroke-width="2" stroke-linecap="round" />
            </svg>
          </span>
         <h3 id="modalPasswordTitle" class="text-base sm:text-lg font-semibold">
            Ubah Data Karyawan <span class="font-normal opacity-90" x-text="form.nama ? `— ${form.nama}` : ''"></span>
          </h3>
        </div>
        <button type="button"
                class="inline-flex h-9 w-9 items-center justify-center rounded-lg hover:bg-white/10 focus:outline-none focus:ring-2 focus:ring-white/60"
                aria-label="Tutup modal"
                @click="close()">
          <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor">
            <path d="M6 6l12 12M6 18L18 6" stroke-width="2" stroke-linecap="round" />
          </svg>
        </button>
      </div>

      {{-- Body --}}
      <div class="max-h-[70vh] overflow-y-auto px-5 py-5">
        <form id="formEdit"
              method="POST"
              :action="action"
              enctype="multipart/form-data"
              class="grid grid-cols-1 sm:grid-cols-2 gap-4"
              novalidate>
          @csrf
          @method('PUT')

          {{-- penanda agar setelah redirect back modal terbuka lagi --}}
          <input type="hidden" name="_open" value="edit">

          {{-- ID untuk controller --}}
          <input type="hidden" name="id" :value="form.id">

          <div class="sm:col-span-2 -mt-1 -mb-1 text-sm text-gray-600">
            <span>Kolom bertanda <span class="text-red-600">*</span> wajib diisi.</span>
          </div>

          {{-- NIK --}}
          <div class="sm:col-span-1">
            <label class="text-sm font-medium text-gray-700">NIK <span class="text-red-600">*</span></label>
            <div class="relative mt-1">
              <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                <svg class="h-4 w-4 text-gray-400" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                  <path d="M3 5h18M3 12h18M3 19h18" stroke-width="2" stroke-linecap="round" />
                </svg>
              </span>
              <input name="nik"
                     x-model="form.nik"
                     aria-invalid="{{ $errors->has('nik') ? 'true' : 'false' }}"
                     @class([
                       'w-full rounded-xl border bg-white/80 px-3 py-2 pl-10 focus:outline-none',
                       'focus:ring-emerald-500 focus:border-emerald-500 border-gray-300' => !$errors->has('nik'),
                       'border-red-400 focus:ring-red-500 focus:border-red-500' => $errors->has('nik'),
                     ])
                     placeholder="Masukkan NIK">
            </div>
            @error('nik') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
          </div>

          {{-- Nama --}}
          <div class="sm:col-span-1 sm:col-start-2">
            <label class="text-sm font-medium text-gray-700">Nama <span class="text-red-600">*</span></label>
            <input name="nama"
                   x-model="form.nama"
                   aria-invalid="{{ $errors->has('nama') ? 'true' : 'false' }}"
                   @class([
                     'mt-1 w-full rounded-xl border bg-white/80 px-3 py-2 focus:outline-none',
                     'focus:ring-emerald-500 focus:border-emerald-500 border-gray-300' => !$errors->has('nama'),
                     'border-red-400 focus:ring-red-500 focus:border-red-500' => $errors->has('nama'),
                   ])
                   placeholder="Nama lengkap">
            @error('nama') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
          </div>

          {{-- Alamat --}}
          <div class="sm:col-span-2">
            <label class="text-sm font-medium text-gray-700">Alamat <span class="text-red-600">*</span></label>
            <input name="alamat"
                   x-model="form.alamat"
                   aria-invalid="{{ $errors->has('alamat') ? 'true' : 'false' }}"
                   @class([
                     'mt-1 w-full rounded-xl border bg-white/80 px-3 py-2 focus:outline-none',
                     'focus:ring-emerald-500 focus:border-emerald-500 border-gray-300' => !$errors->has('alamat'),
                     'border-red-400 focus:ring-red-500 focus:border-red-500' => $errors->has('alamat'),
                   ])
                   placeholder="Jl. Contoh No. 123, Kota">
            @error('alamat') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
          </div>

          {{-- Email --}}
          <div class="sm:col-span-1">
            <label class="text-sm font-medium text-gray-700">Email <span class="text-red-600">*</span></label>
            <div class="relative mt-1">
              <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                <svg class="h-4 w-4 text-gray-400" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                  <path d="M4 6l8 6 8-6" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                  <rect x="4" y="6" width="16" height="12" rx="2" ry="2" stroke-width="2" />
                </svg>
              </span>
              <input type="email" name="email" autocomplete="email"
                     x-model="form.email"
                     aria-invalid="{{ $errors->has('email') ? 'true' : 'false' }}"
                     @class([
                       'w-full rounded-xl border bg-white/80 px-3 py-2 pl-10 focus:outline-none',
                       'focus:ring-emerald-500 focus:border-emerald-500 border-gray-300' => !$errors->has('email'),
                       'border-red-400 focus:ring-red-500 focus:border-red-500' => $errors->has('email'),
                     ])
                     placeholder="nama@perusahaan.com">
            </div>
            @error('email') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
          </div>

          {{-- Divisi --}}
          <div class="sm:col-span-1 sm:col-start-2">
            <label class="text-sm font-medium text-gray-700">Divisi <span class="text-red-600">*</span></label>
            <input name="divisi"
                   x-model="form.divisi"
                   aria-invalid="{{ $errors->has('divisi') ? 'true' : 'false' }}"
                   @class([
                     'mt-1 w-full rounded-xl border bg-white/80 px-3 py-2 focus:outline-none',
                     'focus:ring-emerald-500 focus:border-emerald-500 border-gray-300' => !$errors->has('divisi'),
                     'border-red-400 focus:ring-red-500 focus:border-red-500' => $errors->has('divisi'),
                   ])
                   placeholder="Mis. Operasional">
            @error('divisi') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
          </div>

          {{-- Jabatan --}}
          <div class="sm:col-span-1">
            <label class="text-sm font-medium text-gray-700">Jabatan <span class="text-red-600">*</span></label>
            <input name="jabatan"
                   x-model="form.jabatan"
                   aria-invalid="{{ $errors->has('jabatan') ? 'true' : 'false' }}"
                   @class([
                     'mt-1 w-full rounded-xl border bg-white/80 px-3 py-2 focus:outline-none',
                     'focus:ring-emerald-500 focus:border-emerald-500 border-gray-300' => !$errors->has('jabatan'),
                     'border-red-400 focus:ring-red-500 focus:border-red-500' => $errors->has('jabatan'),
                   ])
                   placeholder="Mis. Supervisor">
            @error('jabatan') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
          </div>

          {{-- Foto + preview (hanya preview file baru) --}}
          <div class="sm:col-span-2">
            <label class="text-sm font-medium text-gray-700">Foto (opsional)</label>
            <div class="mt-1 grid grid-cols-1 sm:grid-cols-3 gap-3">
              <div class="sm:col-span-2">
                <input type="file" name="foto" accept=".jpg,.jpeg,.png,.webp"
                       id="editFoto"
                       x-ref="fotoInput"
                       @change="onFotoChange"
                       aria-invalid="{{ $errors->has('foto') ? 'true' : 'false' }}"
                       @class([
                         'w-full rounded-xl border border-dashed bg-white/60 px-3 py-2 file:mr-3 file:rounded-lg file:border-0 file:bg-emerald-600 file:px-3 file:py-1.5 file:text-white hover:border-emerald-300 focus:outline-none',
                         'border-gray-300 focus:ring-emerald-500 focus:border-emerald-500' => !$errors->has('foto'),
                         'border-red-400 focus:ring-red-500 focus:border-red-500' => $errors->has('foto'),
                       ])>
                <p class="mt-1 text-xs text-gray-500">Maks 2 MB • JPG/PNG/WebP.</p>
                @error('foto') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
              </div>
              <div class="sm:col-span-1">
                <div class="aspect-square rounded-xl border border-gray-200 bg-gray-50 overflow-hidden grid place-items-center">
                  <img x-ref="fotoPreview" alt="Preview Foto" class="hidden h-full w-full object-cover" />
                  <span x-ref="fotoEmpty" class="text-xs text-gray-400">Preview</span>
                </div>
              </div>
            </div>
          </div>

          {{-- Role --}}
          <div class="sm:col-span-2">
            <label class="text-sm font-medium text-gray-700">Role <span class="text-red-600">*</span></label>
            <select name="role"
                    x-model="form.role"
                    aria-invalid="{{ $errors->has('role') ? 'true' : 'false' }}"
                    @class([
                      'mt-1 w-full rounded-xl border bg-white/80 px-3 py-2 focus:outline-none',
                      'focus:ring-emerald-500 focus:border-emerald-500 border-gray-300' => !$errors->has('role'),
                      'border-red-400 focus:ring-red-500 focus:border-red-500' => $errors->has('role'),
                    ])>
              <option value="">— Pilih Role —</option>
              <option value="admin" {{ old('role')==='admin' ? 'selected' : '' }}>Admin</option>
              <option value="karyawan" {{ old('role')==='karyawan' ? 'selected' : '' }}>Karyawan</option>
            </select>
            @error('role') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
          </div>

          {{-- Footer --}}
          <div class="sm:col-span-2">
            <div class="sticky bottom-0 z-20 mt-2 bg-white px-5 py-3 border-t border-gray-100 flex items-center justify-end gap-2">
              <button type="button" class="px-4 py-2 rounded-xl border border-gray-300 bg-white hover:bg-gray-50" @click="close()">Batal</button>
              <button type="submit" class="px-4 py-2 rounded-xl bg-emerald-600 text-white hover:bg-emerald-700 shadow-sm">Update</button>
            </div>
          </div>
        </form>
      </div> {{-- /body --}}

    </div>
  </div>
</div>

{{-- Alpine component --}}
<script>
function editModal() {
  return {
    open: false,
    action: '',
    form: { id:'', nik:'', nama:'', alamat:'', email:'', divisi:'', jabatan:'', role:'' },
    $routeTpl() { return document.getElementById('routeTpl')?.dataset?.update || '' },
    resetPreview() {
      const input = this.$refs.fotoInput, img = this.$refs.fotoPreview, empty = this.$refs.fotoEmpty;
      if (input) input.value = '';
      if (img) { img.src = ''; img.classList.add('hidden'); }
      if (empty) empty.classList.remove('hidden');
    },
    onFotoChange(e) {
      const file = e.target.files?.[0], img = this.$refs.fotoPreview, empty = this.$refs.fotoEmpty;
      if (!file) { this.resetPreview(); return; }
      const url = URL.createObjectURL(file);
      img.src = url; img.onload = () => URL.revokeObjectURL(url);
      img.classList.remove('hidden'); empty.classList.add('hidden');
    },
    openWith(p) {
      this.form.id      = p.id      || '';
      this.form.nik     = p.nik     || '';
      this.form.nama    = p.nama    || '';
      this.form.alamat  = p.alamat  || '';
      this.form.email   = p.email   || '';
      this.form.divisi  = p.divisi  || '';
      this.form.jabatan = p.jabatan || '';
      this.form.role    = p.role    || '';
      this.action = (this.$routeTpl() || '').replace('__ID__', this.form.id);
      this.resetPreview();
      this.open = true;
      this.$nextTick(() => {
        this.$refs.panel?.animate?.(
          [{ transform: 'scale(0.98)', opacity: 0 }, { transform: 'scale(1)', opacity: 1 }],
          { duration: 160, easing: 'cubic-bezier(.2,.8,.2,1)' }
        );
        const first = document.querySelector('#formEdit input, #formEdit select, #formEdit textarea, #formEdit button');
        first?.focus?.();
      });
    },
    close() { this.open = false; }
  }
}
</script>

{{-- Auto-open modal EDIT ketika validasi server gagal --}}
@if ($errors->any() && old('_open') === 'edit')
  <script>
    window.addEventListener('DOMContentLoaded', () => {
      window.dispatchEvent(new CustomEvent('open-edit', {
        detail: {
          id:      @json(old('id')),
          nik:     @json(old('nik')),
          nama:    @json(old('nama')),
          alamat:  @json(old('alamat')),
          email:   @json(old('email')),
          divisi:  @json(old('divisi')),
          jabatan: @json(old('jabatan')),
          role:    @json(old('role')),
        }
      }));
    });
  </script>
@endif
