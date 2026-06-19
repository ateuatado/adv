<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="d-flex align-items-center justify-content-between mb-4">
  <div>
    <h2 class="mb-1" style="font-size:24px;">Gerenciar Tribunais</h2>
    <p class="text-muted2 mb-0" style="font-size:13px;">
      <i class="bi bi-gear text-gold me-1"></i>
      Configure as APIs de tribunais para consulta e sincronização automática
    </p>
  </div>
  <div class="d-flex gap-2">
    <a href="<?= base_url('importacoes') ?>" class="btn-adv btn-adv-outline">
      <i class="bi bi-arrow-left"></i> Voltar
    </a>
    <button class="btn-adv btn-adv-dark" data-bs-toggle="modal" data-bs-target="#modalTribunal" onclick="novoTribunal()">
      <i class="bi bi-plus-lg"></i> Adicionar Tribunal
    </button>
  </div>
</div>

<!-- Tabela de tribunais -->
<div class="adv-card">
  <div class="adv-card-body p-0">
    <table class="adv-table">
      <thead>
        <tr>
          <th>Tribunal</th>
          <th>Tipo / UF</th>
          <th>URL da API</th>
          <th>Chave</th>
          <th>Status</th>
          <th>Sync Auto</th>
          <th>Intervalo</th>
          <th>Última Sync</th>
          <th style="text-align:right;">Ações</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($tribunais as $t): ?>
        <tr>
          <td>
            <div style="font-weight:600;font-size:13px;"><?= esc($t['sigla']) ?></div>
            <div style="font-size:11px;color:var(--adv-gray-400);max-width:200px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
              <?= esc($t['nome']) ?>
            </div>
          </td>
          <td style="font-size:12px;">
            <span class="adv-badge" style="background:var(--adv-gray-100);color:var(--adv-gray-600);">
              <?= strtoupper(esc($t['tipo'])) ?>
            </span>
            <?= $t['uf'] ? '<br><span style="color:var(--adv-gray-400);">' . esc($t['uf']) . '</span>' : '' ?>
          </td>
          <td style="font-size:11px;color:var(--adv-gray-400);max-width:220px;">
            <span title="<?= esc($t['api_url']) ?>" style="display:block;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
              <?= esc(substr($t['api_url'], 0, 55)) ?>…
            </span>
          </td>
          <td style="font-size:12px;text-align:center;">
            <?php if ($t['api_key']): ?>
              <span class="adv-badge" style="background:#F0FDF4;color:#15803D;">
                <i class="bi bi-key-fill me-1"></i>Configurada
              </span>
            <?php else: ?>
              <span class="adv-badge" style="background:#FFF7ED;color:#C2410C;">
                <i class="bi bi-exclamation-triangle me-1"></i>Sem chave
              </span>
            <?php endif; ?>
          </td>
          <td>
            <?php if ($t['ativo']): ?>
              <span class="adv-badge" style="background:#F0FDF4;color:#15803D;">Ativo</span>
            <?php else: ?>
              <span class="adv-badge" style="background:var(--adv-gray-100);color:var(--adv-gray-500);">Inativo</span>
            <?php endif; ?>
          </td>
          <td style="text-align:center;">
            <?= $t['sync_automatica']
              ? '<i class="bi bi-check-circle-fill" style="color:#15803D;"></i>'
              : '<i class="bi bi-dash-circle" style="color:var(--adv-gray-300);"></i>' ?>
          </td>
          <td style="font-size:12px;text-align:center;"><?= $t['intervalo_sync_horas'] ?>h</td>
          <td style="font-size:12px;">
            <?php if ($t['ultima_sync_em']): ?>
              <?= date('d/m/Y H:i', strtotime($t['ultima_sync_em'])) ?>
              <?php if ($t['ultima_sync_status'] === 'sucesso'): ?>
                <i class="bi bi-check-circle-fill ms-1" style="color:#15803D;"></i>
              <?php elseif ($t['ultima_sync_status'] === 'erro'): ?>
                <i class="bi bi-x-circle-fill ms-1" style="color:#BE123C;" title="<?= esc($t['ultima_sync_erro'] ?? '') ?>"></i>
              <?php endif; ?>
            <?php else: ?>
              <span style="color:var(--adv-gray-400);">Nunca</span>
            <?php endif; ?>
          </td>
          <td class="text-end">
            <div class="d-flex gap-1 justify-content-end">
              <button
                class="btn-adv btn-adv-outline btn-adv-sm"
                onclick="testarTribunalTabela('<?= esc($t['sigla']) ?>', this)"
                title="Testar conexão">
                <i class="bi bi-activity"></i>
              </button>
              <button
                class="btn-adv btn-adv-outline btn-adv-sm"
                onclick="editarTribunal(<?= htmlspecialchars(json_encode($t), ENT_QUOTES) ?>)"
                title="Editar">
                <i class="bi bi-pencil"></i>
              </button>
            </div>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- Modal Adicionar/Editar Tribunal -->
