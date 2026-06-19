<?php

namespace App\Controllers;

class Usuarios extends BaseController
{
    /** Lista todos os usuários */
    public function index()
    {
        $db       = \Config\Database::connect();
        $usuarios = $db->query(
            "SELECT id, nome, email, matricula, perfil, ativo, created_at, updated_at FROM usuarios ORDER BY ativo DESC, perfil, nome"
        )->getResultArray();

        return view('usuarios/index', [
            'pageTitle' => 'Gestão de Usuários',
            'usuarios'  => $usuarios,
        ]);
    }

    /** Formulário de novo usuário (GET) */
    public function novo()
    {
        return view('usuarios/form', [
            'pageTitle' => 'Novo Usuário',
            'usuario'   => null,
            'modo'      => 'criar',
        ]);
    }

    /** Processa criação (POST) */
    public function criar()
    {
        $nome      = trim($this->request->getPost('nome'));
        $email     = trim($this->request->getPost('email'));
        $matricula = trim($this->request->getPost('matricula'));
        $perfil    = $this->request->getPost('perfil');
        $senha     = $this->request->getPost('senha');
        $senha2    = $this->request->getPost('senha_confirmar');
        $ativo     = $this->request->getPost('ativo') ? 1 : 0;

        // Validações
        $erros = [];
        if (! $nome)            $erros[] = 'Nome é obrigatório.';
        if (! $email)           $erros[] = 'E-mail é obrigatório.';
        if (! $matricula)       $erros[] = 'Matrícula é obrigatória.';
        if (! $perfil)          $erros[] = 'Perfil é obrigatório.';
        if (strlen($senha) < 6) $erros[] = 'Senha deve ter ao menos 6 caracteres.';
        if ($senha !== $senha2)  $erros[] = 'As senhas não coincidem.';

        $db = \Config\Database::connect();
        if ($db->table('usuarios')->where('email', $email)->countAllResults())
            $erros[] = 'E-mail já cadastrado.';
        if ($db->table('usuarios')->where('matricula', $matricula)->countAllResults())
            $erros[] = 'Matrícula já cadastrada.';

        if ($erros) {
            return redirect()->back()->withInput()->with('error', implode('<br>', $erros));
        }

        $db->table('usuarios')->insert([
            'nome'       => $nome,
            'email'      => $email,
            'matricula'  => $matricula,
            'perfil'     => $perfil,
            'senha'      => password_hash($senha, PASSWORD_BCRYPT),
            'ativo'      => $ativo,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        return redirect()->to(base_url('usuarios'))->with('success', 'Usuário "'.$nome.'" criado com sucesso.');
    }

    /** Formulário de edição (GET) */
    public function editar($id)
    {
        $db      = \Config\Database::connect();
        $usuario = $db->table('usuarios')->where('id', $id)->get()->getRowArray();

        if (! $usuario) {
            return redirect()->to(base_url('usuarios'))->with('error', 'Usuário não encontrado.');
        }

        return view('usuarios/form', [
            'pageTitle' => 'Editar Usuário',
            'usuario'   => $usuario,
            'modo'      => 'editar',
        ]);
    }

    /** Processa atualização (POST) */
    public function atualizar($id)
    {
        $db      = \Config\Database::connect();
        $usuario = $db->table('usuarios')->where('id', $id)->get()->getRowArray();

        if (! $usuario) {
            return redirect()->to(base_url('usuarios'))->with('error', 'Usuário não encontrado.');
        }

        $nome      = trim($this->request->getPost('nome'));
        $email     = trim($this->request->getPost('email'));
        $matricula = trim($this->request->getPost('matricula'));
        $perfil    = $this->request->getPost('perfil');
        $senha     = $this->request->getPost('senha');
        $senha2    = $this->request->getPost('senha_confirmar');
        $ativo     = $this->request->getPost('ativo') ? 1 : 0;

        $erros = [];
        if (! $nome)      $erros[] = 'Nome é obrigatório.';
        if (! $email)     $erros[] = 'E-mail é obrigatório.';
        if (! $matricula) $erros[] = 'Matrícula é obrigatória.';

        // Email único (exceto o próprio)
        if ($db->table('usuarios')->where('email', $email)->where('id !=', $id)->countAllResults())
            $erros[] = 'E-mail já em uso por outro usuário.';
        if ($db->table('usuarios')->where('matricula', $matricula)->where('id !=', $id)->countAllResults())
            $erros[] = 'Matrícula já em uso por outro usuário.';

        // Senha somente se preenchida
        if ($senha) {
            if (strlen($senha) < 6) $erros[] = 'Senha deve ter ao menos 6 caracteres.';
            if ($senha !== $senha2)  $erros[] = 'As senhas não coincidem.';
        }

        // Não desativar o último admin
        if ($perfil !== 'admin' || ! $ativo) {
            $adminsAtivos = $db->query(
                "SELECT COUNT(*) as total FROM usuarios WHERE perfil='admin' AND ativo=1 AND id != ?", [$id]
            )->getRow()->total;
            if ($usuario['perfil'] === 'admin' && $adminsAtivos == 0) {
                $erros[] = 'Não é possível remover o único administrador ativo.';
            }
        }

        if ($erros) {
            return redirect()->back()->withInput()->with('error', implode('<br>', $erros));
        }

        $dadosUpdate = [
            'nome'       => $nome,
            'email'      => $email,
            'matricula'  => $matricula,
            'perfil'     => $perfil,
            'ativo'      => $ativo,
            'updated_at' => date('Y-m-d H:i:s'),
        ];
        if ($senha) {
            $dadosUpdate['senha'] = password_hash($senha, PASSWORD_BCRYPT);
        }

        $db->table('usuarios')->where('id', $id)->update($dadosUpdate);

        return redirect()->to(base_url('usuarios'))->with('success', 'Usuário "'.$nome.'" atualizado com sucesso.');
    }

    /** Toggle ativo/inativo via AJAX (POST) */
    public function ativarDesativar($id)
    {
        $db      = \Config\Database::connect();
        $usuario = $db->table('usuarios')->where('id', $id)->get()->getRowArray();

        if (! $usuario) {
            return $this->response->setJSON(['erro' => 'Usuário não encontrado.']);
        }

        // Não desativar o próprio usuário logado
        if ($id == session('usuario_id')) {
            return $this->response->setJSON(['erro' => 'Você não pode desativar sua própria conta.']);
        }

        // Não desativar o último admin ativo
        if ($usuario['perfil'] === 'admin' && $usuario['ativo']) {
            $adminsAtivos = $db->query(
                "SELECT COUNT(*) as total FROM usuarios WHERE perfil='admin' AND ativo=1 AND id != ?", [$id]
            )->getRow()->total;
            if ($adminsAtivos == 0) {
                return $this->response->setJSON(['erro' => 'Não é possível desativar o único administrador ativo.']);
            }
        }

        $novoStatus = $usuario['ativo'] ? 0 : 1;
        $db->table('usuarios')->where('id', $id)->update([
            'ativo'      => $novoStatus,
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        return $this->response->setJSON([
            'ok'     => true,
            'ativo'  => $novoStatus,
            'label'  => $novoStatus ? 'Ativo' : 'Inativo',
        ]);
    }

    /** show — redireciona para editar */
    public function show($id)
    {
        return redirect()->to(base_url('usuarios/'.$id.'/editar'));
    }
}
