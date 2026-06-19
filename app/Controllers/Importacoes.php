<?php

namespace App\Controllers;

use App\Services\CnjApiService;
use App\Services\PlanilhaService;

class Importacoes extends BaseController
{
    protected CnjApiService $cnj;

    public function __construct()
    {
        $this->cnj = new CnjApiService();
    }

    /** Painel principal: status dos tribunais + log de sincronizações */
    public function index()
    {
        $db = \Config\Database::connect();

        $tribunais = $db->table('tribunais_config')->orderBy('ativo', 'DESC')->orderBy('sigla')->get()->getResultArray();

        $logs = $db->table('cnj_sync_log sl')
            ->select('sl.*, u.nome as usuario_nome')
            ->join('usuarios u', 'u.id = sl.usuario_id', 'left')
            ->orderBy('sl.created_at', 'DESC')
            ->limit(30)
            ->get()->getResultArray();

        return view('importacoes/index', [
            'pageTitle' => 'Importações CNJ',
            'tribunais' => $tribunais,
            'logs'      => $logs,
        ]);
    }

    /** Tela de busca por número CNJ */
    public function sync()
    {
        $db = \Config\Database::connect();
        $tribunais = $db->table('tribunais_config')->where('ativo', 1)->orderBy('sigla')->get()->getResultArray();

        return view('importacoes/sync', [
            'pageTitle' => 'Buscar Processo no CNJ',
            'tribunais' => $tribunais,
        ]);
    }

    /** Processa o POST da busca e redireciona para resultado */
    public function doBusca()
    {
        $numeroCnj = preg_replace('/\D/', '', $this->request->getPost('numero_cnj') ?? '');
        $tribunal  = $this->request->getPost('tribunal') ?? 'TRT2';

        if (strlen($numeroCnj) < 15) {
            return redirect()->back()->withInput()->with('error', 'Número CNJ inválido. Informe o número completo.');
        }

        $resultado = $this->cnj->buscarPorNumero($numeroCnj, $tribunal);

        if (! $resultado['sucesso']) {
            return redirect()->back()->withInput()->with('error', $resultado['erro']);
        }

        session()->set('cnj_resultado', $resultado['dados']);
        session()->set('cnj_tribunal', $tribunal);

        return redirect()->to(base_url('importacoes/resultado'));
    }

    /** Exibe resultado da busca CNJ */
    public function resultado()
    {
        $dados = session('cnj_resultado');

        if (! $dados) {
            return redirect()->to(base_url('importacoes/sync'))->with('error', 'Nenhuma busca ativa. Pesquise um processo.');
        }

        $db = \Config\Database::connect();
        $clientes = $db->table('clientes')->where('ativo', 1)->orderBy('nome')->get()->getResultArray();

        return view('importacoes/resultado', [
            'pageTitle' => 'Resultado — ' . ($dados['numeroProcesso'] ?? ''),
            'dados'     => $dados,
            'tribunal'  => session('cnj_tribunal') ?? 'TRT2',
            'clientes'  => $clientes,
        ]);
    }

