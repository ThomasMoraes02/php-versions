<?php
/**
 * NULLSAFE OPERATOR (?->) (PHP 8.0+)
 * 
 * O que é:
 * Operador para acessar propriedades/métodos de objetos que podem ser null
 * Sem precisar de verificações condicionais
 * 
 * Equivalente a:
 * $result = isset($obj->prop) ? $obj->prop : null;
 * ou
 * if ($obj && $obj->prop) { ... }
 */

echo "=== Nullsafe Operator - Basico ===\n";

class User {
    public ?string $name = null;
    public ?Address $address = null;
}

class Address {
    public ?string $city = null;
    public ?Country $country = null;
}

class Country {
    public string $name = 'Brazil';
}

$user = new User();
$user->name = 'João';
$user->address = new Address();
$user->address->city = 'São Paulo';
$user->address->country = new Country();

// ANTES (PHP 7.x) - Verificações longas
$city1 = null;
if ($user !== null) {
    if ($user->address !== null) {
        if ($user->address->city !== null) {
            $city1 = $user->address->city;
        }
    }
}
echo "Com verificacoes: $city1\n";

// DEPOIS (PHP 8.0+) - Nullsafe operator
$city2 = $user?->address?->city;
echo "Com nullsafe: $city2\n";

// Quando tudo é null
$user2 = new User();
$city3 = $user2?->address?->city;
echo "Tudo null: " . var_export($city3, true) . "\n";

echo "\n=== Nullsafe com Metodos ===\n";

class Product {
    public ?string $name = null;
    
    public function getFormattedName(): ?string {
        return $this->name !== null ? strtoupper($this->name) : null;
    }
}

$product = new Product();
$product->name = 'Notebook';

// Com nullsafe para chamar método
$formatted = $product?->getFormattedName();
echo "Nome formatado: $formatted\n";

// Produto null
$product2 = null;
$formatted2 = $product2?->getFormattedName();
echo "Produto null: " . var_export($formatted2, true) . "\n";

echo "\n=== Encadeamento Completo ===\n";

class Company {
    public ?Department $department = null;
}

class Department {
    public ?Employee $manager = null;
}

class Employee {
    public ?Address $homeAddress = null;
}

$company = new Company();
$company->department = new Department();
$company->department->manager = new Employee();
$company->department->manager->homeAddress = new Address();
$company->department->manager->homeAddress->city = 'São Paulo';

// Tudo encadeado
$city = $company?->department?->manager?->homeAddress?->city;
echo "Cidade: $city\n";

echo "\n=== Nullsafe em Arrays ===\n";

class Config {
    public array $settings = [];
}

$config = new Config();
$config->settings = ['database' => ['host' => 'localhost']];

// Nullsafe não funciona com arrays diretamente
// $host = $config?->settings['database']['host']; // ERRO

// Use optional chaining com arrays
$host = $config->settings['database']['host'] ?? null;
echo "Host: $host\n";

echo "\n=== Nullsafe em Atribuicoes ===\n";

$user3 = new User();
$user3->address = new Address();

// Atribuição com nullsafe
$city4 = $user3?->address?->city;
echo "Cidade: " . var_export($city4, true) . "\n";

echo "\n=== Diferenca entre ?-> e ?? ===\n";

class Response {
    public ?string $data = null;
}

$response = new Response();
$response->data = 'some data';

// ?-> retorna null se qualquer parte for null
$result1 = $response?->data;

// ?? retorna valor default se for null
$result2 = $response->data ?? 'default';

echo "?-> : " . var_export($result1, true) . "\n";
echo "?? : $result2\n";

echo "\n=== Com Arrow Functions ===\n";

$getUserCity = fn(?User $user): ?string => $user?->address?->city;

$user4 = new User();
$user4->address = new Address();
$user4->address->city = 'Rio de Janeiro';

echo "Cidade: " . $getUserCity($user4) . "\n";
echo "Null: " . var_export($getUserCity(null), true) . "\n";

echo "\n=== Limitacoes ===\n";

// Não pode usar nullsafe em atribuição direta
// Isto dá erro:
// $user->address?->city = 'São Paulo';

// Use assim:
if ($user->address !== null) {
    $user->address->city = 'São Paulo';
}

echo "\n=== Uso com ArrayAccess ===\n";

class Collection implements ArrayAccess {
    private array $items = [];

    public function offsetExists($offset): bool {
        return isset($this->items[$offset]);
    }

    public function offsetGet($offset): mixed {
        return $this->items[$offset] ?? null;
    }

    public function offsetSet($offset, $value): void {
        $this->items[$offset] = $value;
    }

    public function offsetUnset($offset): void {
        unset($this->items[$offset]);
    }
}

$collection = new Collection();
$collection['item'] = 'value';

// ArrayAccess funciona com nullsafe
echo "Item: " . var_export($collection['item'] ?? null, true) . "\n";
