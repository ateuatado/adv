<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Adiciona campos específicos da planilha dos Correios à tabela processos.
 *
 * Colunas da planilha mapeadas:
 *   PROCESSO_JUDICIAL  → numero_cnj          (já existe)
 *   PARTE ADVERSA      → parte_contraria      (já existe)
 *   CONTRATADA/ECT     → (ignorado — sempre ECT)
 *   VARA/COMARCA       → vara_comarca         (novo — complementa cnj_orgao_nome)
 *   DATA_AJUIZ         → cnj_data_ajuizamento (já existe)
 *   VALOR_CAUSA        → valor_causa          (já existe)
 *   MATÉRIA            → materia_interna      (novo — complementa assuntos CNJ)
 *   IUS                → ius_numero           (novo — nº interno Correios, visível)
 *   SEI                → sei_numero           (novo — processo SEI/admin)
 *   CPF                → cpf_parte_adversa    (novo — LGPD: exibição restrita)
 *   MATRÍCULA          → matricula_parte       (novo — matrícula funcional)
 *   FUNÇÃO             → funcao_parte          (novo — função/cargo)
 *   CNPJ DA CONTRATADA → cnpj_contratada      (novo — para processos terceirizados)
 *   COMPLEXIDADE       → complexidade          (novo)
 *   ANO                → (derivado de DATA_AJUIZ — não armazenado separado)
 */
class AddCamposCorreiosToProcessos extends Migration
{
    public function up(): void
    {
        $fields = [
            // Planilha interna dos Correios
            'materia_interna'   => ['type' => 'VARCHAR', 'constraint' => 500,  'null' => true, 'after' => 'observacoes'],
            'ius_numero'        => ['type' => 'VARCHAR', 'constraint' => 30,   'null' => true, 'after' => 'materia_interna'],
            'sei_numero'        => ['type' => 'VARCHAR', 'constraint' => 40,   'null' => true, 'after' => 'ius_numero'],
            'vara_comarca'      => ['type' => 'VARCHAR', 'constraint' => 200,  'null' => true, 'after' => 'sei_numero'],
            'complexidade'      => ['type' => 'VARCHAR', 'constraint' => 50,   'null' => true, 'after' => 'vara_comarca'],

            // Dados da parte adversa (LGPD — acesso restrito)
            'cpf_parte_adversa' => ['type' => 'VARCHAR', 'constraint' => 20,   'null' => true, 'after' => 'complexidade'],
            'matricula_parte'   => ['type' => 'VARCHAR', 'constraint' => 30,   'null' => true, 'after' => 'cpf_parte_adversa'],
            'funcao_parte'      => ['type' => 'VARCHAR', 'constraint' => 100,  'null' => true, 'after' => 'matricula_parte'],
            'cnpj_contratada'   => ['type' => 'VARCHAR', 'constraint' => 20,   'null' => true, 'after' => 'funcao_parte'],

            // Origem da importação
            'origem_planilha'   => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0, 'null' => false, 'after' => 'cnpj_contratada'],
        ];

        $this->forge->addColumn('processos', $fields);
    }

    public function down(): void
    {
        $this->forge->dropColumn('processos', [
            'materia_interna',
            'ius_numero',
            'sei_numero',
            'vara_comarca',
            'complexidade',
            'cpf_parte_adversa',
            'matricula_parte',
            'funcao_parte',
            'cnpj_contratada',
            'origem_planilha',
        ]);
    }
}
