<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<?php
$isMeus     = $somentesMeus ?? false;
$isPendentes= $pendentes    ?? false;
$filtros    = $filtros      ?? [];
?>

<!-- ── HEADER ─────────────────────────────────────────────── -->
<div class="d-flex align-items-start justify-content-between mb-4">
  <div>
    <h2 class="mb-1" style="font-size:24px;"><?= esc($pageTitle) ?></h2>
    <p class="text-muted2 mb-0" style="font-size:13px;">
      <i class="bi bi-folder2-open text-gold me-1"></i>
      <?= count($processos) ?> processo(s) encontrado(s)
      <?php if ($isMeus): ?> · <strong>Sua carteira</strong><?php endif; ?>
      <?php if ($isPendentes): ?> · <strong style="color:var(--adv-warning);">Sem advogado atribuído</strong><?php endif; ?>
    </p>
  </div>
  <div class="d-flex gap-2">
    <?php if (in_array(session('perfil'), ['admin', 'gestor'])): ?>
    <a href="<?= base_url('importacoes/sync') ?>" class="btn-adv btn-adv-outline">
      <i class="bi bi-cloud-download"></i> Importar CNJ
    </a>
    <?php endif; ?>
  </div>
</div>

<!-- ── CONTADORES ─────────────────────────────────────────── -->
<div class="row g-3 mb-4">
  <div class="col-6 col-md-2">
    <div class="stat-card">
      <div class="stat-icon black"><i class="bi bi-folder2-open"></i></div>
      <div class="stat-body">
        <div class="stat-value" data-target="<?= $contadores['total'] ?>"><?= $contadores['total'] ?></div>
        <div class="stat-label">Total</div>
      </div>
    </div>
  </div>
  <div class="col-6 col-md-2">
    <div class="stat-card">
      <div class="stat-icon ok"><i class="bi bi-check2-circle"></i></div>
      <div class="stat-body">
        <div class="stat-value"><?= $contadores['ativos'] ?></div>
        <div class="stat-label">Ativos</div>
      </div>
    </div>
  </div>
  <div class="col-6 col-md-2">
    <div class="stat-card">
      <div class="stat-icon black" style="background:#EFF6FF;"><i class="bi bi-1-circle" style="color:#1D4ED8;"></i></div>
      <div class="stat-body">
        <div class="stat-value"><?= $contadores['conhecimento'] ?></div>
        <div class="stat-label">Conhecimento</div>
      </div>
    </div>
  </div>
  <div class="col-6 col-md-2">
    <div class="stat-card">
      <div class="stat-icon warn"><i class="bi bi-2-circle"></i></div>
      <div class="stat-body">
        <div class="stat-value"><?= $contadores['recursal'] ?></div>
        <div class="stat-label">Recursal</div>
      </div>
    </div>
  </div>
  <div class="col-6 col-md-2">
    <div class="stat-card">
      <div class="stat-icon danger"><i class="bi bi-3-circle"></i></div>
      <div class="stat-body">
        <div class="stat-value"><?= $contadores['execucao'] ?></div>
        <div class="stat-label">Execução</div>
      </div>
    </div>
  </div>
  <div class="col-6 col-md-2">
    <div class="stat-card">
      <div class="stat-icon warn"><i class="bi bi-person-dash"></i></div>
      <div class="stat-body">
        <div class="stat-value"><?= $contadores['sem_adv'] ?></div>
        <div class="stat-label">Sem Advogado</div>
      </div>
    </div>
  </div>
</div>

