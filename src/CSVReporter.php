<?php

class CSVReporter
{
    public function gerarRelatorio(CSVConfig $config, array $erros): void
    {
        $corrigidos = [];
        $naoCorrigidos = [];
        foreach ($erros as $erro) {
            if ($erro['corrigido']) {
                $corrigidos[] = $erro;
            } else {
                $naoCorrigidos[] = $erro;
            }
        }

        $linhas = [];
        $linhas[] = 'RELATORIO CSVing';
        $linhas[] = 'Gerado em: ' . date('d/m/Y H:i:s');
        $linhas[] = '';
        $linhas[] = 'Problemas identificados: ' . count($erros);
        $linhas[] = 'Corrigidos:              ' . count($corrigidos);
        $linhas[] = 'Nao corrigidos:          ' . count($naoCorrigidos);
        $linhas[] = '';

        $linhas[] = '=== PROBLEMAS CORRIGIDOS ===';
        if (count($corrigidos) === 0) {
            $linhas[] = '(nenhum)';
        }
        foreach ($corrigidos as $erro) {
            $linhas[] = $this->descreverErro($erro) . ' | "' . $erro['valor'] . '" -> "' . $erro['valor_novo'] . '"';
        }
        $linhas[] = '';

        $linhas[] = '=== PROBLEMAS NAO CORRIGIDOS (revisar manualmente) ===';
        if (count($naoCorrigidos) === 0) {
            $linhas[] = '(nenhum)';
        }
        foreach ($naoCorrigidos as $erro) {
            $linhas[] = $this->descreverErro($erro) . ' | valor: "' . $erro['valor'] . '"';
        }

        $texto = implode(PHP_EOL, $linhas) . PHP_EOL;

        if (file_put_contents($config->getReportPath(), $texto) === false) {
            throw new Exception('Não foi possível gravar o relatório em: ' . $config->getReportPath());
        }
    }

    private function descreverErro(array $erro): string
    {
        $texto = 'Linha ' . $erro['linha'];

        if ($erro['coluna'] !== '') {
            $texto .= ", coluna '" . $erro['coluna'] . "'";
        }

        return $texto . ': ' . $erro['mensagem'];
    }
}
