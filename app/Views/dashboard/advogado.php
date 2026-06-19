<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<!-- Header -->
<div class="d-flex align-items-start justify-content-between mb-4">
  <div>
    <h2 class="mb-1" style="font-size:24px;">Minha Carteira</h2>
    <p class="text-muted2 mb-0" style="font-size:13px;">
      <i class="bi bi-person-check text-gold me-1"></i>
      <?= esc(session('nome')) ?> · OAB <?= esc(session('oab') ?? 'SP 000000') ?>
    </p>
  </div>
  <div class="d-flex gap-2">
    <a href="<?= base_url('processos/meus?fase=todos') ?>" class="btn-adv btn-adv-outline">
      <i class="bi bi-funnel"></i> Filtrar
    </a>
    <a href="<?= base_url('prazos/novo') ?>" class="btn-adv btn-adv-dark">
      <i class="bi bi-plus-lg"></i> Novo Prazo
    </a>
  </div>
</div>

<!-- STATS PESSOAIS -->
<div class="row g-3 mb-4">
  <div class="col-6 col-md-3">
    <div class="stat-card">
      <div class="stat-icon black"><i class="bi bi-folder2-open"></i></div>
      <div class="stat-body">
        <div class="stat-value" data-target="78">0</div>
        <div class="stat-label">Meus Processos</div>
        <div class="stat-delta neu"><i class="bi bi-dash"></i> carteira ativa</div>
      </div>
    </div>
  </div>
  <div class="col-6 col-md-3">
    <div class="stat-card">
      <div class="stat-icon danger"><i class="bi bi-calendar-x"></i></div>
      <div class="stat-body">
        <div class="stat-value" data-target="7">0</div>
        <div class="stat-label">Prazos Urgentes</div>
        <div class="stat-delta down"><i class="bi bi-arrow-up-short"></i> próx. 7 dias</div>
      </div>
    </div>
  </div>
  <div class="col-6 col-md-3">
    <div class="stat-card">
      <div class="stat-icon warn"><i class="bi bi-arrow-repeat"></i></div>
      <div class="stat-body">
        <div class="stat-value" data-target="12">0</div>
        <div class="stat-label">Novas Movim.</div>
        <div class="stat-delta up"><i class="bi bi-arrow-up-short"></i> desde ontem</div>
      </div>
    </div>
  </div>
  <div class="col-6 col-md-3">
    <div class="stat-card">
      <div class="stat-icon ok"><i class="bi bi-check2-circle"></i></div>
      <div class="stat-body">
        <div class="stat-value" data-target="3">0</div>
        <div class="stat-label">Encerrados/Mês</div>
        <div class="stat-delta up"><i class="bi bi-arrow-up-short"></i> este mês</div>
      </div>
    </div>
  </div>
</div>