<div class="modal fade" id="modalTribunal" tabindex="-1" aria-labelledby="modalTribunalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content" style="border:1px solid var(--adv-gray-200);border-radius:12px;">
      <form method="POST" action="<?= base_url('importacoes/tribunais/salvar') ?>">
        <?= csrf_field() ?>
        <input type="hidden" name="id" id="modal_id">

        <div class="modal-header" style="border-bottom:1px solid var(--adv-gray-100);padding:20px 24px;">
          <h5 class="modal-title" id="modalTribunalLabel" style="font-weight:600;font-size:16px;">
            <i class="bi bi-building me-2"></i>Tribunal
          </h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>

        <div class="modal-body" style="padding:24px;">
          <div class="row g-3">

            <div class="col-md-3">
              <label class="adv-form-label">Sigla *</label>
              <input type="text" name="sigla" id="modal_sigla" class="adv-form-control" placeholder="TRT3" required maxlength="20" style="text-transform:uppercase;">
            </div>
            <div class="col-md-5">
              <label class="adv-form-label">Nome completo *</label>
              <input type="text" name="nome" id="modal_nome" class="adv-form-control" placeholder="Tribunal Regional do Trabalho..." required>
            </div>
            <div class="col-md-2">
              <label class="adv-form-label">Tipo *</label>
              <select name="tipo" id="modal_tipo" class="adv-form-control" required>
                <option value="trt">TRT</option>
                <option value="tj">TJ</option>
                <option value="tst">TST</option>
                <option value="stj">STJ</option>
                <option value="stf">STF</option>
                <option value="tre">TRE</option>
                <option value="trf">TRF</option>
                <option value="outros">Outros</option>
              </select>
            </div>
            <div class="col-md-2">
              <label class="adv-form-label">UF</label>
              <input type="text" name="uf" id="modal_uf" class="adv-form-control" placeholder="SP" maxlength="2" style="text-transform:uppercase;">
            </div>

            <div class="col-12">
              <label class="adv-form-label">URL base da API * <span style="font-size:11px;color:var(--adv-gray-400);">(sem /_search — o sistema adiciona automaticamente)</span></label>
              <input type="url" name="api_url" id="modal_api_url" class="adv-form-control"
                placeholder="https://api-publica.datajud.cnj.jus.br/api_publica_trt3" required>
            </div>

            <div class="col-md-4">
              <label class="adv-form-label">Tipo de autenticação</label>
              <select name="api_auth_tipo" id="modal_api_auth_tipo" class="adv-form-control">
                <option value="apikey">APIKey (CNJ padrão)</option>
                <option value="bearer">Bearer Token</option>
                <option value="basic">Basic Auth</option>
                <option value="nenhuma">Sem autenticação</option>
              </select>
            </div>
            <div class="col-md-4">
              <label class="adv-form-label">Header de autenticação</label>
              <input type="text" name="api_auth_header" id="modal_api_auth_header" class="adv-form-control" value="Authorization">
            </div>
            <div class="col-md-4">
              <label class="adv-form-label">Chave API (api_key)</label>
              <input type="password" name="api_key" id="modal_api_key" class="adv-form-control" placeholder="Deixe em branco para não alterar" autocomplete="new-password">
            </div>

            <div class="col-md-3">
              <label class="adv-form-label">Timeout (segundos)</label>
              <input type="number" name="timeout_segundos" id="modal_timeout" class="adv-form-control" value="30" min="5" max="120">
            </div>
            <div class="col-md-3">
              <label class="adv-form-label">Intervalo sync (horas)</label>
              <input type="number" name="intervalo_sync_horas" id="modal_intervalo" class="adv-form-control" value="24" min="1" max="168">
            </div>
            <div class="col-md-3 d-flex align-items-end">
              <div class="form-check">
                <input class="form-check-input" type="checkbox" name="ativo" id="modal_ativo" value="1" checked>
                <label class="form-check-label" for="modal_ativo" style="font-size:13px;">Ativo</label>
              </div>
            </div>
            <div class="col-md-3 d-flex align-items-end">
              <div class="form-check">
                <input class="form-check-input" type="checkbox" name="sync_automatica" id="modal_sync_auto" value="1" checked>
                <label class="form-check-label" for="modal_sync_auto" style="font-size:13px;">Sync automática</label>
              </div>
            </div>

            <div class="col-12">
              <label class="adv-form-label">Observações</label>
              <textarea name="observacoes" id="modal_observacoes" class="adv-form-control" rows="2" placeholder="Renovar chave em MM/AAAA, etc."></textarea>
            </div>

          </div>
        </div>

        <div class="modal-footer" style="border-top:1px solid var(--adv-gray-100);padding:16px 24px;">
          <button type="button" class="btn-adv btn-adv-outline" data-bs-dismiss="modal">Cancelar</button>
          <button type="submit" class="btn-adv btn-adv-dark">
            <i class="bi bi-floppy me-1"></i>Salvar
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
function novoTribunal() {
  document.getElementById('modal_id').value = '';
  document.getElementById('modal_sigla').value = '';
  document.getElementById('modal_nome').value = '';
  document.getElementById('modal_tipo').value = 'trt';
  document.getElementById('modal_uf').value = '';
  document.getElementById('modal_api_url').value = '';
  document.getElementById('modal_api_key').value = '';
  document.getElementById('modal_api_auth_tipo').value = 'apikey';
  document.getElementById('modal_api_auth_header').value = 'Authorization';
  document.getElementById('modal_timeout').value = '30';
  document.getElementById('modal_intervalo').value = '24';
  document.getElementById('modal_ativo').checked = true;
  document.getElementById('modal_sync_auto').checked = true;
  document.getElementById('modal_observacoes').value = '';
  document.getElementById('modalTribunalLabel').textContent = 'Adicionar Tribunal';
}

