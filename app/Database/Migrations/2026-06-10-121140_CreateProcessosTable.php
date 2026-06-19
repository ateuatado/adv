<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Processos — núcleo central do sistema.
 * Campos com prefixo cnj_* vêm da API DataJud automaticamente.
 * Demais campos são preenchidos manualmente pelo advogado/gestor.
 */
class CreateProcessosTable extends Migration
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

            // ── Identificação CNJ (preenchida via API) ────────────
            'numero_cnj' => [
                'type'       => 'VARCHAR',
                'constraint' => 25,
                'null'       => false,
                'comment'    => 'Número CNJ sem formatação. Ex: 10003252620255020381',
            ],
            'cnj_tribunal' => [
                'type'       => 'VARCHAR',
                'constraint' => 20,
                'null'       => true,
                'comment'    => 'Ex: TRT2, TJSP',
            ],
            'cnj_grau' => [
                'type'       => 'VARCHAR',
                'constraint' => 5,
                'null'       => true,
                'comment'    => 'G1=1ª instância, G2=2ª instância',
            ],
            'cnj_classe_cod' => [
                'type'       => 'INT',
                'constraint' => 6,
                'null'       => true,
            ],
            'cnj_classe_nome' => [
                'type'       => 'VARCHAR',
                'constraint' => 200,
                'null'       => true,
                'comment'    => 'Ex: Ação Trabalhista - Rito Ordinário',
            ],
            'cnj_orgao_cod' => [
                'type'       => 'INT',
                'constraint' => 10,
                'null'       => true,
            ],
            'cnj_orgao_nome' => [
                'type'       => 'VARCHAR',
                'constraint' => 200,
                'null'       => true,
                'comment'    => 'Ex: 1ª Vara do Trabalho de Osasco',
            ],
            'cnj_municipio_ibge' => [
                'type'       => 'INT',
                'constraint' => 10,
                'null'       => true,
            ],
            'cnj_sistema' => [
                'type'       => 'VARCHAR',
                'constraint' => 50,
                'null'       => true,
                'comment'    => 'Ex: PJe',
            ],
            'cnj_formato' => [
                'type'       => 'VARCHAR',
                'constraint' => 50,
                'null'       => true,
                'comment'    => 'Eletrônico ou Físico',
            ],
            'cnj_nivel_sigilo' => [
                'type'       => 'TINYINT',
                'constraint' => 1,
                'default'    => 0,
                'comment'    => '0=público, 1-5=sigiloso',
            ],
            'cnj_data_ajuizamento' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'cnj_ultima_atualizacao' => [
                'type' => 'DATETIME',
                'null' => true,
                'comment' => 'dataHoraUltimaAtualizacao da API',
            ],

            // ── Dados internos do escritório (cadastro manual) ────
            'cliente_id' => [
                'type'     => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'null'     => true,
                'comment'  => 'FK → clientes.id (parte que representamos)',
            ],
            'advogado_id' => [
                'type'     => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'null'     => true,
                'comment'  => 'FK → usuarios.id (advogado responsável)',
            ],
            'parte_contraria' => [
                'type'       => 'VARCHAR',
                'constraint' => 200,
                'null'       => true,
                'comment'    => 'Nome da parte adversa (API não fornece)',
            ],
            'polo_cliente' => [
                'type'       => 'ENUM',
                'constraint' => ['ativo', 'passivo'],
                'default'    => 'ativo',
            ],
            'fase' => [
                'type'       => 'ENUM',
                'constraint' => ['conhecimento', 'recursal', 'execucao', 'arquivado'],
                'default'    => 'conhecimento',
            ],
            'valor_causa' => [
                'type'       => 'DECIMAL',
                'constraint' => '15,2',
                'null'       => true,
            ],
            'status' => [
                'type'       => 'ENUM',
                'constraint' => ['ativo', 'suspenso', 'encerrado', 'arquivado'],
                'default'    => 'ativo',
            ],
            'observacoes' => [
                'type' => 'TEXT',
                'null' => true,
                'comment' => 'Notas internas do advogado',
            ],

            // ── Controle de sincronização ──────────────────────────
            'ultima_sync' => [
                'type' => 'DATETIME',
                'null' => true,
                'comment' => 'Quando foi a última consulta à API CNJ',
            ],
            'sync_ativa' => [
                'type'    => 'TINYINT',
                'constraint' => 1,
                'default' => 1,
                'comment' => '0=não monitora mais este processo',
            ],

            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
            'deleted_at' => ['type' => 'DATETIME', 'null' => true],
        ]);

        $this->forge->addPrimaryKey('id');
        $this->forge->addUniqueKey('numero_cnj');
        $this->forge->addKey('cliente_id');
        $this->forge->addKey('advogado_id');
        $this->forge->addKey('status');
        $this->forge->addKey('fase');
        $this->forge->addKey('cnj_tribunal');
        $this->forge->addKey('sync_ativa');
        $this->forge->addForeignKey('cliente_id',  'clientes',  'id', 'SET NULL', 'CASCADE');
        $this->forge->addForeignKey('advogado_id', 'usuarios', 'id', 'SET NULL', 'CASCADE');

        $this->forge->createTable('processos');
    }

    public function down(): void
    {
        $this->forge->dropTable('processos', true);
    }
}