<!-- LINHA 2 -->
<div class="row g-3 mb-4">

  <!-- Meus prazos urgentes -->
  <div class="col-lg-4">
    <div class="adv-card h-100">
      <div class="adv-card-header">
        <h3 class="adv-card-title"><i class="bi bi-exclamation-octagon me-2 text-gold"></i>Meus Prazos</h3>
        <a href="<?= base_url('prazos/meus') ?>" class="btn-adv btn-adv-outline btn-adv-sm">Todos</a>
      </div>
      <div class="adv-card-body">

        <div class="prazo-item">
          <div class="prazo-dias urgent">
            <span class="num">1</span>
            <span class="unit">dia</span>
          </div>
          <div class="prazo-info">
            <div class="prazo-proc">0012345-67.2024.8.26.0001</div>
            <div class="prazo-tipo">Contestação</div>
          </div>
          <a href="<?= base_url('processos/1') ?>" class="btn-adv btn-adv-outline btn-adv-sm ms-auto">
            <i class="bi bi-eye"></i>
          </a>
        </div>

        <div class="prazo-item">
          <div class="prazo-dias urgent">
            <span class="num">3</span>
            <span class="unit">dias</span>
          </div>
          <div class="prazo-info">
            <div class="prazo-proc">0087654-12.2021.8.26.0200</div>
            <div class="prazo-tipo">Recurso de Apelação</div>
          </div>
          <a href="<?= base_url('processos/2') ?>" class="btn-adv btn-adv-outline btn-adv-sm ms-auto">
            <i class="bi bi-eye"></i>
          </a>
        </div>

        <div class="prazo-item">
          <div class="prazo-dias warn">
            <span class="num">6</span>
            <span class="unit">dias</span>
          </div>
          <div class="prazo-info">
            <div class="prazo-proc">0054321-89.2022.8.26.0002</div>
            <div class="prazo-tipo">Manifestação — laudo</div>
          </div>
          <a href="<?= base_url('processos/3') ?>" class="btn-adv btn-adv-outline btn-adv-sm ms-auto">
            <i class="bi bi-eye"></i>
          </a>
        </div>

        <div class="prazo-item">
          <div class="prazo-dias ok">
            <span class="num">14</span>
            <span class="unit">dias</span>
          </div>
          <div class="prazo-info">
            <div class="prazo-proc">0011122-33.2024.8.26.0050</div>
            <div class="prazo-tipo">Audiência de conciliação</div>
          </div>
          <a href="<?= base_url('processos/4') ?>" class="btn-adv btn-adv-outline btn-adv-sm ms-auto">
            <i class="bi bi-eye"></i>
          </a>
        </div>

      </div>
    </div>
  </div>

  <!-- Minha carteira -->
  <div class="col-lg-8">
    <div class="adv-card h-100">
      <div class="adv-card-header">
        <h3 class="adv-card-title"><i class="bi bi-collection me-2 text-gold"></i>Meus Processos — 78 ativos</h3>
        <div class="d-flex gap-2">
          <!-- Filtros rápidos por fase -->
          <select class="adv-form-control" style="width:auto;height:32px;font-size:12px;padding:0 8px;" id="filtroFase">
            <option>Todas as fases</option>
            <option>Conhecimento</option>
            <option>Recursal</option>
            <option>Execução</option>
          </select>
          <a href="<?= base_url('processos/meus') ?>" class="btn-adv btn-adv-outline btn-adv-sm">Ver todos</a>
        </div>
      </div>
      <div class="adv-card-body p-0">
        <table class="adv-table">
          <thead>
            <tr>
              <th>Nº Processo</th>
              <th>Parte Contrária</th>
              <th>Fase</th>
              <th>Última Movim.</th>
              <th>Prazo</th>
              <th style="text-align:right;">Ação</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td><span class="proc-num">0012345-67.2024.8.26.0001</span><br><span style="font-size:11px;color:var(--adv-gray-400);">TJSP</span></td>
              <td style="font-size:13px;">João da Silva</td>
              <td><span class="adv-badge fase-conhecimento">Conhecimento</span></td>
              <td style="font-size:12px;">08/06/2026</td>
              <td><span style="color:var(--adv-danger);font-weight:700;font-size:12px;"><i class="bi bi-exclamation-circle"></i> 1 dia</span></td>
              <td class="text-end">
                <a href="<?= base_url('processos/1') ?>" class="btn-adv btn-adv-outline btn-adv-sm"><i class="bi bi-eye"></i> Abrir</a>
              </td>
            </tr>
            <tr>
              <td><span class="proc-num">0098765-43.2023.8.26.0100</span><br><span style="font-size:11px;color:var(--adv-gray-400);">TJSP</span></td>
              <td style="font-size:13px;">Empresa XYZ Ltda</td>
              <td><span class="adv-badge fase-recursal">Recursal</span></td>
              <td style="font-size:12px;">06/06/2026</td>
              <td><span style="color:var(--adv-warning);font-weight:700;font-size:12px;"><i class="bi bi-clock"></i> 3 dias</span></td>
              <td class="text-end">
                <a href="<?= base_url('processos/2') ?>" class="btn-adv btn-adv-outline btn-adv-sm"><i class="bi bi-eye"></i> Abrir</a>
              </td>
            </tr>
            <tr>
              <td><span class="proc-num">0054321-89.2022.8.26.0002</span><br><span style="font-size:11px;color:var(--adv-gray-400);">TRT 2</span></td>
              <td style="font-size:13px;">Maria Aparecida Santos</td>
              <td><span class="adv-badge fase-execucao">Execução</span></td>
              <td style="font-size:12px;">03/06/2026</td>
              <td><span style="color:var(--adv-gray-600);font-size:12px;"><i class="bi bi-calendar"></i> 6 dias</span></td>
              <td class="text-end">
                <a href="<?= base_url('processos/3') ?>" class="btn-adv btn-adv-outline btn-adv-sm"><i class="bi bi-eye"></i> Abrir</a>
              </td>
            </tr>
            <tr>
              <td><span class="proc-num">0011122-33.2024.8.26.0050</span><br><span style="font-size:11px;color:var(--adv-gray-400);">TJSP</span></td>
              <td style="font-size:13px;">Sindicalto dos Trabalhadores</td>
              <td><span class="adv-badge fase-conhecimento">Conhecimento</span></td>
              <td style="font-size:12px;">01/06/2026</td>
              <td><span style="color:var(--adv-gray-600);font-size:12px;"><i class="bi bi-calendar"></i> 14 dias</span></td>
              <td class="text-end">
                <a href="<?= base_url('processos/4') ?>" class="btn-adv btn-adv-outline btn-adv-sm"><i class="bi bi-eye"></i> Abrir</a>
              </td>
            </tr>
            <tr>
              <td><span class="proc-num">0087654-12.2021.8.26.0200</span><br><span style="font-size:11px;color:var(--adv-gray-400);">TJSP</span></td>
              <td style="font-size:13px;">Pedro Alves Moura</td>
              <td><span class="adv-badge fase-recursal">Recursal</span></td>
              <td style="font-size:12px;">30/05/2026</td>
              <td><span style="color:var(--adv-gray-600);font-size:12px;"><i class="bi bi-calendar"></i> 21 dias</span></td>
              <td class="text-end">
                <a href="<?= base_url('processos/5') ?>" class="btn-adv btn-adv-outline btn-adv-sm"><i class="bi bi-eye"></i> Abrir</a>
              </td>
            </tr>
          </tbody>
        </table>
        <div class="p-3" style="border-top:1px solid var(--adv-gray-200);display:flex;align-items:center;justify-content:space-between;">
          <span style="font-size:12px;color:var(--adv-gray-400);">Mostrando 5 de 78 processos</span>
          <a href="<?= base_url('processos/meus') ?>" class="btn-adv btn-adv-outline btn-adv-sm">Ver todos <i class="bi bi-arrow-right"></i></a>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Movimentações recentes nos meus processos -->