    /** Importa o processo para a base local */
    public function importar()
    {
        $dados = session('cnj_resultado');
        if (! $dados) {
            return redirect()->to(base_url('importacoes/sync'))->with('error', 'Sessão expirada. Faça a busca novamente.');
        }

        $db        = \Config\Database::connect();
        $tribunal  = session('cnj_tribunal') ?? 'TRT2';
        $numeroCnj = $dados['numeroProcesso'];

        // Verifica se processo já existe
        $existente = $db->table('processos')->where('numero_cnj', $numeroCnj)->get()->getRowArray();
        if ($existente) {
            session()->remove(['cnj_resultado', 'cnj_tribunal']);
            return redirect()->to(base_url('importacoes'))->with('error', "Processo $numeroCnj já está cadastrado no sistema.");
        }

        // Parseia data de ajuizamento
        $dataAjuiz = null;
        if (! empty($dados['dataAjuizamento'])) {
            $dataAjuiz = $dados['dataAjuizamento'];
        }

        $ultimaAtualizacao = null;
        if (! empty($dados['dataHoraUltimaAtualizacao'])) {
            $ultimaAtualizacao = date('Y-m-d H:i:s', strtotime($dados['dataHoraUltimaAtualizacao']));
        }

        // Insere processo
        $db->table('processos')->insert([
            'numero_cnj'             => $numeroCnj,
            'cnj_tribunal'           => $dados['tribunal']           ?? $tribunal,
            'cnj_grau'               => $dados['grau']               ?? null,
            'cnj_classe_cod'         => $dados['classe']['codigo']   ?? null,
            'cnj_classe_nome'        => $dados['classe']['nome']     ?? null,
            'cnj_orgao_cod'          => $dados['orgaoJulgador']['codigo'] ?? null,
            'cnj_orgao_nome'         => $dados['orgaoJulgador']['nome']   ?? null,
            'cnj_municipio_ibge'     => $dados['orgaoJulgador']['codigoMunicipioIBGE'] ?? null,
            'cnj_sistema'            => $dados['sistema']['nome']    ?? null,
            'cnj_formato'            => $dados['formato']['nome']    ?? null,
            'cnj_nivel_sigilo'       => $dados['nivelSigilo']        ?? 0,
            'cnj_data_ajuizamento'   => $dataAjuiz,
            'cnj_ultima_atualizacao' => $ultimaAtualizacao,
            'cliente_id'             => $this->request->getPost('cliente_id') ?: null,
            'advogado_id'            => session('usuario_id'),
            'parte_contraria'        => $this->request->getPost('parte_contraria'),
            'polo_cliente'           => $this->request->getPost('polo_cliente') ?? 'ativo',
            'fase'                   => $this->request->getPost('fase') ?? 'conhecimento',
            'valor_causa'            => $this->request->getPost('valor_causa') ?: null,
            'observacoes'            => $this->request->getPost('observacoes'),
            'ultima_sync'            => date('Y-m-d H:i:s'),
            'sync_ativa'             => 1,
            'created_at'             => date('Y-m-d H:i:s'),
            'updated_at'             => date('Y-m-d H:i:s'),
        ]);

        $processoId = $db->insertID();

        // Insere assuntos
        foreach (($dados['assuntos'] ?? []) as $assunto) {
            $db->table('assuntos_processo')->insert([
                'processo_id' => $processoId,
                'codigo_cnj'  => $assunto['codigo'],
                'nome'        => trim($assunto['nome']),
                'created_at'  => date('Y-m-d H:i:s'),
            ]);
        }

        // Insere movimentações (evita duplicatas via unique key)
        $movsNovos = 0;
        foreach (($dados['movimentos'] ?? []) as $mov) {
            $dtHora = date('Y-m-d H:i:s', strtotime($mov['dataHora']));
            try {
                $db->table('movimentacoes')->insert([
                    'processo_id'   => $processoId,
                    'codigo_cnj'    => $mov['codigo'],
                    'nome'          => $mov['nome'],
                    'data_hora_cnj' => $dtHora,
                    'orgao_nome'    => $mov['orgaoJulgador']['nome'] ?? null,
                    'complementos'  => ! empty($mov['complementosTabelados'])
                        ? json_encode($mov['complementosTabelados'])
                        : null,
                    'lida'          => 0,
                    'alerta_gerado' => 0,
                    'created_at'    => date('Y-m-d H:i:s'),
                    'updated_at'    => date('Y-m-d H:i:s'),
                ]);
                $movsNovos++;
            } catch (\Throwable) {
                // Ignora duplicatas (unique key)
            }
        }

        // Atualiza log
        $db->table('cnj_sync_log')->insert([
            'processo_id'      => $processoId,
            'numero_cnj'       => $numeroCnj,
            'status'           => 'sucesso',
            'http_status'      => 200,
            'movimentos_novos' => $movsNovos,
            'origem'           => 'cadastro',
            'usuario_id'       => session('usuario_id'),
            'created_at'       => date('Y-m-d H:i:s'),
        ]);

        session()->remove(['cnj_resultado', 'cnj_tribunal']);

        return redirect()->to(base_url('importacoes'))
            ->with('success', "Processo $numeroCnj importado com sucesso! $movsNovos movimentações registradas.");
    }

