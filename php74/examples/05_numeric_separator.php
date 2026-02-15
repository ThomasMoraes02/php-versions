<?php
/**
 * NUMERIC LITERAL SEPARATOR (PHP 7.4+)
 * 
 * O que é:
 * Permite usar underscores em números literais para legibilidade
 * O interpretador ignora os underscores
 * 
 * Onde usar:
 * - Inteiros (int)
 * - Números decimais (float)
 * - Hexadecimal, octal, binário
 */

echo "=== Numeric Literal Separator ===\n";

// Exemplos de inteiros
$billion = 1000000000;
$with_separator = 1_000_000_000;

echo "Sem separator: $billion\n";
echo "Com separator: $with_separator\n";
echo "Sao iguais? " . ($billion === $with_separator ? 'Sim' : 'Nao') . "\n";

echo "\n=== Exemplos Praticos ===\n";

// Bytes
$file_size = 1024 * 1024 * 1024;
$readable = 1_073_741_824;

echo "Tamanho: $file_size bytes\n";
echo "Legivel: $readable bytes\n";

// Valor monetário
$price = 1_299_90; // Centavos
echo "Preco: " . ($price / 100) . "\n";

echo "\n=== Diferentes Bases ===\n";

// Hexadecimal
$hex = 0xFF_FF_FF;
echo "Hex: $hex\n";

// Binário
$binary = 0b1010_0101;
echo "Binario: $binary\n";

// Octal (PHP 8.1+)
// $octal = 0o77_77;
// echo "Octal: $octal\n";

echo "\n=== floats ===\n";

$pi = 3.14159_26535_89793;
echo "Pi: $pi\n";

$scientific = 1.234_567e10;
echo "Scientific: $scientific\n";

echo "\n=== Comparacoes ===\n";

$x = 1_000_000;
$y = 1000000;

var_dump($x);
var_dump($y);
var_dump($x === $y);

echo "\n=== Em Arrays ===\n";

$numbers = [
    1_000,
    2_000,
    3_000,
];

print_r($numbers);

echo "\n=== Operacoes ===\n";

$a = 1_000 + 500;
$b = 1000 + 500;
echo "1_000 + 500 = $a\n";
echo "1000 + 500 = $b\n";

echo "\n=== Bytes e Bits ===\n";

$kb = 1_024;
$mb = 1_048_576;
$gb = 1_073_741_824;

echo "1 KB = $kb bytes\n";
echo "1 MB = $mb bytes\n";
echo "1 GB = $gb bytes\n";
