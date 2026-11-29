<?php

class CSVing
{
    private CSVExporter $exporter;
    private CSVReader $reader;
    private CSVReporter $reporter;
    private CSVTransformer $transformer;
    private CSVValidator $validator;

    public function __construct()
    {
        $this->exporter = new CSVExporter();
        $this->reader = new CSVReader();
        $this->reporter = new CSVReporter();
        $this->transformer = new CSVTransformer();
        $this->validator = new CSVValidator();
    }

    public function process(CSVConfig $config, string $caminhoCSV): void
    {

        $dados = $this->reader->lerCSV($config, $caminhoCSV);

        $erros = $this->validator->validarCSV($config, $dados);

        $resultado = $this->transformer->transformarCSV($config, $erros, $dados);

        $this->exporter->exportarCSV($config, $resultado['dados']);

        $this->reporter->gerarRelatorio($config, $resultado['erros']);
    }
}
