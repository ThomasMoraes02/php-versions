<?php
/**
 * TYPED PROPERTIES (PHP 7.4+)
 * 
 * O que são:
 * Propriedades de classe com declaração de tipo
 * Melhora a segurança de tipos do PHP
 * 
 * Tipos suportados:
 * - int, float, string, bool
 * - array, object
 * - iterable
 * - self, parent
 * - Nome de classe ou interface
 * - Tipos anuláveis com ?prefix
 */

// ============================================
// EXEMPLO BÁSICO: Propriedades tipadas
// ============================================

class User {
    public int $id;
    public string $name;
    public string $email;
    public ?string $phone = null;  // Nullable
    public array $roles = [];
    public bool $active = true;
}

$user = new User();
$user->id = 1;
$user->name = "João Silva";
$user->email = "joao@exemplo.com";
$user->phone = "11999999999";

echo "=== Propriedades Tipadas Básicas ===\n";
echo "ID: {$user->id}\n";
echo "Nome: {$user->name}\n";
echo "Email: {$user->email}\n";
echo "Phone: {$user->phone}\n";


// ============================================
// TIPOS DE CLASSES E INTERFACES
// ============================================

class Address {
    public string $street;
    public string $city;
    public string $state;
    public string $zipCode;

    public function __construct(string $street, string $city, string $state, string $zipCode) {
        $this->street = $street;
        $this->city = $city;
        $this->state = $state;
        $this->zipCode = $zipCode;
    }
}

class Person {
    public string $name;
    public Address $address;  // Tipo de classe

    public function __construct(string $name, Address $address) {
        $this->name = $name;
        $this->address = $address;
    }
}

$address = new Address("Rua Example", "São Paulo", "SP", "01000-000");
$person = new Person("Maria", $address);

echo "=== Tipo de Classe ===\n";
echo "{$person->name} mora em {$person->address->street}, {$person->address->city}\n";


// ============================================
// INTERFACES COMO TIPOS
// ============================================

interface PaymentGateway {
    public function process(float $amount): bool;
}

class PayPal implements PaymentGateway {
    public function process(float $amount): bool {
        echo "Processando R$ {$amount} via PayPal\n";
        return true;
    }
}

class Stripe implements PaymentGateway {
    public function process(float $amount): bool {
        echo "Processando R$ {$amount} via Stripe\n";
        return true;
    }
}

class Order {
    public string $product;
    public float $price;
    public PaymentGateway $payment;  // Interface como tipo

    public function __construct(string $product, float $price, PaymentGateway $payment) {
        $this->product = $product;
        $this->price = $price;
        $this->payment = $payment;
    }
}

$order = new Order("Livro PHP", 89.90, new PayPal());
$order->payment->process($order->price);


// ============================================
// SELF E PARENT
// ============================================

abstract class Animal {
    abstract public function speak(): string;
}

class Dog extends Animal {
    public function speak(): string {
        return "Au au!";
    }
}

class Cat extends Animal {
    public function speak(): string {
        return "Miau!";
    }
}

class AnimalShelter {
    /** @var Animal[] */
    public array $animals = [];

    public function addAnimal(Animal $animal): void {
        $this->animals[] = $animal;
    }

    public function getFirst(): ?Animal {
        return $this->animals[0] ?? null;
    }
}

$shelter = new AnimalShelter();
$shelter->addAnimal(new Dog());
$shelter->addAnimal(new Cat());

echo "=== self e parent ===\n";
foreach ($shelter->animals as $animal) {
    echo $animal->speak() . "\n";
}


// ============================================
// TIPOS ITERABLE
// ============================================

class Collection {
    public iterable $items;

    public function setItems(iterable $items): void {
        $this->items = $items;
    }

    public function getItems(): iterable {
        return $this->items;
    }
}

$collection = new Collection();
$collection->setItems([1, 2, 3, 4, 5]);

echo "=== Tipo Iterable ===\n";
foreach ($collection->getItems() as $item) {
    echo "$item ";
}
echo "\n";


// ============================================
// PROPRIEDADES ESTÁTICAS TIPADAS
// ============================================

class Config {
    public static string $appName = "MyApp";
    public static int $maxUsers = 100;
}

echo "=== Propriedades Estáticas ===\n";
echo Config::$appName . "\n";
echo Config::$maxUsers . "\n";


// ============================================
// TIPOS COM VALORES PADRÃO
// ============================================

class Settings {
    public string $theme = "dark";
    public int $itemsPerPage = 10;
    public bool $notifications = true;
}

$settings = new Settings();
echo "=== Valores Padrão ===\n";
echo "Theme: {$settings->theme}\n";


// ============================================
// TYPE COERCION (CONVERSÃO AUTOMÁTICA)
// ============================================

class NumberDemo {
    public int $count;
    public float $price;
}

$demo = new NumberDemo();
$demo->count = "42";      // String é convertida para int
$demo->price = "99.90";  // String é convertida para float

echo "=== Type Coercion ===\n";
echo "Count (int): {$demo->count} - tipo: " . gettype($demo->count) . "\n";
echo "Price (float): {$demo->price} - tipo: " . gettype($demo->price) . "\n";


// ============================================
// ERROS COM TIPOS ERRADOS
// ============================================

class StrictDemo {
    public string $name;
    public int $age;
}

// Isto causará TypeError em modo estrito
try {
    $demo = new StrictDemo();
    $demo->name = 123;  // TypeError: int cannot be converted to string
} catch (TypeError $e) {
    echo "=== Erro de Tipo ===\n";
    echo $e->getMessage() . "\n";
}


// ============================================
// MELHORIAS EM CONSTRUTOR - PHP 7.4 com propiedades tipadas
// ============================================

class UserProfile {
    public string $name;
    public string $email;
    public ?string $bio;
    public array $tags;

    public function __construct(
        string $name,
        string $email,
        ?string $bio = null,
        array $tags = []
    ) {
        $this->name = $name;
        $this->email = $email;
        $this->bio = $bio;
        $this->tags = $tags;
    }
}

// PHP 7.4 com propriedades tipadas
$profile = new UserProfile(
    "Carlos",
    "carlos@exemplo.com",
    "Desenvolvedor PHP",
    ["php", "laravel"]
);

echo "=== Construtor com Props Tipadas ===\n";
echo "Nome: {$profile->name}\n";
echo "Bio: {$profile->bio}\n";
print_r($profile->tags);
