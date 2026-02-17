<?php
/**
 * PIPE OPERATOR |> (PHP 8.4+)
 * 
 * O que é:
 * Operador que permite passar o resultado de uma expressão
 * como primeiro argumento de outra função/método
 * 
 * Antes (PHP 8.3 e anteriores):
 * - Precisava usar parênteses ou variáveis temporárias
 * - Result::format(Result::parse($input))
 * 
 * Depois (PHP 8.4+):
 * - Sintaxe mais limpa e legível
 * - $input |> parse() |> format()
 * - Funciona com funções, métodos e closures
 * 
 * Casos de uso:
 * - Transformações em chain
 * - Processamento de dados
 * - Pipelines de dados
 */

echo "=== Pipe Operator - Basico ===\n";

// Antes (PHP 8.3)
$result = strtoupper(trim('  hello  '));
echo "Resultado: $result\n";

// Depois (PHP 8.4+)
// $result = '  hello  ' |> trim(...) |> strtoupper(...);
// echo "Resultado: $result\n";

echo "PHP 8.4: '  hello  ' |> trim() |> strtoupper()\n";

echo "\n=== Com funcoes nativas ===\n";

$text = "  João da Silva  ";

// Pipeline de transformações
$pipeline = $text
    |> trim(...)
    |> ucwords(...)
    |> strtolower(...);

echo "Pipeline: $pipeline\n";

// Transformar número
$number = '12345';
$formatted = $number
    |> intval(...)
    |> number_format(...);

echo "Formatado: $formatted\n";

echo "\n=== Com metodos de classe ===\n";

class StringHelper {
    public function uppercase(string $s): string {
        return strtoupper($s);
    }

    public function lowercase(string $s): string {
        return strtolower($s);
    }

    public function reverse(string $s): string {
        return strrev($s);
    }
}

$helper = new StringHelper();
$result = 'Hello' 
    |> $helper->uppercase(...)
    |> $helper->reverse(...);

echo "Resultado: $result\n";

echo "\n=== Com closures ===\n";

$compute = fn(int $x) => $x * 2;
$addTen = fn(int $x) => $x + 10;
$square = fn(int $x) => $x * $x;

$result = 5 
    |> $compute(...)
    |> $addTen(...)
    |> $square(...);

echo "5 * 2 + 10 = 20, ao quadrado = $result\n";

echo "\n=== Casos de uso pratico ===\n";

// 1. Processamento de dados de API
$jsonData = '{"name": "john", "age": 30}';

$user = $jsonData
    |> json_decode(...)
    |> (fn($data) => (array) $data)(...);

echo "Usuario: ";
print_r($user);

// 2. Validacao e transformacao
$email = '  JOHN@EXAMPLE.COM  ';

$normalized = $email
    |> trim(...)
    |> strtolower(...);

echo "Email normalizado: $normalized\n";

// 3. Pipeline de parsing
$input = '2024-01-15';

$date = $input
    |> DateTime::createFromFormat('Y-m-d', $input);

echo "Data: " . $date->format('d/m/Y') . "\n";

echo "\n=== Combinando com pipe existing ===\n";

// Pipes podem ser encadeados
$value = '  texto com espaco  '
    |> trim(...)
    |> strlen(...);

echo "Tamanho: $value\n";

// Multiple transformations
$input = ['a', 'b', 'c', 'a', 'b'];

$result = $input
    |> array_count_values(...)
    |> arsort(...)
    |> array_keys(...)
    |> reset(...);

echo "Mais frequente: $result\n";

echo "\n=== Method chaining vs Pipe ===\n";

// Method chaining
$result1 = (new DateTime())
    ->modify('+1 day')
    ->format('Y-m-d');

// Pipe operator
// $result2 = (new DateTime() |> modify('+1 day')(...) |> format('Y-m-d')(...));
// Note: A sintaxe exata pode variar

echo "DateTime: " . (new DateTime())->modify('+1 day')->format('Y-m-d') . "\n";

echo "\n=== Limitacoes ===\n";
echo "- O operador |> requer PHP 8.4+\n";
echo "- O resultado daexpressao anterior é passado como primeiro argumento\n";
echo "- Funciona com callables (funcoes, metodos, closures)\n";
echo "- Melhora legibilidade em pipelines de dados\n";
