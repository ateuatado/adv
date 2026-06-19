<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Assuntos por processo — vêm 100% da API CNJ.
 * Um processo pode ter vários assuntos (ex: FGTS, Horas Extras, Dano Moral).
 */
class CreateAssuntosProcessoTable extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'processo_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => false,
            ],
            'codigo_cnj' => [
                'type'       => 'INT',
                'constraint' => 10,
                'null'       => false,
                'comment'    => 'Código da tabela de assuntos CNJ',
            ],
            'nome' => [
                'type'       => 'VARCHAR',
                'constraint' => 200,
                'null'       => false,
                'comment'    => 'Ex: Horas Extras, FGTS, Indenização por Dano Moral',
            ],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
        ]);

        $this->forge->addPrimaryKey('id');
        $this->forge->addKey('processo_id');
        $this->forge->addKey('codigo_cnj');
        $this->forge->addForeignKey('processo_id', 'processos', 'id', 'CASCADE', 'CASCADE');

        $this->forge->createTable('assuntos_processo');
    }

    public function down(): void
    {
        $this->forge->dropTable('assuntos_processo', true);
    }
}
