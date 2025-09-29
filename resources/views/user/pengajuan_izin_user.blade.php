{{-- resources/views/user/pengajuan_izin_user.blade.php --}}
@extends('user.app_user')

@section('content')
<div
  class="max-w-2xl mx-auto p-4"
  x-data="izinForm()"
  x-init="init($el.dataset.mulai, $el.dataset.akhir, $el.dataset.alasan)"
  data-mulai="{{ old('tanggal_mulai') }}"
  data-akhir="{{ old('tanggal_akhir') }}"
  data-alasan="{{ old('alasan') }}"
>
  {{-- Flash --}}
  @if (session('success'))
    <div class="mb-4 p-3 rounded-xl bg-emerald-50 text-emerald-700 border border-emerald-200">
      {{ session('success') }}
    </div>
  @endif
  @if ($errors->any())
    <div class="mb-4 p-3 rounded-xl bg-red-50 text-red-700 border border-red-200">
      <ul class="list-disc list-inside">
        @foreach ($errors->all() as $e)
          <li>{{ $e }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  <div class="bg-white rounded-2xl border shadow-sm">
    {{-- Header --}}
    <div class="px-5 pt-5 pb-3 border-b flex items-center justify-between">
      <div>
        <h1 class="text-xl font-semibold">Pengajuan Izin</h1>
        <p class="text-sm text-gray-500 mt-1">Ajukan izin/sakit dengan melampirkan bukti (foto atau PDF).</p>
      </div>
      <span class="px-2.5 py-1 rounded-full text-xs font-medium bg-yellow-50 text-yellow-700 border border-yellow-200">
        Status awal: Pending
      </span>
    </div>

    {{-- Form --}}
    <form method="POST" action="{{ route('user.izin.store') }}" enctype="multipart/form-data" novalidate class="p-5 space-y-4">
      @csrf

      {{-- Jenis Izin --}}
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Status Izin <span class="text-red-500">*</span></label>
        <div class="relative">
          <select name="jenis"
                  class="w-full rounded-xl border border-gray-300 px-4 py-2.5 pr-10 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 focus:outline-none"
                  required>
            <option value="">— pilih —</option>
            <option value="izin"  {{ old('jenis')==='izin'  ? 'selected' : '' }}>Izin</option>
            <option value="sakit" {{ old('jenis')==='sakit' ? 'selected' : '' }}>Sakit</option>
          </select>
          <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3 text-gray-400">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m19 9-7 7-7-7"/>
            </svg>
          </div>
        </div>
        @error('jenis')
          <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
        @enderror
      </div>

      {{-- Tanggal Mulai & Akhir --}}
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Mulai <span class="text-red-500">*</span></label>
          <div class="relative">
            <input type="date"
                   name="tanggal_mulai"
                   x-model="mulai"
                   x-on:change="onMulaiChange()"
                   value="{{ old('tanggal_mulai') }}"
                   class="w-full rounded-xl border border-gray-300 px-4 py-2.5 pr-10 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 focus:outline-none"
                   required>
            <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3 text-gray-400">
              <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2z"/>
              </svg>
            </div>
          </div>
          @error('tanggal_mulai')
            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
          @enderror
        </div>

        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Akhir <span class="text-red-500">*</span></label>
          <div class="relative">
            <input type="date"
                   name="tanggal_akhir"
                   x-model="akhir"
                   :min="mulai || ''"
                   x-on:change="onAkhirChange()"
                   value="{{ old('tanggal_akhir') }}"
                   class="w-full rounded-xl border border-gray-300 px-4 py-2.5 pr-10 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 focus:outline-none"
                   required>
            <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3 text-gray-400">
              <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2z"/>
              </svg>
            </div>
          </div>
          <p x-show="akhir && mulai && akhir < mulai" class="mt-1 text-xs text-red-600">
            Tanggal akhir tidak boleh sebelum tanggal mulai.
          </p>
          @error('tanggal_akhir')
            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
          @enderror
        </div>
      </div>

      {{-- Alasan --}}
      <div>
        <div class="flex items-center justify-between">
          <label class="block text-sm font-medium text-gray-700 mb-1">Alasan</label>
          <span class="text-xs text-gray-400" x-text="alasanCount + '/255'"></span>
        </div>
        <textarea name="alasan"
                  x-model="alasan"
                  maxlength="255"
                  rows="3"
                  class="w-full rounded-xl border border-gray-300 px-4 py-3 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 focus:outline-none resize-y"
                  placeholder="Tulis alasan singkat…">{{ old('alasan') }}</textarea>
        @error('alasan')
          <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
        @enderror
      </div>

      {{-- Bukti (foto / PDF) + Preview --}}
      <div x-on:dragover.prevent x-on:drop.prevent="handleDrop($event)" class="group">
        {{-- input dipisah & disambung via for/id --}}
        <input
          id="bukti"
          type="file"
          name="bukti"
          accept="image/*,application/pdf"
          class="hidden"
          x-ref="file"
          x-on:change="onFileChange"
          required
        >

        {{-- Area klik/drag --}}
        <label for="bukti" class="block rounded-xl border-2 border-dashed border-gray-200 bg-gray-50 hover:border-emerald-300 transition cursor-pointer">
          <div class="px-5 py-6 flex items-center gap-3">
            <div class="shrink-0 text-gray-400">
              <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M3 15a4 4 0 0 0 4 4h10a4 4 0 0 0 4-4M12 12V3m0 0l-3.5 3.5M12 3l3.5 3.5"/>
              </svg>
            </div>
            <div class="min-w-0">
              <p class="text-sm text-gray-700">
                <span class="font-medium">Klik untuk pilih file</span>
                <span class="text-gray-400">atau seret ke sini</span>
              </p>
              <p class="text-xs text-gray-500">Format: JPG/PNG/HEIC/PDF • Maks 10MB</p>
              <p class="text-xs text-gray-600 mt-1" x-show="fileName" x-cloak x-text="fileName"></p>
            </div>

            <div class="ml-auto">
              <button type="button"
                      x-show="fileSelected"
                      x-cloak
                      x-on:click="clearFile"
                      class="text-xs ml-2 px-2.5 py-1 rounded-lg border bg-white hover:bg-gray-50">
                Ganti
              </button>
            </div>
          </div>
        </label>

        @error('bukti')
          <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
        @enderror

        {{-- Preview --}}
        <div x-show="fileSelected" x-cloak class="mt-3">
          {{-- Image preview --}}
          <template x-if="isImage">
            <div class="relative">
              <img :src="previewUrl"
                   alt="Preview bukti"
                   class="w-full max-h-72 object-contain rounded-xl border bg-white"
                   x-on:error="imgError = true">
              <div x-show="imgError" class="absolute inset-0 grid place-items-center rounded-xl border bg-gray-50 text-xs text-gray-500">
                Preview tidak didukung oleh browser. File: <span class="ml-1" x-text="fileName"></span>
              </div>
            </div>
          </template>

          {{-- PDF preview --}}
          <template x-if="isPdf">
            <div>
              <embed :src="previewUrl" type="application/pdf" class="w-full h-72 rounded-xl border bg-white" />
              <div class="flex items-center justify-between mt-2 text-xs text-gray-600">
                <span class="truncate" x-text="fileName"></span>
                <a :href="previewUrl" target="_blank" class="text-emerald-600 hover:underline">Buka di tab baru</a>
              </div>
            </div>
          </template>
        </div>
      </div>

      {{-- Submit --}}
      <div class="pt-2">
        <button type="submit"
                :disabled="(akhir && mulai && akhir < mulai) || loading"
                class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl text-white bg-emerald-600 hover:bg-emerald-700 disabled:opacity-60 focus:outline-none">
          <svg x-show="!loading" class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
            <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z" />
            <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z" />
          </svg>
          <svg x-show="loading" class="w-4 h-4 animate-spin" viewBox="0 0 24 24" fill="none">
            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"></circle>
            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
          </svg>
          <span x-text="loading ? 'Mengirim…' : 'Kirim Pengajuan'"></span>
        </button>
      </div>
    </form>

    <div class="px-5 pb-5 text-xs text-gray-500">
      * Pengajuan dibatasi 1 kali per hari. Admin akan memproses secepatnya.
    </div>
  </div>
</div>

<script>
  function izinForm(){
    return {
      // form
      mulai: '',
      akhir: '',
      alasan: '',
      loading: false,

      // file/preview state
      fileName: '',
      fileSelected: false,
      previewUrl: null,
      isImage: false,
      isPdf: false,
      imgError: false,

      get alasanCount(){ return (this.alasan || '').length; },

      init(mulaiOld, akhirOld, alasanOld){
        this.mulai  = (mulaiOld   || '').trim();
        this.akhir  = (akhirOld   || '').trim();
        this.alasan = (alasanOld  || '');
        this.fixEndIfNeeded();

        // cegah double submit
        document.addEventListener('submit', (e) => {
          if (e.target && e.target.matches('form[enctype="multipart/form-data"]')) {
            this.loading = true;
          }
        });
      },

      onMulaiChange(){ this.fixEndIfNeeded(); },
      onAkhirChange(){ this.fixEndIfNeeded(); },

      fixEndIfNeeded(){
        if(this.mulai && this.akhir && this.akhir < this.mulai){
          this.akhir = this.mulai;
        }
      },

      // ----- Upload handlers -----
      onFileChange(){
        const f = this.$refs.file?.files?.[0];
        this.setPreviewFromFile(f);
      },

      handleDrop(e){
        const f = e.dataTransfer?.files?.[0];
        if(!f) return;

        // masukkan file drop ke input agar ikut terkirim saat submit
        const dt = new DataTransfer();
        dt.items.add(f);
        this.$refs.file.files = dt.files;

        this.setPreviewFromFile(f);
      },

      setPreviewFromFile(f){
        this.clearPreviewUrl();

        if(!f){
          this.resetFileState();
          return;
        }

        this.fileName     = f.name;
        this.fileSelected = true;
        this.imgError     = false;

        const type = (f.type || '').toLowerCase();
        const ext  = (f.name.split('.').pop() || '').toLowerCase();

        this.isPdf   = type === 'application/pdf' || ext === 'pdf';
        this.isImage = !this.isPdf && type.startsWith('image/');

        // Preview via ObjectURL → fallback FileReader
        try {
          this.previewUrl = URL.createObjectURL(f);
        } catch(_e) {
          try {
            const reader = new FileReader();
            reader.onload = (ev) => { this.previewUrl = ev.target.result; };
            reader.readAsDataURL(f);
          } catch(__e) {
            this.previewUrl = null;
          }
        }
      },

      clearFile(){
        if(this.$refs.file){ this.$refs.file.value = ''; }
        this.resetFileState();
        this.clearPreviewUrl();
      },

      resetFileState(){
        this.fileName = '';
        this.fileSelected = false;
        this.isImage = false;
        this.isPdf = false;
        this.imgError = false;
      },

      clearPreviewUrl(){
        if(this.previewUrl && this.previewUrl.startsWith('blob:')){
          try { URL.revokeObjectURL(this.previewUrl); } catch(_e){}
        }
        this.previewUrl = null;
      }
    }
  }
</script>
@endsection
