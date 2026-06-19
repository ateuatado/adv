<?php

namespace App\Models;

use CodeIgniter\Model;

class ProcessoModel extends Model
{
    protected $table         = 'processos';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useSoftDeletes = true;
    protected $useTimestamps  = true;

    protected $allowedFields = [
        'numero_cnj', 'cnj_tribunal', 'cnj_grau', 'cnj_classe_cod', 'cnj_classe_nome',
        'cnj_orgao_cod', 'cnj_orgao_nome', 'cnj_municipio_ibge', 'cnj_sistema', 'cnj_formato',
        'cnj_nivel_sigilo', 'cnj_data_ajuizamento', 'cnj_ultima_atualizacao',
        'cliente_id', 'advogado_id', 'parte_contraria', 'polo_cliente',
        'fase', 'valor_causa', 'status', 'observacoes', 'ultima_sync', 'sync_ativa',
    ];

    // ── Query principal com todos os relacionamentos ──────────
    public function listar(array $filtros = []): array
    {
        $builder = $this->db->table('processos p')
            ->select([
                'p.*',
                'c.nome      AS cliente_nome',
                'u.nome      AS advogado_nome',
                'COUNT(DISTINCT m.id)             AS total_movs',
                'SUM(m.lida = 0)                  AS movs_novas',
                'MAX(m.data_hora_cnj)             AS ultima_mov_data',
                "GROUP_CONCAT(DISTINCT a.nome ORDER BY a.nome SEPARATOR ' · ') AS assuntos_lista",
            ])
            ->join('clientes c',          'c.id  = p.cliente_id',  'left')
            ->join('usuarios u',          'u.id  = p.advogado_id', 'left')
            ->join('movimentacoes m',     'm.processo_id = p.id',  'left')
            ->join('assuntos_processo a', 'a.processo_id = p.id',  'left')
            ->where('p.deleted_at IS NULL')
            ->groupBy('p.id');

        // Filtros dinâmicos
        if (! empty($filtros['status'])) {
            $builder->where('p.status', $filtros['status']);
        }
        if (! empty($filtros['fase'])) {
            $builder->where('p.fase', $filtros['fase']);
        }
        if (! empty($filtros['tribunal'])) {
            $builder->where('p.cnj_tribunal', $filtros['tribunal']);
        }
        if (! empty($filtros['advogado_id'])) {
            $builder->where('p.advogado_id', $filtros['advogado_id']);
        }
        if (! empty($filtros['busca'])) {
            $termo = '%' . $filtros['busca'] . '%';
            $builder->groupStart()
                ->like('p.numero_cnj', $filtros['busca'])
                ->orLike('p.cnj_classe_nome', $filtros['busca'])
                ->orLike('p.cnj_orgao_nome', $filtros['busca'])
                ->orLike('p.parte_contraria', $filtros['busca'])
                ->orLike('c.nome', $filtros['busca'])
                ->groupEnd();
        }

        // Ordenação
        $ordem = $filtros['ordem'] ?? 'recente';
        match ($ordem) {
            'numero'   => $builder->orderBy('p.numero_cnj', 'ASC'),
            'ajuizamento' => $builder->orderBy('p.cnj_data_ajuizamento', 'DESC'),
            'movs'     => $builder->orderBy('ultima_mov_data', 'DESC'),
            default    => $builder->orderBy('p.cnj_ultima_atualizacao', 'DESC'),
        };

        return $builder->get()->getResultArray();
    }

    // ── Processo individual com tudo ──────────────────────────
    public function detalhe(int $id): ?array
    {
        $p = $this->db->table('processos p')
            ->select([
                'p.*',
                'c.nome      AS cliente_nome',
                'c.telefone  AS cliente_telefone',
                'c.email     AS cliente_email',
                'u.nome      AS advogado_nome',
            ])
            ->join('clientes c', 'c.id = p.cliente_id',  'left')
            ->join('usuarios u', 'u.id = p.advogado_id', 'left')
            ->where('p.id', $id)
            ->where('p.deleted_at IS NULL')
            ->get()->getRowArray();

        if (! $p) return null;

        $p['assuntos'] = $this->db->table('assuntos_processo')
            ->where('processo_id', $id)
            ->get()->getResultArray();

        $p['movimentacoes'] = $this->db->table('movimentacoes')
            ->where('processo_id', $id)
            ->orderBy('data_hora_cnj', 'DESC')
            ->get()->getResultArray();

        $p['prazos'] = $this->db->table('prazos pz')
            ->select('pz.*, u.nome AS advogado_nome')
            ->join('usuarios u', 'u.id = pz.advogado_id', 'left')
            ->where('pz.processo_id', $id)
            ->where('pz.cumprido', 0)
            ->orderBy('pz.data_limite', 'ASC')
            ->get()->getResultArray();

        return $p;
    }

    // ── Contadores para dashboard ──────────────────────────────
    public function contadores(?int $advogadoId = null): array
    {
        $base = $this->db->table('processos')->where('deleted_at IS NULL');
        if ($advogadoId) $base->where('advogado_id', $advogadoId);

        return [
            'total'      => (clone $base)->countAllResults(),
            'ativos'     => (clone $base)->where('status', 'ativo')->countAllResults(),
            'sem_adv'    => $this->db->table('processos')->where('deleted_at IS NULL')->where('advogado_id IS NULL')->countAllResults(),
            'conhecimento'=> (clone $base)->where('fase', 'conhecimento')->countAllResults(),
            'recursal'   => (clone $base)->where('fase', 'recursal')->countAllResults(),
            'execucao'   => (clone $base)->where('fase', 'execucao')->countAllResults(),
        ];
    }

    // ── Tribunais distintos para o filtro ─────────────────────
    public function tribunaisAtivos(): array
    {
        return $this->db->table('processos')
            ->select('cnj_tribunal')
            ->where('deleted_at IS NULL')
            ->where('cnj_tribunal IS NOT NULL')
            ->groupBy('cnj_tribunal')
            ->orderBy('cnj_tribunal')
            ->get()->getResultArray();
    }
}
