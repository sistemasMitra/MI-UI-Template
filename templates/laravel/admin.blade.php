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

  {{-- Option A (Vite): resources/js/app.js imports '@marco/mi-ui', '@marco/mi-ui/css' and '@marco/mi-ui/css/icons' --}}
  @vite(['resources/js/app.js'])

  {{-- Option B (no bundler): copy dist/ to public/vendor/mi-ui and use these instead of @vite
  <link rel="stylesheet" href="{{ asset('vendor/mi-ui/css/mi-ui.min.css') }}">
  <link rel="stylesheet" href="{{ asset('vendor/mi-ui/icons/tabler-icons.min.css') }}">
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
<div class="page">
  <!-- ===== Sidebar ===== -->
  <aside class="sidebar">
    <a href="{{ url('/') }}" class="sidebar-brand"><span class="brand-logo">A</span><span class="brand-text">{{ config('app.name') }}</span></a>

    <ul class="sidebar-nav">
      <!-- The link matching the current URL gets .active automatically -->
      <li><a class="sidebar-link" href="{{ url('/') }}"><i class="ti ti-home" aria-hidden="true"></i><span>Inicio</span></a></li>

      <li class="sidebar-heading">Administración</li>
      <li><a class="sidebar-link" href="{{ url('/usuarios') }}"><i class="ti ti-users" aria-hidden="true"></i><span>Usuarios</span></a></li>
      <li>
        <a class="sidebar-link" href="#menu-config" data-bs-toggle="collapse" aria-expanded="false" aria-controls="menu-config"><i class="ti ti-settings" aria-hidden="true"></i><span>Configuración</span></a>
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
      <button class="btn btn-ghost btn-icon" data-mi-toggle="sidebar" aria-label="Alternar menú"><i class="ti ti-menu-2" aria-hidden="true"></i></button>
      <input class="form-control topbar-search d-none d-md-block" type="search" placeholder="Buscar…" aria-label="Buscar">
      <div class="topbar-actions">
        <button class="btn btn-ghost btn-icon" data-mi-toggle="theme" aria-label="Cambiar tema"><i class="ti ti-moon" aria-hidden="true"></i></button>
        <button class="btn btn-ghost btn-icon" aria-label="Notificaciones"><i class="ti ti-bell" aria-hidden="true"></i></button>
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
