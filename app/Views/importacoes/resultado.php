<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<?php
$numFmt = $dados['numeroProcesso'] ?? '—';
$movimentos = $dados['movimentos'] ?? [];
$assuntos   = $dados['assuntos'] ?? [];
$classe     = $dados['classe']['nome'] ?? '—';
$grau       = $dados['grau'] ?? '—';
$tribunal   = $dados['tribunal'] ?? $tribunal ?? '—';
$orgao      = $dados['orgaoJulgador']['nome'] ?? '—';
$sistema    = $dados['sistema']['nome'] ?? '—';
$formato    = $dados['formato']['nome'] ?? '—';
$sigilo     = (int) ($dados['nivelSigilo'] ?? 0);
$ajuizamento = $dados['dataAjuizamento'] ?? null;
$ultimaAtualiz = $dados['dataHoraUltimaAtualizacao'] ?? null;
?>

<!-- Header -->
<div class="d-flex align-items-start justify-content-between mb-4">
  <div>
    <div style="font-size:11px;font-weight:600;text-transform:uppercase;letter-spacing:.5px;color:var(--adv-gray-400);margin-bottom:4px;">
      Resultado da Consulta CNJ
    </div>
    <h2 class="mb-1" style="font-size:22px;font-family:monospace;letter-spacing:.5px;"><?= esc($numFmt) ?></h2>
    <p class="text-muted2 mb-0" style="font-size:13px;">
      <i class="bi bi-building text-gold me-1"></i>
      <?= esc($tribunal) ?> · <?= esc($orgao) ?>
    </p>
  </div>
  <a href="<?= base_url('importacoes/sync') ?>" class="btn-adv btn-adv-outline">
    <i class="bi bi-search"></i> Nova Busca
  </a>
</div>

