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
  <!-- Tabler Icons webfont: <i class="ti ti-home"></i> → https://tabler.io/icons -->
  <link rel="stylesheet" href="<?= base_url('assets/mi-ui/icons/tabler-icons.min.css') ?>">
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
<div class="page">
  <!-- ===== Sidebar ===== -->
  <aside class="sidebar">
    <a href="<?= site_url('/') ?>" class="sidebar-brand"><span class="brand-logo">A</span><span class="brand-text">Mi app</span></a>

    <ul class="sidebar-nav">
      <!-- The link matching the current URL gets .active automatically -->
      <li><a class="sidebar-link" href="<?= site_url('/') ?>"><i class="ti ti-home" aria-hidden="true"></i><span>Inicio</span></a></li>

      <li class="sidebar-heading">Administración</li>
      <li><a class="sidebar-link" href="<?= site_url('usuarios') ?>"><i class="ti ti-users" aria-hidden="true"></i><span>Usuarios</span></a></li>
      <li>
        <a class="sidebar-link" href="#menu-config" data-bs-toggle="collapse" aria-expanded="false" aria-controls="menu-config"><i class="ti ti-settings" aria-hidden="true"></i><span>Configuración</span></a>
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
      <button class="btn btn-ghost btn-icon" data-mi-toggle="sidebar" aria-label="Alternar menú"><i class="ti ti-menu-2" aria-hidden="true"></i></button>
      <input class="form-control topbar-search d-none d-md-block" type="search" placeholder="Buscar…" aria-label="Buscar">
      <div class="topbar-actions">
        <button class="btn btn-ghost btn-icon" data-mi-toggle="theme" aria-label="Cambiar tema"><i class="ti ti-moon" aria-hidden="true"></i></button>
        <button class="btn btn-ghost btn-icon" aria-label="Notificaciones"><i class="ti ti-bell" aria-hidden="true"></i></button>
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
