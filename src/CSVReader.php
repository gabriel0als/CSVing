<?php

class CSVReader
{
    public function lerCSV(CSVConfig $config, string $caminhoCSV): array
    {
        if (!file_exists($caminhoCSV)) {
            throw new Exception("Arquivo não encontrado: $caminhoCSV");
        }

        $arquivo = fopen($caminhoCSV, 'r');

        if (fread($arquivo, 3) !== "\xEF\xBB\xBF") {
            rewind($arquivo);
        }

        $dados = [];

        while (($linha = fgetcsv($arquivo, 0, $config->getDelimiter(), $config->getEnclosure(), '')) !== false) {
            $dados[] = $this->prepararLinha($config, $linha);
        }

        fclose($arquivo);

        if (count($dados) === 0) {
            throw new Exception("O arquivo CSV está vazio: $caminhoCSV");
        }

        return $dados;
    }

    private function prepararLinha(CSVConfig $config, array $linha): array
    {
        $novaLinha = [];

        foreach ($linha as $campo) {
            $campo = $campo ?? '';

            if ($config->getEncoding() !== 'UTF-8') {
                $campo = mb_convert_encoding($campo, 'UTF-8', $config->getEncoding());
            }

            $novaLinha[] = $campo;
        }

        return $novaLinha;
    }
}
