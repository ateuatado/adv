<?php

namespace App\Models;

use CodeIgniter\Model;

class UsuarioModel extends Model
{
    protected $table      = 'usuarios';
    protected $primaryKey = 'id';
    protected $returnType = 'array';

    protected $allowedFields = [
        'matricula', 'nome', 'email', 'senha',
        'perfil', 'ativo', 'ultimo_acesso',
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $validationRules = [
        'matricula' => 'required|max_length[20]|is_unique[usuarios.matricula,id,{id}]',
        'nome'      => 'required|max_length[150]',
        'email'     => 'required|valid_email|max_length[150]',
        'perfil'    => 'required|in_list[admin,gestor,advogado,visualizador]',
    ];

    protected $validationMessages = [
        'matricula' => ['is_unique' => 'Esta matrícula já está cadastrada.'],
        'email'     => ['valid_email' => 'Informe um e-mail válido.'],
    ];
}
