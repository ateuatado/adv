<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<?php
$numeros  = $preview['numeros']  ?? [];
$amostras = $preview['amostras'] ?? [];
$total    = count($numeros);
$tribunal = $preview['tribunal'] ?? 'TRT2';
?>

<!-- Header -->
<div class="d-flex align-items-start justify-content-between mb-4">
  <div>
    <div style="font-size:11px;font-weight:600;text-transform:uppercase;letter-spacing:.5px;color:var(--adv-gray-400);margin-bottom:6px;">
      <a href="<?= base_url('importacoes/planilha') ?>" style="color:var(--adv-gray-400);text-decoration:none;">
        <i class="bi bi-file-earmark-excel me-1"></i>Importar Planilha
      </a>
      <i class="bi bi-chevron-right mx-1" style="font-size:9px;"></i> Pré-visualização
    </div>
    <h2 class="mb-1" style="font-size:24px;">
      <i class="bi bi-table text-gold me-2"></i>
      <?= number_format($total) ?> processos detectados
    </h2>
    <p class="text-muted2 mb-0" style="font-size:13px;">
      Tribunal padrão: <strong><?= esc($tribunal) ?></strong> ·
      Importação direta (sem consulta API) · Tempo estimado: <strong>~<?= max(1, round($total * 0.01 / 60, 0)) ?> minutos</strong>
    </p>
  </div>
  <a href="<?= base_url('importacoes/planilha') ?>" class="btn-adv btn-adv-outline">
    <i class="bi bi-arrow-left"></i> Voltar
  </a>
</div>

