<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class UsuarioAdminSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            [
                'matricula'    => '89056582',
                'nome'         => 'Administrador',
                'email'        => 'admin@adv.test',
                'senha'        => password_hash('Lula#Eleito26', PASSWORD_BCRYPT),
                'perfil'       => 'admin',
                'ativo'        => 1,
                'ultimo_acesso'=> null,
                'created_at'   => date('Y-m-d H:i:s'),
                'updated_at'   => date('Y-m-d H:i:s'),
            ],
        ];

        // Evita duplicar se já existir
        foreach ($data as $usuario) {
            $existe = $this->db->table('usuarios')
                ->where('matricula', $usuario['matricula'])
                ->countAllResults();

            if ($existe === 0) {
                $this->db->table('usuarios')->insert($usuario);
            }
        }
    }
}
