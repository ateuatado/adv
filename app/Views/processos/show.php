<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<?php
$p     = $processo;
$movs  = $p['movimentacoes'] ?? [];
$assuntos = $p['assuntos'] ?? [];
$prazos   = $p['prazos']   ?? [];

// Formata número CNJ
$num = $p['numero_cnj'];
$numFmt = (strlen($num) === 20)
  ? substr($num,0,7).'-'.substr($num,7,2).'.'.substr($num,9,4).'.'.substr($num,13,1).'.'.substr($num,14,2).'.'.substr($num,16,4)
  : $num;

$faseMap = [
  'conhecimento' => ['label' => 'Conhecimento', 'class' => 'fase-conhecimento'],
  'recursal'     => ['label' => 'Recursal',     'class' => 'fase-recursal'],
  'execucao'     => ['label' => 'Execução',     'class' => 'fase-execucao'],
  'arquivado'    => ['label' => 'Arquivado',    'class' => ''],
];
$faseInfo = $faseMap[$p['fase']] ?? ['label' => ucfirst($p['fase']), 'class' => ''];

$statusMap = [
  'ativo'     => ['bg' => '#F0FDF4', 'color' => '#15803D', 'label' => 'Ativo'],
  'suspenso'  => ['bg' => '#FFF7ED', 'color' => '#C2410C', 'label' => 'Suspenso'],
  'encerrado' => ['bg' => 'var(--adv-gray-100)', 'color' => 'var(--adv-gray-500)', 'label' => 'Encerrado'],
  'arquivado' => ['bg' => 'var(--adv-gray-100)', 'color' => 'var(--adv-gray-400)', 'label' => 'Arquivado'],
];
$statusInfo = $statusMap[$p['status']] ?? $statusMap['ativo'];
?>

<!-- ── HEADER ─────────────────────────────────────────────── -->
<div class="d-flex align-items-start justify-content-between mb-4">
  <div>
    <div style="font-size:11px;font-weight:600;text-transform:uppercase;letter-spacing:.5px;color:var(--adv-gray-400);margin-bottom:4px;">
      <a href="<?= base_url('processos') ?>" style="color:var(--adv-gray-400);text-decoration:none;">
        <i class="bi bi-folder2-open me-1"></i>Processos
      </a>
      <i class="bi bi-chevron-right mx-1" style="font-size:9px;"></i>
      Detalhe
    </div>
    <h2 class="mb-1" style="font-size:20px;font-family:monospace;letter-spacing:.5px;"><?= esc($numFmt) ?></h2>
    <div class="d-flex align-items-center gap-2 mt-1">
      <span class="adv-badge <?= $faseInfo['class'] ?>"><?= $faseInfo['label'] ?></span>
      <span class="adv-badge" style="background:<?= $statusInfo['bg'] ?>;color:<?= $statusInfo['color'] ?>;">
        <?= $statusInfo['label'] ?>
      </span>
      <?php if ($p['cnj_nivel_sigilo'] > 0): ?>
      <span class="adv-badge" style="background:#FFF1F2;color:#BE123C;">
        <i class="bi bi-shield-lock me-1"></i>Sigilo nível <?= $p['cnj_nivel_sigilo'] ?>
      </span>
      <?php endif; ?>
      <?php if ($p['sync_ativa']): ?>
      <span class="adv-badge" style="background:#F0FDF4;color:#15803D;font-size:10px;">
        <i class="bi bi-arrow-repeat me-1"></i>Monitorado
      </span>
      <?php endif; ?>
    </div>
  </div>
  <div class="d-flex gap-2">
    <a href="<?= base_url('processos') ?>" class="btn-adv btn-adv-outline">
      <i class="bi bi-arrow-left"></i> Voltar
    </a>
    <a href="<?= base_url('processos/'.$p['id'].'/editar') ?>" class="btn-adv btn-adv-dark">
      <i class="bi bi-pencil"></i> Editar
    </a>
  </div>
</div>