<!-- Painel de importação em lote -->
<div class="adv-card mb-4" id="painelImportacao">
  <div class="adv-card-header">
    <h3 class="adv-card-title"><i class="bi bi-lightning-fill me-2 text-gold"></i>Importação em Lote</h3>
    <div class="d-flex gap-2">
      <span style="font-size:12px;color:var(--adv-gray-500);align-self:center;">
        <?= number_format($total) ?> registros · lotes de 200
      </span>
    </div>
  </div>
  <div class="adv-card-body">

    <!-- Info antes de iniciar -->
    <div id="infoAntes">
      <div class="row g-3 mb-4">
        <div class="col-md-4">
          <div style="background:var(--adv-gray-50);border-radius:8px;padding:16px;text-align:center;">
            <div style="font-size:28px;font-weight:700;color:var(--adv-gray-800);"><?= number_format($total) ?></div>
            <div style="font-size:12px;color:var(--adv-gray-500);">processos na planilha</div>
          </div>
        </div>
        <div class="col-md-4">
          <div style="background:#EFF6FF;border-radius:8px;padding:16px;text-align:center;">
            <div style="font-size:28px;font-weight:700;color:#1D4ED8;"><?= ceil($total / 200) ?></div>
            <div style="font-size:12px;color:#1D4ED8;">lotes de 200 linhas</div>
          </div>
        </div>
        <div class="col-md-4">
          <div style="background:#F0FDF4;border-radius:8px;padding:16px;text-align:center;">
            <div style="font-size:28px;font-weight:700;color:#15803D;">~<?= max(1, round($total * 0.01 / 60, 0)) ?> min</div>
            <div style="font-size:12px;color:#15803D;">tempo estimado</div>
          </div>
        </div>
      </div>

      <div style="background:#FFF7ED;border:1px solid #FED7AA;border-radius:8px;padding:14px 16px;margin-bottom:20px;font-size:13px;color:#9A3412;">
        <i class="bi bi-info-circle me-2"></i>
        <strong>Modo de importação em lote:</strong> os dados da planilha serão salvos diretamente, sem consultar a API DataJud.
        Isso garante rapidez para <?= number_format($total) ?> registros. A sincronização com o CNJ pode ser feita depois, processo a processo.
      </div>

      <div class="d-flex gap-3">
        <button class="btn-adv btn-adv-dark" onclick="iniciarImportacao()" id="btnIniciar">
          <i class="bi bi-play-fill me-2"></i>Iniciar Importação
        </button>
        <a href="<?= base_url('importacoes/planilha') ?>" class="btn-adv btn-adv-outline">
          <i class="bi bi-x-lg me-2"></i>Cancelar
        </a>
      </div>
    </div>

    <!-- Progresso (oculto até iniciar) -->
    <div id="progresso" style="display:none;">
      <div style="margin-bottom:16px;">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:6px;">
          <span style="font-size:13px;font-weight:600;" id="labelProgresso">Iniciando…</span>
          <span style="font-size:13px;color:var(--adv-gray-500);">
            <span id="numProcessado">0</span> / <?= number_format($total) ?>
          </span>
        </div>
        <div style="background:var(--adv-gray-100);border-radius:6px;height:12px;overflow:hidden;">
          <div id="barraProgresso" style="background:var(--adv-gold);height:100%;width:0%;transition:width .3s ease;border-radius:6px;"></div>
        </div>
      </div>

      <div class="row g-3">
        <div class="col-md-4">
          <div style="background:#F0FDF4;border-radius:8px;padding:12px;text-align:center;">
            <div style="font-size:22px;font-weight:700;color:#15803D;" id="cntInseridos">0</div>
            <div style="font-size:11px;color:#15803D;">Inseridos</div>
          </div>
        </div>
        <div class="col-md-4">
          <div style="background:#EFF6FF;border-radius:8px;padding:12px;text-align:center;">
            <div style="font-size:22px;font-weight:700;color:#1D4ED8;" id="cntDuplicados">0</div>
            <div style="font-size:11px;color:#1D4ED8;">Já existiam</div>
          </div>
        </div>
        <div class="col-md-4">
          <div style="background:#FFF1F2;border-radius:8px;padding:12px;text-align:center;">
            <div style="font-size:22px;font-weight:700;color:#BE123C;" id="cntErros">0</div>
            <div style="font-size:11px;color:#BE123C;">Erros</div>
          </div>
        </div>
      </div>
    </div>

    <!-- Resultado final (oculto até concluir) -->
    <div id="resultado" style="display:none;margin-top:20px;">
      <div style="background:#F0FDF4;border:1px solid #A7F3D0;border-radius:8px;padding:20px;text-align:center;">
        <i class="bi bi-check-circle-fill" style="font-size:36px;color:#15803D;display:block;margin-bottom:8px;"></i>
        <h3 style="font-size:18px;font-weight:700;color:#15803D;margin-bottom:4px;">Importação Concluída!</h3>
        <p style="font-size:13px;color:#166534;margin-bottom:16px;" id="textoResultado"></p>
        <div class="d-flex gap-2 justify-content-center">
          <a href="<?= base_url('processos') ?>" class="btn-adv btn-adv-dark">
            <i class="bi bi-folder2-open me-2"></i>Ver Processos
          </a>
          <a href="<?= base_url('dashboard') ?>" class="btn-adv btn-adv-outline">
            <i class="bi bi-speedometer2 me-2"></i>Ir ao Dashboard
          </a>
        </div>
      </div>
    </div>

  </div>
</div>

<!-- Preview da amostra -->
<?php if (! empty($amostras)): ?>
<div class="adv-card">
  <div class="adv-card-header">
    <h3 class="adv-card-title"><i class="bi bi-eye me-2 text-gold"></i>Pré-visualização — primeiras <?= count($amostras) ?> linhas</h3>
  </div>
  <div class="adv-card-body p-0" style="overflow-x:auto;">
    <table class="adv-table" style="min-width:900px;">
      <thead>
        <tr>
          <th>Nº Processo</th>
          <th>Parte Adversa</th>
          <th>Vara/Comarca</th>
          <th>Matéria</th>
          <th>IUS</th>
          <th style="text-align:right;">Valor</th>
          <th>Data Ajuiz.</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($amostras as $row):
          $numCnj = preg_replace('/\D/', '', $row['numero_cnj'] ?? '');
          $numFmt = strlen($numCnj)===20
            ? substr($numCnj,0,7).'-'.substr($numCnj,7,2).'.'.substr($numCnj,9,4).'.'.substr($numCnj,13,1).'.'.substr($numCnj,14,2).'.'.substr($numCnj,16,4)
            : ($row['numero_cnj'] ?? '—');
        ?>
        <tr>
          <td style="font-family:monospace;font-size:11px;"><?= esc($numFmt) ?></td>
          <td style="font-size:12px;"><?= esc($row['parte_contraria'] ?? '—') ?></td>
          <td style="font-size:12px;"><?= esc($row['vara_comarca'] ?? '—') ?></td>
          <td style="font-size:12px;max-width:180px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;"><?= esc($row['materia_interna'] ?? '—') ?></td>
          <td style="font-size:12px;"><?= esc($row['ius_numero'] ?? '—') ?></td>
          <td style="font-size:12px;text-align:right;"><?= esc($row['valor_causa'] ?? '—') ?></td>
          <td style="font-size:12px;"><?= esc($row['cnj_data_ajuizamento'] ?? '—') ?></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
