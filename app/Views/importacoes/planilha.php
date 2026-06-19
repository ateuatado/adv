<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="d-flex align-items-center justify-content-between mb-4">
  <div>
    <h2 class="mb-1" style="font-size:24px;">Importar via Planilha</h2>
    <p class="text-muted2 mb-0" style="font-size:13px;">
      <i class="bi bi-file-earmark-spreadsheet text-gold me-1"></i>
      Envie uma planilha com números CNJ e importe em lote
    </p>
  </div>
  <a href="<?= base_url('importacoes') ?>" class="btn-adv btn-adv-outline">
    <i class="bi bi-arrow-left"></i> Voltar
  </a>
</div>

<div class="row g-4">

  <!-- ── COLUNA UPLOAD ──────────────────────────────────── -->
  <div class="col-lg-5">

    <div class="adv-card">
      <div class="adv-card-header">
        <h3 class="adv-card-title"><i class="bi bi-upload me-2 text-gold"></i>Enviar Planilha</h3>
      </div>
      <div class="adv-card-body">

        <form method="POST" action="<?= base_url('importacoes/planilha/processar') ?>"
              enctype="multipart/form-data" id="formUpload">
          <?= csrf_field() ?>

          <!-- Drop zone -->
          <div id="dropZone" style="
            border:2px dashed var(--adv-gray-200);
            border-radius:12px;
            padding:36px 20px;
            text-align:center;
            cursor:pointer;
            transition:all .2s;
            margin-bottom:20px;
            background:var(--adv-gray-50);
          " onclick="document.getElementById('arquivoInput').click()">
            <div id="dropIcon" style="font-size:40px;margin-bottom:10px;">📊</div>
            <div id="dropLabel" style="font-size:14px;font-weight:600;color:var(--adv-gray-700);">
              Clique ou arraste o arquivo aqui
            </div>
            <div style="font-size:12px;color:var(--adv-gray-400);margin-top:6px;">
              Aceita: <strong>.xlsx</strong>, <strong>.xls</strong>, <strong>.csv</strong>
            </div>
            <input type="file" id="arquivoInput" name="arquivo"
                   accept=".xlsx,.xls,.csv" style="display:none;" required>
          </div>

          <!-- Config da planilha -->
          <div class="mb-3">
            <label class="adv-form-label">Coluna com o número CNJ</label>
            <div class="d-flex gap-2 align-items-center">
              <select name="coluna_cnj" id="colunaCnj" class="adv-form-control" style="max-width:120px;">
                <option value="auto">Auto-detectar</option>
                <?php foreach(range('A','Z') as $l): ?>
                <option value="<?= $l ?>"><?= $l ?></option>
                <?php endforeach; ?>
              </select>
              <span style="font-size:12px;color:var(--adv-gray-400);">
                A "auto" procura a coluna que contém números CNJ
              </span>
            </div>
          </div>

          <div class="mb-3">
            <label class="adv-form-label">Tribunal padrão (quando não informado na planilha)</label>
            <select name="tribunal_padrao" class="adv-form-control">
              <?php foreach ($tribunais as $t): ?>
              <option value="<?= esc($t['sigla']) ?>" <?= $t['sigla'] === 'TRT2' ? 'selected' : '' ?>>
                <?= esc($t['sigla']) ?> — <?= esc($t['nome']) ?>
              </option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="mb-4">
            <label class="adv-form-label">A primeira linha é cabeçalho?</label>
            <div class="d-flex gap-3">
              <label style="font-size:13px;display:flex;align-items:center;gap:6px;cursor:pointer;">
                <input type="radio" name="tem_cabecalho" value="1" checked> Sim
              </label>
              <label style="font-size:13px;display:flex;align-items:center;gap:6px;cursor:pointer;">
                <input type="radio" name="tem_cabecalho" value="0"> Não
              </label>
            </div>
          </div>

          <button type="submit" class="btn-adv btn-adv-dark w-100" id="btnProcessar" style="height:44px;">
            <i class="bi bi-table me-2"></i>Pré-visualizar Planilha
          </button>
        </form>
      </div>
    </div>

    <!-- Card informativo -->
    <div class="adv-card mt-4">
      <div class="adv-card-header">
        <h3 class="adv-card-title"><i class="bi bi-info-circle me-2 text-gold"></i>Formato esperado</h3>
      </div>
      <div class="adv-card-body" style="padding:14px;">
        <p style="font-size:12px;color:var(--adv-gray-500);margin-bottom:12px;">
          A planilha pode ter qualquer formato — o sistema procura automaticamente
          colunas com padrão de número CNJ.
        </p>
        <!-- Exemplo visual -->
        <div style="border:1px solid var(--adv-gray-200);border-radius:8px;overflow:hidden;font-size:11px;">
          <div style="background:var(--adv-gray-100);padding:6px 10px;display:grid;grid-template-columns:1fr 1fr 1fr;gap:8px;font-weight:600;color:var(--adv-gray-600);">
            <span>A — Número CNJ</span><span>B — Tribunal</span><span>C — Parte</span>
          </div>
          <?php
          $exemplos = [
            ['1000325-26.2025.5.02.0014','TRT2','João Silva'],
            ['0001234-55.2024.5.02.0001','TRT2','Maria Souza'],
            ['2005678-12.2023.5.15.0003','TRT15','—'],
          ];
          foreach ($exemplos as $ex): ?>
          <div style="padding:6px 10px;display:grid;grid-template-columns:1fr 1fr 1fr;gap:8px;border-top:1px solid var(--adv-gray-100);color:var(--adv-gray-600);">
            <span style="font-family:monospace;font-size:10px;"><?= $ex[0] ?></span>
            <span><?= $ex[1] ?></span>
            <span><?= $ex[2] ?></span>
          </div>
          <?php endforeach; ?>
        </div>

        <div style="margin-top:12px;font-size:11px;color:var(--adv-gray-400);">
          <i class="bi bi-check2 me-1" style="color:#15803D;"></i>Com ou sem pontuação<br>
          <i class="bi bi-check2 me-1" style="color:#15803D;"></i>Coluna Tribunal opcional<br>
          <i class="bi bi-check2 me-1" style="color:#15803D;"></i>Demais colunas são ignoradas
        </div>
      </div>
    </div>

  </div>

  <!-- ── COLUNA INSTRUÇÕES / RESULTADO ─────────────────────── -->
  <div class="col-lg-7">
    <div class="adv-card h-100" style="min-height:300px;">
      <div class="adv-card-header">
        <h3 class="adv-card-title"><i class="bi bi-list-check me-2 text-gold"></i>Como funciona</h3>
      </div>
      <div class="adv-card-body">

        <div class="d-flex flex-column gap-3">
          <?php
          $passos = [
            ['bi-upload',              '#EFF6FF','#1D4ED8', '1', 'Envie a planilha', 'Qualquer .xlsx ou .csv com coluna de números CNJ dos Correios.'],
            ['bi-table',               '#F5F3FF','#6D28D9', '2', 'Pré-visualização', 'O sistema identifica os números e mostra uma tabela para você confirmar antes de importar.'],
            ['bi-cloud-download',      '#FFF7ED','#C2410C', '3', 'Consulta no CNJ', 'Para cada número validado, o sistema consulta a API DataJud e traz metadados, classe, vara e movimentações.'],
            ['bi-database-check',      '#F0FDF4','#15803D', '4', 'Gravação no banco', 'Os dados são salvos nas tabelas processos, assuntos_processo e movimentacoes.'],
            ['bi-bar-chart-line',      'var(--adv-gray-100)','var(--adv-gray-600)', '5', 'Relatório final', 'Ao final você vê quantos foram importados, quais não foram encontrados e quais já existiam.'],
          ];
          foreach ($passos as [$icon,$bg,$color,$num,$titulo,$desc]): ?>
          <div class="activity-item" style="padding:12px 0;align-items:flex-start;">
            <div style="
              width:36px;height:36px;border-radius:10px;flex-shrink:0;
              background:<?= $bg ?>;
              display:flex;align-items:center;justify-content:center;
            ">
              <i class="bi <?= $icon ?>" style="color:<?= $color ?>;font-size:16px;"></i>
            </div>
            <div class="activity-body">
              <div class="activity-text" style="font-size:13px;">
                <strong><?= $num ?>. <?= $titulo ?></strong>
              </div>
              <div class="activity-time" style="font-size:12px;margin-top:2px;"><?= $desc ?></div>
            </div>
          </div>
          <?php endforeach; ?>
        </div>

        <div style="margin-top:24px;padding:14px;background:var(--adv-gray-50);border-radius:8px;border:1px solid var(--adv-gray-100);">
          <div style="font-size:12px;font-weight:600;color:var(--adv-gray-600);margin-bottom:8px;">
            <i class="bi bi-exclamation-circle me-1" style="color:#C2410C;"></i>Importante
          </div>
          <ul style="font-size:12px;color:var(--adv-gray-500);margin:0;padding-left:18px;line-height:1.8;">
            <li>Processos já existentes no sistema são <strong>pulados</strong> (sem duplicatas)</li>
            <li>A importação consulta a API em tempo real — pode levar alguns segundos por processo</li>
            <li>Partes e cliente precisam ser <strong>vinculados manualmente</strong> após importar (LGPD)</li>
            <li>Recomendamos lotes de até <strong>100 processos</strong> por envio</li>
          </ul>
        </div>

      </div>
    </div>
  </div>