<!-- ── FILTROS ─────────────────────────────────────────────── -->
<div class="adv-card mb-4">
  <div class="adv-card-body" style="padding:14px 16px;">
    <form method="GET" action="" id="formFiltro" class="d-flex flex-wrap gap-2 align-items-end">
      <div style="flex:2;min-width:180px;">
        <input type="search" name="busca" id="campoBusca" class="adv-form-control"
          placeholder="Buscar por número, vara, classe, parte..."
          value="<?= esc($filtros['busca'] ?? '') ?>"
          style="height:36px;">
      </div>
      <div style="min-width:120px;">
        <select name="tribunal" class="adv-form-control" style="height:36px;font-size:12px;">
          <option value="">Todos os tribunais</option>
          <?php foreach ($tribunais as $t): ?>
          <option value="<?= esc($t['cnj_tribunal']) ?>" <?= ($filtros['tribunal'] ?? '') === $t['cnj_tribunal'] ? 'selected' : '' ?>>
            <?= esc($t['cnj_tribunal']) ?>
          </option>
          <?php endforeach; ?>
        </select>
      </div>
      <div style="min-width:130px;">
        <select name="fase" class="adv-form-control" style="height:36px;font-size:12px;">
          <option value="">Todas as fases</option>
          <option value="conhecimento" <?= ($filtros['fase'] ?? '') === 'conhecimento' ? 'selected' : '' ?>>Conhecimento</option>
          <option value="recursal"     <?= ($filtros['fase'] ?? '') === 'recursal'     ? 'selected' : '' ?>>Recursal</option>
          <option value="execucao"     <?= ($filtros['fase'] ?? '') === 'execucao'     ? 'selected' : '' ?>>Execução</option>
        </select>
      </div>
      <div style="min-width:120px;">
        <select name="status" class="adv-form-control" style="height:36px;font-size:12px;">
          <option value="">Todos os status</option>
          <option value="ativo"     <?= ($filtros['status'] ?? '') === 'ativo'     ? 'selected' : '' ?>>Ativo</option>
          <option value="suspenso"  <?= ($filtros['status'] ?? '') === 'suspenso'  ? 'selected' : '' ?>>Suspenso</option>
          <option value="encerrado" <?= ($filtros['status'] ?? '') === 'encerrado' ? 'selected' : '' ?>>Encerrado</option>
        </select>
      </div>
      <div style="min-width:120px;">
        <select name="ordem" class="adv-form-control" style="height:36px;font-size:12px;">
          <option value="recente"      <?= ($filtros['ordem'] ?? '') === 'recente'      ? 'selected' : '' ?>>Mais recentes</option>
          <option value="movs"         <?= ($filtros['ordem'] ?? '') === 'movs'         ? 'selected' : '' ?>>Última movimentação</option>
          <option value="ajuizamento"  <?= ($filtros['ordem'] ?? '') === 'ajuizamento'  ? 'selected' : '' ?>>Data de ajuizamento</option>
          <option value="numero"       <?= ($filtros['ordem'] ?? '') === 'numero'       ? 'selected' : '' ?>>Número CNJ</option>
        </select>
      </div>
      <button type="submit" class="btn-adv btn-adv-dark btn-adv-sm" style="height:36px;">
        <i class="bi bi-funnel"></i> Filtrar
      </button>
      <?php if (array_filter($filtros)): ?>
      <a href="<?= current_url() ?>" class="btn-adv btn-adv-outline btn-adv-sm" style="height:36px;">
        <i class="bi bi-x"></i> Limpar
      </a>
      <?php endif; ?>
    </form>
  </div>
</div>

