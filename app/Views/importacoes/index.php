<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<!-- Header -->
<div class="d-flex align-items-center justify-content-between mb-4">
  <div>
    <h2 class="mb-1" style="font-size:24px;">Importações CNJ</h2>
    <p class="text-muted2 mb-0" style="font-size:13px;">
      <i class="bi bi-cloud-download text-gold me-1"></i>
      Sincronização com a API DataJud · CNJ — <?= count($tribunais) ?> tribunal(is) configurado(s)
    </p>
  </div>
  <div class="d-flex gap-2">
    <a href="<?= base_url('importacoes/tribunais') ?>" class="btn-adv btn-adv-outline">
      <i class="bi bi-gear"></i> Gerenciar Tribunais
    </a>
    <a href="<?= base_url('importacoes/sync') ?>" class="btn-adv btn-adv-dark">
      <i class="bi bi-search"></i> Buscar Processo
    </a>
  </div>
</div>

<!-- Cards de status dos tribunais -->
<div class="row g-3 mb-4">
  <?php foreach ($tribunais as $t): ?>
  <div class="col-md-6 col-xl-4">
    <div class="adv-card h-100" id="card-<?= esc($t['sigla']) ?>">
      <div class="adv-card-header">
        <div class="d-flex align-items-center gap-2">
          <div class="stat-icon <?= $t['ativo'] ? 'black' : '' ?>" style="width:36px;height:36px;font-size:13px;font-weight:700;flex-shrink:0;">
            <?= esc($t['sigla']) ?>
          </div>
          <div style="min-width:0;">
            <div style="font-size:13px;font-weight:600;line-height:1.2;"><?= esc($t['nome']) ?></div>
            <div style="font-size:11px;color:var(--adv-gray-500);"><?= strtoupper(esc($t['tipo'])) ?><?= $t['uf'] ? ' · ' . esc($t['uf']) : '' ?></div>
          </div>
        </div>
        <?php if ($t['ativo']): ?>
          <span class="adv-badge" style="background:#F0FDF4;color:#15803D;">Ativo</span>
        <?php else: ?>
          <span class="adv-badge" style="background:var(--adv-gray-100);color:var(--adv-gray-600);">Inativo</span>
        <?php endif; ?>
      </div>
      <div class="adv-card-body" style="padding:12px 16px;">

        <!-- Status última sync -->
        <div class="d-flex align-items-center justify-content-between mb-2" style="font-size:12px;">
          <span style="color:var(--adv-gray-500);">Última sync:</span>
          <span style="font-weight:500;">
            <?php if ($t['ultima_sync_em']): ?>
              <?= date('d/m/Y H:i', strtotime($t['ultima_sync_em'])) ?>
              <?php if ($t['ultima_sync_status'] === 'sucesso'): ?>
                <i class="bi bi-check-circle-fill ms-1" style="color:#15803D;"></i>
              <?php elseif ($t['ultima_sync_status'] === 'erro'): ?>
                <i class="bi bi-x-circle-fill ms-1" style="color:#BE123C;"></i>
              <?php endif; ?>
            <?php else: ?>
              <span style="color:var(--adv-gray-400);">Nunca executada</span>
            <?php endif; ?>
          </span>
        </div>

        <!-- API URL -->
        <div style="font-size:11px;color:var(--adv-gray-400);word-break:break-all;margin-bottom:10px;line-height:1.4;">
          <i class="bi bi-link-45deg"></i>
          <?= esc(substr($t['api_url'], 0, 60)) ?>…
        </div>

        <!-- Resultado do teste inline -->
        <div id="teste-<?= esc($t['sigla']) ?>" style="font-size:12px;min-height:18px;margin-bottom:10px;"></div>

        <!-- Ações -->
        <div class="d-flex gap-2">
          <button
            class="btn-adv btn-adv-outline btn-adv-sm"
            onclick="testarTribunal('<?= esc($t['sigla']) ?>')"
            id="btn-testar-<?= esc($t['sigla']) ?>">
            <i class="bi bi-activity"></i> Testar
          </button>
          <?php if ($t['ativo']): ?>
          <a href="<?= base_url('importacoes/sync?tribunal=' . esc($t['sigla'])) ?>" class="btn-adv btn-adv-dark btn-adv-sm">
            <i class="bi bi-arrow-repeat"></i> Sincronizar
          </a>
          <?php endif; ?>
          <a href="<?= base_url('importacoes/tribunais') ?>" class="btn-adv btn-adv-outline btn-adv-sm ms-auto">
            <i class="bi bi-pencil"></i>
          </a>
        </div>
      </div>
    </div>
  </div>
  <?php endforeach; ?>
