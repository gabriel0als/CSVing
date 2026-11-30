<?php

/*
 * Cada erro é um array assim:
 *   [
 *     'linha'         => 3,                  // número da linha no arquivo (cabeçalho = 1)
 *     'coluna'        => 'idade',            // nome da coluna
 *     'indice_coluna' => 1,                  // posição da coluna (0 = primeira)
 *     'tipo'          => 'tipo_invalido',    // identifica o problema (ver lista abaixo)
 *     'valor'         => 'abc',              // valor encontrado
 *     'mensagem'      => 'Esperado int',     // texto para o relatório
 *     'corrigido'     => false,              // o Transformer muda para true se conseguir corrigir
 *     'valor_novo'    => null,               // o Transformer preenche com o valor corrigido
 *   ]
 *
 * Tipos de erro: coluna_ausente, espacos_extras, linha_vazia,
 *                numero_colunas, campo_vazio, tipo_invalido
*/

class CSVValidator
{
    public function validarCSV(CSVConfig $config, array $dados): array
    {
        $erros = [];
        $cabecalho = array_map('trim', $dados[0]); 
        $tipos = $config->getColumnTypes();
        $obrigatorias = $config->getRequiredColumns();

        foreach ($obrigatorias as $nomeObrigatoria) {
            if (!in_array($nomeObrigatoria, $cabecalho)) {
                $erros[] = $this->criarErro(1, $nomeObrigatoria, null, 'coluna_ausente', '',
                    "A coluna obrigatória '$nomeObrigatoria' não existe no arquivo");
            }
        }

        if ($config->getRemoveWhitespace()) {
            foreach ($dados[0] as $j => $nome) {
                if ($nome !== trim($nome)) {
                    $erros[] = $this->criarErro(1, trim($nome), $j, 'espacos_extras', $nome,
                        'Espaços extras no nome da coluna');
                }
            }
        }

        for ($i = 1; $i < count($dados); $i++) {
            $linha = $dados[$i];
            $numeroLinha = $i + 1; 

            if ($this->linhaVazia($linha)) {
                $erros[] = $this->criarErro($numeroLinha, '', null, 'linha_vazia', '', 'Linha vazia');
                continue; 
            }

            if (count($linha) !== count($cabecalho)) {
                $erros[] = $this->criarErro($numeroLinha, '', null, 'numero_colunas', count($linha),
                    'A linha tem ' . count($linha) . ' colunas, mas o cabeçalho tem ' . count($cabecalho));
            }

            foreach ($cabecalho as $j => $nomeColuna) {
                $valor = $linha[$j] ?? ''; 

                if ($config->getRemoveWhitespace() && $valor !== trim($valor)) {
                    $erros[] = $this->criarErro($numeroLinha, $nomeColuna, $j, 'espacos_extras', $valor,
                        'Espaços extras no começo ou fim do campo');
                    $valor = trim($valor); 
                }

                if ($valor === '') {
                    if (in_array($nomeColuna, $obrigatorias)) {
                        $erros[] = $this->criarErro($numeroLinha, $nomeColuna, $j, 'campo_vazio', $valor,
                            'Campo obrigatório vazio');
                    }
                    continue; 
                }

                if (isset($tipos[$nomeColuna]) && !$this->valorValido($tipos[$nomeColuna], $valor)) {
                    $erros[] = $this->criarErro($numeroLinha, $nomeColuna, $j, 'tipo_invalido', $valor,
                        "Valor não é do tipo '" . $tipos[$nomeColuna] . "'");
                }
            }
        }

        return $erros;
    }

    public function valorValido(string $tipo, string $valor): bool
    {
        switch ($tipo) {
            case 'int':
                return preg_match('/^-?\d+$/', $valor) === 1;

            case 'float':
                return preg_match('/^-?\d+(\.\d+)?$/', $valor) === 1; 

            case 'email':
                return filter_var($valor, FILTER_VALIDATE_EMAIL) !== false;

            case 'date': 
                if (preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', $valor, $partes) !== 1) {
                    return false;
                }
                return checkdate((int)$partes[2], (int)$partes[3], (int)$partes[1]); 

            default: 
                return true;
        }
    }

    private function linhaVazia(array $linha): bool
    {
        foreach ($linha as $campo) {
            if (trim($campo) !== '') {
                return false;
            }
        }
        return true;
    }

    private function criarErro(int $linha, string $coluna, ?int $indiceColuna, string $tipo, $valor, string $mensagem): array
    {
        return [
            'linha' => $linha,
            'coluna' => $coluna,
            'indice_coluna' => $indiceColuna,
            'tipo' => $tipo,
            'valor' => (string)$valor,
            'mensagem' => $mensagem,
            'corrigido' => false,
            'valor_novo' => null,
        ];
    }
}