    /** Testa conexão com tribunal — retorna JSON */
    public function testar(string $sigla)
    {
        $resultado = $this->cnj->testarConexao(strtoupper($sigla));
        return $this->response->setJSON($resultado);
    }

    /** Gestão de tribunais */
    public function tribunais()
    {
        $db = \Config\Database::connect();
        $tribunais = $db->table('tribunais_config')->orderBy('tipo')->orderBy('sigla')->get()->getResultArray();

        return view('importacoes/tribunais', [
            'pageTitle' => 'Gerenciar Tribunais',
            'tribunais' => $tribunais,
        ]);
    }

    /** Salva novo tribunal ou atualiza existente */
    public function salvarTribunal()
    {
        $db   = \Config\Database::connect();
        $id   = $this->request->getPost('id');
        $data = [
            'sigla'                => strtoupper(trim($this->request->getPost('sigla'))),
            'nome'                 => $this->request->getPost('nome'),
            'tipo'                 => $this->request->getPost('tipo'),
            'uf'                   => $this->request->getPost('uf') ?: null,
            'api_url'              => rtrim($this->request->getPost('api_url'), '/') . '/_search',
            'api_auth_tipo'        => $this->request->getPost('api_auth_tipo') ?? 'apikey',
            'api_auth_header'      => $this->request->getPost('api_auth_header') ?? 'Authorization',
            'ativo'                => $this->request->getPost('ativo') ? 1 : 0,
            'sync_automatica'      => $this->request->getPost('sync_automatica') ? 1 : 0,
            'intervalo_sync_horas' => (int) ($this->request->getPost('intervalo_sync_horas') ?? 24),
            'timeout_segundos'     => (int) ($this->request->getPost('timeout_segundos') ?? 30),
            'observacoes'          => $this->request->getPost('observacoes'),
            'updated_at'           => date('Y-m-d H:i:s'),
        ];

        $apiKey = $this->request->getPost('api_key');
        if ($apiKey) {
            $data['api_key'] = $apiKey;
        }

        if ($id) {
            $db->table('tribunais_config')->where('id', $id)->update($data);
            $msg = "Tribunal {$data['sigla']} atualizado.";
        } else {
            $data['created_at'] = date('Y-m-d H:i:s');
            $data['ultima_sync_status'] = 'nunca';
            $db->table('tribunais_config')->insert($data);
            $msg = "Tribunal {$data['sigla']} cadastrado.";
        }

        return redirect()->to(base_url('importacoes/tribunais'))->with('success', $msg);
    }

    /** Tela de upload de planilha */
    public function planilha()
    {
        $db = \Config\Database::connect();
        $tribunais = $db->table('tribunais_config')->where('ativo', 1)->orderBy('sigla')->get()->getResultArray();

        return view('importacoes/planilha', [
            'pageTitle' => 'Importar via Planilha',
            'tribunais' => $tribunais,
        ]);
    }

