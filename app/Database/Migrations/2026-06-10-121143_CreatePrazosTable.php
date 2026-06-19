<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Prazos processuais — gerenciados pelo advogado.
 * Podem ser criados manualmente ou sugeridos a partir de movimentações.
 */
class CreatePrazosTable extends Migration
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
            'advogado_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => true,
                'comment'    => 'FK → usuarios.id (responsável pelo prazo)',
            ],
            'movimentacao_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => true,
                'comment'    => 'Se gerado a partir de uma movimentação CNJ',
            ],

            // ── Dados do prazo ────────────────────────────────────
            'tipo' => [
                'type'       => 'ENUM',
                'constraint' => [
                    'contestacao',
                    'recurso',
                    'apelacao',
                    'audiencia',
                    'manifestacao',
                    'pericia',
                    'prazo_fatal',
                    'diligencia',
                    'outros',
                ],
                'default' => 'outros',
            ],
            'descricao' => [
                'type'       => 'VARCHAR',
                'constraint' => 300,
                'null'       => false,
                'comment'    => 'Descrição livre do prazo',
            ],
            'data_inicio' => [
                'type' => 'DATE',
                'null' => true,
                'comment' => 'Quando começa a contar o prazo',
            ],
            'data_limite' => [
                'type' => 'DATE',
                'null' => false,
                'comment' => 'Data fatal de vencimento',
            ],
            'dias_uteis' => [
                'type'       => 'TINYINT',
                'constraint' => 1,
                'default'    => 1,
                'comment'    => '1=prazo em dias úteis, 0=dias corridos',
            ],

            // ── Controle ──────────────────────────────────────────
            'cumprido' => [
                'type'       => 'TINYINT',
                'constraint' => 1,
                'default'    => 0,
                'comment'    => '1=prazo já cumprido pelo advogado',
            ],
            'data_cumprimento' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'alerta_dias' => [
                'type'       => 'TINYINT',
                'constraint' => 3,
                'default'    => 3,
                'comment'    => 'Alertar X dias antes do vencimento',
            ],
            'prioridade' => [
                'type'       => 'ENUM',
                'constraint' => ['baixa', 'normal', 'alta', 'urgente'],
                'default'    => 'normal',
            ],
            'observacoes' => [
                'type' => 'TEXT',
                'null' => true,
            ],

            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);

        $this->forge->addPrimaryKey('id');
        $this->forge->addKey('processo_id');
        $this->forge->addKey('advogado_id');
        $this->forge->addKey('movimentacao_id');
        $this->forge->addKey('data_limite');
        $this->forge->addKey('cumprido');
        $this->forge->addKey('prioridade');
        $this->forge->addForeignKey('processo_id',    'processos',     'id', 'CASCADE',  'CASCADE');
        $this->forge->addForeignKey('advogado_id',    'usuarios',      'id', 'SET NULL', 'CASCADE');
        $this->forge->addForeignKey('movimentacao_id','movimentacoes', 'id', 'SET NULL', 'CASCADE');

        $this->forge->createTable('prazos');
    }

    public function down(): void
    {
        $this->forge->dropTable('prazos', true);
    }
}
