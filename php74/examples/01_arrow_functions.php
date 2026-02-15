<?php
/**
 * ARROW FUNCTIONS (PHP 7.4+)
 * 
 * O que são:
 * Funções anônimas com sintaxe curta (short closures)
 * Introduzidas no PHP 7.4 para simplificar código
 * 
 * Características:
 * - Sintaxe: fn(params) => expressao
 * - Captura automática de variáveis do escopo pai (por valor)
 * - Não precisa usar 'use' para variáveis externas
 * - Apenas uma expressão (return implícito)
 * - Não pode ter void return type
 */

// ============================================
// EXEMPLO BÁSICO: Comparando com closures tradicionais
// ============================================

$numbers = [1, 2, 3, 4, 5];

// ANTES (PHP 7.3 ou anterior) - Closure tradicional
$squared_old = array_map(function($n) {
    return $n * $n;
}, $numbers);

// DEPOIS (PHP 7.4+) - Arrow function
$squared_new = array_map(fn($n) => $n * $n, $numbers);

echo "=== Arrow Function Básica ===\n";
print_r($squared_new);


// ============================================
// CARACTERÍSTICA 1: Captura automática de variáveis
// ============================================

$factor = 10;

$numbers = [1, 2, 3, 4];

// Com closure tradicional - precisa de 'use'
$old_style = array_map(function($n) use ($factor) {
    return $n * $factor;
}, $numbers);

// Com arrow function - captura automática
$new_style = array_map(fn($n) => $n * $factor, $numbers);

echo "=== Captura Automática de Variáveis ===\n";
print_r($new_style);


// ============================================
// CARACTERÍSTICA 2: Arrow functions aninhadas
// ============================================

$z = 5;

// Arrow function retornando outra arrow function
$fn = fn($x) => fn($y) => $x * $y + $z;

echo "=== Arrow Functions Aninhadas ===\n";
$result = $fn(5)(10); // 5 * 10 + 5 = 55
echo "fn(5)(10) = $result\n";


// ============================================
// CARACTERÍSTICA 3: Suporte a tipos
// ============================================

// Com tipos nos parâmetros e retorno
$doublestr = fn(int $n): int => $n * 2;

echo "=== Com Tipos ===\n";
echo "double(10) = " . $doublestr(10) . "\n";

// Tipo array
$first = fn(array $arr): int => $arr[0] ?? 0;

echo "first([5,10,15]) = " . $first([5, 10, 15]) . "\n";


// ============================================
// CARACTERÍSTICA 4: Parâmetros por referência
// ============================================

$value = 1;

// Por referência (&$x)
$increment = fn(&$x) => $x++;
$increment($value);

echo "=== Por Referência ===\n";
echo "After increment: $value\n";

// Retornando por referência
$getRef = fn&($arr) => $arr[0];


// ============================================
// CARACTERÍSTICA 5: Variadic (parâmetros variáveis)
// ============================================

$sum = fn(...$nums) => array_sum($nums);

echo "=== Variadic ===\n";
echo "sum(1,2,3,4,5) = " . $sum(1, 2, 3, 4, 5) . "\n";


// ============================================
// CARACTERÍSTICA 6: Arrow functions com arrays
// ============================================

$products = [
    ['name' => 'Mouse', 'price' => 150],
    ['name' => 'Teclado', 'price' => 300],
    ['name' => 'Monitor', 'price' => 1200],
];

// Ordenar por preço
usort($products, fn($a, $b) => $a['price'] <=> $b['price']);

echo "=== Ordenação com Arrow Function ===\n";
foreach ($products as $p) {
    echo "{$p['name']}: R\$ {$p['price']}\n";
}


// ============================================
// CARACTERÍSTICA 7: filter e reduce
// ============================================

$numbers = range(1, 10);

// Filter - números pares
$evens = array_filter($numbers, fn($n) => $n % 2 === 0);

// Reduce - soma
$sum = array_reduce($numbers, fn($carry, $n) => $carry + $n);

echo "=== Filter e Reduce ===\n";
echo "Pares: " . implode(', ', $evens) . "\n";
echo "Soma: $sum\n";


// ============================================
// LIMITAÇÕES IMPORTANTES
// ============================================

echo "=== Limitações ===\n";

// Não pode modificar variáveis externas (por valor)
$x = 1;
$fn = fn() => $x++; // Não funciona - não modifica $x
$fn();
echo "x after fn(): $x (não mudou)\n";

// Não pode ter múltiplas expressões
// Isto dá ERRO:
// $fn = fn($x) => { $y = $x * 2; return $y; };

// Não pode ter void return type
// Isto dá ERRO:
// $fn = fn($x): void => print($x);


// ============================================
// USO PRÁTICO COM COLEÇÕES
// ============================================

class User {
    public $name;

    public $age;

    public $roles = [];

    public function __construct(
        string $name,
        int $age,
        array $roles = []
    ) {}
}

$users = [
    new User('João', 25, ['admin']),
    new User('Maria', 30, ['user', 'editor']),
    new User('Pedro', 25, ['user']),
];

// Extrair nomes
$names = array_map(fn(User $u) => $u->name, $users);
echo "=== Nomes dos Usuários ===\n";
print_r($names);

// Filtrar usuários com mais de 25 anos
$adults = array_filter($users, fn(User $u) => $u->age > 25);
echo "=== Usuários maiores de 25 ===\n";
echo count($adults) . " encontrados\n";

// Verificar se algum é admin
$hasAdmin = array_reduce($users, fn($carry, User $u) => $carry || in_array('admin', $u->roles), false);
echo "=== Tem Admin? ===\n";
echo $hasAdmin ? "Sim\n" : "Não\n";
