<?php

namespace App\Controllers;

class AuditLog extends BaseController
{
    public function index()
    {
        return view('em_desenvolvimento', [
            'pageTitle'    => 'Log de Auditoria',
            'progresso'    => 'Planejamento',
            'progressoPct' => 5,
        ]);
    }

    public function __call(string $method, array $args)
    {
        return $this->index();
    }
}

