<?php

namespace App\Controllers;

class Advogados extends BaseController
{
    public function index()
    {
        return view('em_desenvolvimento', [
            'pageTitle'    => 'Advogados',
            'progresso'    => 'Iniciado',
            'progressoPct' => 20,
        ]);
    }

    public function __call(string $method, array $args)
    {
        return $this->index();
    }
}

