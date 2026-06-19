<?php

namespace App\Services;

use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;

/**
 * PlanilhaService — lê arquivos .xlsx, .xls e .csv,
 * mapeia as colunas da planilha padrão dos Correios
 * e retorna lista completa de dados por processo.
 */
class PlanilhaService
{
    /**
     * Cabeçalhos conhecidos da planilha dos Correios e suas chaves internas.
     * Usa comparação normalizada (lowercase + sem acentos).
     */
    private const MAPA_COLUNAS = [
        'processo_judicial'    => 'numero_cnj',
        'processo judicial'    => 'numero_cnj',
        'numero_cnj'           => 'numero_cnj',
        'numero cnj'           => 'numero_cnj',
        'processo'             => 'numero_cnj',

        'parte adversa'        => 'parte_contraria',
        'parte_adversa'        => 'parte_contraria',
        'reclamante'           => 'parte_contraria',
        'autor'                => 'parte_contraria',

        'vara/comarca'         => 'vara_comarca',
        'vara comarca'         => 'vara_comarca',
        'vara'                 => 'vara_comarca',
        'comarca'              => 'vara_comarca',

        'data_ajuiz'           => 'data_ajuizamento',
        'data ajuiz'           => 'data_ajuizamento',
        'data de ajuizamento'  => 'data_ajuizamento',
        'data ajuizamento'     => 'data_ajuizamento',

        'valor_causa'          => 'valor_causa',
        'valor causa'          => 'valor_causa',
        'valor'                => 'valor_causa',

        'materia'              => 'materia_interna',
        'matéria'              => 'materia_interna',
        'assunto'              => 'materia_interna',
        'objeto'               => 'materia_interna',

        'ius'                  => 'ius_numero',

        'sei'                  => 'sei_numero',

        'cpf'                  => 'cpf_parte_adversa',

        'matricula'            => 'matricula_parte',
        'matrícula'            => 'matricula_parte',

        'funcao'               => 'funcao_parte',
        'função'               => 'funcao_parte',

        'cnpj da contratada'   => 'cnpj_contratada',
        'cnpj_contratada'      => 'cnpj_contratada',
        'cnpj contratada'      => 'cnpj_contratada',
        'cnpj'                 => 'cnpj_contratada',

        'complexidade'         => 'complexidade',

        'tribunal'             => 'tribunal',
    ];

    /**
     * Processa o arquivo e retorna dados completos de cada linha.
     */
    public function processar(
        string $caminhoArquivo,
        string $extensao,
        string $colunaConfig  = 'auto',
        bool   $temCabecalho  = true,
        string $tribunalPadrao = 'TRT2'
    ): array {
        $spreadsheet  = IOFactory::load($caminhoArquivo);
        $sheet        = $spreadsheet->getActiveSheet();
        $highestRow   = $sheet->getHighestRow();
        $highestCol   = Coordinate::columnIndexFromString($sheet->getHighestColumn());

        $linhaInicio = $temCabecalho ? 2 : 1;

        // ── Detecta mapa de colunas ────────────────────────────
        $mapaIdx = []; // chave_interna => índice_coluna (1-based)

        if ($temCabecalho) {
            for ($col = 1; $col <= $highestCol; $col++) {
                $header = $this->normalizar(
                    (string) $sheet->getCell(Coordinate::stringFromColumnIndex($col) . '1')->getValue()
                );
                if (isset(self::MAPA_COLUNAS[$header])) {
                    $chave = self::MAPA_COLUNAS[$header];
                    if (! isset($mapaIdx[$chave])) { // primeiro match ganha
                        $mapaIdx[$chave] = $col;
                    }
                }
            }
        }

        // Fallback: se não detectou pelo cabeçalho, usa configuração manual
        if (! isset($mapaIdx['numero_cnj'])) {
            $colIdx = $colunaConfig === 'auto' ? 1 : Coordinate::columnIndexFromString(strtoupper($colunaConfig));
            $mapaIdx['numero_cnj'] = $colIdx;
        }

        // ── Extrai linhas ─────────────────────────────────────
        $numeros   = [];
        $invalidos = [];
        $jaVistos  = [];

        for ($row = $linhaInicio; $row <= $highestRow; $row++) {
            $rawCnj = trim((string) $sheet->getCell(Coordinate::stringFromColumnIndex($mapaIdx['numero_cnj']) . $row)->getFormattedValue());

            if ($rawCnj === '' || $rawCnj === '0') continue;

            $raw20 = preg_replace('/\D/', '', $rawCnj);

            if (strlen($raw20) !== 20) {
                if (strlen($rawCnj) > 3) {
                    $invalidos[] = ['valor' => $rawCnj, 'linha' => $row];
                }
                continue;
            }

            if (isset($jaVistos[$raw20])) continue;
            $jaVistos[$raw20] = true;

            // Tribunal (da coluna ou padrão)
            $tribunal = $tribunalPadrao;
            if (isset($mapaIdx['tribunal'])) {
                $t = strtoupper(trim((string) $sheet->getCell(Coordinate::stringFromColumnIndex($mapaIdx['tribunal']) . $row)->getValue()));
                if ($t && preg_match('/^(TRT|TST|TJ|STJ|STF|TRF|TRE)\d*$/', $t)) {
                    $tribunal = $t;
                }
            }

            // Extrai todos os campos mapeados
            $item = [
                'numero_raw'      => $raw20,
                'numero_fmt'      => $this->formatar($raw20),
                'tribunal'        => $tribunal,
                'linha'           => $row,
                // campos complementares (null se coluna não existir)
                'parte_contraria' => $this->lerCelula($sheet, $mapaIdx, 'parte_contraria', $row),
                'vara_comarca'    => $this->lerCelula($sheet, $mapaIdx, 'vara_comarca', $row),
                'data_ajuizamento'=> $this->parsearData($this->lerCelula($sheet, $mapaIdx, 'data_ajuizamento', $row)),
                'valor_causa'     => $this->parsearValor($this->lerCelula($sheet, $mapaIdx, 'valor_causa', $row)),
                'materia_interna' => $this->lerCelula($sheet, $mapaIdx, 'materia_interna', $row),
                'ius_numero'      => $this->lerCelula($sheet, $mapaIdx, 'ius_numero', $row),
                'sei_numero'      => $this->lerCelula($sheet, $mapaIdx, 'sei_numero', $row),
                'cpf_parte_adversa'=> $this->lerCelula($sheet, $mapaIdx, 'cpf_parte_adversa', $row),
                'matricula_parte' => $this->lerCelula($sheet, $mapaIdx, 'matricula_parte', $row),
                'funcao_parte'    => $this->lerCelula($sheet, $mapaIdx, 'funcao_parte', $row),
                'cnpj_contratada' => $this->lerCelula($sheet, $mapaIdx, 'cnpj_contratada', $row),
                'complexidade'    => $this->lerCelula($sheet, $mapaIdx, 'complexidade', $row),
            ];

            $numeros[] = $item;
        }

        return [
            'numeros'          => $numeros,
            'invalidos'        => $invalidos,
            'total_linhas'     => $highestRow - ($temCabecalho ? 1 : 0),
            'colunas_mapeadas' => array_keys($mapaIdx),
            'tribunal_padrao'  => $tribunalPadrao,
        ];
    }

