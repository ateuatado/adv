<?= $this->extend('layouts/auth') ?>
<?= $this->section('content') ?>

<div class="login-wrap">

  <!-- LEFT: Formulário -->
  <div class="login-left">
    <div class="login-card">

      <!-- Logo -->
      <div class="login-logo">
        <div class="logo-mark">A</div>
        <div class="logo-text">
          <h1>ADV</h1>
          <p>Gestão Jurídica · Correios</p>
        </div>
      </div>

      <!-- Título -->
      <h2 class="mb-1" style="font-size:22px;">Bem-vindo</h2>
      <p class="mb-4" style="font-size:13px;color:var(--adv-gray-600);">
        Use sua matrícula e senha da rede interna dos Correios.
      </p>

      <!-- Erros -->
      <?php if (session()->has('error')): ?>
        <div class="alert alert-danger d-flex align-items-center gap-2 mb-4 py-2" style="font-size:13px;">
          <i class="bi bi-exclamation-triangle-fill"></i>
          <?= session('error') ?>
        </div>
      <?php endif ?>

      <!-- Form -->
      <form action="<?= base_url('auth/login') ?>" method="post">
        <?= csrf_field() ?>

        <div class="mb-3">
          <label class="adv-form-label" for="matricula">Matrícula</label>
          <div class="position-relative">
            <input
              type="text"
              id="matricula"
              name="matricula"
              class="adv-form-control"
              placeholder="ex: C12345678"
              value="<?= old('matricula') ?>"
              required
              autocomplete="username"
              style="padding-left:42px;"
            >
            <i class="bi bi-person position-absolute" style="left:14px;top:50%;transform:translateY(-50%);color:var(--adv-gray-400);font-size:16px;"></i>
          </div>
        </div>

        <div class="mb-4">
          <label class="adv-form-label" for="senha">Senha</label>
          <div class="position-relative">
            <input
              type="password"
              id="senha"
              name="senha"
              class="adv-form-control"
              placeholder="Senha da intranet"
              required
              autocomplete="current-password"
              style="padding-left:42px;padding-right:42px;"
            >
            <i class="bi bi-lock position-absolute" style="left:14px;top:50%;transform:translateY(-50%);color:var(--adv-gray-400);font-size:16px;"></i>
            <button type="button" id="toggleSenha" class="position-absolute border-0 bg-transparent p-0"
              style="right:14px;top:50%;transform:translateY(-50%);color:var(--adv-gray-400);cursor:pointer;">
              <i class="bi bi-eye" id="eyeIcon" style="font-size:16px;"></i>
            </button>
          </div>
        </div>

        <button type="submit" class="btn-adv btn-adv-dark w-100" style="height:46px;justify-content:center;font-size:14px;">
          <i class="bi bi-box-arrow-in-right"></i> Entrar no Sistema
        </button>

      </form>

      <!-- Rodapé do card -->
      <div class="mt-4 pt-4" style="border-top:1px solid var(--adv-gray-200);">
        <p class="text-center mb-0" style="font-size:11px;color:var(--adv-gray-400);">
          <i class="bi bi-shield-lock me-1"></i>
          Acesso restrito à rede interna dos Correios.<br>
          Problemas? Contate o administrador do sistema.
        </p>
      </div>

    </div>
  </div>

  <!-- RIGHT: Info -->
  <div class="login-right">
    <p class="login-tagline">
      Gestão jurídica <span>inteligente</span> para os Correios.
    </p>
    <p class="login-desc">
      Centralize, distribua e acompanhe todos os processos jurídicos
      em um único sistema — integrado diretamente ao CNJ.
    </p>

    <div class="login-feature">
      <i class="bi bi-arrow-repeat"></i>
      <span>Atualização diária automática via API DataJud / CNJ</span>
    </div>
    <div class="login-feature">
      <i class="bi bi-diagram-3"></i>
      <span>Distribuição inteligente por fase processual</span>
    </div>
    <div class="login-feature">
      <i class="bi bi-calendar-check"></i>
      <span>Controle de prazos com alertas automáticos</span>
    </div>
    <div class="login-feature">
      <i class="bi bi-shield-check"></i>
      <span>Histórico imutável e rastreável de cada processo</span>
    </div>
    <div class="login-feature">
      <i class="bi bi-graph-up-arrow"></i>
      <span>Dashboards em tempo real por perfil de acesso</span>
    </div>

    <div class="mt-4 pt-4" style="border-top:1px solid rgba(255,255,255,.08);">
      <p style="font-size:11px;color:var(--adv-gray-600);">
        ADV v1.0 · Empresa Brasileira de Correios e Telégrafos<br>
        Gerência Jurídica — Sistema Interno Confidencial
      </p>
    </div>
  </div>

</div>

<script>
  // Toggle senha
  document.getElementById('toggleSenha').addEventListener('click', function () {
    const input = document.getElementById('senha');
    const icon  = document.getElementById('eyeIcon');
    if (input.type === 'password') {
      input.type = 'text';
      icon.className = 'bi bi-eye-slash';
    } else {
      input.type = 'password';
      icon.className = 'bi bi-eye';
    }
  });
</script>

<?= $this->endSection() ?>
