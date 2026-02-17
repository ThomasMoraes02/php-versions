<?php
/**
 * DNF TYPES - DISCRIMINATED NORMALIZATION FORM (PHP 8.2+)
 * 
 * O que são:
 * Permitem combinar Union Types e Intersection Types de forma
 * que seja possível especificar múltiplas alternativas onde
 * cada uma pode ser uma interseção de tipos
 * 
 * Sintaxe:
 * (Type1&Interface1)|(Type2&Interface2)
 * 
 * Antes (PHP 8.1):
 * Não era possível combinar unions e intersections
 * 
 * Depois (PHP 8.2+):
 * Permite tipos mais expressivos e precisos
 * 
 * Casos de uso:
 * - Tipos de retorno que podem ser diferentes "shapes"
 * - Parâmetros que aceitam múltiplos tipos com interfaces específicas
 * 
 * Nota: DNF Types requer parênteses ao redor de interseções
 */

echo "=== DNF Types - Basico ===\n";

interface Serializable {
    public function serialize(): string;
}

class IntValue implements Serializable {
    public function __construct(public int $value) {}
    public function serialize(): string {
        return (string)$this->value;
    }
}

class FloatValue implements Serializable {
    public function __construct(public float $value) {}
    public function serialize(): string {
        return (string)$this->value;
    }
}

// DNF: (IntValue&Serializable)|(FloatValue&Serializable)
// Cada interseção deve estar entre parênteses
function serializeValue((IntValue&Serializable)|(FloatValue&Serializable) $value): string {
    return $value->serialize();
}

$intVal = new IntValue(42);
$floatVal = new FloatValue(3.14);

echo serializeValue($intVal) . "\n";
echo serializeValue($floatVal) . "\n";

echo "\n=== DNF com classes e interfaces ===\n";

class User {
    public function __construct(public string $name) {}
}

class Admin extends User implements Serializable {
    public function serialize(): string {
        return json_encode(['name' => $this->name, 'role' => 'admin']);
    }
}

// User OU (Admin&Serializable)
function exportUser(User|(Admin&Serializable) $user): string {
    if ($user instanceof Serializable) {
        return $user->serialize();
    }
    return json_encode(['name' => $user->name]);
}

$user = new User('João');
$admin = new Admin('Maria');

echo exportUser($user) . "\n";
echo exportUser($admin) . "\n";

echo "\n=== DNF em parametros ===\n";

interface Fetchable {
    public function fetch(): array;
}

class Database implements Fetchable {
    public function fetch(): array {
        return ['from' => 'database'];
    }
}

class ApiClient implements Fetchable {
    public function fetch(): array {
        return ['from' => 'api'];
    }
}

class Cache {
    public function get(string $key): mixed {
        return null;
    }
}

// Cache OU (Database&Fetchable) OU (ApiClient&Fetchable)
function getData(Cache|(Database&Fetchable)|(ApiClient&Fetchable) $source): array {
    if ($source instanceof Fetchable) {
        return $source->fetch();
    }
    return ['from' => 'cache'];
}

$cache = new Cache();
print_r(getData($cache));
print_r(getData(new Database()));

echo "\n=== DNF com tipos nulos ===\n";

function maybeSerialize((Admin&Serializable)|null $admin): string {
    if ($admin === null) {
        return 'null';
    }
    return $admin->serialize();
}

echo maybeSerialize(null) . "\n";
echo maybeSerialize(new Admin('Test')) . "\n";

echo "\n=== DNF em retorno de funcao ===\n";

interface Arrayable {
    public function toArray(): array;
}

class Collection implements Arrayable {
    public function toArray(): array {
        return ['collection' => true];
    }
}

// Retorna array OU object que implementa Arrayable
function getResult(): array|(object&Arrayable) {
    return new Collection();
}

$result = getResult();
if ($result instanceof Arrayable) {
    print_r($result->toArray());
} else {
    print_r($result);
}

echo "\n=== Casos de uso pratico ===\n";

interface ResponseInterface {}

readonly class SuccessResponse implements ResponseInterface {
    public function __construct(public array $data) {}
}

readonly class ErrorResponse implements ResponseInterface {
    public function __construct(public string $message) {}
}

function handleResponse(SuccessResponse|ErrorResponse $response): void {
    if ($response instanceof SuccessResponse) {
        echo "Sucesso: ";
        print_r($response->data);
    } else {
        echo "Erro: {$response->message}\n";
    }
}

handleResponse(new SuccessResponse(['id' => 1]));
handleResponse(new ErrorResponse('Not found'));

echo "\n=== Limitacoes ===\n";
echo "- DNF Types requer parênteses em cada interseção\n";
echo "- Não funciona com tipos primitivos em interseções\n";
echo "- Útil para tipos de retorno e parâmetros complexos\n";
