<?php
/**
 * SPREAD OPERATOR IN ARRAYS (PHP 7.4+)
 * 
 * O que é:
 * Permite desempacotar arrays dentro de outros arrays
 * Sintaxe: ...$array
 */

echo "=== Spread Operator Basico ===\n";

$parts = [2, 3, 4];
$combined = [1, ...$parts, 5];

print_r($combined);

echo "\n=== Multiplos Arrays ===\n";

$arrayA = [1, 2, 3];
$arrayB = [4, 5, 6];

$merged = [...$arrayA, ...$arrayB];
print_r($merged);

echo "\n=== Arrays Associativos ===\n";

$defaults = ['host' => 'localhost', 'port' => 3306];
$config = ['database' => 'myapp', ...$defaults];

print_r($config);

echo "\n=== Spread em Funcoes (PHP 5.6+) ===\n";

function greet(string $greeting, string $name) {
    return "$greeting, $name!";
}

$args = ['Hello', 'World'];
$result = greet(...$args);
echo "$result\n";

echo "\n=== Com Generators ===\n";

function numberGenerator(int $start, int $end): Generator {
    for ($i = $start; $i <= $end; $i++) {
        yield $i;
    }
}

$gen = numberGenerator(1, 5);
$arrayFromGen = [...$gen];
print_r($arrayFromGen);

echo "\n=== array_merge vs Spread ===\n";

$arr1 = [1, 2, 3];
$arr2 = [4, 5, 6];

$merge = array_merge($arr1, $arr2);
$spread = [...$arr1, ...$arr2];

echo "array_merge: ";
print_r($merge);
echo "spread: ";
print_r($spread);

echo "\n=== array_merge SEM argumentos (PHP 7.4+) ===\n";

$empty = array_merge();
echo "array_merge() vazio: ";
print_r($empty);

$arrays = [[1, 2], [], [3, 4, 5]];
$merged = array_merge(...$arrays);
print_r($merged);

echo "\n=== Configuracoes Mescladas ===\n";

$defaultOptions = ['debug' => false, 'timeout' => 30, 'retries' => 3];
$userOptions = ['debug' => true, 'timeout' => 60];

$options = [...$defaultOptions, ...$userOptions];
print_r($options);

echo "\n=== Copia de Array ===\n";

$original = [1, 2, 3];
$copy = [...$original];
$copy[] = 4;

echo "original: ";
print_r($original);
echo "copy: ";
print_r($copy);
