<?php

namespace App\Controllers;

class Configuracoes extends BaseController
{
    public function index()
    {
        return view('em_desenvolvimento', [
            'pageTitle'    => 'Configuracoes do Sistema',
            'progresso'    => 'Iniciado',
            'progressoPct' => 15,
        ]);
    }

    public function __call(string $method, array $args)
    {
        return $this->index();
    }
}