</div>

<!-- Log de sincronizações -->
<div class="adv-card">
  <div class="adv-card-header">
    <h3 class="adv-card-title">
      <i class="bi bi-clock-history me-2 text-gold"></i>Histórico de Sincronizações
    </h3>
    <span style="font-size:12px;color:var(--adv-gray-400);">Últimas 30 operações</span>
  </div>
  <div class="adv-card-body p-0">
    <?php if (empty($logs)): ?>
      <div class="p-4 text-center" style="color:var(--adv-gray-400);font-size:13px;">
        <i class="bi bi-inbox" style="font-size:32px;display:block;margin-bottom:8px;"></i>
        Nenhuma sincronização registrada ainda.
      </div>
    <?php else: ?>
    <table class="adv-table">
      <thead>
        <tr>
          <th>Data / Hora</th>
          <th>Número CNJ</th>
          <th>Status</th>
          <th>Novos Mov.</th>
          <th>Origem</th>
          <th>Usuário</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($logs as $log): ?>
        <tr>
          <td style="font-size:12px;white-space:nowrap;">
            <?= date('d/m/Y H:i:s', strtotime($log['created_at'])) ?>
          </td>
          <td>
            <?php if ($log['numero_cnj']): ?>
              <span class="proc-num" style="font-size:12px;"><?= esc($log['numero_cnj']) ?></span>
            <?php else: ?>
              <span style="color:var(--adv-gray-400);font-size:12px;">—</span>
            <?php endif; ?>
          </td>
          <td>
            <?php
              $badgeMap = [
                'sucesso'       => ['bg' => '#F0FDF4', 'color' => '#15803D', 'label' => 'Sucesso',       'icon' => 'check-circle'],
                'erro'          => ['bg' => '#FFF1F2', 'color' => '#BE123C', 'label' => 'Erro',          'icon' => 'x-circle'],
                'sem_novidade'  => ['bg' => 'var(--adv-gray-100)', 'color' => 'var(--adv-gray-600)', 'label' => 'Sem novidade', 'icon' => 'dash-circle'],
                'nao_encontrado'=> ['bg' => '#FFF7ED', 'color' => '#C2410C', 'label' => 'Não encontrado','icon' => 'search'],
              ];
              $b = $badgeMap[$log['status']] ?? $badgeMap['sem_novidade'];
            ?>
            <span class="adv-badge" style="background:<?= $b['bg'] ?>;color:<?= $b['color'] ?>;">
              <i class="bi bi-<?= $b['icon'] ?> me-1"></i><?= $b['label'] ?>
            </span>
          </td>
          <td style="font-size:13px;text-align:center;">
            <?= $log['movimentos_novos'] > 0
              ? "<strong style='color:var(--adv-success)'>{$log['movimentos_novos']}</strong>"
              : '<span style="color:var(--adv-gray-400)">0</span>' ?>
          </td>
          <td style="font-size:12px;">
            <?php
              $origemMap = ['manual' => 'Manual', 'job_diario' => 'Job Automático', 'cadastro' => 'Cadastro'];
              echo esc($origemMap[$log['origem']] ?? $log['origem']);
            ?>
          </td>
          <td style="font-size:12px;">
            <?= $log['usuario_nome'] ? esc($log['usuario_nome']) : '<span style="color:var(--adv-gray-400)">Sistema</span>' ?>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
    <?php endif; ?>
  </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
function testarTribunal(sigla) {
  const btn   = document.getElementById('btn-testar-' + sigla);
  const info  = document.getElementById('teste-' + sigla);

  btn.disabled = true;
  btn.innerHTML = '<i class="bi bi-hourglass-split"></i> Testando…';
  info.innerHTML = '';

  fetch('<?= base_url('importacoes/testar/') ?>' + sigla)
    .then(r => r.json())
    .then(d => {
      if (d.ok) {
        info.innerHTML = `<span style="color:#15803D;"><i class="bi bi-check-circle-fill me-1"></i>Online · ${d.latencia_ms}ms · ${d.total?.toLocaleString('pt-BR') ?? '?'} processos indexados</span>`;
      } else {
        info.innerHTML = `<span style="color:#BE123C;"><i class="bi bi-x-circle-fill me-1"></i>${d.erro ?? 'Falha na conexão'}</span>`;
      }
    })
    .catch(() => {
      info.innerHTML = '<span style="color:#BE123C;"><i class="bi bi-x-circle-fill me-1"></i>Erro ao conectar</span>';
    })
    .finally(() => {
      btn.disabled = false;
      btn.innerHTML = '<i class="bi bi-activity"></i> Testar';
    });
}
</script>
<?= $this->endSection() ?>
