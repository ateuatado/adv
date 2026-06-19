<?php

namespace App\Controllers;

use App\Models\ProcessoModel;

class Processos extends BaseController
{
    protected ProcessoModel $model;

    public function __construct()
    {
        $this->model = new ProcessoModel();
    }

    /** Lista geral de processos com filtros */
    public function index()
    {
        $filtros = [
            'busca'       => $this->request->getGet('busca'),
            'status'      => $this->request->getGet('status'),
            'fase'        => $this->request->getGet('fase'),
            'tribunal'    => $this->request->getGet('tribunal'),
            'advogado_id' => $this->request->getGet('advogado_id'),
            'ordem'       => $this->request->getGet('ordem') ?? 'recente',
        ];

        $processos   = $this->model->listar($filtros);
        $contadores  = $this->model->contadores();
        $tribunais   = $this->model->tribunaisAtivos();

        return view('processos/index', [
            'pageTitle'  => 'Processos',
            'processos'  => $processos,
            'contadores' => $contadores,
            'tribunais'  => $tribunais,
            'filtros'    => $filtros,
        ]);
    }

    /** Meus processos (filtrado pelo advogado logado) */
    public function meus()
    {
        $filtros = [
            'advogado_id' => session('usuario_id'),
            'busca'       => $this->request->getGet('busca'),
            'fase'        => $this->request->getGet('fase'),
            'ordem'       => $this->request->getGet('ordem') ?? 'recente',
        ];

        $processos  = $this->model->listar($filtros);
        $contadores = $this->model->contadores(session('usuario_id'));
        $tribunais  = $this->model->tribunaisAtivos();

        return view('processos/index', [
            'pageTitle'  => 'Minha Carteira',
            'processos'  => $processos,
            'contadores' => $contadores,
            'tribunais'  => $tribunais,
            'filtros'    => $filtros,
            'somentesMeus' => true,
        ]);
    }

    /** Processos sem advogado atribuído */
    public function pendentes()
    {
        $filtros = [
            'advogado_id' => 'null',
            'ordem'       => 'recente',
        ];
        $processos  = $this->model->listar($filtros);
        $contadores = $this->model->contadores();
        $tribunais  = $this->model->tribunaisAtivos();

        return view('processos/index', [
            'pageTitle'  => 'Processos Pendentes',
            'processos'  => $processos,
            'contadores' => $contadores,
            'tribunais'  => $tribunais,
            'filtros'    => $filtros,
            'pendentes'  => true,
        ]);
    }

    /** Detalhe de um processo */
    public function show(int $id)
    {
        $processo = $this->model->detalhe($id);

        if (! $processo) {
            return redirect()->to(base_url('processos'))->with('error', 'Processo não encontrado.');
        }

        // Marca movimentações como lidas
        $this->model->db->table('movimentacoes')
            ->where('processo_id', $id)
            ->where('lida', 0)
            ->update(['lida' => 1]);

        return view('processos/show', [
            'pageTitle' => 'Processo ' . $processo['numero_cnj'],
            'processo'  => $processo,
        ]);
    }

    /** Busca rápida via GET (para autocomplete) */
    public function busca()
    {
        $termo = $this->request->getGet('q');
        if (! $termo || strlen($termo) < 3) {
            return $this->response->setJSON([]);
        }

        $resultados = $this->model->listar(['busca' => $termo]);
        $data = array_map(fn($p) => [
            'id'          => $p['id'],
            'numero_cnj'  => $p['numero_cnj'],
            'tribunal'    => $p['cnj_tribunal'],
            'classe'      => $p['cnj_classe_nome'],
        ], array_slice($resultados, 0, 10));

        return $this->response->setJSON($data);
    }
}
