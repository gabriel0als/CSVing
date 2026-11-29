# CSVing
Framework desenvolvido em sala de aula na disciplina de Frameworks para Desenvolvimento Web

Framework PHP do tipo ETL: recebe um arquivo CSV e um conjunto de configurações, valida e corrige o arquivo
e gera (1) um novo CSV corrigido e (2) um relatório com os problemas encontrados.

## Como usar

Gere o autoloader com `composer install` (ou `composer dump-autoload`, sempre que criar uma nova classe em `src/`).

```php
require_once __DIR__ . '/vendor/autoload.php';

$config = new CSVConfig(
    ',',                          // delimiter
    '"',                          // enclosure
    'UTF-8',                      // encoding do arquivo de entrada
    true,                         // remove_whitespace
    ['nome', 'email'],            // required_columns
    ['idade' => 'int', 'email' => 'email'],  // column_types
    'saida.csv',                  // output_path
    'relatorio.txt'               // report_path
);

$csving = new CSVing();
$csving->process($config, 'entrada.csv');   // lança Exception se o arquivo não existir
```

Há um exemplo completo em `exemplo/exemplo.php` (`php exemplo/exemplo.php`).

## Fluxo do `process()`

```
CSVReader  ->  CSVValidator  ->  CSVTransformer  ->  CSVExporter
 (lê CSV)     (acha problemas)    (corrige)           (grava CSV novo)
                                       \-->  CSVReporter (grava relatório)
```

| Classe | Papel |
|---|---|
| `CSVConfig` | Guarda as configurações (só dados e getters) |
| `CSVReader` | Lê o CSV com `fgetcsv` e devolve uma matriz (linha 0 = cabeçalho) |
| `CSVValidator` | Percorre a matriz e devolve a lista de erros (não altera nada) |
| `CSVTransformer` | Tenta corrigir cada erro e marca os erros como corrigidos ou não |
| `CSVExporter` | Grava a matriz corrigida com `fputcsv` (sempre em UTF-8) |
| `CSVReporter` | Grava o relatório de corrigidos e não corrigidos |
| `CSVing` | Classe principal; `process()` orquestra tudo |

## Tipos de coluna (`column_types`)
`string`, `int` (ou `integer`), `float` (ponto decimal), `email`, `date` (formato `AAAA-MM-DD`).

## Problemas tratados

| Problema | Correção automática |
|---|---|
| Espaços no começo/fim (campos e cabeçalho) | Sim, remove (se `remove_whitespace` = true) |
| Linha totalmente vazia | Sim, remove a linha |
| Linha com menos colunas que o cabeçalho | Sim, completa com campos vazios |
| `int` como `25.0` / `25,00` | Sim, vira `25` |
| `float` como `12,5` / `1.234,56` | Sim, vira `12.5` / `1234.56` |
| `date` como `25/12/2024` / `25-12-2024` | Sim, vira `2024-12-25` |
| Linha com mais colunas que o cabeçalho | Não (só reporta) |
| Campo obrigatório vazio | Não (só reporta) |
| Coluna obrigatória inexistente | Não (só reporta) |
| E-mail ou valor de outro tipo impossível de converter | Não (só reporta) |
