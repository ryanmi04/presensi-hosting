@extends('user.app_user')

@section('content')
<div
  class="max-w-2xl mx-auto p-4"
  x-data="absenPage()"
  x-init="initStatus()"
>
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
  @if ($errors->any())
    <div class="mb-3 p-3 rounded bg-red-50 text-red-700 border border-red-200">
      <ul class="list-disc list-inside">
        @foreach ($errors->all() as $e)
          <li>{{ $e }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  {{-- ============ CARD ABSEN MASUK ============ --}}
  <div class="bg-white rounded-2xl shadow-sm border p-5 mb-5">
    <div class="flex items-start justify-between gap-4">
      <div>
        <h2 class="text-xl font-semibold">Absen Masuk</h2>
        <p class="mt-1 text-sm text-gray-600">
          <span class="font-medium">Status:</span>
          <span
            :class="checkinDone ? 'text-gray-700 font-semibold' : (checkinEnabled ? 'text-emerald-600 font-semibold' : 'text-gray-500 font-medium')"
            x-text="checkinDone ? 'Anda Sudah Absen' : (checkinEnabled ? 'Dibuka' : 'Ditutup')"
          ></span>
          <template x-if="doneAt.checkin">
            <span class="text-xs text-gray-500" x-text="' (' + doneAt.checkin + ')'"></span>
          </template>
        </p>
      </div>
      <div class="flex items-center gap-2">
        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs border"
              :class="checkinDone ? 'bg-gray-100 text-gray-700 border-gray-200' : (checkinEnabled ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-gray-50 text-gray-600 border-gray-200')">
          <template x-if="checkinDone">
            <svg class="w-3.5 h-3.5 mr-1" fill="currentColor" viewBox="0 0 20 20"><path d="M16.707 5.293a1 1 0 00-1.414 0L8 12.586 4.707 9.293A1 1 0 003.293 10.707l4 4a1 1 0 001.414 0l8-8a1 1 0 000-1.414z"/></svg>
          </template>
          <template x-if="!checkinDone && checkinEnabled">
            <svg class="w-3.5 h-3.5 mr-1" fill="currentColor" viewBox="0 0 20 20"><path d="M16.707 5.293a1 1 0 00-1.414 0L8 12.586 4.707 9.293A1 1 0 003.293 10.707l4 4a1 1 0 001.414 0l8-8a1 1 0 000-1.414z"/></svg>
          </template>
          <template x-if="!checkinDone && !checkinEnabled">
            <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
          </template>
          <span x-text="checkinDone ? 'Sudah Absen' : (checkinEnabled ? 'Bisa absen' : 'Ditutup')"></span>
        </span>
      </div>
    </div>

    <div class="mt-4">
      <button
        class="w-full sm:w-auto px-5 py-3 rounded-xl text-white transition shadow-sm"
        :disabled="checkinDone || !checkinEnabled"
        :class="(checkinDone || !checkinEnabled) ? 'bg-gray-300 cursor-not-allowed' : 'bg-emerald-600 hover:bg-emerald-700'"
        @click="openModal('in')"
      >
        Tekan Untuk Absen
      </button>
    </div>
  </div>

  {{-- ============ CARD ABSEN PULANG ============ --}}
  <div class="bg-white rounded-2xl shadow-sm border p-5">
    <div class="flex items-start justify-between gap-4">
      <div>
        <h2 class="text-xl font-semibold">Absen Pulang</h2>
        <p class="mt-1 text-sm text-gray-600">
          <span class="font-medium">Status:</span>
          <span
            :class="checkoutDone ? 'text-gray-700 font-semibold' : (checkoutEnabled ? 'text-indigo-600 font-semibold' : 'text-gray-500 font-medium')"
            x-text="checkoutDone ? 'Anda Sudah Absen' : (checkoutEnabled ? 'Dibuka' : 'Ditutup')"
          ></span>
          <template x-if="doneAt.checkout">
            <span class="text-xs text-gray-500" x-text="' (' + doneAt.checkout + ')'"></span>
          </template>
        </p>
      </div>
      <div class="flex items-center gap-2">
        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs border"
              :class="checkoutDone ? 'bg-gray-100 text-gray-700 border-gray-200' : (checkoutEnabled ? 'bg-indigo-50 text-indigo-700 border-indigo-200' : 'bg-gray-50 text-gray-600 border-gray-200')">
          <template x-if="checkoutDone">
            <svg class="w-3.5 h-3.5 mr-1" fill="currentColor" viewBox="0 0 20 20"><path d="M16.707 5.293a1 1 0 00-1.414 0L8 12.586 4.707 9.293A1 1 0 003.293 10.707l4 4a1 1 0 001.414 0l8-8a1 1 0 000-1.414z"/></svg>
          </template>
          <template x-if="!checkoutDone && checkoutEnabled">
            <svg class="w-3.5 h-3.5 mr-1" fill="currentColor" viewBox="0 0 20 20"><path d="M16.707 5.293a1 1 0 00-1.414 0L8 12.586 4.707 9.293A1 1 0 003.293 10.707l4 4a1 1 0 001.414 0l8-8a1 1 0 000-1.414z"/></svg>
          </template>
          <template x-if="!checkoutDone && !checkoutEnabled">
            <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
          </template>
          <span x-text="checkoutDone ? 'Sudah Absen' : (checkoutEnabled ? 'Bisa absen' : 'Ditutup')"></span>
        </span>
      </div>
    </div>

    <div class="mt-4">
      <button
        class="w-full sm:w-auto px-5 py-3 rounded-xl text-white transition shadow-sm"
        :disabled="checkoutDone || !checkoutEnabled"
        :class="(checkoutDone || !checkoutEnabled) ? 'bg-gray-300 cursor-not-allowed' : 'bg-indigo-600 hover:bg-indigo-700'"
        @click="openModal('out')"
      >
        Tekan Untuk Absen
      </button>
    </div>
  </div>

  {{-- ===================== MODAL ===================== --}}
  <div
    x-show="showModal"
    x-transition.opacity
    class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50"
    @keydown.escape.window="closeModal()"
    x-cloak
  >
    <div class="w-full max-w-md bg-white rounded-2xl shadow-xl overflow-hidden">
      <div class="px-5 py-4 border-b flex items-center justify-between">
        <h3 class="font-semibold" x-text="mode === 'in' ? 'Kamera Absen Masuk' : 'Kamera Absen Pulang'"></h3>
        <button class="p-2 rounded-lg hover:bg-gray-100" @click="closeModal()">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
          </svg>
        </button>
      </div>

      <div class="px-5 pt-4 pb-3 space-y-3">
        {{-- live kamera --}}
        <div class="relative">
          <video x-ref="video" class="w-full aspect-video bg-black rounded-xl" autoplay playsinline muted></video>

          <div class="pointer-events-none absolute inset-0 rounded-xl ring-1 ring-white/10">
            <div class="absolute inset-6 border-2 border-white/30 rounded-xl"></div>
          </div>

          <template x-if="cameraError">
            <div class="absolute inset-0 bg-black/70 text-white flex items-center justify-center rounded-xl text-center p-4">
              <div>
                <p class="font-medium mb-1">Tidak bisa mengakses kamera.</p>
                <p class="text-sm text-white/80">Izinkan akses kamera di browser/device lalu coba lagi.</p>
              </div>
            </div>
          </template>
        </div>

        {{-- preview foto setelah capture --}}
        <template x-if="previewSrc">
          <div class="relative">
            <img :src="previewSrc" alt="Preview" class="w-full aspect-video object-cover rounded-xl border shadow-sm">
            <button type="button" class="absolute top-2 right-2 bg-white/90 backdrop-blur px-2 py-1 rounded-lg text-xs border hover:bg-white" @click="retake()">Ulangi</button>
          </div>
        </template>

        <p class="text-xs text-gray-500">Tips: gunakan kamera belakang, pegang stabil, dan pastikan wajah terlihat jelas.</p>
      </div>

      <div class="px-5 pb-5 pt-2 flex items-center justify-between gap-3">
        <button
          type="button"
          class="inline-flex items-center gap-2 px-4 py-2 rounded-xl border bg-white hover:bg-gray-50 disabled:opacity-60"
          :disabled="taking || previewSrc"
          @click="capture()"
        >
          <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <circle cx="12" cy="12" r="9"></circle>
          </svg>
          Ambil Foto
        </button>

        <form
          method="POST"
          :action="mode === 'in' ? checkinAction : checkoutAction"
          enctype="multipart/form-data"
          class="flex-1 flex justify-end"
          @submit="ensureCapturedOrBlock($event)"
        >
          @csrf
          {{-- input file tersembunyi; nama akan diganti dinamis: foto_masuk / foto_pulang --}}
          <input type="file" name="__foto_file__" class="hidden" x-ref="hiddenPostFile">

          {{-- lokasi --}}
          <input type="hidden" name="lat" x-ref="lat">
          <input type="hidden" name="lng" x-ref="lng">

          <button
            type="submit"
            class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl text-white shadow-sm disabled:opacity-60"
            :class="mode === 'in' ? 'bg-emerald-600 hover:bg-emerald-700' : 'bg-indigo-600 hover:bg-indigo-700'"
            :disabled="!capturedFile"
          >
            Kirim Absen
          </button>
        </form>
      </div>
    </div>
  </div>
</div>

<script>
// // Alpine component
function absenPage(){
  return {
    // ===== state utama =====
    checkinEnabled: false,
    checkoutEnabled: false,
    checkinDone: false,
    checkoutDone: false,
    doneAt: { checkin: null, checkout: null }, // jam sudah absen (opsional tampilan)
    showModal: false,
    mode: 'in',
    stream: null,
    taking: false,
    cameraError: false,
    capturedFile: null,
    previewSrc: null,

    // // endpoint
    statusUrl: "{{ route('presensi.status.today') }}",
    checkinAction: "{{ route('presensi.checkin') }}",
    checkoutAction: "{{ route('presensi.checkout') }}",

    // // load status awal (aktif/nonaktif + sudah absen atau belum)
    async initStatus(){
      try{
        const r = await fetch(this.statusUrl, { headers: { 'X-Requested-With':'XMLHttpRequest' }});
        const d = await r.json();
        this.checkinEnabled  = !!d.checkin_enabled;
        this.checkoutEnabled = !!d.checkout_enabled;
        this.checkinDone     = !!d.checkin_done;
        this.checkoutDone    = !!d.checkout_done;
        this.doneAt          = d.done_at || { checkin:null, checkout:null };
      }catch(_e){}

      // // isi lokasi sekali
      if(navigator.geolocation){
        navigator.geolocation.getCurrentPosition(pos=>{
          this.$refs.lat.value = pos.coords.latitude;
          this.$refs.lng.value = pos.coords.longitude;
        });
      }
    },

    // // buka modal kamera
    async openModal(which){
      // // kalau sudah absen, jangan buka
      if(which === 'in' && this.checkinDone){ alert('Anda sudah absen masuk.'); return; }
      if(which === 'out' && this.checkoutDone){ alert('Anda sudah absen pulang.'); return; }

      this.mode = which;
      this.showModal = true;
      this.cameraError = false;
      this.capturedFile = null;
      if(this.previewSrc){ URL.revokeObjectURL(this.previewSrc); }
      this.previewSrc = null;

      await this.startCamera();
    },

    closeModal(){
      this.stopCamera();
      this.showModal = false;
    },

    // // start/stop kamera
    async startCamera(){
      try{
        this.stream = await navigator.mediaDevices.getUserMedia({
          video: { facingMode: { ideal: 'environment' }, width: { ideal: 1280 }, height:{ ideal: 720 } },
          audio: false
        });
        const video = this.$refs.video;
        if(video){
          video.srcObject = this.stream;
          await video.play();
        }
      }catch(err){
        console.error('getUserMedia error:', err);
        this.cameraError = true;
      }
    },
    stopCamera(){
      if(this.stream){
        this.stream.getTracks().forEach(t => t.stop());
        this.stream = null;
      }
      const video = this.$refs.video;
      if(video){ video.srcObject = null; }
    },

    // // ambil foto dari video
    async capture(){
      if(!this.$refs.video) return;
      this.taking = true;

      const video = this.$refs.video;
      const canvas = document.createElement('canvas');
      const vw = video.videoWidth || 1280;
      const vh = video.videoHeight || 720;
      canvas.width = vw; canvas.height = vh;

      const ctx = canvas.getContext('2d');
      ctx.drawImage(video, 0, 0, vw, vh);

      const quality = 0.92;

      await new Promise(resolve => {
        canvas.toBlob((blob) => {
          if(!blob){ this.taking = false; return resolve(); }

          const stamp = new Date().toISOString().replace(/[-:.TZ]/g,'');
          const fname = (this.mode === 'in' ? 'masuk_' : 'pulang_') + stamp + '.jpg';
          const file  = new File([blob], fname, { type: 'image/jpeg' });

          this.capturedFile = file;

          if(this.previewSrc){ URL.revokeObjectURL(this.previewSrc); }
          this.previewSrc = URL.createObjectURL(file);

          // // set file ke input hidden dan ganti name sesuai mode
          const dt = new DataTransfer();
          dt.items.add(file);
          this.$refs.hiddenPostFile.name  = (this.mode === 'in' ? 'foto_masuk' : 'foto_pulang');
          this.$refs.hiddenPostFile.files = dt.files;

          resolve();
        }, 'image/jpeg', quality);
      });

      this.taking = false;
    },

    retake(){
      this.capturedFile = null;
      if(this.previewSrc){ URL.revokeObjectURL(this.previewSrc); }
      this.previewSrc = null;
      if(this.$refs.hiddenPostFile) this.$refs.hiddenPostFile.value = '';
    },

    // // pastikan sudah capture sebelum submit
    async ensureCapturedOrBlock(ev){
      if((this.mode === 'in' && this.checkinDone) || (this.mode === 'out' && this.checkoutDone)){
        ev.preventDefault();
        alert('Anda sudah absen.');
        return;
      }

      if(!this.capturedFile){
        ev.preventDefault();
        await this.capture();
        if(this.capturedFile){
          this.stopCamera();
          ev.target.submit();
        }
      }else{
        this.stopCamera();
      }
    },
  }
}
</script>
@endsection
