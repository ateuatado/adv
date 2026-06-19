<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<!-- Header -->
<div class="d-flex align-items-center justify-content-between mb-4">
  <div>
    <h2 class="mb-1" style="font-size:24px;">Painel de Consultas</h2>
    <p class="text-muted2 mb-0" style="font-size:13px;">
      <i class="bi bi-eye text-gold me-1"></i>
      Acesso somente leitura · Atualizado em <?= date('d/m/Y H:i') ?>
    </p>
  </div>
  <div class="d-flex gap-2">
    <a href="<?= base_url('relatorios') ?>" class="btn-adv btn-adv-dark">
      <i class="bi bi-download"></i> Exportar Relatório
    </a>
  </div>
</div>

<!-- STATS -->
<div class="row g-3 mb-4">
  <div class="col-6 col-md-3">
    <div class="stat-card">
      <div class="stat-icon black"><i class="bi bi-folder2-open"></i></div>
      <div class="stat-body">
        <div class="stat-value" data-target="3847">0</div>
        <div class="stat-label">Processos Ativos</div>
      </div>
    </div>
  </div>
  <div class="col-6 col-md-3">
    <div class="stat-card">
      <div class="stat-icon light"><i class="bi bi-people"></i></div>
      <div class="stat-body">
        <div class="stat-value" data-target="18">0</div>
        <div class="stat-label">Advogados</div>
      </div>
    </div>
  </div>
  <div class="col-6 col-md-3">
    <div class="stat-card">
      <div class="stat-icon warn"><i class="bi bi-calendar-x"></i></div>
      <div class="stat-body">
        <div class="stat-value" data-target="38">0</div>
        <div class="stat-label">Prazos Urgentes</div>
      </div>
    </div>
  </div>
  <div class="col-6 col-md-3">
    <div class="stat-card">
      <div class="stat-icon ok"><i class="bi bi-check2-all"></i></div>
      <div class="stat-body">
        <div class="stat-value" data-target="412">0</div>
        <div class="stat-label">Encerrados (ano)</div>
      </div>
    </div>
  </div>
</div>

