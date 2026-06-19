<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Página não encontrada · ADV</title>
  <link rel="stylesheet" href="<?= base_url('assets/css/bootstrap.min.css') ?>">
  <link rel="stylesheet" href="<?= base_url('assets/css/bootstrap-icons.min.css') ?>">
  <link rel="stylesheet" href="<?= base_url('assets/css/app.css') ?>">
  <style>
    body { background: var(--adv-gray-50, #f8fafc); display:flex; align-items:center; justify-content:center; min-height:100vh; margin:0; font-family:'Inter',sans-serif; }
    .not-found-wrap { text-align:center; padding:48px 24px; max-width:480px; }
    .nf-code { font-size:96px; font-weight:800; color:var(--adv-gray-100, #f1f5f9); line-height:1; margin-bottom:8px; letter-spacing:-4px; user-select:none; }
    .nf-icon-wrap { width:80px; height:80px; border-radius:20px; background:var(--adv-gray-900, #0f172a); display:flex; align-items:center; justify-content:center; margin:0 auto 24px; box-shadow:0 8px 24px rgba(0,0,0,.15); }
    .nf-icon-wrap i { font-size:36px; color:#D4A017; }
    h1 { font-size:22px; font-weight:700; color:var(--adv-gray-900, #0f172a); margin-bottom:10px; }
    p  { font-size:14px; color:var(--adv-gray-500, #64748b); line-height:1.6; margin-bottom:28px; }
    .nf-links { display:flex; flex-direction:column; gap:8px; margin-bottom:32px; background:#fff; border:1px solid var(--adv-gray-100,#f1f5f9); border-radius:12px; padding:16px 20px; text-align:left; }
    .nf-link  { display:flex; align-items:center; gap:10px; text-decoration:none; color:var(--adv-gray-700,#334155); font-size:13px; padding:6px 8px; border-radius:8px; transition:background .15s; }
    .nf-link:hover { background:var(--adv-gray-50,#f8fafc); color:var(--adv-gray-900,#0f172a); }
    .nf-link i { color:#D4A017; width:16px; text-align:center; }
    .nf-link .arr { margin-left:auto; color:var(--adv-gray-300,#cbd5e1); font-size:11px; }
    .btn-home { display:inline-flex; align-items:center; gap:8px; background:var(--adv-gray-900,#0f172a); color:#fff; padding:10px 22px; border-radius:8px; text-decoration:none; font-size:13px; font-weight:600; transition:opacity .15s; }
    .btn-home:hover { opacity:.85; color:#fff; }
    @keyframes float { 0%,100%{transform:translateY(0)} 50%{transform:translateY(-6px)} }
    .nf-icon-wrap { animation:float 3s ease-in-out infinite; }
  </style>
</head>
<body>
  <div class="not-found-wrap">

    <div class="nf-code">404</div>

    <div class="nf-icon-wrap">
      <i class="bi bi-compass"></i>
    </div>

    <h1>Página não encontrada</h1>
    <p>
      A página que você tentou acessar não existe ou ainda não foi desenvolvida.<br>
      Use os atalhos abaixo para continuar.
    </p>

    <div class="nf-links">
      <div style="font-size:11px;font-weight:600;text-transform:uppercase;letter-spacing:.5px;color:var(--adv-gray-400,#94a3b8);margin-bottom:4px;">
        <i class="bi bi-check-circle me-1" style="color:#15803D;"></i>Páginas disponíveis
      </div>
      <a href="<?= base_url('dashboard') ?>"           class="nf-link"><i class="bi bi-grid-1x2"></i>Dashboard <span class="arr"><i class="bi bi-arrow-right"></i></span></a>
      <a href="<?= base_url('processos') ?>"           class="nf-link"><i class="bi bi-folder2-open"></i>Processos <span class="arr"><i class="bi bi-arrow-right"></i></span></a>
      <a href="<?= base_url('importacoes') ?>"         class="nf-link"><i class="bi bi-cloud-download"></i>Importações CNJ <span class="arr"><i class="bi bi-arrow-right"></i></span></a>
      <a href="<?= base_url('importacoes/sync') ?>"   class="nf-link"><i class="bi bi-search"></i>Buscar Processo <span class="arr"><i class="bi bi-arrow-right"></i></span></a>
      <a href="<?= base_url('importacoes/tribunais') ?>" class="nf-link"><i class="bi bi-building"></i>Gerenciar Tribunais <span class="arr"><i class="bi bi-arrow-right"></i></span></a>
    </div>

    <a href="<?= base_url('dashboard') ?>" class="btn-home">
      <i class="bi bi-house"></i> Voltar ao início
    </a>

  </div>
</body>
</html>
