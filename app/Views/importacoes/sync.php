<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="d-flex align-items-center justify-content-between mb-4">
  <div>
    <h2 class="mb-1" style="font-size:24px;">Buscar Processo no CNJ</h2>
    <p class="text-muted2 mb-0" style="font-size:13px;">
      <i class="bi bi-search text-gold me-1"></i>
      Consulta em tempo real via API DataJud · CNJ
    </p>
  </div>
  <a href="<?= base_url('importacoes') ?>" class="btn-adv btn-adv-outline">
    <i class="bi bi-arrow-left"></i> Voltar
  </a>
</div>

<div class="row g-4">

  <!-- Formulário de busca -->
  <div class="col-lg-7">
    <div class="adv-card">
      <div class="adv-card-header">
        <h3 class="adv-card-title"><i class="bi bi-cloud-download me-2 text-gold"></i>Consultar Processo</h3>
      </div>
      <div class="adv-card-body">
        <form method="POST" action="<?= base_url('importacoes/busca') ?>" id="formBusca">
          <?= csrf_field() ?>

          <div class="mb-4">
            <label class="adv-form-label" for="numero_cnj">Número CNJ do Processo</label>
            <input
              type="text"
              id="numero_cnj"
              name="numero_cnj"
              class="adv-form-control"
              placeholder="Ex: 1000325-26.2026.5.02.0014"
              value="<?= old('numero_cnj') ?>"
              autocomplete="off"
              required
              style="font-size:16px;letter-spacing:.5px;font-family:monospace;"
            >
            <div style="font-size:11px;color:var(--adv-gray-400);margin-top:6px;">
              <i class="bi bi-info-circle me-1"></i>
              Formato: NNNNNNN-DD.AAAA.J.TT.OOOO — com ou sem pontuação
            </div>
          </div>

          <div class="mb-4">
            <label class="adv-form-label" for="tribunal">Tribunal</label>
            <select id="tribunal" name="tribunal" class="adv-form-control" required>
              <?php foreach ($tribunais as $t): ?>
              <option value="<?= esc($t['sigla']) ?>" <?= (old('tribunal') === $t['sigla']) ? 'selected' : '' ?>>
                <?= esc($t['sigla']) ?> — <?= esc($t['nome']) ?>
              </option>
              <?php endforeach; ?>
            </select>
          </div>

          <button type="submit" class="btn-adv btn-adv-dark w-100" id="btnBuscar" style="height:44px;font-size:14px;">
            <i class="bi bi-search me-2"></i>Buscar no CNJ
          </button>
        </form>
      </div>
    </div>
  </div>

  <!-- Card informativo -->
  <div class="col-lg-5">
    <div class="adv-card h-100">
      <div class="adv-card-header">
        <h3 class="adv-card-title"><i class="bi bi-info-circle me-2 text-gold"></i>O que é importado</h3>
      </div>
      <div class="adv-card-body">

        <p style="font-size:12px;color:var(--adv-gray-500);margin-bottom:16px;">
          Ao buscar, o sistema consulta a API pública do CNJ em tempo real e preenche automaticamente:
        </p>

        <div style="margin-bottom:20px;">
          <div style="font-size:11px;font-weight:700;color:var(--adv-gray-500);text-transform:uppercase;letter-spacing:.5px;margin-bottom:8px;">
            <i class="bi bi-check-circle-fill me-1" style="color:#15803D;"></i>Preenchido automaticamente (API)
          </div>
          <?php
          $automaticos = ['Tribunal e instância (grau)', 'Vara / Órgão Julgador', 'Classe processual', 'Data de ajuizamento', 'Assuntos jurídicos (FGTS, Horas Extras...)', 'Histórico completo de movimentações', 'Sistema (PJe) e formato'];
          foreach ($automaticos as $item): ?>
          <div class="activity-item" style="padding:6px 0;border:none;">
            <div class="activity-icon" style="width:24px;height:24px;background:#F0FDF4;flex-shrink:0;">
              <i class="bi bi-check2" style="color:#15803D;font-size:11px;"></i>
            </div>
            <div class="activity-body" style="font-size:12px;"><?= $item ?></div>
          </div>
          <?php endforeach; ?>
        </div>

        <div>
          <div style="font-size:11px;font-weight:700;color:var(--adv-gray-500);text-transform:uppercase;letter-spacing:.5px;margin-bottom:8px;">
            <i class="bi bi-pencil me-1" style="color:#C2410C;"></i>Você preenche manualmente
          </div>
          <?php
          $manuais = ['Nome do cliente (parte que representamos)', 'Parte contrária (API não divulga — LGPD)', 'Valor da causa', 'Fase (Conhecimento / Recursal / Execução)', 'Observações internas'];
          foreach ($manuais as $item): ?>
          <div class="activity-item" style="padding:6px 0;border:none;">
            <div class="activity-icon" style="width:24px;height:24px;background:#FFF7ED;flex-shrink:0;">
              <i class="bi bi-pencil" style="color:#C2410C;font-size:11px;"></i>
            </div>
            <div class="activity-body" style="font-size:12px;"><?= $item ?></div>
          </div>
          <?php endforeach; ?>
        </div>

      </div>
    </div>
  </div>

</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
document.getElementById('formBusca').addEventListener('submit', function () {
  const btn = document.getElementById('btnBuscar');
  btn.disabled = true;
  btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Consultando CNJ…';
});
</script>
<?= $this->endSection() ?>
