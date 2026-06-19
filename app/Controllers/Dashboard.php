<?php

namespace App\Controllers;

class Dashboard extends BaseController
{
    public function index()
    {
        if (! session()->get('logado')) {
            return redirect()->to('auth/login');
        }

        $perfil = session('perfil');
        $db     = \Config\Database::connect();

        // ── Stats gerais ──────────────────────────────────────
        $totalProcessos = $db->table('processos')
            ->where('status', 'ativo')
            ->where('deleted_at IS NULL')
            ->countAllResults();

        $totalSemAdv = $db->table('processos')
            ->where('status', 'ativo')
            ->where('advogado_id IS NULL')
            ->where('deleted_at IS NULL')
            ->countAllResults();

        // Processos por fase
        $porFase = [];
        $fases = $db->query(
            "SELECT fase, COUNT(*) as total FROM processos
             WHERE status = 'ativo' AND deleted_at IS NULL
             GROUP BY fase"
        )->getResultArray();
        foreach ($fases as $f) {
            $porFase[$f['fase']] = (int) $f['total'];
        }

        // Processos por tribunal (top 5)
        $porTribunal = $db->query(
            "SELECT cnj_tribunal, COUNT(*) as total
             FROM processos
             WHERE status='ativo' AND deleted_at IS NULL AND cnj_tribunal IS NOT NULL
             GROUP BY cnj_tribunal ORDER BY total DESC LIMIT 5"
        )->getResultArray();

        // Soma total do valor da causa
        $somaValor = (float) $db->query(
            "SELECT COALESCE(SUM(valor_causa),0) as total
             FROM processos WHERE status='ativo' AND deleted_at IS NULL"
        )->getRow()->total;

        // Movimentações recentes (últimas 8)
        $movsRecentes = $db->query(
            "SELECT m.nome, m.data_hora_cnj, m.orgao_nome, p.numero_cnj, p.id as processo_id
             FROM movimentacoes m
             JOIN processos p ON p.id = m.processo_id
             WHERE p.deleted_at IS NULL
             ORDER BY m.data_hora_cnj DESC
             LIMIT 8"
        )->getResultArray();

        // Últimos processos importados (10)
        $ultimosProcessos = $db->query(
            "SELECT id, numero_cnj, cnj_tribunal, cnj_orgao_nome, parte_contraria,
                    fase, valor_causa, status, created_at
             FROM processos
             WHERE deleted_at IS NULL
             ORDER BY created_at DESC
             LIMIT 10"
        )->getResultArray();

        // Usuários (somente para admin)
        $usuarios      = [];
        $totalUsuarios = 0;
        $logImport     = [];

        if ($perfil === 'admin') {
            $usuarios = $db->query(
                "SELECT id, nome, matricula, email, perfil, ativo, updated_at
                 FROM usuarios ORDER BY ativo DESC, nome ASC"
            )->getResultArray();
            $totalUsuarios = count($usuarios);

            $logImport = $db->query(
                "SELECT origem, status, COUNT(*) as total, MAX(created_at) as ultima
                 FROM cnj_sync_log
                 GROUP BY DATE(created_at), origem
                 ORDER BY ultima DESC LIMIT 5"
            )->getResultArray();
        }

        $data = [
            'pageTitle'        => 'Dashboard',
            'totalProcessos'   => $totalProcessos,
            'totalSemAdv'      => $totalSemAdv,
            'porFase'          => $porFase,
            'porTribunal'      => $porTribunal,
            'somaValor'        => $somaValor,
            'movsRecentes'     => $movsRecentes,
            'ultimosProcessos' => $ultimosProcessos,
            'usuarios'         => $usuarios,
            'totalUsuarios'    => $totalUsuarios,
            'logImport'        => $logImport,
        ];

        $viewMap = [
            'admin'        => 'dashboard/admin',
            'gestor'       => 'dashboard/gestor',
            'advogado'     => 'dashboard/advogado',
            'visualizador' => 'dashboard/visualizador',
        ];

        return view($viewMap[$perfil] ?? 'dashboard/visualizador', $data);
    }
}
