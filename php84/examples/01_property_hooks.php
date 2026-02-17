<?php
/**
 * PROPERTY HOOKS (PHP 8.4+)
 * 
 * O que são:
 * Permitem definir getters e setters diretamente na declaração da propriedade
 * sem precisar criar métodos separados
 * 
 * Antes (PHP 8.3 e anteriores):
 * - Precisava criar métodos getProperty() e setProperty()
 * - Mais código boilerplate
 * 
 * Depois (PHP 8.4+):
 * - Sintaxe concisa diretamente na propriedade
 * - Suporta validação, transformação, etc.
 * 
 * Casos de uso:
 * - Validação em setters
 * - Computação em getters
 * - Encapsulamento automático
 */

echo "=== Property Hooks - Basico ===\n";

class User {
    public function __construct(
        public string $name,
        public string $email
    ) {}

    // Getter hook
    public string $displayName {
        // Getter: calcula o valor quando lido
        get => strtoupper($this->name);
    }
}

$user = new User('João', 'joao@email.com');
echo "Name: {$user->name}\n";
echo "DisplayName: {$user->displayName}\n";

echo "\n=== Hooks com setter ===\n";

class Product {
    public function __construct(
        public string $name,
        public float $price
    ) {}

    // Setter hook com validação
    public float $discountedPrice {
        get => $this->price;
        set {
            if ($value < 0) {
                throw new InvalidArgumentException('Desconto nao pode ser negativo');
            }
            $this->price = $value;
        }
    }
}

$product = new Product('Notebook', 3000);
echo "Preco: {$product->price}\n";

$product->discountedPrice = 2500;
echo "Preco com desconto: {$product->discountedPrice}\n";

echo "\n=== Hooks com logica condicional ===\n";

class Account {
    public function __construct(
        public int $balance = 0
    ) {}

    public int $balanceWithFee {
        get {
            if ($this->balance > 1000) {
                return $this->balance - 10;
            }
            return $this->balance;
        }
        set {
            if ($value < 0) {
                throw new InvalidArgumentException('Saldo nao pode ser negativo');
            }
            $this->balance = $value;
        }
    }
}

$account = new Account(500);
echo "Saldo (sem taxa): {$account->balanceWithFee}\n";

$account->balance = 2000;
echo "Saldo (com taxa): {$account->balanceWithFee}\n";

echo "\n=== Hooks com backed property ===\n";

class Entity {
    private int $id = 0;

    public int $idValue {
        get => $this->id;
        set(int $value) {
            if ($value < 0) {
                throw new InvalidArgumentException('ID nao pode ser negativo');
            }
            $this->id = $value;
        }
    }
}

$entity = new Entity();
$entity->idValue = 42;
echo "ID: {$entity->idValue}\n";

echo "\n=== Hookssomente getter (computed property) ===\n";

class Circle {
    public function __construct(
        public float $radius
    ) {}

    // Propriedade calculada (read-only)
    public float $area {
        get => pi() * $this->radius ** 2;
    }

    public float $circumference {
        get => 2 * pi() * $this->radius;
    }
}

$circle = new Circle(5);
echo "Area: " . number_format($circle->area, 2) . "\n";
echo "Circunferencia: " . number_format($circle->circumference, 2) . "\n";

echo "\n=== Hooks com inicializacao ===\n";

class Config {
    public string $env {
        get => $this->_env ?? 'development';
        set => $this->_env = $value;
    }

    private string $_env = '';
}

$config = new Config();
echo "Env padrao: {$config->env}\n";

$config->env = 'production';
echo "Env definido: {$config->env}\n";

echo "\n=== Hooks com interfaces ===\n";

interface NamedEntity {
    public string $fullName { get; }
}

class Person implements NamedEntity {
    public function __construct(
        public string $firstName,
        public string $lastName
    ) {}

    public string $fullName {
        get => "{$this->firstName} {$this->lastName}";
    }
}

$person = new Person('John', 'Doe');
echo "Nome completo: {$person->fullName}\n";

echo "\n=== Casos de uso pratico ===\n";

// Validacao de email
class User2 {
    public string $email {
        get => $this->_email;
        set(string $value) {
            if (!filter_var($value, FILTER_VALIDATE_EMAIL)) {
                throw new InvalidArgumentException('Email invalido');
            }
            $this->_email = $value;
        }
    }

    private string $_email = '';
}

try {
    $user = new User2();
    $user->email = 'invalid';
} catch (InvalidArgumentException $e) {
    echo "Erro: {$e->getMessage()}\n";
}

$user2 = new User2();
$user2->email = 'valid@email.com';
echo "Email valido: {$user2->email}\n";

// Cache de valor calculado
class Report {
    private ?array $_cachedData = null;

    public array $data {
        get {
            if ($this->_cachedData === null) {
                echo "Gerando dados...\n";
                $this->_cachedData = ['items' => range(1, 100)];
            }
            return $this->_cachedData;
        }
    }
}

$report = new Report();
echo "Primeiro acesso: ";
print_r($report->data);
echo "Segundo acesso (em cache): ";
print_r($report->data);

echo "\n=== Limitacoes ===\n";
echo "- Hooks nao podem ter parametros extras\n";
echo "- Podem ser used com constructor promotion\n";
echo "- Nao funcionam com static properties\n";
echo "- Excelente para encapsulamento e validacao\n";
