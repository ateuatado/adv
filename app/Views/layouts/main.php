<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title><?= $pageTitle ?? 'ADV' ?> · Sistema de Gestão Jurídica</title>
  <meta name="description" content="ADV — Sistema de Gestão de Processos Jurídicos · Correios">

  <!-- Bootstrap CSS (local) -->
  <link rel="stylesheet" href="<?= base_url('assets/css/bootstrap.min.css') ?>">
  <!-- Bootstrap Icons (local) -->
  <link rel="stylesheet" href="<?= base_url('assets/css/bootstrap-icons.min.css') ?>">
  <!-- ADV App CSS -->
  <link rel="stylesheet" href="<?= base_url('assets/css/app.css') ?>">

  <?= $this->renderSection('styles') ?>
</head>
<body>

<!-- Overlay mobile -->
<div id="sidebarOverlay" class="d-none position-fixed top-0 start-0 w-100 h-100" style="background:rgba(0,0,0,.5);z-index:999;"></div>

<!-- ══ SIDEBAR ══════════════════════════════════════ -->
<aside class="adv-sidebar" id="advSidebar">

  <!-- Brand -->
  <a href="<?= base_url('dashboard') ?>" class="adv-sidebar-brand">
    <div class="adv-brand-logo">A</div>
    <div class="adv-brand-text">
      <span class="adv-brand-name">ADV</span>
      <span class="adv-brand-sub">Gestão Jurídica</span>
    </div>
  </a>

  <!-- Nav -->
  <nav class="adv-nav">

    <span class="adv-nav-section">Principal</span>

    <div class="adv-nav-item">
      <a href="<?= base_url('dashboard') ?>" class="adv-nav-link <?= uri_string() === 'dashboard' ? 'active' : '' ?>">
        <i class="bi bi-grid-1x2"></i> Dashboard
      </a>
    </div>

    <div class="adv-nav-item">
      <a href="<?= base_url('processos') ?>" class="adv-nav-link <?= str_starts_with(uri_string(), 'processos') ? 'active' : '' ?>">
        <i class="bi bi-folder2-open"></i> Processos
        <?php if (($countSemAdv ?? 0) > 0): ?>
          <span class="badge-count"><?= $countSemAdv ?></span>
        <?php endif ?>
      </a>
    </div>

    <?php if (in_array(session('perfil'), ['admin', 'gestor'])): ?>
    <div class="adv-nav-item">
      <a href="<?= base_url('distribuicao') ?>" class="adv-nav-link <?= str_starts_with(uri_string(), 'distribuicao') ? 'active' : '' ?>">
        <i class="bi bi-diagram-3"></i> Distribuição
      </a>
    </div>
    <?php endif ?>

    <div class="adv-nav-item">
      <a href="<?= base_url('prazos') ?>" class="adv-nav-link <?= str_starts_with(uri_string(), 'prazos') ? 'active' : '' ?>">
        <i class="bi bi-calendar-event"></i> Prazos
        <?php if (($countPrazosUrgentes ?? 0) > 0): ?>
          <span class="badge-count" style="background:#B91C1C;color:#fff;"><?= $countPrazosUrgentes ?></span>
        <?php endif ?>
      </a>
    </div>

    <span class="adv-nav-section">Consultas</span>

    <div class="adv-nav-item">
      <a href="<?= base_url('movimentacoes') ?>" class="adv-nav-link <?= str_starts_with(uri_string(), 'movimentacoes') ? 'active' : '' ?>">
        <i class="bi bi-clock-history"></i> Movimentações
      </a>
    </div>

    <div class="adv-nav-item">
      <a href="<?= base_url('partes') ?>" class="adv-nav-link <?= str_starts_with(uri_string(), 'partes') ? 'active' : '' ?>">
        <i class="bi bi-people"></i> Partes
      </a>
    </div>

    <?php if (in_array(session('perfil'), ['admin', 'gestor', 'visualizador'])): ?>
    <span class="adv-nav-section">Relatórios</span>

    <div class="adv-nav-item">
      <a href="<?= base_url('relatorios') ?>" class="adv-nav-link <?= str_starts_with(uri_string(), 'relatorios') ? 'active' : '' ?>">
        <i class="bi bi-bar-chart-line"></i> Relatórios
      </a>
    </div>
    <?php endif ?>

    <?php if (session('perfil') === 'admin'): ?>
    <span class="adv-nav-section">Administração</span>

    <div class="adv-nav-item">
      <a href="<?= base_url('usuarios') ?>" class="adv-nav-link <?= str_starts_with(uri_string(), 'usuarios') ? 'active' : '' ?>">
        <i class="bi bi-person-gear"></i> Usuários
      </a>
    </div>

    <div class="adv-nav-item">
      <a href="<?= base_url('importacoes') ?>" class="adv-nav-link <?= str_starts_with(uri_string(), 'importacoes') ? 'active' : '' ?>">
        <i class="bi bi-cloud-download"></i> Importações CNJ
      </a>
    </div>

    <div class="adv-nav-item">
      <a href="<?= base_url('configuracoes') ?>" class="adv-nav-link <?= str_starts_with(uri_string(), 'configuracoes') ? 'active' : '' ?>">
        <i class="bi bi-gear"></i> Configurações
      </a>
    </div>
    <?php endif ?>

  </nav>

  <!-- User card -->
  <div class="adv-sidebar-footer">
    <div class="adv-user-card" data-bs-toggle="dropdown" aria-expanded="false" id="userDropdown">
      <div class="adv-user-avatar">
        <?= strtoupper(substr(session('nome') ?? 'U', 0, 2)) ?>
      </div>
      <div style="flex:1;min-width:0;">
        <span class="adv-user-name"><?= esc(session('nome') ?? 'Usuário') ?></span>
        <span class="adv-user-role"><?= esc(ucfirst(session('perfil') ?? '')) ?> · <?= esc(session('matricula') ?? '') ?></span>
      </div>
      <i class="bi bi-three-dots-vertical" style="color:var(--adv-gray-600);font-size:14px;"></i>
    </div>
    <ul class="dropdown-menu dropdown-menu-dark" aria-labelledby="userDropdown" style="min-width:200px;">
      <li><a class="dropdown-item" href="<?= base_url('perfil') ?>"><i class="bi bi-person me-2"></i>Meu Perfil</a></li>
      <li><hr class="dropdown-divider"></li>
      <li><a class="dropdown-item text-danger" href="<?= base_url('auth/logout') ?>"><i class="bi bi-box-arrow-left me-2"></i>Sair</a></li>
    </ul>
  </div>

