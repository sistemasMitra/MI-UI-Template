{{-- resources/views/layouts/admin.blade.php
     Usage in a view:
       @extends('layouts.admin')
       @section('title', 'Usuarios')
       @section('pretitle', 'Administración')
       @section('actions') <a class="btn btn-primary" href="...">Nuevo</a> @endsection
       @section('content') ... @endsection
       @push('scripts') <script type="module">...</script> @endpush
--}}
<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>@yield('title', 'Panel') · {{ config('app.name') }}</title>

  <link rel="preconnect" href="https://rsms.me/">
  <link rel="stylesheet" href="https://rsms.me/inter/inter.css">

  {{-- Option A (Vite): resources/js/app.js imports '@marco/mi-ui' and '@marco/mi-ui/css' --}}
  @vite(['resources/js/app.js'])

  {{-- Option B (no bundler): copy dist/ to public/vendor/mi-ui and use these instead of @vite
  <link rel="stylesheet" href="{{ asset('vendor/mi-ui/css/mi-ui.min.css') }}">
  <script src="{{ asset('vendor/mi-ui/js/mi-ui.min.js') }}" defer></script>
  --}}

  <script>
    (function () {
      var m = "auto"; try { m = localStorage.getItem("mi-ui:theme") || "auto"; } catch (e) {}
      if (m === "auto") m = matchMedia("(prefers-color-scheme: dark)").matches ? "dark" : "light";
      document.documentElement.setAttribute("data-bs-theme", m);
    })();
  </script>
  @stack('styles')
</head>
<body>
<svg xmlns="http://www.w3.org/2000/svg" style="display:none">
  <symbol id="i-home" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><path d="M3 10.5 12 3l9 7.5V20a1 1 0 0 1-1 1h-5v-6H9v6H4a1 1 0 0 1-1-1z"/></symbol>
  <symbol id="i-users" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="7" r="4"/><path d="M3 21v-2a4 4 0 0 1 4-4h4a4 4 0 0 1 4 4v2M16 3.13a4 4 0 0 1 0 7.75M21 21v-2a4 4 0 0 0-3-3.85"/></symbol>
  <symbol id="i-settings" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="3"/><path d="M12 2v3M12 19v3M4.2 4.2l2.1 2.1M17.7 17.7l2.1 2.1M2 12h3M19 12h3M4.2 19.8l2.1-2.1M17.7 6.3l2.1-2.1"/></symbol>
  <symbol id="i-menu" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round"><path d="M4 6h16M4 12h16M4 18h16"/></symbol>
  <symbol id="i-moon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9z"/></symbol>
  <symbol id="i-bell" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9M10.3 21a1.9 1.9 0 0 0 3.4 0"/></symbol>
  <symbol id="i-plus" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></symbol>
</svg>

<div class="page">
  <!-- ===== Sidebar ===== -->
  <aside class="sidebar">
    <a href="{{ url('/') }}" class="sidebar-brand"><span class="brand-logo">A</span><span class="brand-text">{{ config('app.name') }}</span></a>

    <ul class="sidebar-nav">
      <!-- The link matching the current URL gets .active automatically -->
      <li><a class="sidebar-link" href="{{ url('/') }}"><svg class="icon"><use href="#i-home"/></svg><span>Inicio</span></a></li>

      <li class="sidebar-heading">Administración</li>
      <li><a class="sidebar-link" href="{{ url('/usuarios') }}"><svg class="icon"><use href="#i-users"/></svg><span>Usuarios</span></a></li>
      <li>
        <a class="sidebar-link" href="#menu-config" data-bs-toggle="collapse" aria-expanded="false" aria-controls="menu-config"><svg class="icon"><use href="#i-settings"/></svg><span>Configuración</span></a>
        <ul class="sidebar-submenu collapse" id="menu-config">
          <li><a class="sidebar-link" href="{{ url('/configuracion/general') }}">General</a></li>
          <li><a class="sidebar-link" href="{{ url('/configuracion/permisos') }}">Permisos</a></li>
        </ul>
      </li>
    </ul>

    <div class="sidebar-footer small opacity-75">v1.0.0</div>
  </aside>

  <div class="page-wrapper">
    <!-- ===== Topbar ===== -->
    <header class="topbar">
      <button class="btn btn-ghost btn-icon" data-mi-toggle="sidebar" aria-label="Alternar menú"><svg class="icon"><use href="#i-menu"/></svg></button>
      <input class="form-control topbar-search d-none d-md-block" type="search" placeholder="Buscar…" aria-label="Buscar">
      <div class="topbar-actions">
        <button class="btn btn-ghost btn-icon" data-mi-toggle="theme" aria-label="Cambiar tema"><svg class="icon"><use href="#i-moon"/></svg></button>
        <button class="btn btn-ghost btn-icon" aria-label="Notificaciones"><svg class="icon"><use href="#i-bell"/></svg></button>
        <div class="dropdown">
          <a href="#" class="d-flex" data-bs-toggle="dropdown" aria-label="Menú de usuario"><span class="avatar avatar-sm bg-primary-soft text-primary">{{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 2)) }}</span></a>
          <ul class="dropdown-menu dropdown-menu-end">
            <li><a class="dropdown-item" href="{{ url('/perfil') }}">Perfil</a></li>
            <li><hr class="dropdown-divider"></li>
            <li>
              <form method="POST" action="{{ url('/logout') }}">@csrf<button class="dropdown-item text-danger" type="submit">Cerrar sesión</button></form>
            </li>
          </ul>
        </div>
      </div>
    </header>

    <main class="page-body">
      <div class="page-header">
        <div>
          @hasSection('pretitle')<div class="page-pretitle">@yield('pretitle')</div>@endif
          <h1 class="page-title">@yield('title', 'Panel')</h1>
        </div>
        <div class="page-actions">@yield('actions')</div>
      </div>

      @yield('content')
    </main>

    <footer class="page-footer">© {{ date('Y') }} {{ config('app.name') }}</footer>
  </div>
</div>

{{-- Session flash messages and validation errors as toasts (@json escapes safely) --}}
<script>
  document.addEventListener("DOMContentLoaded", function () {
    @if (session('success'))
      MiUI.toast.success(@json(session('success')), { title: "Listo" });
    @endif
    @if (session('error'))
      MiUI.toast.danger(@json(session('error')), { title: "Error" });
    @endif
    @if ($errors->any())
      MiUI.toast.danger(@json($errors->first()), { title: "Revisá el formulario", autohide: false });
    @endif
  });
</script>
@stack('scripts')
</body>
</html>
