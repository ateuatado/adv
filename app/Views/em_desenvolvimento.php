<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div style="display:flex;flex-direction:column;align-items:center;justify-content:center;min-height:60vh;text-align:center;padding:40px 20px;">

  <!-- Ícone animado -->
  <div style="position:relative;margin-bottom:32px;">
    <div style="
      width:96px;height:96px;border-radius:24px;
      background:linear-gradient(135deg,var(--adv-gray-900) 0%,var(--adv-gray-700) 100%);
      display:flex;align-items:center;justify-content:center;
      margin:0 auto;
      box-shadow:0 8px 32px rgba(0,0,0,.15);
    ">
      <i class="bi bi-tools" style="font-size:42px;color:var(--adv-gold);"></i>
    </div>
    <!-- Pulsing dot -->
    <span style="
      position:absolute;top:4px;right:4px;
      width:18px;height:18px;border-radius:50%;
      background:var(--adv-gold);
      display:flex;align-items:center;justify-content:center;
      animation:pulse-dev 1.8s ease-in-out infinite;
    "></span>
  </div>

  <!-- Texto -->
  <h2 style="font-size:26px;font-weight:700;margin-bottom:8px;color:var(--adv-gray-900);">
    Em Desenvolvimento
  </h2>
  <p style="font-size:15px;color:var(--adv-gray-500);max-width:440px;line-height:1.6;margin-bottom:6px;">
    A funcionalidade <strong style="color:var(--adv-gray-800);"><?= esc($pageTitle ?? 'desta página') ?></strong>
    está sendo construída e estará disponível em breve.
  </p>
  <p style="font-size:13px;color:var(--adv-gray-400);margin-bottom:32px;">
    <i class="bi bi-calendar2-check me-1"></i>
    As funcionalidades são liberadas de forma incremental conforme o cronograma do projeto.
  </p>

  <!-- Progresso visual -->
  <div style="width:100%;max-width:360px;margin-bottom:32px;">
    <div style="display:flex;justify-content:space-between;font-size:11px;color:var(--adv-gray-400);margin-bottom:6px;">
      <span>Progresso do módulo</span>
      <span><?= esc($progresso ?? '—') ?></span>
    </div>
    <div style="height:6px;background:var(--adv-gray-100);border-radius:99px;overflow:hidden;">
      <div style="height:100%;width:<?= esc($progressoPct ?? 20) ?>%;background:linear-gradient(90deg,var(--adv-gray-800),var(--adv-gold));border-radius:99px;transition:width .8s ease;"></div>
    </div>
  </div>

  <!-- Módulos disponíveis -->
  <div style="
    background:var(--adv-gray-50);
    border:1px solid var(--adv-gray-100);
    border-radius:12px;
    padding:20px 24px;
    max-width:440px;
    width:100%;
    margin-bottom:32px;
    text-align:left;
  ">
    <div style="font-size:12px;font-weight:600;color:var(--adv-gray-500);text-transform:uppercase;letter-spacing:.5px;margin-bottom:12px;">
      <i class="bi bi-check-circle me-1" style="color:#15803D;"></i>O que já está disponível
    </div>
    <div class="d-flex flex-column gap-2">
      <?php
      $disponiveis = [
        ['bi-grid-1x2',       'dashboard',       'Dashboard'],
        ['bi-folder2-open',   'processos',       'Processos (lista + detalhe)'],
        ['bi-cloud-download', 'importacoes',     'Importações CNJ'],
        ['bi-building',       'importacoes/tribunais', 'Gerenciar Tribunais'],
        ['bi-search',         'importacoes/sync','Buscar Processo no CNJ'],
      ];
      foreach ($disponiveis as [$icon, $rota, $label]):
      ?>
      <a href="<?= base_url($rota) ?>" style="
        display:flex;align-items:center;gap:10px;
        padding:8px 10px;border-radius:8px;
        text-decoration:none;color:var(--adv-gray-700);
        font-size:13px;
        transition:background .15s;
      " onmouseover="this.style.background='var(--adv-gray-100)'" onmouseout="this.style.background='transparent'">
        <i class="bi <?= $icon ?>" style="color:var(--adv-gold);font-size:14px;width:18px;text-align:center;"></i>
        <?= $label ?>
        <i class="bi bi-arrow-right ms-auto" style="font-size:11px;color:var(--adv-gray-300);"></i>
      </a>
      <?php endforeach; ?>
    </div>
  </div>

  <!-- Botão voltar -->
  <a href="<?= base_url('dashboard') ?>" class="btn-adv btn-adv-dark">
    <i class="bi bi-arrow-left me-2"></i>Voltar ao Dashboard
  </a>

</div>

<?= $this->section('styles') ?>
<style>
@keyframes pulse-dev {
  0%,100% { transform:scale(1);   opacity:1; }
  50%      { transform:scale(1.4); opacity:.6; }
}
</style>
<?= $this->endSection() ?>

<?= $this->endSection() ?>