<div class="row g-4">

  <!-- Coluna esquerda: dados CNJ + movimentos -->
  <div class="col-lg-5">

    <!-- Bloco dados CNJ -->
    <div class="adv-card mb-4">
      <div class="adv-card-header">
        <h3 class="adv-card-title">
          <i class="bi bi-cloud-check me-2 text-gold"></i>Dados do CNJ
        </h3>
        <span class="adv-badge" style="background:#F0FDF4;color:#15803D;">
          <i class="bi bi-check-circle me-1"></i>Encontrado
        </span>
      </div>
      <div class="adv-card-body" style="padding:0;">
        <table style="width:100%;font-size:13px;border-collapse:collapse;">
          <?php
          $campos = [
            'Tribunal'     => esc($tribunal),
            'Grau'         => $grau === 'G1' ? '1ª Instância (G1)' : ($grau === 'G2' ? '2ª Instância (G2)' : esc($grau)),
            'Classe'       => esc($classe),
            'Órgão'        => esc($orgao),
            'Sistema'      => esc($sistema) . ' · ' . esc($formato),
            'Ajuizamento'  => $ajuizamento ? date('d/m/Y H:i', strtotime($ajuizamento)) : '—',
            'Última Atualiz.' => $ultimaAtualiz ? date('d/m/Y H:i', strtotime($ultimaAtualiz)) : '—',
            'Sigilo'       => $sigilo === 0 ? '<span style="color:#15803D;">Público (0)</span>' : "<span style='color:#BE123C;'>Nível $sigilo</span>",
            'Movimentações'=> '<strong>' . count($movimentos) . '</strong> registradas',
          ];
          foreach ($campos as $label => $val): ?>
          <tr style="border-bottom:1px solid var(--adv-gray-100);">
            <td style="padding:10px 16px;color:var(--adv-gray-500);font-size:12px;width:40%;font-weight:500;"><?= $label ?></td>
            <td style="padding:10px 16px;"><?= $val ?></td>
          </tr>
          <?php endforeach; ?>
        </table>

        <!-- Assuntos -->
        <?php if (! empty($assuntos)): ?>
        <div style="padding:12px 16px;border-top:1px solid var(--adv-gray-100);">
          <div style="font-size:11px;font-weight:600;color:var(--adv-gray-500);text-transform:uppercase;letter-spacing:.5px;margin-bottom:8px;">
            Assuntos (<?= count($assuntos) ?>)
          </div>
          <div class="d-flex flex-wrap gap-1">
            <?php foreach ($assuntos as $assunto): ?>
            <span class="adv-badge" style="background:#EFF6FF;color:#1D4ED8;font-size:11px;">
              <?= esc(trim($assunto['nome'])) ?>
            </span>
            <?php endforeach; ?>
          </div>
        </div>
        <?php endif; ?>
      </div>
    </div>

    <!-- Timeline de movimentos -->
    <div class="adv-card">
      <div class="adv-card-header">
        <h3 class="adv-card-title">
          <i class="bi bi-clock-history me-2 text-gold"></i>Movimentações
        </h3>
        <span style="font-size:12px;color:var(--adv-gray-400);"><?= count($movimentos) ?> total</span>
      </div>
      <div class="adv-card-body" style="max-height:400px;overflow-y:auto;">
        <?php if (empty($movimentos)): ?>
          <p style="color:var(--adv-gray-400);font-size:13px;text-align:center;padding:16px 0;">Nenhuma movimentação registrada.</p>
        <?php else: ?>
          <?php foreach (array_slice($movimentos, 0, 15) as $mov):
            $dtMov = date('d/m/Y H:i', strtotime($mov['dataHora']));
            $cod   = $mov['codigo'];
            // Ícone por tipo de movimento
            $icon = match(true) {
              str_contains(strtolower($mov['nome']), 'sentença')   => ['bi-gavel', '#FFF1F2', '#BE123C'],
              str_contains(strtolower($mov['nome']), 'audiência')  => ['bi-calendar2-event', '#FFF7ED', '#C2410C'],
              str_contains(strtolower($mov['nome']), 'acordo')     => ['bi-check-circle', '#F0FDF4', '#15803D'],
              str_contains(strtolower($mov['nome']), 'recurso')    => ['bi-arrow-up-right-square', '#EFF6FF', '#1D4ED8'],
              str_contains(strtolower($mov['nome']), 'liquidação') => ['bi-currency-dollar', '#F5F3FF', '#6D28D9'],
              default                                              => ['bi-file-text', 'var(--adv-gray-100)', 'var(--adv-gray-600)'],
            };
          ?>
          <div class="activity-item">
            <div class="activity-icon" style="background:<?= $icon[1] ?>;">
              <i class="bi <?= $icon[0] ?>" style="color:<?= $icon[2] ?>;"></i>
            </div>
            <div class="activity-body">
              <div class="activity-text"><?= esc($mov['nome']) ?></div>
              <div class="activity-time">
                <?= $dtMov ?> · <?= esc($mov['orgaoJulgador']['nome'] ?? '—') ?>
                <span style="color:var(--adv-gray-300);">· cod.<?= $cod ?></span>
              </div>
            </div>
          </div>
          <?php endforeach; ?>
          <?php if (count($movimentos) > 15): ?>
          <p style="font-size:11px;color:var(--adv-gray-400);text-align:center;padding-top:8px;">
            + <?= count($movimentos) - 15 ?> movimentações anteriores serão importadas
          </p>
          <?php endif; ?>
        <?php endif; ?>
      </div>
    </div>

  </div>

  <!-- Coluna direita: formulário de complemento -->
  <div class="col-lg-7">
    <div class="adv-card">
      <div class="adv-card-header">
        <h3 class="adv-card-title">
          <i class="bi bi-pencil-square me-2 text-gold"></i>Completar e Importar
        </h3>
      </div>
      <div class="adv-card-body">
        <form method="POST" action="<?= base_url('importacoes/importar') ?>">
          <?= csrf_field() ?>

          <div class="row g-3">

            <div class="col-md-6">
              <label class="adv-form-label" for="cliente_id">Cliente (quem representamos)</label>
              <select id="cliente_id" name="cliente_id" class="adv-form-control">
                <option value="">— Selecione ou cadastre depois —</option>
                <?php foreach (($clientes ?? []) as $c): ?>
                <option value="<?= $c['id'] ?>"><?= esc($c['nome']) ?></option>
                <?php endforeach; ?>
              </select>
              <div style="font-size:11px;color:var(--adv-gray-400);margin-top:4px;">
                Pode ficar em branco e vincular depois.
              </div>
            </div>

            <div class="col-md-6">
              <label class="adv-form-label" for="polo_cliente">Polo do cliente</label>
              <select id="polo_cliente" name="polo_cliente" class="adv-form-control" required>
                <option value="ativo">Polo Ativo (Autor/Reclamante)</option>
                <option value="passivo">Polo Passivo (Réu/Reclamado)</option>
              </select>
            </div>

            <div class="col-12">
              <label class="adv-form-label" for="parte_contraria">Parte Contrária</label>
              <input type="text" id="parte_contraria" name="parte_contraria" class="adv-form-control"
                placeholder="Nome do réu, reclamado ou autor adverso…">
              <div style="font-size:11px;color:var(--adv-gray-400);margin-top:4px;">
                <i class="bi bi-shield-lock me-1"></i>A API CNJ não divulga nomes das partes por privacidade.
              </div>
            </div>

            <div class="col-md-6">
              <label class="adv-form-label" for="fase">Fase Processual</label>
              <select id="fase" name="fase" class="adv-form-control" required>
                <option value="conhecimento">Conhecimento</option>
                <option value="recursal">Recursal</option>
                <option value="execucao">Execução</option>
              </select>
            </div>

            <div class="col-md-6">
              <label class="adv-form-label" for="valor_causa">Valor da Causa (R$)</label>
              <input type="number" id="valor_causa" name="valor_causa" class="adv-form-control"
                placeholder="0,00" step="0.01" min="0">
            </div>

            <div class="col-12">
              <label class="adv-form-label" for="observacoes">Observações Internas</label>
              <textarea id="observacoes" name="observacoes" class="adv-form-control" rows="3"
                placeholder="Notas internas sobre o processo — não aparecem para o cliente…"></textarea>
            </div>

          </div>

          <!-- Resumo do que será importado -->
          <div style="background:var(--adv-gray-50);border:1px solid var(--adv-gray-200);border-radius:8px;padding:14px;margin-top:20px;margin-bottom:20px;">
            <div style="font-size:12px;font-weight:600;color:var(--adv-gray-600);margin-bottom:8px;">
              <i class="bi bi-info-circle me-1"></i>Resumo do que será importado
            </div>
            <div style="font-size:12px;color:var(--adv-gray-500);line-height:1.8;">
              <i class="bi bi-check2 me-1" style="color:#15803D;"></i> Dados do processo (tribunal, vara, classe)<br>
              <i class="bi bi-check2 me-1" style="color:#15803D;"></i> <?= count($assuntos) ?> assunto(s) jurídico(s)<br>
              <i class="bi bi-check2 me-1" style="color:#15803D;"></i> <?= count($movimentos) ?> movimentação(ões) históricas<br>
              <i class="bi bi-check2 me-1" style="color:#15803D;"></i> Monitoramento automático ativado
            </div>
          </div>

          <div class="d-flex gap-3">
            <a href="<?= base_url('importacoes/sync') ?>" class="btn-adv btn-adv-outline" style="flex:1;text-align:center;">
              Cancelar
            </a>
            <button type="submit" class="btn-adv btn-adv-dark" style="flex:2;font-size:14px;">
              <i class="bi bi-cloud-download me-2"></i>Importar Processo
            </button>
          </div>

        </form>
      </div>
    </div>
  </div>

</div>

<?= $this->endSection() ?>
