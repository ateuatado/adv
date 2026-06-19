<?php

namespace App\Controllers;

class Movimentacoes extends BaseController
{
    public function index()
    {
        return view('em_desenvolvimento', [
            'pageTitle'    => 'Movimentacoes',
            'progresso'    => 'Em andamento',
            'progressoPct' => 25,
        ]);
    }

    public function __call(string $method, array $args)
    {
        return $this->index();
    }
}

