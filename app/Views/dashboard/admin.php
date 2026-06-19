<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<?php
$perfilCores = [
    'admin'        => ['bg'=>'#1C1C1C',            'color'=>'#fff'],
    'gestor'       => ['bg'=>'#FFF7ED',            'color'=>'#C2410C'],
    'advogado'     => ['bg'=>'#EFF6FF',            'color'=>'#1D4ED8'],
    'visualizador' => ['bg'=>'var(--adv-gray-100)','color'=>'var(--adv-gray-600)'],
];
?>

<!-- Header -->
<div class="d-flex align-items-center justify-content-between mb-4">
  <div>
    <h2 class="mb-1" style="font-size:24px;">Bom dia, <?= esc(explode(' ', session('nome'))[0] ?? 'Admin') ?>.</h2>
    <p class="text-muted2 mb-0" style="font-size:13px;">
      <i class="bi bi-shield-fill-check text-gold me-1"></i>
      Administrador do Sistema &nbsp;·&nbsp; <?= date('d/m/Y H:i') ?>
    </p>
  </div>
  <div class="d-flex gap-2">
    <a href="<?= base_url('usuarios/criar') ?>" class="btn-adv btn-adv-outline">
      <i class="bi bi-person-plus"></i> Novo Usuário
    </a>
    <a href="<?= base_url('importacoes/planilha') ?>" class="btn-adv btn-adv-dark">
      <i class="bi bi-file-earmark-excel"></i> Importar Planilha
    </a>
  </div>
</div>

<!-- Flash -->
<?php if (session()->getFlashdata('success')): ?>
<div class="adv-card mb-3" style="border-left:3px solid #15803D;background:#F0FDF4;">
  <div class="adv-card-body" style="padding:12px 16px;color:#15803D;font-size:13px;">
    <i class="bi bi-check-circle me-2"></i><?= session()->getFlashdata('success') ?>
  </div>
</div>
<?php endif; ?>

<!-- STATS -->
<div class="row g-3 mb-4">
  <div class="col-6 col-md-3">
    <div class="stat-card">
      <div class="stat-icon black"><i class="bi bi-folder2-open"></i></div>
      <div class="stat-body">
        <div class="stat-value"><?= number_format($totalProcessos) ?></div>
        <div class="stat-label">Processos Ativos</div>
        <div class="stat-delta neu"><i class="bi bi-dash"></i> no banco</div>
      </div>
    </div>
  </div>
  <div class="col-6 col-md-3">
    <div class="stat-card">
      <div class="stat-icon ok"><i class="bi bi-people"></i></div>
      <div class="stat-body">
        <div class="stat-value"><?= $totalUsuarios ?></div>
        <div class="stat-label">Usuários</div>
        <div class="stat-delta neu"><i class="bi bi-dash"></i> cadastrados</div>
      </div>
    </div>
  </div>
  <div class="col-6 col-md-3">
    <div class="stat-card">
      <div class="stat-icon warn"><i class="bi bi-person-dash"></i></div>
      <div class="stat-body">
        <div class="stat-value"><?= number_format($totalSemAdv) ?></div>
        <div class="stat-label">Sem Advogado</div>
        <div class="stat-delta neu"><i class="bi bi-dash"></i> sem atribuição</div>
      </div>
    </div>
  </div>
  <div class="col-6 col-md-3">
    <div class="stat-card">
      <div class="stat-icon ok"><i class="bi bi-currency-dollar"></i></div>
      <div class="stat-body">
        <div class="stat-value" style="font-size:<?= $somaValor >= 1000000 ? '16px' : '22px' ?>;">
          R$ <?= number_format($somaValor,0,',','.') ?>
        </div>
        <div class="stat-label">Exposição Total</div>
        <div class="stat-delta neu"><i class="bi bi-dash"></i> soma causas</div>
      </div>
    </div>
  </div>
</div>

