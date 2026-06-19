<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Movimentações processuais — sincronizadas com a API CNJ DataJud.
 * Cada registro = um andamento do processo no tribunal.
 */
class CreateMovimentacoesTable extends Migration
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

            // ── Dados da API CNJ ──────────────────────────────────
            'codigo_cnj' => [
                'type'       => 'INT',
                'constraint' => 10,
                'null'       => false,
                'comment'    => 'Código da tabela de movimentos TPU/CNJ',
            ],
            'nome' => [
                'type'       => 'VARCHAR',
                'constraint' => 300,
                'null'       => false,
                'comment'    => 'Ex: Sentença, Audiência designada, Mero expediente',
            ],
            'data_hora_cnj' => [
                'type'    => 'DATETIME',
                'null'    => false,
                'comment' => 'dataHora do movimento na API',
            ],
            'orgao_nome' => [
                'type'       => 'VARCHAR',
                'constraint' => 200,
                'null'       => true,
                'comment'    => 'orgaoJulgador.nome do movimento',
            ],
            'complementos' => [
                'type'    => 'JSON',
                'null'    => true,
                'comment' => 'complementosTabelados da API (array JSON)',
            ],

            // ── Controle interno ──────────────────────────────────
            'lida' => [
                'type'       => 'TINYINT',
                'constraint' => 1,
                'default'    => 0,
                'comment'    => '0=nova/não lida, 1=advogado já visualizou',
            ],
            'alerta_gerado' => [
                'type'       => 'TINYINT',
                'constraint' => 1,
                'default'    => 0,
                'comment'    => '0=sem alerta, 1=notificação já disparada',
            ],
            'observacao_interna' => [
                'type'    => 'TEXT',
                'null'    => true,
                'comment' => 'Anotação do advogado sobre este andamento',
            ],

            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);

        $this->forge->addPrimaryKey('id');
        $this->forge->addKey('processo_id');
        $this->forge->addKey('codigo_cnj');
        $this->forge->addKey('data_hora_cnj');
        $this->forge->addKey('lida');
        $this->forge->addKey('alerta_gerado');
        // Evita duplicar o mesmo movimento numa re-sincronização
        $this->forge->addUniqueKey(['processo_id', 'codigo_cnj', 'data_hora_cnj'], 'uq_movimento');
        $this->forge->addForeignKey('processo_id', 'processos', 'id', 'CASCADE', 'CASCADE');

        $this->forge->createTable('movimentacoes');
    }

    public function down(): void
    {
        $this->forge->dropTable('movimentacoes', true);
    }
}
