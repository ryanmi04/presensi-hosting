@extends('admin.app_admin')

@section('content')
<div class="relative min-h-[78vh] w-full overflow-hidden" x-data="dashboardRealtime()" x-init="init()">
  {{-- Background --}}
  <div class="absolute inset-0 bg-gradient-to-br from-emerald-50 via-white to-sky-50 dark:from-gray-900 dark:via-gray-950 dark:to-slate-900"></div>
  <div class="absolute inset-0 opacity-[0.03] pointer-events-none select-none"
       style="background-image: radial-gradient(circle at 1px 1px, #000 1px, transparent 1px); background-size: 22px 22px;"></div>

  <div class="relative p-4 sm:p-6">
    {{-- Welcome --}}
    <div class="mb-6 sm:mb-8">
      <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-3">
        <div>
          <h1 class="text-2xl sm:text-3xl font-bold text-gray-900 dark:text-white">
            Selamat Datang, <span class="text-emerald-700 dark:text-emerald-400">{{ Auth::user()->nama ?? Auth::user()->name ?? 'Admin' }}</span> 👋
          </h1>
          <p class="text-gray-600 dark:text-gray-300 mt-1">
            <span x-text="now.day"></span>, <span x-text="now.date"></span> — <span class="tabular-nums" x-text="now.time"></span>
          </p>
        </div>
        <div class="flex items-center gap-3">
          <span class="inline-flex items-center gap-2 text-xs font-medium px-2.5 py-1.5 rounded-full bg-white/70 border border-emerald-100 text-emerald-700 shadow-sm dark:bg-white/10 dark:border-emerald-900/40 dark:text-emerald-300">
            <span class="relative flex h-2.5 w-2.5">
              <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-60"></span>
              <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-emerald-500"></span>
            </span>
            Realtime aktif
          </span>
          <span class="text-xs text-gray-500 dark:text-gray-400">
            Sinkronisasi: <span class="tabular-nums" x-text="lastUpdatedLabel"></span>
          </span>
        </div>
      </div>
    </div>

    <h2 class="text-xl sm:text-2xl font-bold mb-4 sm:mb-6 text-gray-900 dark:text-white">Dashboard</h2>

    {{-- Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 sm:gap-6">

      {{-- Card template component-like classes: use group for hover --}}
      {{-- Kehadiran Hari Ini --}}
      <div class="group relative overflow-hidden rounded-2xl shadow-sm ring-1 ring-black/5 bg-gradient-to-br from-emerald-500 to-emerald-600 text-white p-4 sm:p-6 flex items-center justify-between gap-4 min-w-0">
        <div class="absolute -right-10 -top-10 h-40 w-40 rounded-full bg-white/20 blur-2xl transition-all duration-500 group-hover:scale-110"></div>
        <div class="min-w-0 relative">
          <h3 class="text-base sm:text-lg font-semibold leading-tight/6">Kehadiran Hari Ini</h3>
          <template x-if="loading">
            <div class="mt-3 sm:mt-4 h-9 sm:h-10 w-24 rounded-md bg-white/30 animate-pulse"></div>
          </template>
          <p x-show="!loading" class="text-3xl sm:text-4xl font-bold mt-3 sm:mt-4 tabular-nums" x-text="stats.hadir"></p>
        </div>
        <div class="shrink-0 text-white/90 relative">
          <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 sm:h-12 sm:w-12" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.121 17.804A9.003 9.003 0 0112 15c2.21 0 4.21.804 5.879 2.137M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
          </svg>
        </div>
      </div>

      {{-- Terlambat --}}
      <div class="group relative overflow-hidden rounded-2xl shadow-sm ring-1 ring-black/5 bg-gradient-to-br from-orange-500 to-amber-500 text-white p-4 sm:p-6 flex items-center justify-between gap-4 min-w-0">
        <div class="absolute -left-12 -bottom-12 h-44 w-44 rounded-full bg-white/20 blur-2xl transition-all duration-500 group-hover:scale-110"></div>
        <div class="min-w-0 relative">
          <h3 class="text-base sm:text-lg font-semibold leading-tight/6">Terlambat</h3>
          <template x-if="loading">
            <div class="mt-3 sm:mt-4 h-9 sm:h-10 w-20 rounded-md bg-white/30 animate-pulse"></div>
          </template>
          <p x-show="!loading" class="text-3xl sm:text-4xl font-bold mt-3 sm:mt-4 tabular-nums" x-text="stats.terlambat"></p>
        </div>
        <div class="shrink-0 text-white/90 relative">
          <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 sm:h-12 sm:w-12" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
          </svg>
        </div>
      </div>

      {{-- Tidak Hadir --}}
      <div class="group relative overflow-hidden rounded-2xl shadow-sm ring-1 ring-black/5 bg-gradient-to-br from-rose-500 to-rose-600 text-white p-4 sm:p-6 flex items-center justify-between gap-4 min-w-0">
        <div class="absolute -right-12 -bottom-12 h-44 w-44 rounded-full bg-white/20 blur-2xl transition-all duration-500 group-hover:scale-110"></div>
        <div class="min-w-0 relative">
          <h3 class="text-base sm:text-lg font-semibold leading-tight/6">Tidak Hadir</h3>
          <template x-if="loading">
            <div class="mt-3 sm:mt-4 h-9 sm:h-10 w-24 rounded-md bg-white/30 animate-pulse"></div>
          </template>
          <p x-show="!loading" class="text-3xl sm:text-4xl font-bold mt-3 sm:mt-4 tabular-nums" x-text="stats.tidak_hadir"></p>
        </div>
        <div class="shrink-0 text-white/90 relative">
          <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 sm:h-12 sm:w-12" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
          </svg>
        </div>
      </div>

      {{-- Izin Pending --}}
      <div class="group relative overflow-hidden rounded-2xl shadow-sm ring-1 ring-black/5 bg-gradient-to-br from-yellow-500 to-amber-500 text-white p-4 sm:p-6 flex items-center justify-between gap-4 min-w-0">
        <div class="absolute -left-10 -top-10 h-40 w-40 rounded-full bg-white/20 blur-2xl transition-all duration-500 group-hover:scale-110"></div>
        <div class="min-w-0 relative">
          <h3 class="text-base sm:text-lg font-semibold leading-tight/6">Izin Pending</h3>
          <template x-if="loading">
            <div class="mt-3 sm:mt-4 h-9 sm:h-10 w-24 rounded-md bg-white/30 animate-pulse"></div>
          </template>
          <p x-show="!loading" class="text-3xl sm:text-4xl font-bold mt-3 sm:mt-4 tabular-nums" x-text="stats.izin_pending"></p>
        </div>
        <div class="shrink-0 text-white/90 relative">
          <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 sm:h-12 sm:w-12" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m2 8H7a2 2 0 01-2-2V6a2 2 0 012-2h5l2 2h5a2 2 0 012 2v10a2 2 0 01-2 2z"/>
          </svg>
        </div>
      </div>

    </div>
  </div>
</div>

{{-- Alpine: polling stats + clock realtime --}}
<script>
  function dashboardRealtime() {
    return {
      stats: { hadir: 0, terlambat: 0, tidak_hadir: 0, izin_pending: 0 },
      lastDate: null,
      lastUpdatedLabel: '—',
      loading: true,
      timer: null,
      intervalMs: 10000, // 10 detik

      now: { day: '-', date: '-', time: '-' },
      nowTimer: null,

      init() {
        this.fetchOnce();
        this.startPolling();
        this.startClock();

        document.addEventListener('visibilitychange', () => {
          if (!document.hidden) this.fetchOnce();
        });
      },

      startPolling() {
        if (this.timer) clearInterval(this.timer);
        this.timer = setInterval(() => this.fetchOnce(), this.intervalMs);
      },

      async fetchOnce() {
        try {
          const url = "{{ route('admin.dashboard.stats') }}";
          const res = await fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } });
          if (!res.ok) throw new Error('Network error');
          const data = await res.json();

          this.stats.hadir        = data.hadir ?? 0;
          this.stats.terlambat    = data.terlambat ?? 0;
          this.stats.tidak_hadir  = data.tidak_hadir ?? 0;
          this.stats.izin_pending = data.izin_pending ?? 0;
          this.lastDate           = data.date ?? null;

          // Perbarui label sinkronisasi (hh:mm:ss)
          const now = new Date();
          this.lastUpdatedLabel = new Intl.DateTimeFormat('id-ID', {
            hour: '2-digit', minute: '2-digit', second: '2-digit'
          }).format(now);
        } catch (e) {
          // Optional: console.error(e);
        } finally {
          this.loading = false;
        }
      },

      startClock() {
        this.tickNow();
        if (this.nowTimer) clearInterval(this.nowTimer);
        this.nowTimer = setInterval(() => this.tickNow(), 1000);
      },

      tickNow() {
        const now = new Date();
        const day = new Intl.DateTimeFormat('id-ID', { weekday: 'long' }).format(now);
        const date = new Intl.DateTimeFormat('id-ID', { day: '2-digit', month: 'long', year: 'numeric' }).format(now);
        const time = new Intl.DateTimeFormat('id-ID', { hour: '2-digit', minute: '2-digit', second: '2-digit' }).format(now);

        this.now.day  = day.charAt(0).toUpperCase() + day.slice(1);
        this.now.date = date;
        this.now.time = time;
      }
    }
  }
</script>
@endsection
