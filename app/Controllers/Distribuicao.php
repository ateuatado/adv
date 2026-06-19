<?php

namespace App\Controllers;

class Distribuicao extends BaseController
{
    public function index()
    {
        return view('em_desenvolvimento', [
            'pageTitle'    => 'Distribuicao de Processos',
            'progresso'    => 'Planejamento',
            'progressoPct' => 10,
        ]);
    }

    public function __call(string $method, array $args)
    {
        return $this->index();
    }
}

