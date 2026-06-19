<?php

namespace App\Controllers;

class Relatorios extends BaseController
{
    public function index()
    {
        return view('em_desenvolvimento', [
            'pageTitle'    => 'Relatorios',
            'progresso'    => 'Planejamento',
            'progressoPct' => 5,
        ]);
    }

    public function __call(string $method, array $args)
    {
        return $this->index();
    }
}

