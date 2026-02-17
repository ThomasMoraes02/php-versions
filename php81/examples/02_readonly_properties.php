<?php
/**
 * READONLY PROPERTIES (PHP 8.1+)
 * 
 * O que são:
 * Propriedades que podem ser definidas apenas uma vez durante a construção
 * do objeto e não podem ser alteradas depois
 * 
 * Vantagens:
 * - Imutabilidade de objetos
 * - Segurança em objetos de valor (Value Objects)
 * - Previne modificações acidentais de estado
 * - Melhor performance (sem setter)
 */

echo "=== Readonly Properties - Basico ===\n";

class User {
    public function __construct(
        public readonly string $name,
        public readonly string $email,
        public readonly ?string $phone = null
    ) {}
}

$user = new User('João', 'joao@email.com', '11999999999');
echo "Nome: {$user->name}\n";
echo "Email: {$user->email}\n";

// Não é possível modificar - isto dá erro:
// $user->name = 'Maria';

echo "\n=== Readonly com inicializacao tardia ===\n";

// PHP 8.1 permite readonly sem inicializar no construtor
// desde que seja inicializada uma única vez

class Config {
    public readonly string $debugMode;
    public readonly string $environment;

    public function __construct(string $env) {
        $this->environment = $env;
        $this->debugMode = $env === 'development' ? 'true' : 'false';
    }
}

$config = new Config('production');
echo "Ambiente: {$config->environment}\n";
echo "Debug: {$config->debugMode}\n";

echo "\n=== Readonly com Heranca ===\n";

class Person {
    public function __construct(
        public readonly string $name,
        public readonly DateTime $bornAt
    ) {}
}

class Employee extends Person {
    public function __construct(
        string $name,
        DateTime $bornAt,
        public readonly string $department
    ) {
        parent::__construct($name, $bornAt);
    }
}

$employee = new Employee(
    'Maria',
    new DateTime('1990-05-15'),
    'Engineering'
);

echo "Nome: {$employee->name}\n";
echo "Departamento: {$employee->department}\n";
echo "Nascimento: {$employee->bornAt->format('Y-m-d')}\n";

echo "\n=== Readonly em Value Objects ===\n";

readonly class Money {
    public function __construct(
        public float $amount,
        public string $currency = 'BRL'
    ) {}

    public function add(Money $other): Money {
        if ($other->currency !== $this->currency) {
            throw new InvalidArgumentException('Moedas diferentes');
        }
        return new Money($this->amount + $other->amount, $this->currency);
    }

    public function format(): string {
        return number_format($this->amount, 2, ',', '.') . ' ' . $this->currency;
    }
}

$salary = new Money(5000.00);
$bonus = new Money(1000.00);
$total = $salary->add($bonus);

echo "Salario: {$salary->format()}\n";
echo "Bonus: {$bonus->format()}\n";
echo "Total: {$total->format()}\n";

echo "\n=== Readonly - Limitacoes ===\n";

// Propriedades readonly:
// - Não podem ter valor padrão se também forem type-hinted e non-nullable
// - Não podem usar dynamic properties
// - Não podem ser incrementadas/decrementadas ($obj->counter++)

echo "Readonly previne modificacoes apos a construcao\n";
echo "Excelente para DTOs e Value Objects\n";
