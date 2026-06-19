<?php

namespace App\Controllers;

use App\Models\UsuarioModel;

class Auth extends BaseController
{
    protected UsuarioModel $usuarioModel;

    public function __construct()
    {
        $this->usuarioModel = new UsuarioModel();
    }

    public function login(): string
    {
        if (session()->has('matricula')) {
            return redirect()->to('dashboard');
        }
        return view('auth/login');
    }

    public function doLogin()
    {
        $matricula = $this->request->getPost('matricula');
        $senha     = $this->request->getPost('senha');

        if (empty($matricula) || empty($senha)) {
            return redirect()->back()->with('error', 'Informe a matrícula e a senha.');
        }

        // Busca o usuário no banco
        $usuario = $this->usuarioModel->where('matricula', $matricula)
                                      ->where('ativo', 1)
                                      ->first();

        if (! $usuario) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Matrícula não encontrada ou usuário inativo.');
        }

        // Verifica senha (em produção: autenticação LDAP)
        // Por ora, senha está em hash bcrypt na tabela
        if (! password_verify($senha, $usuario['senha'])) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Senha incorreta. Verifique suas credenciais da intranet.');
        }

        // Registra sessão
        session()->set([
            'usuario_id' => $usuario['id'],
            'matricula'  => $usuario['matricula'],
            'nome'       => $usuario['nome'],
            'email'      => $usuario['email'],
            'perfil'     => $usuario['perfil'],
            'logado'     => true,
        ]);

        // Atualiza último acesso
        $this->usuarioModel->update($usuario['id'], [
            'ultimo_acesso' => date('Y-m-d H:i:s'),
        ]);

        log_message('info', 'Login: {matricula}', ['matricula' => $matricula]);

        return redirect()->to('dashboard')->with('success', 'Bem-vindo, ' . explode(' ', $usuario['nome'])[0] . '!');
    }

    public function logout()
    {
        log_message('info', 'Logout: {matricula}', ['matricula' => session('matricula') ?? '-']);
        session()->destroy();
        return redirect()->to('auth/login')->with('success', 'Você saiu do sistema com segurança.');
    }
}
