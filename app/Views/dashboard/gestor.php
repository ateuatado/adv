<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<?php
$conhecimento = $porFase['conhecimento'] ?? 0;
$recursal     = $porFase['recursal']     ?? 0;
$execucao     = $porFase['execucao']     ?? 0;
$faseLabels   = ['conhecimento'=>'Conhecimento','recursal'=>'Recursal','execucao'=>'Execução','arquivado'=>'Arquivado'];
$faseClasses  = ['conhecimento'=>'fase-conhecimento','recursal'=>'fase-recursal','execucao'=>'fase-execucao'];
?>

<!-- Header -->
<div class="d-flex align-items-center justify-content-between mb-4">
  <div>
    <h2 class="mb-1" style="font-size:24px;">Gestão de Processos</h2>
    <p class="text-muted2 mb-0" style="font-size:13px;">
      <i class="bi bi-diagram-3 text-gold me-1"></i>
      <?= date('d/m/Y') ?> — Visão geral da carteira jurídica
    </p>
  </div>
  <div class="d-flex gap-2">
    <a href="<?= base_url('importacoes/planilha') ?>" class="btn-adv btn-adv-outline">
      <i class="bi bi-file-earmark-excel"></i> Importar Planilha
    </a>
    <a href="<?= base_url('processos') ?>" class="btn-adv btn-adv-dark">
      <i class="bi bi-folder2-open"></i> Ver Processos
    </a>
  </div>
</div>

<!-- STATS -->
<div class="row g-3 mb-4">
  <div class="col-6 col-md-3">
    <div class="stat-card">
      <div class="stat-icon black"><i class="bi bi-folder2-open"></i></div>
      <div class="stat-body">
        <div class="stat-value"><?= number_format($totalProcessos) ?></div>
        <div class="stat-label">Total de Processos</div>
        <div class="stat-delta neu"><i class="bi bi-dash"></i> ativos no sistema</div>
      </div>
    </div>
  </div>
  <div class="col-6 col-md-3">
    <div class="stat-card">
      <div class="stat-icon ok"><i class="bi bi-gavel"></i></div>
      <div class="stat-body">
        <div class="stat-value"><?= number_format($conhecimento) ?></div>
        <div class="stat-label">Conhecimento</div>
        <div class="stat-delta neu"><i class="bi bi-dash"></i> 1ª instância</div>
      </div>
    </div>
  </div>
  <div class="col-6 col-md-3">
    <div class="stat-card">
      <div class="stat-icon warn"><i class="bi bi-arrow-up-right-square"></i></div>
      <div class="stat-body">
        <div class="stat-value"><?= number_format($recursal) ?></div>
        <div class="stat-label">Recursal</div>
        <div class="stat-delta neu"><i class="bi bi-dash"></i> 2ª instância</div>
      </div>
    </div>
  </div>
  <div class="col-6 col-md-3">
    <div class="stat-card">
      <div class="stat-icon danger"><i class="bi bi-hammer"></i></div>
      <div class="stat-body">
        <div class="stat-value"><?= number_format($execucao) ?></div>
        <div class="stat-label">Execução</div>
        <div class="stat-delta neu"><i class="bi bi-dash"></i> cumprimento</div>
      </div>
    </div>
  </div>
</div>