<!-- LINHA 2: Usuários + Importações + Ações -->
<div class="row g-3 mb-4">

  <!-- Gestão de Usuários -->
  <div class="col-lg-7">
    <div class="adv-card h-100">
      <div class="adv-card-header">
        <h3 class="adv-card-title"><i class="bi bi-person-gear me-2 text-gold"></i>Usuários do Sistema</h3>
        <div class="d-flex gap-2">
          <a href="<?= base_url('usuarios') ?>" class="btn-adv btn-adv-outline btn-adv-sm">Ver todos</a>
          <a href="<?= base_url('usuarios/criar') ?>" class="btn-adv btn-adv-dark btn-adv-sm">
            <i class="bi bi-plus-lg"></i> Novo
          </a>
        </div>
      </div>
      <div class="adv-card-body p-0">
        <?php if (empty($usuarios)): ?>
        <div style="padding:32px;text-align:center;color:var(--adv-gray-400);font-size:13px;">
          <i class="bi bi-people" style="font-size:32px;display:block;margin-bottom:10px;"></i>
          Nenhum usuário cadastrado além do admin.<br>
          <a href="<?= base_url('usuarios/criar') ?>" class="btn-adv btn-adv-dark" style="margin-top:12px;display:inline-flex;">
            <i class="bi bi-person-plus me-2"></i>Criar Usuário
          </a>
        </div>
        <?php else: ?>
        <table class="adv-table">
          <thead>
            <tr>
              <th>Nome / Matrícula</th>
              <th>Perfil</th>
              <th>Status</th>
              <th style="text-align:right;">Ações</th>
            </tr>
          </thead>
          <tbody>
          <?php foreach ($usuarios as $u):
            $pc = $perfilCores[$u['perfil']] ?? $perfilCores['visualizador'];
          ?>
          <tr>
            <td>
              <div style="font-weight:600;font-size:13px;"><?= esc($u['nome']) ?></div>
              <div style="font-size:11px;color:var(--adv-gray-400);font-family:monospace;"><?= esc($u['matricula']) ?></div>
            </td>
            <td>
              <span class="adv-badge" style="background:<?= $pc['bg'] ?>;color:<?= $pc['color'] ?>;">
                <?= ucfirst($u['perfil']) ?>
              </span>
            </td>
            <td>
              <?php if ($u['ativo']): ?>
              <span class="adv-badge" style="background:#F0FDF4;color:#15803D;">Ativo</span>
              <?php else: ?>
              <span class="adv-badge" style="background:var(--adv-gray-100);color:var(--adv-gray-400);">Inativo</span>
              <?php endif; ?>
            </td>
            <td style="text-align:right;">
              <a href="<?= base_url('usuarios/'.$u['id'].'/editar') ?>" class="btn-adv btn-adv-outline btn-adv-sm">
                <i class="bi bi-pencil"></i>
              </a>
            </td>
          </tr>
          <?php endforeach; ?>
          </tbody>
        </table>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <!-- Importações + Ações rápidas -->
  <div class="col-lg-5">
    <div class="adv-card mb-3">
      <div class="adv-card-header">
        <h3 class="adv-card-title"><i class="bi bi-cloud-download me-2 text-gold"></i>Importações Recentes</h3>
        <a href="<?= base_url('importacoes') ?>" class="btn-adv btn-adv-outline btn-adv-sm">Ver todas</a>
      </div>
      <div class="adv-card-body p-0">
        <?php if (empty($logImport)): ?>
        <div style="padding:20px;text-align:center;color:var(--adv-gray-400);font-size:13px;">
          Nenhuma importação realizada ainda.
        </div>
        <?php else: ?>
        <table class="adv-table">
          <thead><tr><th>Origem</th><th>Registros</th><th>Última</th></tr></thead>
          <tbody>
          <?php foreach ($logImport as $lg): ?>
          <tr>
            <td>
              <span class="adv-badge" style="background:<?= $lg['origem']==='planilha' ? '#EFF6FF' : 'var(--adv-gray-100)' ?>;color:<?= $lg['origem']==='planilha' ? '#1D4ED8' : 'var(--adv-gray-600)' ?>;">
                <?= ucfirst($lg['origem']) ?>
              </span>
            </td>
            <td style="font-weight:600;"><?= $lg['total'] ?></td>
            <td style="font-size:12px;color:var(--adv-gray-400);"><?= date('d/m H:i', strtotime($lg['ultima'])) ?></td>
          </tr>
          <?php endforeach; ?>
          </tbody>
        </table>
        <?php endif; ?>
      </div>
    </div>

    <!-- Ações rápidas -->
    <div class="adv-card">
      <div class="adv-card-header">
        <h3 class="adv-card-title"><i class="bi bi-lightning me-2 text-gold"></i>Ações Rápidas</h3>
      </div>
      <div class="adv-card-body" style="display:grid;grid-template-columns:1fr 1fr;gap:8px;">
        <a href="<?= base_url('usuarios/criar') ?>" class="quick-action">
          <i class="bi bi-person-plus"></i><span>Novo Usuário</span>
        </a>
        <a href="<?= base_url('importacoes/planilha') ?>" class="quick-action">
          <i class="bi bi-file-earmark-excel"></i><span>Importar Planilha</span>
        </a>
        <a href="<?= base_url('importacoes/tribunais') ?>" class="quick-action">
          <i class="bi bi-building"></i><span>Tribunais</span>
        </a>
        <a href="<?= base_url('processos') ?>" class="quick-action">
          <i class="bi bi-folder2-open"></i><span>Ver Processos</span>
        </a>
      </div>
    </div>
  </div>
</div>

<!-- Movimentações recentes -->
<div class="adv-card">
  <div class="adv-card-header">
    <h3 class="adv-card-title"><i class="bi bi-activity me-2 text-gold"></i>Movimentações Recentes</h3>
  </div>
  <div class="adv-card-body">
    <?php if (empty($movsRecentes)): ?>
    <div style="text-align:center;padding:24px;color:var(--adv-gray-400);font-size:13px;">
      <i class="bi bi-clock-history" style="font-size:28px;display:block;margin-bottom:8px;"></i>
      Nenhuma movimentação registrada. Importe a planilha para popular o sistema.
    </div>
    <?php else: ?>
    <?php foreach ($movsRecentes as $mov):
      $numCnj = $mov['numero_cnj'];
      $numFmt = strlen($numCnj)===20 ? substr($numCnj,0,7).'-'.substr($numCnj,7,2).'…' : $numCnj;
    ?>
    <div class="activity-item">
      <div class="activity-icon" style="background:var(--adv-gray-100);">
        <i class="bi bi-file-text" style="color:var(--adv-gray-500);"></i>
      </div>
      <div class="activity-body">
        <div class="activity-text">
          <strong><?= esc($mov['nome']) ?></strong>
          — <a href="<?= base_url('processos/'.$mov['processo_id']) ?>"
               style="font-family:monospace;font-size:11px;color:var(--adv-gray-600);"><?= esc($numFmt) ?></a>
        </div>
        <div class="activity-time">
          <?= date('d/m/Y H:i', strtotime($mov['data_hora_cnj'])) ?>
          <?= $mov['orgao_nome'] ? ' · '.esc($mov['orgao_nome']) : '' ?>
        </div>
      </div>
    </div>
    <?php endforeach; ?>
    <?php endif; ?>
  </div>
</div>

<?= $this->endSection() ?>
