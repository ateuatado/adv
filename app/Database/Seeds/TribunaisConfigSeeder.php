<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

/**
 * Pré-cadastra os principais tribunais com APIs DataJud/CNJ conhecidas.
 * A api_key do TRT2 é a que está sendo usada em desenvolvimento.
 * As demais entram sem api_key — admin completa pelo painel.
 */
class TribunaisConfigSeeder extends Seeder
{
    public function run(): void
    {
        $agora = date('Y-m-d H:i:s');

        $tribunais = [
            // ── Trabalhistas ────────────────────────────────────────
            [
                'sigla'                      => 'TRT2',
                'nome'                       => 'Tribunal Regional do Trabalho da 2ª Região (SP)',
                'tipo'                       => 'trt',
                'uf'                         => 'SP',
                'api_url'                    => 'https://api-publica.datajud.cnj.jus.br/api_publica_trt2/_search',
                'api_key'                    => 'APIKey cDZHYzlZa0JadVREZDJCendQbXY6SkJlTzNjLV9TRENyQk1RdnFKZGRQdw==',
                'api_auth_tipo'              => 'apikey',
                'api_auth_header'            => 'Authorization',
                'ativo'                      => 1,
                'sync_automatica'            => 1,
                'intervalo_sync_horas'       => 24,
                'timeout_segundos'           => 30,
                'max_tentativas'             => 3,
                'ultima_sync_status'         => 'nunca',
                'total_processos_monitorados'=> 0,
                'observacoes'                => 'API pública CNJ. Chave compartilhada — renovar se revogar.',
                'created_at'                 => $agora,
                'updated_at'                 => $agora,
            ],
            [
                'sigla'                      => 'TRT1',
                'nome'                       => 'Tribunal Regional do Trabalho da 1ª Região (RJ)',
                'tipo'                       => 'trt',
                'uf'                         => 'RJ',
                'api_url'                    => 'https://api-publica.datajud.cnj.jus.br/api_publica_trt1/_search',
                'api_key'                    => null,
                'api_auth_tipo'              => 'apikey',
                'api_auth_header'            => 'Authorization',
                'ativo'                      => 0,
                'sync_automatica'            => 0,
                'intervalo_sync_horas'       => 24,
                'timeout_segundos'           => 30,
                'max_tentativas'             => 3,
                'ultima_sync_status'         => 'nunca',
                'total_processos_monitorados'=> 0,
                'observacoes'                => 'Cadastrar api_key para ativar.',
                'created_at'                 => $agora,
                'updated_at'                 => $agora,
            ],
            [
                'sigla'                      => 'TST',
                'nome'                       => 'Tribunal Superior do Trabalho',
                'tipo'                       => 'tst',
                'uf'                         => null,
                'api_url'                    => 'https://api-publica.datajud.cnj.jus.br/api_publica_tst/_search',
                'api_key'                    => null,
                'api_auth_tipo'              => 'apikey',
                'api_auth_header'            => 'Authorization',
                'ativo'                      => 0,
                'sync_automatica'            => 0,
                'intervalo_sync_horas'       => 24,
                'timeout_segundos'           => 30,
                'max_tentativas'             => 3,
                'ultima_sync_status'         => 'nunca',
                'total_processos_monitorados'=> 0,
                'observacoes'                => 'Cadastrar api_key para ativar.',
                'created_at'                 => $agora,
                'updated_at'                 => $agora,
            ],
            // ── Estaduais ───────────────────────────────────────────
            [
                'sigla'                      => 'TJSP',
                'nome'                       => 'Tribunal de Justiça de São Paulo',
                'tipo'                       => 'tj',
                'uf'                         => 'SP',
                'api_url'                    => 'https://api-publica.datajud.cnj.jus.br/api_publica_tjsp/_search',
                'api_key'                    => null,
                'api_auth_tipo'              => 'apikey',
                'api_auth_header'            => 'Authorization',
                'ativo'                      => 0,
                'sync_automatica'            => 0,
                'intervalo_sync_horas'       => 24,
                'timeout_segundos'           => 30,
                'max_tentativas'             => 3,
                'ultima_sync_status'         => 'nunca',
                'total_processos_monitorados'=> 0,
                'observacoes'                => 'Cadastrar api_key para ativar.',
                'created_at'                 => $agora,
                'updated_at'                 => $agora,
            ],
            // ── Superiores ──────────────────────────────────────────
            [
                'sigla'                      => 'STJ',
                'nome'                       => 'Superior Tribunal de Justiça',
                'tipo'                       => 'stj',
                'uf'                         => null,
                'api_url'                    => 'https://api-publica.datajud.cnj.jus.br/api_publica_stj/_search',
                'api_key'                    => null,
                'api_auth_tipo'              => 'apikey',
                'api_auth_header'            => 'Authorization',
                'ativo'                      => 0,
                'sync_automatica'            => 0,
                'intervalo_sync_horas'       => 24,
                'timeout_segundos'           => 30,
                'max_tentativas'             => 3,
                'ultima_sync_status'         => 'nunca',
                'total_processos_monitorados'=> 0,
                'observacoes'                => 'Cadastrar api_key para ativar.',
                'created_at'                 => $agora,
                'updated_at'                 => $agora,
            ],
        ];

        foreach ($tribunais as $tribunal) {
            $existe = $this->db->table('tribunais_config')
                ->where('sigla', $tribunal['sigla'])
                ->countAllResults();

            if ($existe === 0) {
                $this->db->table('tribunais_config')->insert($tribunal);
            }
        }
    }
}
