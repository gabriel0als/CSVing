<?php

class CSVConfig
{
    private string $delimiter;
    private string $enclosure;
    private string $encoding;
    private bool $remove_whitespace;
    private array $required_columns;
    private array $column_types;

    public function __construct(string $delimiter = ',', string $enclosure = '"', string $encoding = 'UTF-8', bool $remove_whitespace = true, array $required_columns = [], array $column_types = [])
    {
        $this->delimiter = $delimiter;
        $this->enclosure = $enclosure;
        $this->encoding = $encoding;
        $this->remove_whitespace = $remove_whitespace;
        $this->required_columns = $required_columns;
        $this->column_types = $column_types;
    }

}