<?php endif; ?>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
const TOTAL     = <?= $total ?>;
const URL_LOTE  = '<?= base_url('importacoes/planilha/importar-lote') ?>';
const TAMANHO   = 200;

let csrfHash    = '<?= csrf_hash() ?>';
let csrfToken   = '<?= csrf_token() ?>';
let offset      = 0;
let totalInser  = 0;
let totalDup    = 0;
let totalErr    = 0;
let rodando     = false;

async function iniciarImportacao() {
  if (rodando) return;
  rodando = true;
  document.getElementById('infoAntes').style.display = 'none';
  document.getElementById('progresso').style.display = 'block';
  document.getElementById('btnIniciar').disabled = true;
  await processarLote();
}

async function processarLote() {
  const form = new FormData();
  form.append(csrfToken, csrfHash);
  form.append('offset',  offset);
  form.append('tamanho', TAMANHO);

  let data;
  try {
    const resp = await fetch(URL_LOTE, { method: 'POST', body: form });
    data = await resp.json();
  } catch (e) {
    document.getElementById('labelProgresso').textContent = 'Erro de comunicação. Verifique a conexão.';
    document.getElementById('labelProgresso').style.color = '#BE123C';
    return;
  }

  if (data.csrf_hash) csrfHash = data.csrf_hash;

  if (data.erro) {
    document.getElementById('labelProgresso').textContent = 'Erro: ' + data.erro;
    document.getElementById('labelProgresso').style.color = '#BE123C';
    return;
  }

  totalInser += data.inseridos  || 0;
  totalDup   += data.duplicados || 0;
  totalErr   += data.erros      || 0;
  offset      = data.proximo_offset;

  // Atualiza UI
  const processados = Math.min(offset, TOTAL);
  const pct = Math.round((processados / TOTAL) * 100);
  document.getElementById('barraProgresso').style.width  = pct + '%';
  document.getElementById('numProcessado').textContent   = processados.toLocaleString('pt-BR');
  document.getElementById('cntInseridos').textContent    = totalInser.toLocaleString('pt-BR');
  document.getElementById('cntDuplicados').textContent   = totalDup.toLocaleString('pt-BR');
  document.getElementById('cntErros').textContent        = totalErr.toLocaleString('pt-BR');
  document.getElementById('labelProgresso').textContent  = `Processando… ${pct}%`;

  if (data.concluido) {
    // Concluído!
    document.getElementById('labelProgresso').textContent = 'Concluído ✓';
    document.getElementById('barraProgresso').style.width = '100%';
    document.getElementById('barraProgresso').style.background = '#15803D';

    const texto = `${totalInser.toLocaleString('pt-BR')} processos inseridos · `
                + `${totalDup.toLocaleString('pt-BR')} já existiam · `
                + `${totalErr.toLocaleString('pt-BR')} erros`;
    document.getElementById('textoResultado').textContent = texto;
    document.getElementById('resultado').style.display = 'block';
    rodando = false;
    return;
  }

  // Continua para o próximo lote
  await processarLote();
}
</script>
<?= $this->endSection() ?>
