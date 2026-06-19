<?php

namespace App\Controllers;

class Prazos extends BaseController
{
    public function index()
    {
        return view('em_desenvolvimento', [
            'pageTitle'    => 'Gestao de Prazos',
            'progresso'    => 'Iniciado',
            'progressoPct' => 15,
        ]);
    }

    public function __call(string $method, array $args)
    {
        return $this->index();
    }
}