</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
const dz  = document.getElementById('dropZone');
const inp = document.getElementById('arquivoInput');

// Drag & drop visual
dz.addEventListener('dragover',  e => { e.preventDefault(); dz.style.borderColor='var(--adv-gold)'; dz.style.background='#FFFBEB'; });
dz.addEventListener('dragleave', () => { dz.style.borderColor='var(--adv-gray-200)'; dz.style.background='var(--adv-gray-50)'; });
dz.addEventListener('drop', e => {
  e.preventDefault();
  dz.style.borderColor = 'var(--adv-gray-200)';
  dz.style.background  = 'var(--adv-gray-50)';
  if (e.dataTransfer.files.length) {
    inp.files = e.dataTransfer.files;
    atualizarDrop(e.dataTransfer.files[0]);
  }
});
inp.addEventListener('change', () => { if (inp.files.length) atualizarDrop(inp.files[0]); });

function atualizarDrop(file) {
  const ext = file.name.split('.').pop().toLowerCase();
  const icons = { xlsx:'📊', xls:'📊', csv:'📄' };
  document.getElementById('dropIcon').textContent = icons[ext] ?? '📁';
  document.getElementById('dropLabel').innerHTML =
    `<strong style="color:var(--adv-gold);">${file.name}</strong><br>
     <span style="font-size:12px;color:var(--adv-gray-400);">${(file.size/1024).toFixed(1)} KB · pronto para enviar</span>`;
  dz.style.borderColor = '#15803D';
  dz.style.background  = '#F0FDF4';
}

// Loading no submit
document.getElementById('formUpload').addEventListener('submit', function() {
  const btn = document.getElementById('btnProcessar');
  btn.disabled = true;
  btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Processando planilha…';
});
</script>
<?= $this->endSection() ?>
