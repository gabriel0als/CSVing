<?php

class CSVTransformer
{
    private CSVValidator $validator;

    public function __construct()
    {
        $this->validator = new CSVValidator();
    }

    public function transformarCSV(CSVConfig $config, array $erros, array $dados): array
    {
        $linhasParaRemover = [];

        foreach ($erros as $k => $erro) {
            $i = $erro['linha'] - 1;          
            $j = $erro['indice_coluna'];      

            switch ($erro['tipo']) {

                case 'espacos_extras':
                    $dados[$i][$j] = trim($dados[$i][$j]);
                    $erros[$k]['corrigido'] = true;
                    $erros[$k]['valor_novo'] = $dados[$i][$j];
                    break;

                case 'numero_colunas':
                    if (count($dados[$i]) < count($dados[0])) {
                        while (count($dados[$i]) < count($dados[0])) {
                            $dados[$i][] = '';
                        }
                        $erros[$k]['corrigido'] = true;
                        $erros[$k]['valor_novo'] = '(colunas vazias adicionadas)';
                    }
                    break;

                case 'linha_vazia':
                    $linhasParaRemover[] = $i;
                    $erros[$k]['corrigido'] = true;
                    $erros[$k]['valor_novo'] = '(linha removida)';
                    break;

                case 'tipo_invalido':
                    $tipo = $config->getColumnTypes()[$erro['coluna']];
                    $novo = $this->corrigirTipo($tipo, $dados[$i][$j]);
                    if ($novo !== null) {
                        $dados[$i][$j] = $novo;
                        $erros[$k]['corrigido'] = true;
                        $erros[$k]['valor_novo'] = $novo;
                    }
                    break;

            }
        }

        foreach ($linhasParaRemover as $i) {
            unset($dados[$i]);
        }
        $dados = array_values($dados);

        return ['dados' => $dados, 'erros' => $erros];
    }

    private function corrigirTipo(string $tipo, string $valor): ?string
    {
        $valor = trim($valor);
        $candidato = null;

        switch ($tipo) {
            case 'int':
            case 'integer':
        
                if (preg_match('/^(-?\d+)[.,]0+$/', $valor, $partes) === 1) {
                    $candidato = $partes[1];
                }
                break;

            case 'float':
                
                if (str_contains($valor, ',')) {
                    $candidato = str_replace('.', '', $valor);      
                    $candidato = str_replace(',', '.', $candidato); 
                }
                break;

            case 'date':
                
                if (preg_match('/^(\d{1,2})[\/\-.](\d{1,2})[\/\-.](\d{4})$/', $valor, $p) === 1) {
                    $candidato = sprintf('%04d-%02d-%02d', $p[3], $p[2], $p[1]);
                }
                break;

        }

        if ($candidato !== null && $this->validator->valorValido($tipo, $candidato)) {
            return $candidato;
        }

        return null;
    }
}