function editarTribunal(t) {
  document.getElementById('modal_id').value           = t.id;
  document.getElementById('modal_sigla').value        = t.sigla;
  document.getElementById('modal_nome').value         = t.nome;
  document.getElementById('modal_tipo').value         = t.tipo;
  document.getElementById('modal_uf').value           = t.uf || '';
  // Remove /_search do final para edição
  document.getElementById('modal_api_url').value      = t.api_url.replace(/\/_search$/, '');
  document.getElementById('modal_api_key').value      = '';
  document.getElementById('modal_api_auth_tipo').value   = t.api_auth_tipo || 'apikey';
  document.getElementById('modal_api_auth_header').value = t.api_auth_header || 'Authorization';
  document.getElementById('modal_timeout').value      = t.timeout_segundos || 30;
  document.getElementById('modal_intervalo').value    = t.intervalo_sync_horas || 24;
  document.getElementById('modal_ativo').checked      = t.ativo == 1;
  document.getElementById('modal_sync_auto').checked  = t.sync_automatica == 1;
  document.getElementById('modal_observacoes').value  = t.observacoes || '';
  document.getElementById('modalTribunalLabel').textContent = 'Editar — ' + t.sigla;
  new bootstrap.Modal(document.getElementById('modalTribunal')).show();
}

function testarTribunalTabela(sigla, btn) {
  const orig = btn.innerHTML;
  btn.disabled = true;
  btn.innerHTML = '<span class="spinner-border spinner-border-sm"></span>';

  fetch('<?= base_url('importacoes/testar/') ?>' + sigla)
    .then(r => r.json())
    .then(d => {
      if (d.ok) {
        btn.style.color = '#15803D';
        btn.title = `Online · ${d.latencia_ms}ms`;
      } else {
        btn.style.color = '#BE123C';
        btn.title = d.erro || 'Falha';
      }
    })
    .catch(() => { btn.style.color = '#BE123C'; btn.title = 'Erro'; })
    .finally(() => { btn.disabled = false; btn.innerHTML = orig; });
}
</script>
<?= $this->endSection() ?>
