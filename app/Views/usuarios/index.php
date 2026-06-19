<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<?php
$perfilCores = [
    'admin'        => ['bg'=>'#1C1C1C',           'color'=>'#fff'],
    'gestor'       => ['bg'=>'#FFF7ED',           'color'=>'#C2410C'],
    'advogado'     => ['bg'=>'#EFF6FF',           'color'=>'#1D4ED8'],
    'visualizador' => ['bg'=>'var(--adv-gray-100)','color'=>'var(--adv-gray-600)'],
];
?>

<!-- Header -->
<div class="d-flex align-items-center justify-content-between mb-4">
  <div>
    <h2 class="mb-1" style="font-size:24px;">Usuários do Sistema</h2>
    <p class="text-muted2 mb-0" style="font-size:13px;">
      <i class="bi bi-people text-gold me-1"></i>
      <?= count($usuarios) ?> usuário(s) cadastrado(s)
    </p>
  </div>
  <a href="<?= base_url('usuarios/criar') ?>" class="btn-adv btn-adv-dark">
    <i class="bi bi-person-plus me-2"></i>Novo Usuário
  </a>
</div>

<!-- Flash messages -->
<?php if (session()->getFlashdata('success')): ?>
<div class="adv-card mb-3" style="border-left:3px solid #15803D;background:#F0FDF4;">
  <div class="adv-card-body" style="padding:12px 16px;color:#15803D;font-size:13px;">
    <i class="bi bi-check-circle me-2"></i><?= session()->getFlashdata('success') ?>
  </div>
</div>
<?php endif; ?>

<?php if (session()->getFlashdata('error')): ?>
<div class="adv-card mb-3" style="border-left:3px solid #BE123C;background:#FFF1F2;">
  <div class="adv-card-body" style="padding:12px 16px;color:#BE123C;font-size:13px;">
    <i class="bi bi-exclamation-circle me-2"></i><?= session()->getFlashdata('error') ?>
  </div>
</div>
<?php endif; ?>

<!-- Tabela -->
<div class="adv-card">
  <div class="adv-card-body p-0">
    <?php if (empty($usuarios)): ?>
    <div style="padding:48px;text-align:center;color:var(--adv-gray-400);">
      <i class="bi bi-people" style="font-size:40px;display:block;margin-bottom:12px;"></i>
      <p style="font-size:14px;">Nenhum usuário cadastrado.</p>
      <a href="<?= base_url('usuarios/criar') ?>" class="btn-adv btn-adv-dark">
        <i class="bi bi-person-plus me-2"></i>Criar primeiro usuário
      </a>
    </div>
    <?php else: ?>
    <table class="adv-table">
      <thead>
        <tr>
          <th>Nome</th>
          <th>Matrícula</th>
          <th>E-mail</th>
          <th>Perfil</th>
          <th>Status</th>
          <th style="text-align:right;">Ações</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($usuarios as $u):
          $pc = $perfilCores[$u['perfil']] ?? $perfilCores['visualizador'];
        ?>
        <tr id="row-usuario-<?= $u['id'] ?>">
          <td>
            <div style="font-weight:600;font-size:13px;"><?= esc($u['nome']) ?></div>
          </td>
          <td>
            <span style="font-family:monospace;font-size:12px;color:var(--adv-gray-500);"><?= esc($u['matricula']) ?></span>
          </td>
          <td style="font-size:12px;color:var(--adv-gray-600);"><?= esc($u['email']) ?></td>
          <td>
            <span class="adv-badge" style="background:<?= $pc['bg'] ?>;color:<?= $pc['color'] ?>;">
              <?= ucfirst($u['perfil']) ?>
            </span>
          </td>
          <td id="status-usuario-<?= $u['id'] ?>">
            <?php if ($u['ativo']): ?>
            <span class="adv-badge" style="background:#F0FDF4;color:#15803D;">
              <i class="bi bi-check-circle me-1"></i>Ativo
            </span>
            <?php else: ?>
            <span class="adv-badge" style="background:var(--adv-gray-100);color:var(--adv-gray-400);">
              <i class="bi bi-x-circle me-1"></i>Inativo
            </span>
            <?php endif; ?>
          </td>
          <td style="text-align:right;">
            <div class="d-flex gap-1 justify-content-end">
              <a href="<?= base_url('usuarios/'.$u['id'].'/editar') ?>" class="btn-adv btn-adv-outline btn-adv-sm" title="Editar">
                <i class="bi bi-pencil"></i>
              </a>
              <button class="btn-adv btn-adv-outline btn-adv-sm"
                      title="<?= $u['ativo'] ? 'Desativar' : 'Ativar' ?>"
                      onclick="toggleUsuario(<?= $u['id'] ?>, this)"
                      id="btn-toggle-<?= $u['id'] ?>">
                <i class="bi <?= $u['ativo'] ? 'bi-person-dash' : 'bi-person-check' ?>"></i>
              </button>
            </div>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
    <?php endif; ?>
  </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
const csrfName = '<?= csrf_token() ?>';
let   csrfHash = '<?= csrf_hash() ?>';

async function toggleUsuario(id, btn) {
  btn.disabled = true;
  btn.innerHTML = '<span class="spinner-border spinner-border-sm"></span>';

  const form = new FormData();
  form.append(csrfName, csrfHash);

  try {
    const resp = await fetch('<?= base_url('usuarios/') ?>' + id + '/toggle', { method:'POST', body: form });
    const data = await resp.json();
    if (data.erro) {
      alert(data.erro);
      btn.disabled = false;
      btn.innerHTML = '<i class="bi bi-person-dash"></i>';
      return;
    }
    if (data.csrf_hash) csrfHash = data.csrf_hash;

    const statusEl = document.getElementById('status-usuario-' + id);
    if (data.ativo) {
      statusEl.innerHTML = '<span class="adv-badge" style="background:#F0FDF4;color:#15803D;"><i class="bi bi-check-circle me-1"></i>Ativo</span>';
      btn.innerHTML = '<i class="bi bi-person-dash"></i>';
      btn.title = 'Desativar';
    } else {
      statusEl.innerHTML = '<span class="adv-badge" style="background:var(--adv-gray-100);color:var(--adv-gray-400);"><i class="bi bi-x-circle me-1"></i>Inativo</span>';
      btn.innerHTML = '<i class="bi bi-person-check"></i>';
      btn.title = 'Ativar';
    }
    btn.disabled = false;
  } catch(e) {
    alert('Erro de comunicação.');
    btn.disabled = false;
    btn.innerHTML = '<i class="bi bi-person-dash"></i>';
  }
}
</script>
<?= $this->endSection() ?>
