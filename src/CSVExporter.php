<?php

class CSVExporter
{
    public function exportarCSV(CSVConfig $config, array $dados): void
    {
        $arquivo = fopen($config->getOutputPath(), 'w');

        if ($arquivo === false) {
            throw new Exception('Não foi possível criar o arquivo: ' . $config->getOutputPath());
        }

        foreach ($dados as $linha) {
            fputcsv($arquivo, $linha, $config->getDelimiter(), $config->getEnclosure(), '');
        }

        fclose($arquivo);
    }
}