<!-- ── TABELA DE PROCESSOS ─────────────────────────────────── -->
<div class="adv-card">
  <div class="adv-card-body p-0">
    <?php if (empty($processos)): ?>
      <div class="p-5 text-center">
        <i class="bi bi-folder2" style="font-size:48px;color:var(--adv-gray-200);display:block;margin-bottom:12px;"></i>
        <div style="font-size:15px;font-weight:600;color:var(--adv-gray-500);margin-bottom:6px;">Nenhum processo encontrado</div>
        <div style="font-size:13px;color:var(--adv-gray-400);margin-bottom:20px;">
          <?php if (array_filter($filtros)): ?>
            Tente ajustar os filtros ou
            <a href="<?= current_url() ?>" style="color:var(--adv-gold);">limpar a busca</a>.
          <?php else: ?>
            Importe processos do CNJ para começar.
          <?php endif; ?>
        </div>
        <?php if (in_array(session('perfil'), ['admin', 'gestor'])): ?>
        <a href="<?= base_url('importacoes/sync') ?>" class="btn-adv btn-adv-dark">
          <i class="bi bi-cloud-download me-2"></i>Importar do CNJ
        </a>
        <?php endif; ?>
      </div>
    <?php else: ?>
    <table class="adv-table" id="tabelaProcessos">
      <thead>
        <tr>
          <th style="width:220px;">Número / Tribunal</th>
          <th>Classe / Órgão</th>
          <th>Assuntos</th>
          <th style="width:100px;">Fase</th>
          <th style="width:90px;">Status</th>
          <th style="width:80px;">Movs.</th>
          <th style="width:110px;">Última Movim.</th>
          <th style="width:80px;text-align:right;">Ação</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($processos as $p):
          $movsNovas      = (int) ($p['movs_novas'] ?? 0);
          $ultimaMovData  = $p['ultima_mov_data'] ? date('d/m/Y', strtotime($p['ultima_mov_data'])) : '—';
          $diasDesdeUltim = $p['ultima_mov_data'] ? (int) ((time() - strtotime($p['ultima_mov_data'])) / 86400) : null;

          $faseMap = [
            'conhecimento' => ['label' => 'Conhecimento', 'class' => 'fase-conhecimento'],
            'recursal'     => ['label' => 'Recursal',     'class' => 'fase-recursal'],
            'execucao'     => ['label' => 'Execução',     'class' => 'fase-execucao'],
            'arquivado'    => ['label' => 'Arquivado',    'class' => ''],
          ];
          $fase = $faseMap[$p['fase']] ?? ['label' => ucfirst($p['fase']), 'class' => ''];

          $statusMap = [
            'ativo'     => ['bg' => '#F0FDF4', 'color' => '#15803D', 'label' => 'Ativo'],
            'suspenso'  => ['bg' => '#FFF7ED', 'color' => '#C2410C', 'label' => 'Suspenso'],
            'encerrado' => ['bg' => 'var(--adv-gray-100)', 'color' => 'var(--adv-gray-600)', 'label' => 'Encerrado'],
            'arquivado' => ['bg' => 'var(--adv-gray-100)', 'color' => 'var(--adv-gray-400)', 'label' => 'Arquivado'],
          ];
          $status = $statusMap[$p['status']] ?? $statusMap['ativo'];

          // Formata número CNJ
          $num = $p['numero_cnj'];
          if (strlen($num) === 20) {
            $numFmt = substr($num,0,7).'-'.substr($num,7,2).'.'.substr($num,9,4).'.'.substr($num,13,1).'.'.substr($num,14,2).'.'.substr($num,16,4);
          } else {
            $numFmt = $num;
          }
        ?>
        <tr id="proc-<?= $p['id'] ?>">
          <td>
            <div class="d-flex align-items-start gap-2">
              <?php if ($movsNovas > 0): ?>
              <span class="badge-count" style="background:var(--adv-gold);color:#000;margin-top:3px;flex-shrink:0;" title="<?= $movsNovas ?> movimentação(ões) nova(s)">
                <?= $movsNovas ?>
              </span>
              <?php endif; ?>
              <div>
                <span class="proc-num" style="font-size:11px;"><?= esc($numFmt) ?></span>
                <br>
                <span style="font-size:11px;color:var(--adv-gray-400);">
                  <?= esc($p['cnj_tribunal'] ?? '—') ?> · <?= $p['cnj_grau'] === 'G1' ? '1ª inst.' : ($p['cnj_grau'] === 'G2' ? '2ª inst.' : esc($p['cnj_grau'] ?? '')) ?>
                </span>
              </div>
            </div>
          </td>
          <td>
            <div style="font-size:12px;font-weight:500;max-width:200px;"><?= esc($p['cnj_classe_nome'] ?? '—') ?></div>
            <div style="font-size:11px;color:var(--adv-gray-400);max-width:200px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
              <i class="bi bi-building me-1"></i><?= esc($p['cnj_orgao_nome'] ?? '—') ?>
            </div>
            <?php if ($p['parte_contraria']): ?>
            <div style="font-size:11px;color:var(--adv-gray-500);margin-top:2px;">
              <i class="bi bi-person-x me-1"></i><?= esc($p['parte_contraria']) ?>
            </div>
            <?php endif; ?>
          </td>
          <td>
            <?php
            $assuntos = array_filter(explode(' · ', $p['assuntos_lista'] ?? ''));
            $assuntos = array_unique($assuntos);
            foreach (array_slice($assuntos, 0, 2) as $a): ?>
              <span class="adv-badge" style="background:#EFF6FF;color:#1D4ED8;font-size:10px;margin-bottom:2px;display:inline-block;">
                <?= esc(mb_strimwidth(trim($a), 0, 28, '…')) ?>
              </span>
            <?php endforeach; ?>
            <?php if (count($assuntos) > 2): ?>
              <span style="font-size:10px;color:var(--adv-gray-400);">+<?= count($assuntos)-2 ?></span>
            <?php endif; ?>
          </td>
          <td>
            <span class="adv-badge <?= $fase['class'] ?>">
              <?= $fase['label'] ?>
            </span>
          </td>
          <td>
            <span class="adv-badge" style="background:<?= $status['bg'] ?>;color:<?= $status['color'] ?>;">
              <?= $status['label'] ?>
            </span>
          </td>
          <td style="text-align:center;">
            <div style="font-size:13px;font-weight:600;"><?= $p['total_movs'] ?? 0 ?></div>
            <?php if ($movsNovas > 0): ?>
            <div style="font-size:10px;color:var(--adv-gold);">+<?= $movsNovas ?> nova(s)</div>
            <?php endif; ?>
          </td>
          <td style="font-size:11px;">
            <?= $ultimaMovData ?>
            <?php if ($diasDesdeUltim !== null): ?>
            <br>
            <span style="color:<?= $diasDesdeUltim > 30 ? 'var(--adv-gray-300)' : ($diasDesdeUltim > 7 ? 'var(--adv-warning)' : 'var(--adv-success)') ?>;">
              <?= $diasDesdeUltim === 0 ? 'Hoje' : "{$diasDesdeUltim}d atrás" ?>
            </span>
            <?php endif; ?>
          </td>
          <td class="text-end">
            <a href="<?= base_url('processos/' . $p['id']) ?>" class="btn-adv btn-adv-outline btn-adv-sm">
              <i class="bi bi-eye"></i> Abrir
            </a>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
    <div class="p-3" style="border-top:1px solid var(--adv-gray-100);display:flex;align-items:center;justify-content:space-between;">
      <span style="font-size:12px;color:var(--adv-gray-400);">
        <?= count($processos) ?> processo(s) exibido(s)
      </span>
      <?php if (in_array(session('perfil'), ['admin', 'gestor'])): ?>
      <a href="<?= base_url('importacoes/sync') ?>" class="btn-adv btn-adv-outline btn-adv-sm">
        <i class="bi bi-plus-lg me-1"></i>Importar novo processo
      </a>
      <?php endif; ?>
    </div>
    <?php endif; ?>
  </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
// Busca em tempo real na tabela (client-side)
document.getElementById('campoBusca')?.addEventListener('input', function () {
  const termo = this.value.toLowerCase();
  document.querySelectorAll('#tabelaProcessos tbody tr').forEach(tr => {
    tr.style.display = tr.textContent.toLowerCase().includes(termo) ? '' : 'none';
  });
});
</script>
<?= $this->endSection() ?>
