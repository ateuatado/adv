<?php

namespace App\Controllers;

class Perfil extends BaseController
{
    public function index()
    {
        return view('em_desenvolvimento', [
            'pageTitle'    => 'Meu Perfil',
            'progresso'    => 'Em andamento',
            'progressoPct' => 30,
        ]);
    }

    public function __call(string $method, array $args)
    {
        return $this->index();
    }
}

