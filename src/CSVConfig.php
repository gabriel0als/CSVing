<?php

class CSVConfig
{
    private string $delimiter;          
    private string $enclosure;          
    private string $encoding;           
    private bool $remove_whitespace;    
    private array $required_columns;    
    private array $column_types;        
    private string $output_path;        
    private string $report_path;        

    public function __construct(
        string $delimiter = ',',
        string $enclosure = '"',
        string $encoding = 'UTF-8',
        bool $remove_whitespace = true,
        array $required_columns = [],
        array $column_types = [],
        string $output_path = 'saida.csv',
        string $report_path = 'relatorio.txt'
    ) {
        $this->delimiter = $delimiter;
        $this->enclosure = $enclosure;
        $this->encoding = $encoding;
        $this->remove_whitespace = $remove_whitespace;
        $this->required_columns = $required_columns;
        $this->column_types = $column_types;
        $this->output_path = $output_path;
        $this->report_path = $report_path;
    }

    public function getDelimiter(): string
    {
        return $this->delimiter;
    }

    public function getEnclosure(): string
    {
        return $this->enclosure;
    }

    public function getEncoding(): string
    {
        return $this->encoding;
    }

    public function getRemoveWhitespace(): bool
    {
        return $this->remove_whitespace;
    }

    public function getRequiredColumns(): array
    {
        return $this->required_columns;
    }

    public function getColumnTypes(): array
    {
        return $this->column_types;
    }

    public function getOutputPath(): string
    {
        return $this->output_path;
    }

    public function getReportPath(): string
    {
        return $this->report_path;
    }
}