<!-- LINHA 2: Exposição financeira + Processos recentes -->
<div class="row g-3 mb-4">

  <!-- Valor total + por tribunal -->
  <div class="col-lg-4">
    <div class="adv-card h-100">
      <div class="adv-card-header">
        <h3 class="adv-card-title"><i class="bi bi-currency-dollar me-2 text-gold"></i>Exposição Financeira</h3>
      </div>
      <div class="adv-card-body">
        <div style="text-align:center;padding:12px 0 20px;">
          <div style="font-size:11px;color:var(--adv-gray-400);text-transform:uppercase;letter-spacing:.5px;margin-bottom:4px;">Soma dos Valores da Causa</div>
          <div style="font-size:26px;font-weight:700;color:var(--adv-gray-800);">
            R$ <?= number_format($somaValor, 0, ',', '.') ?>
          </div>
          <div style="font-size:11px;color:var(--adv-gray-400);margin-top:4px;"><?= $totalProcessos ?> processo(s) ativo(s)</div>
        </div>

        <?php if (! empty($porTribunal)): ?>
        <div style="border-top:1px solid var(--adv-gray-100);padding-top:14px;">
          <div style="font-size:11px;font-weight:600;color:var(--adv-gray-500);text-transform:uppercase;letter-spacing:.5px;margin-bottom:10px;">Por Tribunal</div>
          <?php
          $maxTrib = max(array_column($porTribunal, 'total'));
          foreach ($porTribunal as $t):
            $pct = $maxTrib > 0 ? round(($t['total'] / $maxTrib) * 100) : 0;
          ?>
          <div class="adv-load-bar" style="margin-bottom:8px;">
            <span class="adv-load-name" style="min-width:55px;"><?= esc($t['cnj_tribunal']) ?></span>
            <div class="adv-load-track"><div class="adv-load-fill med" style="width:<?= $pct ?>%"></div></div>
            <span class="adv-load-count"><?= $t['total'] ?></span>
          </div>
          <?php endforeach; ?>
        </div>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <!-- Últimos processos importados -->
  <div class="col-lg-8">
    <div class="adv-card h-100">
      <div class="adv-card-header">
        <h3 class="adv-card-title"><i class="bi bi-clock-history me-2 text-gold"></i>Processos Importados</h3>
        <a href="<?= base_url('processos') ?>" class="btn-adv btn-adv-outline btn-adv-sm">Ver todos <i class="bi bi-arrow-right"></i></a>
      </div>
      <div class="adv-card-body p-0">
        <?php if (empty($ultimosProcessos)): ?>
        <div style="padding:40px;text-align:center;color:var(--adv-gray-400);font-size:13px;">
          <i class="bi bi-inbox" style="font-size:36px;display:block;margin-bottom:12px;"></i>
          Nenhum processo importado ainda.<br>
          <a href="<?= base_url('importacoes/planilha') ?>" class="btn-adv btn-adv-dark" style="margin-top:14px;display:inline-flex;">
            <i class="bi bi-file-earmark-excel me-2"></i>Importar Planilha
          </a>
        </div>
        <?php else: ?>
        <table class="adv-table">
          <thead>
            <tr>
              <th>Nº Processo</th>
              <th>Tribunal</th>
              <th>Parte Adversa</th>
              <th>Fase</th>
              <th style="text-align:right;">Valor</th>
              <th style="width:40px;"></th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($ultimosProcessos as $proc):
              $numCnj = $proc['numero_cnj'];
              $numFmt = strlen($numCnj)===20
                ? substr($numCnj,0,7).'-'.substr($numCnj,7,2).'.'.substr($numCnj,9,4).'.'.substr($numCnj,13,1).'.'.substr($numCnj,14,2).'.'.substr($numCnj,16,4)
                : $numCnj;
            ?>
            <tr>
              <td>
                <a href="<?= base_url('processos/'.$proc['id']) ?>"
                   style="font-family:monospace;font-size:11px;color:var(--adv-gray-800);text-decoration:none;">
                  <?= esc($numFmt) ?>
                </a>
              </td>
              <td style="font-size:12px;"><?= esc($proc['cnj_tribunal'] ?? '—') ?></td>
              <td style="font-size:12px;max-width:160px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">
                <?= esc($proc['parte_contraria'] ?? '—') ?>
              </td>
              <td>
                <?php if ($proc['fase']): ?>
                <span class="adv-badge <?= $faseClasses[$proc['fase']] ?? '' ?>">
                  <?= $faseLabels[$proc['fase']] ?? ucfirst($proc['fase']) ?>
                </span>
                <?php endif; ?>
              </td>
              <td style="text-align:right;font-size:12px;font-weight:600;white-space:nowrap;">
                <?= $proc['valor_causa'] ? 'R$ '.number_format((float)$proc['valor_causa'],2,',','.') : '—' ?>
              </td>
              <td>
                <a href="<?= base_url('processos/'.$proc['id']) ?>" class="btn-adv btn-adv-outline btn-adv-sm">
                  <i class="bi bi-eye"></i>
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
</div>

<!-- Movimentações Recentes -->
<div class="adv-card">
  <div class="adv-card-header">
    <h3 class="adv-card-title"><i class="bi bi-activity me-2 text-gold"></i>Movimentações Recentes</h3>
    <a href="<?= base_url('processos') ?>" class="btn-adv btn-adv-outline btn-adv-sm">Ver processos</a>
  </div>
  <div class="adv-card-body">
    <?php if (empty($movsRecentes)): ?>
    <div style="text-align:center;padding:28px;color:var(--adv-gray-400);font-size:13px;">
      <i class="bi bi-clock-history" style="font-size:30px;display:block;margin-bottom:8px;"></i>
      Nenhuma movimentação registrada ainda. Importe processos para ver as movimentações.
    </div>
    <?php else: ?>
    <?php foreach ($movsRecentes as $mov):
      $nomeMov = strtolower($mov['nome']);
      $icon = match(true) {
        str_contains($nomeMov,'sentença')   => ['bi-gavel',             '#FFF1F2','#BE123C'],
        str_contains($nomeMov,'audiência')  => ['bi-calendar2-event',   '#FFF7ED','#C2410C'],
        str_contains($nomeMov,'acordo')     => ['bi-check-circle',      '#F0FDF4','#15803D'],
        str_contains($nomeMov,'recurso')    => ['bi-arrow-up-right-square','#EFF6FF','#1D4ED8'],
        str_contains($nomeMov,'distribuiç') => ['bi-diagram-3',         '#F0F9FF','#0369A1'],
        default                             => ['bi-file-text',         'var(--adv-gray-100)','var(--adv-gray-500)'],
      };
      $numCnj = $mov['numero_cnj'];
      $numFmt = strlen($numCnj)===20 ? substr($numCnj,0,7).'-'.substr($numCnj,7,2).'…' : $numCnj;
    ?>
    <div class="activity-item">
      <div class="activity-icon" style="background:<?= $icon[1] ?>;">
        <i class="bi <?= $icon[0] ?>" style="color:<?= $icon[2] ?>;"></i>
      </div>
      <div class="activity-body">
        <div class="activity-text">
          <strong><?= esc($mov['nome']) ?></strong>
          — <a href="<?= base_url('processos/'.$mov['processo_id']) ?>"
               style="font-family:monospace;font-size:11px;color:var(--adv-gray-500);"><?= esc($numFmt) ?></a>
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