    /** Recebe o arquivo, parseia preview e guarda caminho na sessão */
    public function processarPlanilha()
    {
        $arquivo = $this->request->getFile('arquivo');

        if (! $arquivo || ! $arquivo->isValid()) {
            return redirect()->back()->with('error', 'Arquivo inválido ou não enviado.');
        }

        $ext = strtolower($arquivo->getClientExtension());
        if (! in_array($ext, ['xlsx', 'xls', 'csv'])) {
            return redirect()->back()->with('error', 'Formato não suportado. Use .xlsx, .xls ou .csv.');
        }

        // Salva o arquivo (NÃO deleta — será usado pelo importarLote)
        $tmpNome = 'planilha_' . session_id() . '_' . time() . '.' . $ext;
        $tmpDir  = WRITEPATH . 'uploads/';
        $arquivo->move($tmpDir, $tmpNome);
        $tmpPath = $tmpDir . $tmpNome;

        try {
            $service = new PlanilhaService();
            $preview = $service->processar(
                $tmpPath,
                $ext,
                $this->request->getPost('coluna_cnj') ?? 'auto',
                (bool) ($this->request->getPost('tem_cabecalho') ?? true),
                $this->request->getPost('tribunal_padrao') ?? 'TRT2'
            );
        } catch (\Throwable $e) {
            @unlink($tmpPath);
            return redirect()->back()->with('error', 'Erro ao ler o arquivo: ' . $e->getMessage());
        }

        // Guarda o caminho e metadados na sessão para o importarLote usar
        session()->set('planilha_import', [
            'path'     => $tmpPath,
            'ext'      => $ext,
            'tribunal' => $this->request->getPost('tribunal_padrao') ?? 'TRT2',
            'total'    => count($preview['numeros'] ?? []),
        ]);

        $db = \Config\Database::connect();
        $tribunais = $db->table('tribunais_config')->where('ativo', 1)->orderBy('sigla')->get()->getResultArray();

        return view('importacoes/planilha_preview', [
            'pageTitle' => 'Pré-visualização — ' . count($preview['numeros'] ?? []) . ' processos',
            'preview'   => $preview,
            'tribunais' => $tribunais,
        ]);
    }

