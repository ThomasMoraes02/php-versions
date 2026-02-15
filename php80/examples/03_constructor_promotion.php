<?php
/**
 * CONSTRUCTOR PROPERTY PROMOTION (PHP 8.0+)
 * 
 * O que é:
 * Sintaxe reduzida para definir e inicializar propriedades diretamente no construtor
 * 
 * Antes (PHP 7.4 e anteriores):
 * class Point {
 *     public float $x;
 *     public float $y;
 *     public function __construct(float $x, float $y) {
 *         $this->x = $x;
 *         $this->y = $y;
 *     }
 * }
 * 
 * Depois (PHP 8.0+):
 * class Point {
 *     public function __construct(
 *         public float $x,
 *         public float $y
 *     ) {}
 * }
 */

echo "=== Constructor Property Promotion - Basico ===\n";

class Point {
    public function __construct(
        public float $x = 0.0,
        public float $y = 0.0
    ) {}
}

$point = new Point(10.5, 20.5);
echo "X: {$point->x}\n";
echo "Y: {$point->y}\n";

echo "\n=== Com Tipos e Valores Padrao ===\n";

class User {
    public function __construct(
        public string $name,
        public string $email,
        public ?string $phone = null,
        public bool $active = true,
        public array $roles = ['user']
    ) {}
}

$user = new User('João', 'joao@email.com', roles: ['admin']);
echo "Nome: {$user->name}\n";
echo "Email: {$user->email}\n";
echo "Ativo: " . ($user->active ? 'Sim' : 'Nao') . "\n";
print_r($user->roles);

echo "\n=== Com Visibilidade Diferente ===\n";

class Config {
    public function __construct(
        public string $appName,
        private string $apiKey,
        protected string $database
    ) {}

    public function getApiKey(): string {
        return $this->apiKey;
    }
}

$config = new Config('MyApp', 'secret-key', 'mysql:host=localhost');

echo "App: {$config->appName}\n";
echo "API Key: {$config->getApiKey()}\n";

echo "\n=== Combinando com Types Avancados ===\n";

class Response {
    public function __construct(
        public int $statusCode = 200,
        public string $message = 'OK',
        public ?array $data = null,
        public array $headers = []
    ) {}
}

$response = new Response(
    statusCode: 201,
    message: 'Created',
    data: ['id' => 1, 'name' => 'Test']
);

echo "Status: {$response->statusCode}\n";
echo "Message: {$response->message}\n";
print_r($response->data);

echo "\n=== Com Interfaces e Heranca ===\n";

interface NamedEntity {
    public function getName(): string;
}

class Person implements NamedEntity {
    public function __construct(
        public string $name,
        public string $surname
    ) {}

    public function getName(): string {
        return "{$this->name} {$this->surname}";
    }
}

$person = new Person('John', 'Doe');
echo $person->getName() . "\n";

echo "\n=== Com Heranca ===\n";

class Animal {
    public function __construct(
        public string $name,
        public string $species
    ) {}
}

class Dog extends Animal {
    public function __construct(
        string $name,
        public string $breed
    ) {
        parent::__construct($name, 'Canis familiaris');
    }
}

$dog = new Dog('Rex', 'German Shepherd');
echo "Nome: {$dog->name}\n";
echo "Especie: {$dog->species}\n";
echo "Raca: {$dog->breed}\n";

echo "\n=== Com Traits ===\n";

trait Timestampable {
    public function __construct(
        public DateTimeInterface $createdAt = new DateTime(),
        public ?DateTimeInterface $updatedAt = null
    ) {}
}

class Article {
    use Timestampable;

    public function __construct(
        public string $title,
        public string $content,
        DateTimeInterface $createdAt = new DateTime()
    ) {
        $this->createdAt = $createdAt;
    }
}

$article = new Article('PHP 8.0', 'Conteudo sobre PHP 8.0');
echo "Titulo: {$article->title}\n";
echo "Criado em: {$article->createdAt->format('Y-m-d H:i:s')}\n";

echo "\n=== Value Objects (DTOs) ===\n";

class Money {
    public function __construct(
        public float $amount,
        public string $currency = 'BRL'
    ) {}

    public function format(): string {
        return number_format($this->amount, 2, ',', '.') . " {$this->currency}";
    }
}

$price = new Money(99.90, 'BRL');
echo "Preco: {$price->format()}\n";

echo "\n=== Com Static Factory Methods ===\n";

class Coordinate {
    public function __construct(
        public float $latitude,
        public float $longitude
    ) {}

    public static function fromDegrees(float $lat, float $lon): self {
        return new self($lat, $lon);
    }

    public static function fromRadians(float $lat, float $lon): self {
        return new self(rad2deg($lat), rad2deg($lon));
    }
}

$coord1 = Coordinate::fromDegrees(-23.5505, -46.6333);
$coord2 = Coordinate::fromRadians(-0.4104, -0.0814);

echo "SP: {$coord1->latitude}, {$coord1->longitude}\n";

echo "\n=== Limitacoes ===\n";

// Promoted properties não podem ser static
// Nao funciona:
// class Exemplo {
//     public function __construct(public static string $name) {}
// }

// Promoted properties com abstract nao funcionam em classes concretas
// Nao funciona:
// class Exemplo {
//     public function __construct(abstract public string $name) {}
// }

// Parametros variadic nao podem ser promovidos
// Nao funciona:
// class Exemplo {
//     public function __construct(public string ...$names) {}
// }