<div class="row g-4">

  <!-- ── COLUNA ESQUERDA ──────────────────────────────────── -->
  <div class="col-lg-4">

    <!-- Dados do processo -->
    <div class="adv-card mb-4">
      <div class="adv-card-header">
        <h3 class="adv-card-title"><i class="bi bi-info-circle me-2 text-gold"></i>Dados do Processo</h3>
      </div>
      <div class="adv-card-body p-0">
        <table style="width:100%;font-size:13px;border-collapse:collapse;">
          <?php
          $campos = [
            'Tribunal'    => esc($p['cnj_tribunal'] ?? '—'),
            'Grau'        => $p['cnj_grau'] === 'G1' ? '1ª Instância' : ($p['cnj_grau'] === 'G2' ? '2ª Instância' : esc($p['cnj_grau'] ?? '—')),
            'Classe'      => esc($p['cnj_classe_nome'] ?? '—'),
            'Vara / Órgão'=> esc($p['cnj_orgao_nome'] ?? '—'),
            'Sistema'     => esc($p['cnj_sistema'] ?? '—') . ' · ' . esc($p['cnj_formato'] ?? '—'),
            'Ajuizamento' => $p['cnj_data_ajuizamento'] ? date('d/m/Y', strtotime($p['cnj_data_ajuizamento'])) : '—',
            'Últ. Atualiz.'=> $p['cnj_ultima_atualizacao'] ? date('d/m/Y H:i', strtotime($p['cnj_ultima_atualizacao'])) : '—',
          ];
          foreach ($campos as $label => $val): ?>
          <tr style="border-bottom:1px solid var(--adv-gray-100);">
            <td style="padding:9px 14px;color:var(--adv-gray-500);font-size:12px;width:42%;font-weight:500;white-space:nowrap;"><?= $label ?></td>
            <td style="padding:9px 14px;font-size:12px;"><?= $val ?></td>
          </tr>
          <?php endforeach; ?>
        </table>

        <?php
        // Campos internos dos Correios
        $camposCorreios = array_filter([
          'Matéria Interna' => ! empty($p['materia_interna']) ? esc($p['materia_interna']) : '',
          'Nº IUS'          => ! empty($p['ius_numero'])      ? esc($p['ius_numero'])      : '',
          'Nº SEI'          => ! empty($p['sei_numero'])      ? esc($p['sei_numero'])      : '',
          'Vara / Comarca'  => ! empty($p['vara_comarca'])    ? esc($p['vara_comarca'])    : '',
          'Complexidade'    => ! empty($p['complexidade'])    ? esc($p['complexidade'])    : '',
          'Matrícula Parte' => ! empty($p['matricula_parte']) ? esc($p['matricula_parte']) : '',
          'CNPJ Contratada' => ! empty($p['cnpj_contratada'])? esc($p['cnpj_contratada']): '',
        ]);
        if (in_array(session('perfil'), ['admin','gestor']) && ! empty($p['cpf_parte_adversa'])) {
          $camposCorreios['CPF Parte ⚿'] = '<span style="font-family:monospace;">'.esc($p['cpf_parte_adversa']).'</span>';
        }
        if (! empty($camposCorreios)):
        ?>
        <div style="border-top:2px solid var(--adv-gold);">
          <div style="padding:8px 14px 4px;font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:.8px;color:var(--adv-gold);">Dados Internos — Correios</div>
          <table style="width:100%;font-size:13px;border-collapse:collapse;">
          <?php foreach ($camposCorreios as $label => $val): ?>
          <tr style="border-bottom:1px solid var(--adv-gray-100);">
            <td style="padding:7px 14px;color:var(--adv-gray-500);font-size:12px;width:42%;font-weight:500;white-space:nowrap;"><?= $label ?></td>
            <td style="padding:7px 14px;font-size:12px;"><?= $val ?></td>
          </tr>
          <?php endforeach; ?>
          </table>
        </div>
        <?php endif; ?>

      </div>
    </div>

    <!-- Partes -->
    <div class="adv-card mb-4">
      <div class="adv-card-header">
        <h3 class="adv-card-title"><i class="bi bi-people me-2 text-gold"></i>Partes</h3>
      </div>
      <div class="adv-card-body" style="padding:14px;">
        <?php if ($p['cliente_nome']): ?>
        <div class="activity-item" style="padding:8px 0;">
          <div class="activity-icon" style="background:#F0FDF4;"><i class="bi bi-person-check" style="color:#15803D;"></i></div>
          <div class="activity-body">
            <div class="activity-text" style="font-weight:600;"><?= esc($p['cliente_nome']) ?></div>
            <div class="activity-time">
              <?= $p['polo_cliente'] === 'ativo' ? 'Polo Ativo · Reclamante/Autor' : 'Polo Passivo · Reclamado/Réu' ?>
              · <span style="color:var(--adv-gold);">Nosso cliente</span>
            </div>
          </div>
        </div>
        <?php else: ?>
        <div style="font-size:12px;color:var(--adv-gray-400);padding:4px 0;">
          <i class="bi bi-person-x me-1"></i>Cliente não vinculado
        </div>
        <?php endif; ?>

        <?php if ($p['parte_contraria']): ?>
        <div class="activity-item" style="padding:8px 0;">
          <div class="activity-icon" style="background:#FFF1F2;"><i class="bi bi-person-x" style="color:#BE123C;"></i></div>
          <div class="activity-body">
            <div class="activity-text"><?= esc($p['parte_contraria']) ?></div>
            <div class="activity-time">Parte contrária</div>
          </div>
        </div>
        <?php endif; ?>

        <?php if ($p['advogado_nome']): ?>
        <div class="activity-item" style="padding:8px 0;">
          <div class="activity-icon" style="background:#EFF6FF;"><i class="bi bi-briefcase" style="color:#1D4ED8;"></i></div>
          <div class="activity-body">
            <div class="activity-text"><?= esc($p['advogado_nome']) ?></div>
            <div class="activity-time">Advogado responsável</div>
          </div>
        </div>
        <?php endif; ?>

        <?php if ($p['valor_causa']): ?>
        <div style="margin-top:10px;padding:10px;background:var(--adv-gray-50);border-radius:8px;font-size:13px;">
          <span style="color:var(--adv-gray-500);">Valor da causa:</span>
          <strong style="margin-left:6px;">R$ <?= number_format((float)$p['valor_causa'], 2, ',', '.') ?></strong>
        </div>
        <?php endif; ?>
      </div>
    </div>

    <!-- Assuntos -->
    <?php if (! empty($assuntos)): ?>
    <div class="adv-card mb-4">
      <div class="adv-card-header">
        <h3 class="adv-card-title"><i class="bi bi-tag me-2 text-gold"></i>Assuntos (<?= count($assuntos) ?>)</h3>
      </div>
      <div class="adv-card-body" style="padding:14px;">
        <div class="d-flex flex-wrap gap-1">
          <?php foreach ($assuntos as $a): ?>
          <span class="adv-badge" style="background:#EFF6FF;color:#1D4ED8;">
            <?= esc(trim($a['nome'])) ?>
            <span style="opacity:.5;margin-left:4px;font-size:10px;">#<?= $a['codigo_cnj'] ?></span>
          </span>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
    <?php endif; ?>

    <!-- Observações internas -->
    <?php if ($p['observacoes']): ?>
    <div class="adv-card">
      <div class="adv-card-header">
        <h3 class="adv-card-title"><i class="bi bi-sticky me-2 text-gold"></i>Observações</h3>
      </div>
      <div class="adv-card-body" style="font-size:13px;color:var(--adv-gray-600);line-height:1.6;">
        <?= nl2br(esc($p['observacoes'])) ?>
      </div>
    </div>
    <?php endif; ?>

  </div>

  <!-- ── COLUNA DIREITA ────────────────────────────────────── -->
  <div class="col-lg-8">

    <!-- Prazos pendentes -->
    <?php if (! empty($prazos)): ?>
    <div class="adv-card mb-4">
      <div class="adv-card-header">
        <h3 class="adv-card-title"><i class="bi bi-exclamation-octagon me-2 text-gold"></i>Prazos Pendentes (<?= count($prazos) ?>)</h3>
        <a href="<?= base_url('prazos/novo?processo_id=' . $p['id']) ?>" class="btn-adv btn-adv-dark btn-adv-sm">
          <i class="bi bi-plus-lg"></i> Novo Prazo
        </a>
      </div>
      <div class="adv-card-body">
        <?php foreach ($prazos as $pz):
          $dias = (int) ceil((strtotime($pz['data_limite']) - time()) / 86400);
          $urgente = $dias <= 3;
          $warn    = $dias <= 7 && ! $urgente;
        ?>
        <div class="prazo-item">
          <div class="prazo-dias <?= $urgente ? 'urgent' : ($warn ? 'warn' : 'ok') ?>">
            <span class="num"><?= max(0, $dias) ?></span>
            <span class="unit"><?= abs($dias) === 1 ? 'dia' : 'dias' ?></span>
          </div>
          <div class="prazo-info">
            <div class="prazo-proc"><?= esc($pz['descricao']) ?></div>
            <div class="prazo-tipo">
              <?= date('d/m/Y', strtotime($pz['data_limite'])) ?>
              · <?= esc($pz['advogado_nome'] ?? 'Sem responsável') ?>
              · <span class="adv-badge" style="font-size:10px;background:var(--adv-gray-100);color:var(--adv-gray-600);"><?= ucfirst(str_replace('_', ' ', $pz['tipo'])) ?></span>
            </div>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
    <?php else: ?>
    <div class="adv-card mb-4">
      <div class="adv-card-header">
        <h3 class="adv-card-title"><i class="bi bi-calendar-check me-2 text-gold"></i>Prazos</h3>
        <a href="<?= base_url('prazos/novo?processo_id=' . $p['id']) ?>" class="btn-adv btn-adv-dark btn-adv-sm">
          <i class="bi bi-plus-lg"></i> Adicionar Prazo
        </a>
      </div>
      <div class="adv-card-body" style="text-align:center;padding:24px;color:var(--adv-gray-400);font-size:13px;">
        <i class="bi bi-calendar-check" style="font-size:28px;display:block;margin-bottom:8px;"></i>
        Nenhum prazo pendente para este processo.
      </div>
    </div>
    <?php endif; ?>

    <!-- Timeline de movimentações -->
    <div class="adv-card">
      <div class="adv-card-header">
        <h3 class="adv-card-title">
          <i class="bi bi-clock-history me-2 text-gold"></i>
          Movimentações <span style="font-size:12px;font-weight:400;color:var(--adv-gray-400);"><?= count($movs) ?> registradas</span>
        </h3>
        <button class="btn-adv btn-adv-outline btn-adv-sm" id="btnVerTodas" onclick="toggleMovs()">
          Mostrar todas
        </button>
      </div>
      <div class="adv-card-body" id="timelineMovs">
        <?php if (empty($movs)): ?>
          <p style="color:var(--adv-gray-400);font-size:13px;text-align:center;padding:20px 0;">
            Nenhuma movimentação registrada.
          </p>
        <?php else: ?>
          <?php foreach ($movs as $i => $mov):
            $visivel = $i < 10;
            $dtMov = date('d/m/Y H:i', strtotime($mov['data_hora_cnj']));
            $nome  = strtolower($mov['nome']);
            $icon  = match(true) {
              str_contains($nome, 'sentença')    => ['bi-gavel',               '#FFF1F2', '#BE123C'],
              str_contains($nome, 'audiência')   => ['bi-calendar2-event',     '#FFF7ED', '#C2410C'],
              str_contains($nome, 'acordo')      => ['bi-check-circle',        '#F0FDF4', '#15803D'],
              str_contains($nome, 'recurso')     => ['bi-arrow-up-right-square','#EFF6FF','#1D4ED8'],
              str_contains($nome, 'remessa')     => ['bi-send',                '#F5F3FF', '#6D28D9'],
              str_contains($nome, 'mandado')     => ['bi-file-earmark-text',   '#ECFDF5', '#059669'],
              str_contains($nome, 'distribuiç')  => ['bi-diagram-3',           '#F0F9FF', '#0369A1'],
              str_contains($nome, 'conclus')     => ['bi-lock',                '#FFF7ED', '#B45309'],
              str_contains($nome, 'expedição')   => ['bi-envelope',            '#EFF6FF', '#1D4ED8'],
              str_contains($nome, 'decurso')     => ['bi-hourglass',           'var(--adv-gray-100)', 'var(--adv-gray-500)'],
              default                            => ['bi-file-text',           'var(--adv-gray-100)', 'var(--adv-gray-500)'],
            };
          ?>
          <div class="activity-item mov-item" style="<?= !$visivel ? 'display:none;' : '' ?>">
            <div style="display:flex;align-items:flex-start;gap:6px;flex-shrink:0;flex-direction:column;">
              <div class="activity-icon" style="background:<?= $icon[1] ?>;">
                <i class="bi <?= $icon[0] ?>" style="color:<?= $icon[2] ?>;"></i>
              </div>
              <?php if ($i < count($movs)-1): ?>
              <div style="width:2px;height:16px;background:var(--adv-gray-100);margin:0 auto;"></div>
              <?php endif; ?>
            </div>
            <div class="activity-body" style="flex:1;">
              <div class="activity-text">
                <?= esc($mov['nome']) ?>
                <?php if ($mov['lida'] == 0): ?>
                <span class="badge-count" style="background:var(--adv-gold);color:#000;font-size:9px;padding:1px 5px;border-radius:4px;margin-left:4px;">NOVA</span>
                <?php endif; ?>
              </div>
              <div class="activity-time">
                <?= $dtMov ?>
                · <?= esc($mov['orgao_nome'] ?? '—') ?>
                <span style="color:var(--adv-gray-300);">· cód. <?= $mov['codigo_cnj'] ?></span>
              </div>
              <?php
              if ($mov['complementos']) {
                $comps = json_decode($mov['complementos'], true);
                if (!empty($comps)): ?>
                <div style="margin-top:4px;">
                  <?php foreach ($comps as $comp): ?>
                  <span class="adv-badge" style="background:var(--adv-gray-50);color:var(--adv-gray-600);font-size:10px;">
                    <?= esc($comp['descricao'] ?? '') ?>: <?= esc($comp['valor'] ?? '') ?>
                  </span>
                  <?php endforeach; ?>
                </div>
                <?php endif;
              }
              ?>
            </div>
          </div>
          <?php endforeach; ?>

          <?php if (count($movs) > 10): ?>
          <p class="mov-ocultas" style="font-size:12px;color:var(--adv-gray-400);text-align:center;padding-top:8px;cursor:pointer;" onclick="toggleMovs()">
            <i class="bi bi-chevron-down me-1"></i>
            + <?= count($movs) - 10 ?> movimentações anteriores — clique para expandir
          </p>
          <?php endif; ?>

        <?php endif; ?>
      </div>
    </div>

  </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
let movsExpandidas = false;
function toggleMovs() {
  movsExpandidas = !movsExpandidas;
  document.querySelectorAll('.mov-item').forEach((el, i) => {
    el.style.display = (movsExpandidas || i < 10) ? '' : 'none';
  });
  const ocultas = document.querySelector('.mov-ocultas');
  if (ocultas) {
    ocultas.innerHTML = movsExpandidas
      ? '<i class="bi bi-chevron-up me-1"></i>Recolher movimentações anteriores'
      : '<i class="bi bi-chevron-down me-1"></i>+ <?= max(0, count($movs) - 10) ?> movimentações anteriores — clique para expandir';
  }
  const btn = document.getElementById('btnVerTodas');
  if (btn) btn.textContent = movsExpandidas ? 'Recolher' : 'Mostrar todas';
}
</script>
<?= $this->endSection() ?>
