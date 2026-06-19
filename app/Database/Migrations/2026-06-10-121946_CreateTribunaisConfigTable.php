<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Tribunais Config — configurações de APIs de tribunais.
 * Cada linha representa um tribunal/API que o sistema pode consultar.
 * O admin cadastra e gerencia pelo painel; o código usa como fonte de verdade.
 */
class CreateTribunaisConfigTable extends Migration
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

            // ── Identificação do tribunal ──────────────────────────
            'sigla' => [
                'type'       => 'VARCHAR',
                'constraint' => 20,
                'null'       => false,
                'comment'    => 'Ex: TRT2, TJSP, STJ, TST',
            ],
            'nome' => [
                'type'       => 'VARCHAR',
                'constraint' => 200,
                'null'       => false,
                'comment'    => 'Ex: Tribunal Regional do Trabalho da 2ª Região',
            ],
            'tipo' => [
                'type'       => 'ENUM',
                'constraint' => ['trt', 'tj', 'tst', 'stj', 'stf', 'tre', 'trf', 'outros'],
                'default'    => 'trt',
                'comment'    => 'Ramo da justiça',
            ],
            'uf' => [
                'type'       => 'CHAR',
                'constraint' => 2,
                'null'       => true,
                'comment'    => 'UF de atuação. NULL = nacional',
            ],

            // ── Configuração da API ────────────────────────────────
            'api_url' => [
                'type'       => 'VARCHAR',
                'constraint' => 500,
                'null'       => false,
                'comment'    => 'Endpoint completo. Ex: https://api-publica.datajud.cnj.jus.br/api_publica_trt2/_search',
            ],
            'api_key' => [
                'type'       => 'TEXT',
                'null'       => true,
                'comment'    => 'Chave de autenticação. Armazenada criptografada.',
            ],
            'api_auth_tipo' => [
                'type'       => 'ENUM',
                'constraint' => ['apikey', 'bearer', 'basic', 'nenhuma'],
                'default'    => 'apikey',
                'comment'    => 'Tipo de autenticação usada no header',
            ],
            'api_auth_header' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
                'default'    => 'Authorization',
                'comment'    => 'Nome do header de autenticação',
            ],
            'api_versao' => [
                'type'       => 'VARCHAR',
                'constraint' => 20,
                'null'       => true,
                'comment'    => 'Versão da API, se aplicável',
            ],

            // ── Controle de sincronização ──────────────────────────
            'ativo' => [
                'type'       => 'TINYINT',
                'constraint' => 1,
                'default'    => 1,
                'comment'    => '0 = desabilitado temporariamente',
            ],
            'sync_automatica' => [
                'type'       => 'TINYINT',
                'constraint' => 1,
                'default'    => 1,
                'comment'    => '1 = entra no job diário de sync',
            ],
            'intervalo_sync_horas' => [
                'type'       => 'TINYINT',
                'constraint' => 3,
                'default'    => 24,
                'comment'    => 'A cada quantas horas o job deve rodar para este tribunal',
            ],
            'timeout_segundos' => [
                'type'       => 'TINYINT',
                'constraint' => 3,
                'default'    => 30,
                'comment'    => 'Timeout da requisição HTTP em segundos',
            ],
            'max_tentativas' => [
                'type'       => 'TINYINT',
                'constraint' => 1,
                'default'    => 3,
                'comment'    => 'Quantas vezes tenta em caso de falha',
            ],

            // ── Monitoramento ──────────────────────────────────────
            'ultima_sync_em' => [
                'type'    => 'DATETIME',
                'null'    => true,
                'comment' => 'Quando foi a última sincronização bem-sucedida',
            ],
            'ultima_sync_status' => [
                'type'       => 'ENUM',
                'constraint' => ['sucesso', 'erro', 'nunca'],
                'default'    => 'nunca',
            ],
            'ultima_sync_erro' => [
                'type'    => 'TEXT',
                'null'    => true,
                'comment' => 'Mensagem do último erro, se houver',
            ],
            'total_processos_monitorados' => [
                'type'       => 'INT',
                'constraint' => 11,
                'default'    => 0,
                'comment'    => 'Qtd de processos ativos vinculados a este tribunal',
            ],

            // ── Metadados ─────────────────────────────────────────
            'observacoes' => [
                'type'    => 'TEXT',
                'null'    => true,
                'comment' => 'Notas do admin (ex: renovar chave em 01/2027)',
            ],

            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);

        $this->forge->addPrimaryKey('id');
        $this->forge->addUniqueKey('sigla');
        $this->forge->addKey('tipo');
        $this->forge->addKey('ativo');
        $this->forge->addKey('sync_automatica');

        $this->forge->createTable('tribunais_config');
    }

    public function down(): void
    {
        $this->forge->dropTable('tribunais_config', true);
    }
}