    /**
     * Importação em lote (sem API CNJ) — processa 200 linhas por chamada AJAX.
     *
     * POST params:
     *   offset  int  — linha de início (0-based, excluindo cabeçalho)
     *   tamanho int  — quantas linhas processar (max 200)
     *
     * Retorna JSON: { inseridos, duplicados, erros, proximo_offset, total, concluido }
     */
    public function importarLote()
    {
        if (! $this->request->is('post')) {
            return $this->response->setStatusCode(405)->setJSON(['erro' => 'POST apenas']);
        }

        $sessao = session('planilha_import');
        if (! $sessao || ! file_exists($sessao['path'])) {
            return $this->response->setJSON([
                'erro'      => 'Sessão de importação expirada. Faça o upload novamente.',
                'csrf_hash' => csrf_hash(),
            ]);
        }

        $offset  = (int) ($this->request->getPost('offset')  ?? 0);
        $tamanho = min((int) ($this->request->getPost('tamanho') ?? 200), 200);
        $tribunal = $sessao['tribunal'] ?? 'TRT2';

        // Carrega planilha com filtro de linhas (evita carregar tudo em memória)
        require_once ROOTPATH . 'vendor/autoload.php';

        $linhaInicio = $offset + 2; // +1 pelo cabeçalho, +1 pois linhas são 1-based
        $linhaFim    = $linhaInicio + $tamanho - 1;

        $filter = new class($linhaInicio, $linhaFim) implements \PhpOffice\PhpSpreadsheet\Reader\IReadFilter {
            private int $inicio;
            private int $fim;
            public function __construct(int $i, int $f) { $this->inicio=$i; $this->fim=$f; }
            public function readCell(string $col, int $row, string $ws='') : bool {
                return $row === 1 || ($row >= $this->inicio && $row <= $this->fim);
            }
        };

        try {
            $ext = $sessao['ext'];
            if ($ext === 'csv') {
                $reader = new \PhpOffice\PhpSpreadsheet\Reader\Csv();
            } elseif ($ext === 'xls') {
                $reader = new \PhpOffice\PhpSpreadsheet\Reader\Xls();
            } else {
                $reader = new \PhpOffice\PhpSpreadsheet\Reader\Xlsx();
            }
            $reader->setReadFilter($filter);
            $reader->setReadDataOnly(true);
            $spreadsheet = $reader->load($sessao['path']);
            $sheet       = $spreadsheet->getActiveSheet();
        } catch (\Throwable $e) {
            return $this->response->setJSON([
                'erro'      => 'Erro ao ler planilha: ' . $e->getMessage(),
                'csrf_hash' => csrf_hash(),
            ]);
        }

        // Mapeia colunas pelos headers da linha 1
        $colMap = [];
        $headerMap = [
            'PROCESSO_JUDICIAL'  => 'numero_cnj',
            'PARTE ADVERSA'      => 'parte_contraria',
            'VARA/COMARCA'       => 'vara_comarca',
            'DATA_AJUIZ'         => 'cnj_data_ajuizamento',
            'VALOR_CAUSA'        => 'valor_causa',
            'MATÉRIA'            => 'materia_interna',
            'IUS'                => 'ius_numero',
            'SEI'                => 'sei_numero',
            'CPF'                => 'cpf_parte_adversa',
            'MATRÍCULA'          => 'matricula_parte',
            'FUNÇÃO'             => 'funcao_parte',
            'CNPJ DA CONTRATADA' => 'cnpj_contratada',
            'COMPLEXIDADE'       => 'complexidade',
        ];

        foreach ($sheet->getRowIterator(1, 1) as $row) {
            foreach ($row->getCellIterator() as $cell) {
                $v = mb_strtoupper(trim($cell->getValue()));
                if (isset($headerMap[$v])) {
                    $colMap[$cell->getColumn()] = $headerMap[$v];
                }
            }
        }

        // Processa as linhas do batch
        $db         = \Config\Database::connect();
        $inseridos  = 0;
        $duplicados = 0;
        $erros      = 0;
        $agora      = date('Y-m-d H:i:s');
        $usuarioId  = session('usuario_id');

        $highestRow = $sheet->getHighestDataRow();

        for ($r = $linhaInicio; $r <= min($linhaFim, $highestRow); $r++) {
            $linha = [];
            foreach ($colMap as $col => $campo) {
                $linha[$campo] = trim($sheet->getCell($col . $r)->getFormattedValue());
            }

            $numeroCnj = preg_replace('/\D/', '', $linha['numero_cnj'] ?? '');
            if (strlen($numeroCnj) < 15) {
                $erros++;
                continue;
            }

            // Verifica duplicata
            $existente = $db->query(
                "SELECT id FROM processos WHERE numero_cnj = ? LIMIT 1", [$numeroCnj]
            )->getRow();

            if ($existente) {
                // Atualiza dados da planilha sem sobrescrever dados da API
                $update = array_filter([
                    'parte_contraria'   => $linha['parte_contraria']   ?? null,
                    'vara_comarca'      => $linha['vara_comarca']       ?? null,
                    'materia_interna'   => $linha['materia_interna']    ?? null,
                    'ius_numero'        => $linha['ius_numero']         ?? null,
                    'sei_numero'        => $linha['sei_numero']         ?? null,
                    'cpf_parte_adversa' => $linha['cpf_parte_adversa'] ?? null,
                    'matricula_parte'   => $linha['matricula_parte']    ?? null,
                    'funcao_parte'      => $linha['funcao_parte']       ?? null,
                    'cnpj_contratada'   => $linha['cnpj_contratada']    ?? null,
                    'complexidade'      => $linha['complexidade']       ?? null,
                    'origem_planilha'   => 1,
                    'updated_at'        => $agora,
                ], fn($v) => $v !== null && $v !== '');

                if (! empty($update)) {
                    $db->table('processos')->where('numero_cnj', $numeroCnj)->update($update);
                }
                $duplicados++;
                continue;
            }

            // Normaliza valor da causa — suporta americano (1,547.28) e brasileiro (1.547,28)
            $valorRaw = $linha['valor_causa'] ?? '';
            $valor    = null;
            if ($valorRaw) {
                $valorLimpo = preg_replace('/[^\d.,]/', '', $valorRaw);
                if ($valorLimpo !== '') {
                    $temPonto   = str_contains($valorLimpo, '.');
                    $temVirgula = str_contains($valorLimpo, ',');
                    if ($temPonto && $temVirgula) {
                        if (strrpos($valorLimpo, '.') > strrpos($valorLimpo, ',')) {
                            // Americano: 1,547.28
                            $valorLimpo = str_replace(',', '', $valorLimpo);
                        } else {
                            // Brasileiro: 1.547,28
                            $valorLimpo = str_replace('.', '', $valorLimpo);
                            $valorLimpo = str_replace(',', '.', $valorLimpo);
                        }
                    } elseif ($temVirgula) {
                        if (preg_match('/,\d{2}$/', $valorLimpo)) {
                            $valorLimpo = str_replace(',', '.', $valorLimpo);
                        } else {
                            $valorLimpo = str_replace(',', '', $valorLimpo);
                        }
                    }
                    $valor = (float) $valorLimpo;
                    if ($valor <= 0) $valor = null;
                }
            }

            // Normaliza data
            $dataRaw = $linha['cnj_data_ajuizamento'] ?? '';
            $dataAdj = null;
            if ($dataRaw) {
                $ts = strtotime($dataRaw);
                if ($ts && $ts > 0) {
                    $dataAdj = date('Y-m-d', $ts);
                }
            }

            // Insere
            try {
                $db->table('processos')->insert([
                    'numero_cnj'           => $numeroCnj,
                    'cnj_tribunal'         => $tribunal,
                    'parte_contraria'      => $linha['parte_contraria']   ?? null,
                    'vara_comarca'         => $linha['vara_comarca']       ?? null,
                    'cnj_data_ajuizamento' => $dataAdj,
                    'valor_causa'          => $valor,
                    'materia_interna'      => $linha['materia_interna']    ?? null,
                    'ius_numero'           => $linha['ius_numero']         ?? null,
                    'sei_numero'           => $linha['sei_numero']         ?? null,
                    'cpf_parte_adversa'    => $linha['cpf_parte_adversa'] ?? null,
                    'matricula_parte'      => $linha['matricula_parte']    ?? null,
                    'funcao_parte'         => $linha['funcao_parte']       ?? null,
                    'cnpj_contratada'      => $linha['cnpj_contratada']    ?? null,
                    'complexidade'         => $linha['complexidade']       ?? null,
                    'polo_cliente'         => 'passivo', // ECT é sempre réu
                    'fase'                 => 'conhecimento',
                    'status'               => 'ativo',
                    'sync_ativa'           => 0, // sem enriquecimento API ainda
                    'origem_planilha'      => 1,
                    'advogado_id'          => $usuarioId,
                    'ultima_sync'          => $agora,
                    'created_at'           => $agora,
                    'updated_at'           => $agora,
                ]);
                $inseridos++;
            } catch (\Throwable) {
                $erros++;
            }
        }

        $proximoOffset = $offset + $tamanho;
        $total         = $sessao['total'];
        $concluido     = $proximoOffset >= $total;

        // Limpa arquivo ao terminar
        if ($concluido) {
            @unlink($sessao['path']);
            session()->remove('planilha_import');

            // Registra no log
            $db->table('cnj_sync_log')->insert([
                'numero_cnj'       => null,
                'status'           => 'sucesso',
                'http_status'      => 200,
                'movimentos_novos' => 0,
                'origem'           => 'planilha',
                'usuario_id'       => $usuarioId,
                'created_at'       => $agora,
            ]);
        }

        return $this->response->setJSON([
            'inseridos'      => $inseridos,
            'duplicados'     => $duplicados,
            'erros'          => $erros,
            'proximo_offset' => $proximoOffset,
            'total'          => $total,
            'concluido'      => $concluido,
            'csrf_hash'      => csrf_hash(),
        ]);
    }