    // ── Helpers ────────────────────────────────────────────────

    private function lerCelula($sheet, array $mapaIdx, string $chave, int $row): ?string
    {
        if (! isset($mapaIdx[$chave])) return null;
        $val = trim((string) $sheet->getCell(Coordinate::stringFromColumnIndex($mapaIdx[$chave]) . $row)->getFormattedValue());
        return $val !== '' ? $val : null;
    }

    private function normalizar(string $str): string
    {
        $str = mb_strtolower($str, 'UTF-8');
        // Remove acentos
        $str = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $str);
        $str = preg_replace('/[^a-z0-9 _\/]/', '', $str);
        return trim($str);
    }

    private function parsearData(?string $valor): ?string
    {
        if (! $valor) return null;
        // Tenta DD/MM/YYYY ou DD/MM/YY
        if (preg_match('/^(\d{1,2})\/(\d{1,2})\/(\d{2,4})$/', trim($valor), $m)) {
            $ano = strlen($m[3]) === 2 ? '20' . $m[3] : $m[3];
            return "$ano-" . str_pad($m[2], 2, '0', STR_PAD_LEFT) . '-' . str_pad($m[1], 2, '0', STR_PAD_LEFT);
        }
        // Tenta qualquer formato reconhecível pelo PHP
        $ts = strtotime($valor);
        return $ts ? date('Y-m-d', $ts) : null;
    }

    private function parsearValor(?string $valor): ?float
    {
        if (! $valor) return null;

        // Remove R$, espaços e qualquer caractere que não seja dígito, ponto ou vírgula
        $limpo = preg_replace('/[^\d.,]/', '', $valor);
        if ($limpo === '') return null;

        $temPonto   = str_contains($limpo, '.');
        $temVirgula = str_contains($limpo, ',');

        if ($temPonto && $temVirgula) {
            // Determina decimal pelo último separador
            if (strrpos($limpo, '.') > strrpos($limpo, ',')) {
                // Formato americano: 1,547.28 → remove vírgula, ponto é decimal
                $limpo = str_replace(',', '', $limpo);
            } else {
                // Formato brasileiro: 1.547,28 → remove ponto, vírgula vira ponto
                $limpo = str_replace('.', '', $limpo);
                $limpo = str_replace(',', '.', $limpo);
            }
        } elseif ($temVirgula) {
            // Só vírgula: se seguida de exatamente 2 dígitos ao fim → decimal brasileiro
            if (preg_match('/,\d{2}$/', $limpo)) {
                $limpo = str_replace(',', '.', $limpo);
            } else {
                $limpo = str_replace(',', '', $limpo); // milhar sem decimal
            }
        }
        // Só ponto (ou só dígitos): trata ponto como decimal

        $float = (float) $limpo;
        return $float > 0 ? $float : null;
    }

    public function formatar(string $raw20): string
    {
        if (strlen($raw20) !== 20) return $raw20;
        return substr($raw20,0,7).'-'.substr($raw20,7,2).'.'.substr($raw20,9,4).'.'.
               substr($raw20,13,1).'.'.substr($raw20,14,2).'.'.substr($raw20,16,4);
    }
}