</aside>

<!-- ══ TOPBAR ════════════════════════════════════════ -->
<header class="adv-topbar">

  <button class="adv-icon-btn d-lg-none border-0 me-2" id="sidebarToggler">
    <i class="bi bi-list" style="font-size:20px;"></i>
  </button>

  <h1 class="adv-page-title"><?= $pageTitle ?? 'Dashboard' ?></h1>

  <!-- Search -->
  <div class="adv-search d-none d-md-block">
    <i class="bi bi-search"></i>
    <input type="search" placeholder="Buscar processo, parte, advogado..." id="globalSearch">
  </div>

  <div class="adv-topbar-actions">

    <!-- Notificações -->
    <a href="<?= base_url('prazos') ?>" class="adv-icon-btn" data-bs-toggle="tooltip" title="Prazos urgentes">
      <i class="bi bi-bell"></i>
      <?php if (($countPrazosUrgentes ?? 0) > 0): ?>
        <span class="notif-dot"></span>
      <?php endif ?>
    </a>

    <!-- Sync CNJ -->
    <?php if (in_array(session('perfil'), ['admin', 'gestor'])): ?>
    <a href="<?= base_url('importacoes/sync') ?>" class="adv-icon-btn" data-bs-toggle="tooltip" title="Sincronizar com CNJ">
      <i class="bi bi-arrow-repeat"></i>
    </a>
    <?php endif ?>

  </div>
</header>

<!-- ══ MAIN ══════════════════════════════════════════ -->
<main class="adv-main">

  <!-- Flash messages -->
  <?php if (session()->has('success')): ?>
    <div class="alert alert-success alert-dismissible alert-auto fade show mb-4 d-flex align-items-center gap-2" role="alert">
      <i class="bi bi-check-circle-fill"></i>
      <?= session('success') ?>
      <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
  <?php endif ?>

  <?php if (session()->has('error')): ?>
    <div class="alert alert-danger alert-dismissible alert-auto fade show mb-4 d-flex align-items-center gap-2" role="alert">
      <i class="bi bi-exclamation-triangle-fill"></i>
      <?= session('error') ?>
      <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
  <?php endif ?>

  <?= $this->renderSection('content') ?>

</main>

<!-- Scripts -->
<script src="<?= base_url('assets/js/bootstrap.bundle.min.js') ?>"></script>
<script src="<?= base_url('assets/js/app.js') ?>"></script>
<?= $this->renderSection('scripts') ?>
</body>
</html>
