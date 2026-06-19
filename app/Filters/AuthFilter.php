<?php

namespace App\Filters;

use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Filters\FilterInterface;

class AuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        if (! session()->get('logado')) {
            return redirect()->to(base_url('auth/login'));
        }

        // Verificação de perfil (ex: apenas admin pode acessar /admin/*)
        if ($arguments) {
            $perfil = session('perfil');
            if (! in_array($perfil, $arguments)) {
                return redirect()->to(base_url('dashboard'))
                    ->with('error', 'Acesso não autorizado para seu perfil.');
            }
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // noop
    }
}
