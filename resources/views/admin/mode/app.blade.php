<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>{{ $title ?? 'E-Presensi' }}</title>

  @vite(['resources/css/app.css'])
  {{-- Alpine via CDN juga oke (opsional) --}}
  <script defer src="https://unpkg.com/alpinejs" ></script>
</head>
<body class="min-h-screen bg-gray-50">
  @include('admin.mode.component.topbar')

  <main class="p-6">
    {{ $slot ?? '' }}
    @yield('content')
  </main>
</body>
</html>
