<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Log de sincronizações com a API CNJ DataJud.
 * Registra cada consulta feita, resultado e eventuais erros.
 * Útil para auditoria, debug e controle de rate limit.
 */
class CreateCnjSyncLogTable extends Migration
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
                'null'       => true,
                'comment'    => 'NULL = sync global/batch',
            ],
            'numero_cnj' => [
                'type'       => 'VARCHAR',
                'constraint' => 25,
                'null'       => true,
                'comment'    => 'Número consultado (para rastrear mesmo sem processo_id)',
            ],

            // ── Resultado da sincronização ────────────────────────
            'status' => [
                'type'       => 'ENUM',
                'constraint' => ['sucesso', 'erro', 'sem_novidade', 'nao_encontrado'],
                'null'       => false,
            ],
            'http_status' => [
                'type'       => 'SMALLINT',
                'constraint' => 5,
                'null'       => true,
                'comment'    => 'HTTP status code da resposta da API',
            ],
            'movimentos_novos' => [
                'type'       => 'SMALLINT',
                'constraint' => 5,
                'default'    => 0,
                'comment'    => 'Quantos novos movimentos foram inseridos',
            ],
            'erro_mensagem' => [
                'type'    => 'TEXT',
                'null'    => true,
                'comment' => 'Mensagem de erro se status=erro',
            ],

            // ── Origem da sincronização ───────────────────────────
            'origem' => [
                'type'       => 'ENUM',
                'constraint' => ['manual', 'job_diario', 'cadastro'],
                'default'    => 'manual',
                'comment'    => 'Como foi disparada a sync',
            ],
            'usuario_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => true,
                'comment'    => 'Quem disparou (NULL = job automático)',
            ],

            'created_at' => ['type' => 'DATETIME', 'null' => true],
        ]);

        $this->forge->addPrimaryKey('id');
        $this->forge->addKey('processo_id');
        $this->forge->addKey('numero_cnj');
        $this->forge->addKey('status');
        $this->forge->addKey('created_at');
        $this->forge->addForeignKey('processo_id', 'processos', 'id', 'SET NULL', 'CASCADE');
        $this->forge->addForeignKey('usuario_id',  'usuarios',  'id', 'SET NULL', 'CASCADE');

        $this->forge->createTable('cnj_sync_log');
    }

    public function down(): void
    {
        $this->forge->dropTable('cnj_sync_log', true);
    }
}
