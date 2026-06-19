<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<?php
$editando  = ! is_null($usuario);
$action    = $editando ? base_url('usuarios/'.$usuario['id'].'/editar') : base_url('usuarios/criar');
$btnLabel  = $editando ? 'Salvar Alterações' : 'Criar Usuário';
$old       = fn($campo, $default='') => old($campo, $editando ? ($usuario[$campo] ?? $default) : $default);
?>

<!-- Breadcrumb -->
<div style="font-size:11px;font-weight:600;text-transform:uppercase;letter-spacing:.5px;color:var(--adv-gray-400);margin-bottom:16px;">
  <a href="<?= base_url('usuarios') ?>" style="color:var(--adv-gray-400);text-decoration:none;">
    <i class="bi bi-people me-1"></i>Usuários
  </a>
  <i class="bi bi-chevron-right mx-1" style="font-size:9px;"></i>
  <?= $editando ? 'Editar' : 'Novo Usuário' ?>
</div>

<!-- Flash -->
<?php if (session()->getFlashdata('error')): ?>
<div class="adv-card mb-3" style="border-left:3px solid #BE123C;background:#FFF1F2;">
  <div class="adv-card-body" style="padding:12px 16px;color:#BE123C;font-size:13px;">
    <i class="bi bi-exclamation-circle me-2"></i><?= session()->getFlashdata('error') ?>
  </div>
</div>
<?php endif; ?>

<div class="row justify-content-center">
  <div class="col-lg-7">
    <div class="adv-card">
      <div class="adv-card-header">
        <h3 class="adv-card-title">
          <i class="bi bi-person-gear me-2 text-gold"></i>
          <?= $editando ? 'Editar: '.esc($usuario['nome']) : 'Novo Usuário' ?>
        </h3>
      </div>
      <div class="adv-card-body">
        <form method="POST" action="<?= $action ?>" id="formUsuario">
          <?= csrf_field() ?>

          <!-- Nome -->
          <div class="mb-3">
            <label style="font-size:12px;font-weight:600;color:var(--adv-gray-600);display:block;margin-bottom:6px;">
              Nome Completo <span style="color:#BE123C;">*</span>
            </label>
            <input type="text" name="nome" value="<?= esc($old('nome')) ?>"
                   class="form-control" placeholder="Ex: João da Silva"
                   required style="font-size:13px;">
          </div>

          <div class="row g-3 mb-3">
            <!-- Matrícula -->
            <div class="col-md-5">
              <label style="font-size:12px;font-weight:600;color:var(--adv-gray-600);display:block;margin-bottom:6px;">
                Matrícula ECT <span style="color:#BE123C;">*</span>
              </label>
              <input type="text" name="matricula" value="<?= esc($old('matricula')) ?>"
                     class="form-control" placeholder="Ex: C89056582"
                     required style="font-size:13px;font-family:monospace;">
              <small style="font-size:11px;color:var(--adv-gray-400);">Identificador único do colaborador</small>
            </div>
            <!-- E-mail -->
            <div class="col-md-7">
              <label style="font-size:12px;font-weight:600;color:var(--adv-gray-600);display:block;margin-bottom:6px;">
                E-mail <span style="color:#BE123C;">*</span>
              </label>
              <input type="email" name="email" value="<?= esc($old('email')) ?>"
                     class="form-control" placeholder="usuario@correios.com.br"
                     required style="font-size:13px;">
            </div>
          </div>

          <!-- Perfil -->
          <div class="mb-3">
            <label style="font-size:12px;font-weight:600;color:var(--adv-gray-600);display:block;margin-bottom:6px;">
              Perfil de Acesso <span style="color:#BE123C;">*</span>
            </label>
            <select name="perfil" class="form-select" required style="font-size:13px;">
              <?php
              $perfis = [
                'gestor'       => 'Gestor — visualiza tudo, importa planilhas',
                'advogado'     => 'Advogado — acessa processos e prazos',
                'visualizador' => 'Visualizador — somente leitura',
                'admin'        => 'Administrador — acesso total',
              ];
              foreach ($perfis as $val => $label):
                $sel = $old('perfil') === $val ? 'selected' : '';
              ?>
              <option value="<?= $val ?>" <?= $sel ?>><?= $label ?></option>
              <?php endforeach; ?>
            </select>
          </div>

          <hr style="border-color:var(--adv-gray-100);margin:20px 0;">

          <!-- Senha -->
          <div class="row g-3 mb-3">
            <div class="col-md-6">
              <label style="font-size:12px;font-weight:600;color:var(--adv-gray-600);display:block;margin-bottom:6px;">
                Senha <?= $editando ? '' : '<span style="color:#BE123C;">*</span>' ?>
              </label>
              <input type="password" name="senha" id="inputSenha"
                     class="form-control" placeholder="<?= $editando ? 'Deixe em branco para manter' : 'Mínimo 6 caracteres' ?>"
                     <?= $editando ? '' : 'required' ?> style="font-size:13px;">
              <?php if ($editando): ?>
              <small style="font-size:11px;color:var(--adv-gray-400);">Deixe em branco para não alterar a senha atual</small>
              <?php endif; ?>
            </div>
            <div class="col-md-6">
              <label style="font-size:12px;font-weight:600;color:var(--adv-gray-600);display:block;margin-bottom:6px;">
                Confirmar Senha
              </label>
              <input type="password" name="senha_confirmar" id="inputSenha2"
                     class="form-control" placeholder="Repita a senha"
                     style="font-size:13px;">
            </div>
          </div>

          <!-- Ativo -->
          <div class="mb-4">
            <label style="display:flex;align-items:center;gap:10px;cursor:pointer;font-size:13px;font-weight:500;">
              <input type="checkbox" name="ativo" value="1"
                     <?= $old('ativo', '1') ? 'checked' : '' ?>
                     style="width:16px;height:16px;">
              Usuário ativo (pode fazer login)
            </label>
          </div>

          <!-- Botões -->
          <div class="d-flex gap-3 justify-content-end">
            <a href="<?= base_url('usuarios') ?>" class="btn-adv btn-adv-outline">
              <i class="bi bi-x-lg me-2"></i>Cancelar
            </a>
            <button type="submit" class="btn-adv btn-adv-dark">
              <i class="bi <?= $editando ? 'bi-check-lg' : 'bi-person-plus' ?> me-2"></i><?= $btnLabel ?>
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
// Validação de senhas no lado cliente
document.getElementById('formUsuario')?.addEventListener('submit', function(e) {
  const s1 = document.getElementById('inputSenha').value;
  const s2 = document.getElementById('inputSenha2').value;
  if (s1 && s1 !== s2) {
    e.preventDefault();
    alert('As senhas não coincidem.');
    document.getElementById('inputSenha2').focus();
  }
});
</script>
<?= $this->endSection() ?>
