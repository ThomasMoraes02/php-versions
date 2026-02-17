<?php
/**
 * READONLY AMENDMENTS - CLONING (PHP 8.3+)
 * 
 * O que são:
 * PHP 8.1 introduziu readonly properties, mas havia uma limitação:
 * não era possível criar uma cópia (clone) de um objeto readonly
 * com apenas algumas propriedades alteradas.
 * 
 * O que mudou no PHP 8.3:
 * - Agora é possível usar a expressão clone em objetos readonly
 * - Pode criar um clone e modificar propriedades em uma expressão
 * - Sintaxe: (clone $obj)->property = value; (RETORNA o clone modificado)
 * 
 * Antes (PHP 8.2):
 * - Clone mantinha todas as propriedades exatamente iguais
 * - Não havia como "copiar e modificar" em uma linha
 * 
 * Depois (PHP 8.3+):
 * - Clone expression retorna um clone
 * - Pode modificar propriedades na mesma expressão
 */

echo "=== Readonly Cloning - Basico ===\n";

class User {
    public function __construct(
        public string $name,
        public string $email,
        public readonly int $age
    ) {}
}

$user = new User('João', 'joao@email.com', 30);

// Clone simples (funciona em PHP 8.1+)
$clone = clone $user;
echo "Clone name: {$clone->name}\n";

// Clone com modificacao (PHP 8.3+)
// A expressao (clone $obj)->prop = valor retorna o clone modificado
$clone2 = (clone $user);
$clone2->name = 'Maria';
echo "Clone2 name: {$clone2->name}\n";
echo "Original inalterado: {$user->name}\n";

echo "\n=== Clone com modificacao em metodo ===\n";

class Config {
    public function __construct(
        public string $host,
        public int $port,
        public string $database,
        public bool $ssl = false
    ) {}

    public function with(array $changes): static {
        $clone = clone $this;
        foreach ($changes as $key => $value) {
            $clone->$key = $value;
        }
        return $clone;
    }
}

$prod = new Config('prod.db.com', 5432, 'myapp', true);
$dev = $prod->with(['host' => 'localhost', 'port' => 3306]);

echo "Prod: {$prod->host}:{$prod->port}\n";
echo "Dev: {$dev->host}:{$dev->port}\n";

echo "\n=== Clone em chain ===\n";

class Money {
    public function __construct(
        public float $amount,
        public string $currency = 'BRL'
    ) {}

    public function add(float $amount): static {
        $clone = clone $this;
        $clone->amount += $amount;
        return $clone;
    }

    public function convert(string $currency): static {
        $clone = clone $this;
        $clone->currency = $currency;
        return $clone;
    }
}

$salary = new Money(5000);
$bonus = $salary->add(1000);
$bonusInDollars = $bonus->convert('USD');

echo "Salario: {$salary->amount} {$salary->currency}\n";
echo "Bonus: {$bonus->amount} {$bonus->currency}\n";
echo "Bonus USD: {$bonusInDollars->amount} {$bonusInDollars->currency}\n";

echo "\n=== Clone expression (PHP 8.3) ===\n";

// Expressão de clone direta
$original = new User('Ana', 'ana@email.com', 25);
$copy = clone $original;

echo "Original: {$original->name}\n";
echo "Copy: {$copy->name}\n";

// Modificando o clone não afeta o original
$copy->name = 'Novo Nome';
echo "Original permanece: {$original->name}\n";

echo "\n=== Clone com metodo estatico ===\n";

class Entity {
    public function __construct(
        public int $id,
        public string $name,
        public DateTime $createdAt
    ) {}

    public function withName(string $name): static {
        $clone = clone $this;
        $clone->name = $name;
        return $clone;
    }

    public function withId(int $id): static {
        $clone = clone $this;
        $clone->id = $id;
        return $clone;
    }
}

$entity = new Entity(1, 'Original', new DateTime());
$renamed = $entity->withName('Renamed');
$newId = $entity->withId(999);

echo "Original: {$entity->name} (ID: {$entity->id})\n";
echo "Renamed: {$renamed->name} (ID: {$renamed->id})\n";
echo "New ID: {$newId->name} (ID: {$newId->id})\n";

echo "\n=== Casos de uso pratico ===\n";

// Builder pattern com clone
class HttpRequest {
    public function __construct(
        public string $method = 'GET',
        public string $url = '',
        public array $headers = [],
        public ?string $body = null
    ) {}

    public function withMethod(string $method): static {
        $clone = clone $this;
        $clone->method = $method;
        return $clone;
    }

    public function withUrl(string $url): static {
        $clone = clone $this;
        $clone->url = $url;
        return $clone;
    }

    public function withHeader(string $key, string $value): static {
        $clone = clone $this;
        $clone->headers[$key] = $value;
        return $clone;
    }

    public function withBody(string $body): static {
        $clone = clone $this;
        $clone->body = $body;
        return $clone;
    }
}

$request = new HttpRequest();
$postRequest = $request
    ->withMethod('POST')
    ->withUrl('https://api.example.com/users')
    ->withHeader('Content-Type', 'application/json')
    ->withBody('{"name": "John"}');

echo "Metodo: {$postRequest->method}\n";
echo "URL: {$postRequest->url}\n";
echo "Headers: ";
print_r($postRequest->headers);

echo "\n=== Readonly com clone (PHP 8.3+) ===\n";

// PHP 8.3 permite clone de classes readonly
readonly class ImmutableUser {
    public function __construct(
        public string $name,
        public string $email
    ) {}

    public function withEmail(string $email): static {
        // Clone e modificação funcionam em PHP 8.3+
        $clone = clone $this;
        $clone->email = $email;
        return $clone;
    }
}

$immutable = new ImmutableUser('João', 'joao@old.com');
$updated = $immutable->withEmail('joao@new.com');

echo "Original email: {$immutable->email}\n";
echo "Novo email: {$updated->email}\n";

echo "\n=== Limitacoes ===\n";
echo "- Clone expression: clone mantem as propriedades originais\n";
echo "- Para modificar, use metodos with() ou atribuicao manual\n";
echo "- PHP 8.3 permite clone em classes readonly\n";
echo "- Útil para immutable objects e builder patterns\n";
