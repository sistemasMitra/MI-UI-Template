<?php
/**
 * app/Views/layouts/admin.php  (CodeIgniter 4.4+: renderSection($name, true) reuses the title)
 * Assets: copy mi-ui/dist/ to public/assets/mi-ui/
 *
 * Usage in a view:
 *   <?= $this->extend('layouts/admin') ?>
 *   <?= $this->section('title') ?>Usuarios<?= $this->endSection() ?>
 *   <?= $this->section('content') ?> ... <?= $this->endSection() ?>
 *   <?= $this->section('scripts') ?> <script>...</script> <?= $this->endSection() ?>
 *
 * Flash messages: return redirect()->to('/usuarios')->with('success', 'Usuario creado');
 */
$toJs = static fn ($v) => json_encode($v, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE);
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <?= csrf_meta() ?>
  <title><?= $this->renderSection('title', true) ?> · Mi app</title>

  <link rel="preconnect" href="https://rsms.me/">
  <link rel="stylesheet" href="https://rsms.me/inter/inter.css">
  <link rel="stylesheet" href="<?= base_url('assets/mi-ui/css/mi-ui.min.css') ?>">
  <!-- <link rel="stylesheet" href="<?= base_url('assets/mi-ui/css/mi-ui.datatables.min.css') ?>"> -->

  <script>
    (function () {
      var m = "auto"; try { m = localStorage.getItem("mi-ui:theme") || "auto"; } catch (e) {}
      if (m === "auto") m = matchMedia("(prefers-color-scheme: dark)").matches ? "dark" : "light";
      document.documentElement.setAttribute("data-bs-theme", m);
    })();
  </script>
  <?= $this->renderSection('styles') ?>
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
    <a href="<?= site_url('/') ?>" class="sidebar-brand"><span class="brand-logo">A</span><span class="brand-text">Mi app</span></a>

    <ul class="sidebar-nav">
      <!-- The link matching the current URL gets .active automatically -->
      <li><a class="sidebar-link" href="<?= site_url('/') ?>"><svg class="icon"><use href="#i-home"/></svg><span>Inicio</span></a></li>

      <li class="sidebar-heading">Administración</li>
      <li><a class="sidebar-link" href="<?= site_url('usuarios') ?>"><svg class="icon"><use href="#i-users"/></svg><span>Usuarios</span></a></li>
      <li>
        <a class="sidebar-link" href="#menu-config" data-bs-toggle="collapse" aria-expanded="false" aria-controls="menu-config"><svg class="icon"><use href="#i-settings"/></svg><span>Configuración</span></a>
        <ul class="sidebar-submenu collapse" id="menu-config">
          <li><a class="sidebar-link" href="<?= site_url('configuracion/general') ?>">General</a></li>
          <li><a class="sidebar-link" href="<?= site_url('configuracion/permisos') ?>">Permisos</a></li>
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
          <a href="#" class="d-flex" data-bs-toggle="dropdown" aria-label="Menú de usuario"><span class="avatar avatar-sm bg-primary-soft text-primary">JP</span></a>
          <ul class="dropdown-menu dropdown-menu-end">
            <li><a class="dropdown-item" href="<?= site_url('perfil') ?>">Perfil</a></li>
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item text-danger" href="<?= site_url('logout') ?>">Cerrar sesión</a></li>
          </ul>
        </div>
      </div>
    </header>

    <main class="page-body">
      <div class="page-header">
        <div>
          <h1 class="page-title"><?= $this->renderSection('title') ?></h1>
        </div>
        <div class="page-actions"><?= $this->renderSection('actions') ?></div>
      </div>

      <?= $this->renderSection('content') ?>
    </main>

    <footer class="page-footer">© <?= date('Y') ?> Mi app</footer>
  </div>
</div>

<script src="<?= base_url('assets/mi-ui/js/mi-ui.min.js') ?>"></script>
<!-- <script src="<?= base_url('assets/mi-ui/js/mi-ui.datatables.min.js') ?>"></script> -->

<?php $flashSuccess = session()->getFlashdata('success'); $flashError = session()->getFlashdata('error'); ?>
<?php if ($flashSuccess || $flashError): ?>
<script>
  <?php if ($flashSuccess): ?>MiUI.toast.success(<?= $toJs($flashSuccess) ?>, { title: "Listo" });<?php endif ?>
  <?php if ($flashError): ?>MiUI.toast.danger(<?= $toJs($flashError) ?>, { title: "Error" });<?php endif ?>
</script>
<?php endif ?>
<?= $this->renderSection('scripts') ?>
</body>
</html>