    /**
     * Endpoint AJAX: importa UM processo por vez.
     * - Se já existir: atualiza os dados da planilha (sem sobrescrever API)
     * - Se novo: consulta API + salva tudo
     * Retorna JSON: sucesso | ja_existe | nao_encontrado | erro
     */
    public function importarItem()
    {
        if (! $this->request->isAJAX() && ! $this->request->is('post')) {
            return $this->response->setStatusCode(405)->setJSON(['erro' => 'Method not allowed']);
        }

        $numeroCnj = preg_replace('/\D/', '', $this->request->getPost('numero_cnj') ?? '');
        $tribunal  = strtoupper(trim($this->request->getPost('tribunal') ?? 'TRT2'));

        if (strlen($numeroCnj) !== 20) {
            return $this->response->setJSON([
                'status'    => 'erro',
                'erro'      => 'Número CNJ inválido (' . strlen($numeroCnj) . ' dígitos)',
                'csrf_hash' => csrf_hash(),
            ]);
        }

        // Campos da planilha recebidos via POST
        $dadosPlanilha = array_filter([
            'parte_contraria'   => $this->request->getPost('parte_contraria'),
            'vara_comarca'      => $this->request->getPost('vara_comarca'),
            'valor_causa'       => $this->request->getPost('valor_causa') ?: null,
            'materia_interna'   => $this->request->getPost('materia_interna'),
            'ius_numero'        => $this->request->getPost('ius_numero'),
            'sei_numero'        => $this->request->getPost('sei_numero'),
            'cpf_parte_adversa' => $this->request->getPost('cpf_parte_adversa'),
            'matricula_parte'   => $this->request->getPost('matricula_parte'),
            'funcao_parte'      => $this->request->getPost('funcao_parte'),
            'cnpj_contratada'   => $this->request->getPost('cnpj_contratada'),
            'complexidade'      => $this->request->getPost('complexidade'),
        ], fn($v) => $v !== null && $v !== '');

        $db = \Config\Database::connect();

        // ── Processo já existe? Atualiza dados da planilha ──────
        $existente = $db->table('processos')->where('numero_cnj', $numeroCnj)->get()->getRowArray();
        if ($existente) {
            if (! empty($dadosPlanilha)) {
                $dadosPlanilha['polo_cliente']   = 'passivo'; // ECT é sempre réu
                $dadosPlanilha['origem_planilha'] = 1;
                $dadosPlanilha['updated_at']     = date('Y-m-d H:i:s');
                $db->table('processos')->where('numero_cnj', $numeroCnj)->update($dadosPlanilha);
                return $this->response->setJSON([
                    'status'    => 'ja_existe',
                    'atualizado'=> true,
                    'csrf_hash' => csrf_hash(),
                ]);
            }
            return $this->response->setJSON([
                'status'    => 'ja_existe',
                'atualizado'=> false,
                'csrf_hash' => csrf_hash(),
            ]);
        }

        // ── Novo processo: consulta API CNJ ─────────────────────
        $resultado = $this->cnj->buscarPorNumero($numeroCnj, $tribunal);

        if (! $resultado['sucesso']) {
            // Mesmo sem API, salva os dados da planilha
            if (! empty($dadosPlanilha)) {
                $dataAjuiz = $this->request->getPost('data_ajuizamento') ?: null;
                $db->table('processos')->insert(array_merge($dadosPlanilha, [
                    'numero_cnj'      => $numeroCnj,
                    'cnj_tribunal'    => $tribunal,
                    'cnj_data_ajuizamento' => $dataAjuiz,
                    'polo_cliente'    => 'passivo',
                    'fase'            => 'conhecimento',
                    'status'          => 'ativo',
                    'sync_ativa'      => 0, // sem confirmação da API
                    'origem_planilha' => 1,
                    'advogado_id'     => session('usuario_id'),
                    'ultima_sync'     => date('Y-m-d H:i:s'),
                    'created_at'      => date('Y-m-d H:i:s'),
                    'updated_at'      => date('Y-m-d H:i:s'),
                ]));
                return $this->response->setJSON([
                    'status'      => 'nao_encontrado',
                    'erro'        => 'Não encontrado no DataJud — dados da planilha salvos',
                    'csrf_hash'   => csrf_hash(),
                ]);
            }
            $status = str_contains($resultado['erro'], 'não encontrado') ? 'nao_encontrado' : 'erro';
            return $this->response->setJSON([
                'status'    => $status,
                'erro'      => $resultado['erro'],
                'csrf_hash' => csrf_hash(),
            ]);
        }

        $dados             = $resultado['dados'];
        $ultimaAtualizacao = null;
        if (! empty($dados['dataHoraUltimaAtualizacao'])) {
            $ultimaAtualizacao = date('Y-m-d H:i:s', strtotime($dados['dataHoraUltimaAtualizacao']));
        }

        // ── Monta registro mesclando API + planilha ─────────────
        $registro = array_merge([
            // Dados da API CNJ
            'numero_cnj'             => $numeroCnj,
            'cnj_tribunal'           => $dados['tribunal']                       ?? $tribunal,
            'cnj_grau'               => $dados['grau']                           ?? null,
            'cnj_classe_cod'         => $dados['classe']['codigo']               ?? null,
            'cnj_classe_nome'        => $dados['classe']['nome']                 ?? null,
            'cnj_orgao_cod'          => $dados['orgaoJulgador']['codigo']        ?? null,
            'cnj_orgao_nome'         => $dados['orgaoJulgador']['nome']          ?? null,
            'cnj_municipio_ibge'     => $dados['orgaoJulgador']['codigoMunicipioIBGE'] ?? null,
            'cnj_sistema'            => $dados['sistema']['nome']                ?? null,
            'cnj_formato'            => $dados['formato']['nome']                ?? null,
            'cnj_nivel_sigilo'       => $dados['nivelSigilo']                    ?? 0,
            'cnj_data_ajuizamento'   => $dados['dataAjuizamento']               ?? null,
            'cnj_ultima_atualizacao' => $ultimaAtualizacao,
            // Defaults
            'polo_cliente'           => 'passivo', // ECT é sempre réu/reclamado
            'fase'                   => 'conhecimento',
            'status'                 => 'ativo',
            'sync_ativa'             => 1,
            'origem_planilha'        => 1,
            'advogado_id'            => session('usuario_id'),
            'ultima_sync'            => date('Y-m-d H:i:s'),
            'created_at'             => date('Y-m-d H:i:s'),
            'updated_at'             => date('Y-m-d H:i:s'),
        ], $dadosPlanilha); // planilha sobrescreve onde há conflito

        $db->table('processos')->insert($registro);
        $processoId = $db->insertID();

        // ── Assuntos CNJ ────────────────────────────────────────
        foreach (($dados['assuntos'] ?? []) as $a) {
            try {
                $db->table('assuntos_processo')->insert([
                    'processo_id' => $processoId,
                    'codigo_cnj'  => $a['codigo'],
                    'nome'        => trim($a['nome']),
                    'created_at'  => date('Y-m-d H:i:s'),
                ]);
            } catch (\Throwable) {}
        }

        // ── Movimentações ───────────────────────────────────────
        $movsNovos = 0;
        foreach (($dados['movimentos'] ?? []) as $mov) {
            try {
                $db->table('movimentacoes')->insert([
                    'processo_id'   => $processoId,
                    'codigo_cnj'    => $mov['codigo'],
                    'nome'          => $mov['nome'],
                    'data_hora_cnj' => date('Y-m-d H:i:s', strtotime($mov['dataHora'])),
                    'orgao_nome'    => $mov['orgaoJulgador']['nome'] ?? null,
                    'complementos'  => !empty($mov['complementosTabelados']) ? json_encode($mov['complementosTabelados']) : null,
                    'lida'          => 0,
                    'alerta_gerado' => 0,
                    'created_at'    => date('Y-m-d H:i:s'),
                    'updated_at'    => date('Y-m-d H:i:s'),
                ]);
                $movsNovos++;
            } catch (\Throwable) {}
        }

        // ── Log de sync ─────────────────────────────────────────
        $db->table('cnj_sync_log')->insert([
            'processo_id'      => $processoId,
            'numero_cnj'       => $numeroCnj,
            'status'           => 'sucesso',
            'http_status'      => 200,
            'movimentos_novos' => $movsNovos,
            'origem'           => 'planilha',
            'usuario_id'       => session('usuario_id'),
            'created_at'       => date('Y-m-d H:i:s'),
        ]);

        return $this->response->setJSON([
            'status'      => 'sucesso',
            'processo_id' => $processoId,
            'classe'      => $dados['classe']['nome']        ?? null,
            'orgao'       => $dados['orgaoJulgador']['nome'] ?? null,
            'movimentos'  => $movsNovos,
            'csrf_hash'   => csrf_hash(),
        ]);
    }
}
