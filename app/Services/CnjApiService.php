<?php

namespace App\Services;

use CodeIgniter\HTTP\CURLRequest;
use Config\Services;

/**
 * CnjApiService — encapsula todas as chamadas à API DataJud/CNJ.
 * Lê a configuração do tribunal a partir da tabela tribunais_config.
 */
class CnjApiService
{
    protected $db;

    public function __construct()
    {
        $this->db = \Config\Database::connect();
    }

    // ─────────────────────────────────────────────────────────
    // Busca processo por número CNJ exato
    // ─────────────────────────────────────────────────────────
    public function buscarPorNumero(string $numeroCnj, string $tribunal = 'TRT2'): array
    {
        $config = $this->getConfig($tribunal);
        if (! $config) {
            return ['sucesso' => false, 'dados' => null, 'erro' => "Tribunal '$tribunal' não configurado."];
        }

        $body = json_encode([
            'size'  => 1,
            'query' => ['term' => ['numeroProcesso.keyword' => preg_replace('/\D/', '', $numeroCnj)]],
        ]);

        $resultado = $this->chamar($config, $body);

        if (! $resultado['sucesso']) {
            $this->log($config['sigla'], $numeroCnj, 'erro', $resultado['http_status'] ?? 0, 0, $resultado['erro']);
            return $resultado;
        }

        $hits = $resultado['dados']['hits']['hits'] ?? [];

        if (empty($hits)) {
            $this->log($config['sigla'], $numeroCnj, 'nao_encontrado', 200, 0, null);
            return ['sucesso' => false, 'dados' => null, 'erro' => 'Processo não encontrado na base do CNJ.'];
        }

        $processo = $this->parsearProcesso($hits[0]['_source']);
        $this->log($config['sigla'], $numeroCnj, 'sucesso', 200, count($processo['movimentos'] ?? []), null);

        return ['sucesso' => true, 'dados' => $processo, 'erro' => null];
    }

    // ─────────────────────────────────────────────────────────
    // Busca processos recentes do tribunal
    // ─────────────────────────────────────────────────────────
    public function buscarRecentes(string $tribunal = 'TRT2', int $size = 10): array
    {
        $config = $this->getConfig($tribunal);
        if (! $config) {
            return ['sucesso' => false, 'dados' => [], 'erro' => "Tribunal '$tribunal' não configurado."];
        }

        $body = json_encode([
            'size'  => $size,
            'query' => ['match_all' => (object)[]],
            'sort'  => [['dataHoraUltimaAtualizacao' => 'desc']],
        ]);

        $resultado = $this->chamar($config, $body);

        if (! $resultado['sucesso']) {
            return $resultado;
        }

        $hits     = $resultado['dados']['hits']['hits'] ?? [];
        $total    = $resultado['dados']['hits']['total']['value'] ?? 0;
        $processos = array_map(fn($h) => $this->parsearProcesso($h['_source']), $hits);

        return ['sucesso' => true, 'dados' => $processos, 'total' => $total, 'erro' => null];
    }

    // ─────────────────────────────────────────────────────────
    // Testa conexão com o tribunal
    // ─────────────────────────────────────────────────────────
    public function testarConexao(string $tribunal): array
    {
        $config = $this->getConfig($tribunal);
        if (! $config) {
            return ['ok' => false, 'latencia_ms' => 0, 'erro' => "Tribunal '$tribunal' não configurado."];
        }

        $body  = json_encode(['size' => 1, 'query' => ['match_all' => (object)[]]]);
        $inicio = microtime(true);
        $resultado = $this->chamar($config, $body);
        $latencia  = (int) round((microtime(true) - $inicio) * 1000);

        if ($resultado['sucesso']) {
            $total = $resultado['dados']['hits']['total']['value'] ?? '?';
            return ['ok' => true, 'latencia_ms' => $latencia, 'total' => $total, 'erro' => null];
        }

        return ['ok' => false, 'latencia_ms' => $latencia, 'erro' => $resultado['erro']];
    }

    // ─────────────────────────────────────────────────────────
    // Internos
    // ─────────────────────────────────────────────────────────

    protected function getConfig(string $sigla): ?array
    {
        $row = $this->db->table('tribunais_config')
            ->where('sigla', strtoupper($sigla))
            ->where('ativo', 1)
            ->get()->getRowArray();

        return $row ?: null;
    }

    protected function chamar(array $config, string $body): array
    {
        try {
            /** @var CURLRequest $client */
            $client = Services::curlrequest([
                'timeout'         => $config['timeout_segundos'] ?? 30,
                'connect_timeout' => 10,
                'verify'          => false,
            ]);

            $headers = ['Content-Type' => 'application/json'];

            // Monta header de autenticação conforme tipo
            if ($config['api_auth_tipo'] !== 'nenhuma' && $config['api_key']) {
                $prefixo = match($config['api_auth_tipo']) {
                    'bearer' => 'Bearer ',
                    'basic'  => 'Basic ',
                    default  => '',  // apikey já vem com prefixo na string
                };
                $headers[$config['api_auth_header']] = $prefixo . $config['api_key'];
            }

            $response = $client->request('POST', $config['api_url'], [
                'headers' => $headers,
                'body'    => $body,
            ]);

            $status = $response->getStatusCode();

            if ($status !== 200) {
                return ['sucesso' => false, 'dados' => null, 'http_status' => $status, 'erro' => "HTTP $status recebido da API."];
            }

            $dados = json_decode($response->getBody(), true);
            return ['sucesso' => true, 'dados' => $dados, 'http_status' => 200, 'erro' => null];

        } catch (\Throwable $e) {
            return ['sucesso' => false, 'dados' => null, 'http_status' => 0, 'erro' => $e->getMessage()];
        }
    }

    protected function parsearProcesso(array $source): array
    {
        // Normaliza dataAjuizamento: "20250223214947" → "2025-02-23 21:49:47"
        $dt = $source['dataAjuizamento'] ?? '';
        if (strlen($dt) === 14 && ctype_digit($dt)) {
            $source['dataAjuizamento'] = substr($dt, 0, 4) . '-' . substr($dt, 4, 2) . '-' . substr($dt, 6, 2)
                . ' ' . substr($dt, 8, 2) . ':' . substr($dt, 10, 2) . ':' . substr($dt, 12, 2);
        }

        // Ordena movimentos por data desc
        if (! empty($source['movimentos'])) {
            usort($source['movimentos'], fn($a, $b) => strcmp($b['dataHora'], $a['dataHora']));
        }

        return $source;
    }

    protected function log(
        string $tribunal,
        ?string $numeroCnj,
        string $status,
        int $httpStatus,
        int $movimentosNovos,
        ?string $erro
    ): void {
        try {
            $this->db->table('cnj_sync_log')->insert([
                'numero_cnj'       => $numeroCnj,
                'status'           => $status,
                'http_status'      => $httpStatus,
                'movimentos_novos' => $movimentosNovos,
                'erro_mensagem'    => $erro,
                'origem'           => 'manual',
                'usuario_id'       => session('usuario_id'),
                'created_at'       => date('Y-m-d H:i:s'),
            ]);
        } catch (\Throwable) {
            // log silencioso — não quebrar o fluxo principal
        }
    }
}