<div class="adv-card">
  <div class="adv-card-header">
    <h3 class="adv-card-title"><i class="bi bi-clock-history me-2 text-gold"></i>Movimentações Recentes — Meus Processos</h3>
    <a href="<?= base_url('movimentacoes/minhas') ?>" class="btn-adv btn-adv-outline btn-adv-sm">Ver todas</a>
  </div>
  <div class="adv-card-body">
    <div class="row g-3">
      <div class="col-md-6">

        <div class="activity-item">
          <div class="activity-icon" style="background:#FFF1F2;"><i class="bi bi-gavel" style="color:#BE123C;"></i></div>
          <div class="activity-body">
            <div class="activity-text"><strong>Sentença condenatória</strong> — proc. 0012345-67.2024</div>
            <div class="activity-time">Hoje, 08:15 · TJSP — 3ª Vara Cível</div>
          </div>
        </div>

        <div class="activity-item">
          <div class="activity-icon" style="background:#FFF7ED;"><i class="bi bi-calendar2-event" style="color:#C2410C;"></i></div>
          <div class="activity-body">
            <div class="activity-text"><strong>Audiência designada</strong> — proc. 0011122-33.2024</div>
            <div class="activity-time">Hoje, 07:42 · 20/06/2026 às 14:00</div>
          </div>
        </div>

      </div>
      <div class="col-md-6">

        <div class="activity-item">
          <div class="activity-icon" style="background:#EFF6FF;"><i class="bi bi-file-earmark-text" style="color:#1D4ED8;"></i></div>
          <div class="activity-body">
            <div class="activity-text"><strong>Petição juntada</strong> — proc. 0087654-12.2021</div>
            <div class="activity-time">Ontem, 16:10 · Agravo interno</div>
          </div>
        </div>

        <div class="activity-item">
          <div class="activity-icon" style="background:#F0FDF4;"><i class="bi bi-check-circle" style="color:#15803D;"></i></div>
          <div class="activity-body">
            <div class="activity-text"><strong>Acordo homologado</strong> — proc. 0054321-89.2022</div>
            <div class="activity-time">Ontem, 14:30 · TRT 2</div>
          </div>
        </div>

      </div>
    </div>
  </div>
</div>

<?= $this->endSection() ?>
