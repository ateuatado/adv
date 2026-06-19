<?php

namespace App\Controllers;

class Partes extends BaseController
{
    public function index()
    {
        return view('em_desenvolvimento', [
            'pageTitle'    => 'Gestao de Partes',
            'progresso'    => 'Planejamento',
            'progressoPct' => 10,
        ]);
    }

    public function __call(string $method, array $args)
    {
        return $this->index();
    }
}

