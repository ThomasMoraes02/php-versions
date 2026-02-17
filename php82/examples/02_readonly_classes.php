<?php
/**
 * READONLY CLASSES (PHP 8.2+)
 * 
 * O que são:
 * Classes declaradas como readonly fazem TODAS as suas propriedades
 * automaticamente readonly, sem precisar declarar cada uma
 * 
 * Vantagens:
 * - Sintaxe mais concisa
 * - Garante que toda a classe é imutável
 * - Todas as propriedades devem ser inicializadas no construtor
 * - Não pode ter propriedades dinâmicas
 */

echo "=== Readonly Classes - Basico ===\n";

// Classe inteira readonly
readonly class User {
    public function __construct(
        public string $name,
        public string $email,
        public int $age
    ) {}
}

$user = new User('João', 'joao@email.com', 30);
echo "Nome: {$user->name}\n";
echo "Email: {$user->email}\n";

// Não é possível modificar propriedades
// $user->name = 'Maria'; // ERRO!

echo "\n=== Readonly class com metodos ===\n";

readonly class Money {
    public function __construct(
        public float $amount,
        public string $currency = 'BRL'
    ) {}

    // Métodos podem retornar novos objetos
    public function add(Money $other): Money {
        if ($other->currency !== $this->currency) {
            throw new InvalidArgumentException('Moedas diferentes');
        }
        return new Money($this->amount + $other->amount, $this->currency);
    }

    public function format(): string {
        return number_format($this->amount, 2, ',', '.') . ' ' . $this->currency;
    }

    // Métodos podem ter parâmetros
    public function multiply(float $factor): Money {
        return new Money($this->amount * $factor, $this->currency);
    }
}

$salary = new Money(5000);
$bonus = new Money(1000);
$total = $salary->add($bonus);

echo "Salário: {$salary->format()}\n";
echo "Bônus: {$bonus->format()}\n";
echo "Total: {$total->format()}\n";
echo "Dobro: {$salary->multiply(2)->format()}\n";

echo "\n=== Readonly com heranca ===\n";

readonly class Person {
    public function __construct(
        public string $name,
        public DateTime $bornAt
    ) {}

    public function getAge(): int {
        return (int)((time() - $this->bornAt->getTimestamp()) / (365.25 * 24 * 60 * 60));
    }
}

// Classes filhas de readonly também devem ser readonly
readonly class Employee extends Person {
    public function __construct(
        string $name,
        DateTime $bornAt,
        public string $department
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
echo "Idade: {$employee->getAge()} anos\n";

echo "\n=== Readonly com interfaces ===\n";

interface Identifiable {
    public function getId(): int;
}

class IdGenerator {
    private static int $nextId = 1;
    
    public static function next(): int {
        return self::$nextId++;
    }
}

readonly class User2 implements Identifiable {
    public function __construct(
        public string $name,
        public string $email,
        public int $id
    ) {}

    public static function create(string $name, string $email): self {
        return new self($name, $email, IdGenerator::next());
    }

    public function getId(): int {
        return $this->id;
    }
}

$user = User2::create('João', 'joao@email.com');
echo "ID: {$user->getId()}\n";

echo "\n=== Readonly com DTOs ===\n";

// Data Transfer Objects perfeitos para readonly classes
readonly class CreateUserRequest {
    public function __construct(
        public string $name,
        public string $email,
        public ?string $phone = null,
        public array $roles = ['user']
    ) {}

    public function toArray(): array {
        return [
            'name' => $this->name,
            'email' => $this->email,
            'phone' => $this->phone,
            'roles' => $this->roles
        ];
    }
}

$request = new CreateUserRequest(
    name: 'Ana',
    email: 'ana@email.com',
    roles: ['admin', 'moderator']
);

print_r($request->toArray());

echo "\n=== Readonly - Limitacoes ===\n";

// Não pode ter propriedades dinâmicas
// readonly class Dynamic {
// }
// $dynamic->newProperty = 'value'; // ERRO em PHP 8.2+

// Não pode usar #AllowDynamicProperties
// readonly class Foo {}

// Todas as propriedades devem ser typed
// readonly class Invalid { 
//     public $untyped; // ERRO!
// }

echo "Readonly classes garantem immutabilidade completa\n";
echo "Ideal para Value Objects e DTOs\n";