<!-- Distribuição por fase (visual) + processos recentes -->
<div class="row g-3 mb-4">

  <!-- Visão por fase -->
  <div class="col-lg-4">
    <div class="adv-card h-100">
      <div class="adv-card-header">
        <h3 class="adv-card-title"><i class="bi bi-pie-chart me-2 text-gold"></i>Por Fase Processual</h3>
      </div>
      <div class="adv-card-body">

        <?php
        $fases = [
          ['Conhecimento', 2100, 'fase-conhecimento', 55],
          ['Recursal',      980, 'fase-recursal',     25],
          ['Execução',      650, 'fase-execucao',     17],
          ['Suspensos',     117, 'status-suspenso',    3],
        ];
        ?>
        <?php foreach ($fases as $f): ?>
        <div class="mb-3">
          <div class="d-flex justify-content-between mb-1" style="font-size:13px;">
            <span><span class="adv-badge <?= $f[2] ?>"><?= $f[0] ?></span></span>
            <span class="fw-bold"><?= number_format($f[1]) ?></span>
          </div>
          <div style="background:var(--adv-gray-200);height:5px;border-radius:3px;overflow:hidden;">
            <div style="width:<?= $f[3] ?>%;height:100%;background:var(--adv-black);border-radius:3px;"></div>
          </div>
        </div>
        <?php endforeach ?>

        <div class="mt-4 pt-3" style="border-top:1px solid var(--adv-gray-200);">
          <div class="d-flex justify-content-between" style="font-size:12px;color:var(--adv-gray-600);">
            <span>Total de processos</span>
            <strong>3.847</strong>
          </div>
          <div class="d-flex justify-content-between mt-1" style="font-size:12px;color:var(--adv-gray-600);">
            <span>Última atualização CNJ</span>
            <strong>Hoje, 06:00</strong>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Processos recentes -->
  <div class="col-lg-8">
    <div class="adv-card h-100">
      <div class="adv-card-header">
        <h3 class="adv-card-title"><i class="bi bi-clock-history me-2 text-gold"></i>Últimas Movimentações</h3>
        <a href="<?= base_url('processos') ?>" class="btn-adv btn-adv-outline btn-adv-sm">Ver todos</a>
      </div>
      <div class="adv-card-body p-0">
        <table class="adv-table">
          <thead>
            <tr>
              <th>Nº Processo</th>
              <th>Tribunal</th>
              <th>Movimentação</th>
              <th>Data</th>
              <th>Advogado</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td><span class="proc-num">0012345-67.2024.8.26.0001</span></td>
              <td style="font-size:12px;">TJSP</td>
              <td style="font-size:12px;">Sentença proferida</td>
              <td style="font-size:12px;">08/06/2026</td>
              <td style="font-size:12px;">Carlos Mendes</td>
            </tr>
            <tr>
              <td><span class="proc-num">0098765-43.2023.8.26.0100</span></td>
              <td style="font-size:12px;">TJSP</td>
              <td style="font-size:12px;">Audiência designada</td>
              <td style="font-size:12px;">08/06/2026</td>
              <td style="font-size:12px;">Carlos Mendes</td>
            </tr>
            <tr>
              <td><span class="proc-num">0054321-89.2022.8.26.0002</span></td>
              <td style="font-size:12px;">TRT 2</td>
              <td style="font-size:12px;">Acordo homologado</td>
              <td style="font-size:12px;">07/06/2026</td>
              <td style="font-size:12px;">Fernanda Souza</td>
            </tr>
            <tr>
              <td><span class="proc-num">0087654-12.2021.8.26.0200</span></td>
              <td style="font-size:12px;">TJSP</td>
              <td style="font-size:12px;">Bloqueio de ativos</td>
              <td style="font-size:12px;">07/06/2026</td>
              <td style="font-size:12px;">Carlos Mendes</td>
            </tr>
            <tr>
              <td><span class="proc-num">0011122-33.2024.8.26.0050</span></td>
              <td style="font-size:12px;">TJSP</td>
              <td style="font-size:12px;">Petição juntada</td>
              <td style="font-size:12px;">06/06/2026</td>
              <td style="font-size:12px;">Fernanda Souza</td>
            </tr>
          </tbody>
        </table>
        <div class="p-3" style="border-top:1px solid var(--adv-gray-200);">
          <span style="font-size:12px;color:var(--adv-gray-400);">
            <i class="bi bi-info-circle me-1"></i>
            Acesso somente leitura. Para detalhes completos, consulte um gestor.
          </span>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Relatórios disponíveis -->
<div class="section-divider"><h2 style="font-size:15px;">Relatórios Disponíveis</h2></div>
<div class="row g-3">
  <div class="col-6 col-sm-4 col-md-3">
    <a href="<?= base_url('relatorios/carteira-geral') ?>" class="quick-action">
      <i class="bi bi-folder-symlink"></i>
      <span>Carteira Geral</span>
    </a>
  </div>
  <div class="col-6 col-sm-4 col-md-3">
    <a href="<?= base_url('relatorios/prazos') ?>" class="quick-action">
      <i class="bi bi-calendar-range"></i>
      <span>Prazos Críticos</span>
    </a>
  </div>
  <div class="col-6 col-sm-4 col-md-3">
    <a href="<?= base_url('relatorios/por-advogado') ?>" class="quick-action">
      <i class="bi bi-person-lines-fill"></i>
      <span>Por Advogado</span>
    </a>
  </div>
  <div class="col-6 col-sm-4 col-md-3">
    <a href="<?= base_url('relatorios/por-tribunal') ?>" class="quick-action">
      <i class="bi bi-building"></i>
      <span>Por Tribunal</span>
    </a>
  </div>
</div>

<?= $this->endSection() ?>
