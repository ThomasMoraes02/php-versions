<?php
/**
 * FIRST-CALLABLE CALLABLE SYNTAX (PHP 8.1+)
 * 
 * O que é:
 * Permite criar closures a partir de métodos de classe usando
 * a sintaxe [...ClassName::class, 'methodName']
 * 
 * Antes (PHP 7.1+):
 * $fn = Closure::fromCallable([$obj, 'method']);
 * 
 * Depois (PHP 8.1+):
 * $fn = [$obj, 'method'](...);
 * $fn = [User::class, 'create'](...);
 * 
 * Vantagens:
 * - Sintaxe mais limpa e consistente
 * - Funciona com métodos estáticos e de instância
 * - Mais legível para callbacks
 */

echo "=== First-class Callable - Basico ===\n";

class Math {
    public function sum(int $a, int $b): int {
        return $a + $b;
    }

    public static function multiply(int $a, int $b): int {
        return $a * $b;
    }
}

$math = new Math();

// Closure a partir de método de instância
$sum = [$math, 'sum'](10, 5);
echo "Soma: $sum\n";

// Closure a partir de método estático
$multiply = [Math::class, 'multiply'](10, 5);
echo "Multiplicacao: $multiply\n";

echo "\n=== Com funcoes de array ===\n";

$numbers = [1, 2, 3, 4, 5];

// Método de instância como callback
class ArrayHelper {
    public function double(int $n): int {
        return $n * 2;
    }
}

$helper = new ArrayHelper();
$doubled = array_map([$helper, 'double'], $numbers);
print_r($doubled);

echo "\n=== Com funcoes de ordenacao ===\n";

class User {
    public function __construct(
        public string $name,
        public int $age
    ) {}
}

$users = [
    new User('Ana', 30),
    new User('Carlos', 25),
    new User('Bruno', 35),
];

// Usando método de instância para ordenação
usort($users, [$users[0], 'compareAge']);

// Helper para comparar idades
class UserComparator {
    public function compareAge(User $a, User $b): int {
        return $a->age <=> $b->age;
    }
}

$comparator = new UserComparator();
$sortedUsers = [
    new User('Ana', 30),
    new User('Carlos', 25),
    new User('Bruno', 35),
];

usort($sortedUsers, [$comparator, 'compareAge']);

echo "Usuarios ordenados por idade:\n";
foreach ($sortedUsers as $user) {
    echo "  {$user->name}: {$user->age} anos\n";
}

echo "\n=== Com reflection ===\n";

class Service {
    public function process(string $data): string {
        return strtoupper($data);
    }
}

$service = new Service();
$method = 'process';

$callable = [$service, $method];
$result = $callable('hello world');
echo "Resultado: $result\n";

echo "\n=== Limitacoes ===\n";

// Não funciona com métodos protegidos ou privados sem Reflection
// Para isso, precisa usar Closure::fromCallable()

echo "First-class callable funciona com metodos publicos\n";
