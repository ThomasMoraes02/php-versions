<?php
/**
 * UNION TYPES (PHP 8.0+)
 * 
 * O que são:
 * Permite especificar múltiplos tipos para parâmetros, retorno de funções, propriedades
 * 
 * Sintaxe: Type1|Type2|Type3
 * 
 * Regras:
 * - Não pode usar void e void simultaneamente
 * - Nullable usa ?Type ou Type|null
 * - Comum: int|float, string|array, etc.
 */

echo "=== Union Types - Basico ===\n";

function process(int|float $number): int|float {
    return $number * 2;
}

echo "Int: " . process(10) . "\n";
echo "Float: " . process(5.5) . "\n";

echo "\n=== Com Nullable ===\n";

function greet(string|null $name): string {
    return $name !== null ? "Hello, $name!" : "Hello, stranger!";
}

echo greet("World") . "\n";
echo greet(null) . "\n";

// Equivalente com ?
function greet2(?string $name): string {
    return $name !== null ? "Hello, $name!" : "Hello, stranger!";
}

echo "\n=== Retorno com Union Types ===\n";

function parse(string $input): int|false {
    if (is_numeric($input)) {
        return (int) $input;
    }
    return false;
}

$result = parse("42");
if ($result !== false) {
    echo "Parse resultado: $result\n";
}

echo "\n=== Propriedades com Union Types ===\n";

class Config {
    public string|array $value;

    public function __construct(string|array $value) {
        $this->value = $value;
    }

    public function get(): string|array {
        return $this->value;
    }
}

$config1 = new Config("simple");
$config2 = new Config(["key" => "value"]);

echo "Config1: {$config1->value}\n";
print_r($config2->value);

echo "\n=== Union com bool ===\n";

class Toggle {
    public function __construct(
        public bool|string $state
    ) {}
}

$toggle = new Toggle("on");
$toggle->state = true; // Agora é bool

echo "Estado: " . var_export($toggle->state, true) . "\n";

echo "\n=== Interfaces e Classes ===\n";

interface Serializable {
    public function serialize(): string;
    public function unserialize(string $data): void;
}

class JsonHandler implements Serializable {
    public function serialize(): string {
        return '{"type":"json"}';
    }

    public function unserialize(string $data): void {
        echo "Deserializing: $data\n";
    }
}

class XmlHandler implements Serializable {
    public function serialize(): string {
        return '<type>xml</type>';
    }

    public function unserialize(string $data): void {
        echo "Deserializing: $data\n";
    }
}

function handle(Serializable|JsonHandler|XmlHandler $handler): void {
    echo $handler->serialize() . "\n";
}

handle(new JsonHandler());
handle(new XmlHandler());

echo "\n=== Catch com Union Types (PHP 8.0+) ===\n";

// Nao e union type, mas vale notar: catch sem variável
try {
    throw new RuntimeException("Erro");
} catch (RuntimeException) {
    echo "RuntimeException capturada!\n";
}

echo "\n=== Com Arrays ===\n";

function merge(array|string $input): array {
    if (is_array($input)) {
        return $input;
    }
    return [$input];
}

print_r(merge("test"));
print_r(merge(["a", "b", "c"]));

echo "\n=== Type Checking com Union ===\n";

function processInput(int|float|string $input): string {
    if (is_int($input)) {
        return "Inteiro: " . ($input * 2);
    } elseif (is_float($input)) {
        return "Float: " . ($input * 1.5);
    } else {
        return "String: " . strtoupper($input);
    }
}

echo processInput(10) . "\n";
echo processInput(3.14) . "\n";
echo processInput("hello") . "\n";

echo "\n=== Mixed (equivalente a union) ===\n";

// mixed = int|float|string|array|object|resource|null
function anything(mixed $value): mixed {
    return $value;
}

var_dump(anything(42));
var_dump(anything("text"));
var_dump(anything([1, 2, 3]));

echo "\n=== Union com Classes Externas ===\n";

use Exception as GenericException;
use RuntimeException as SpecificException;

function handleException(Exception|SpecificException $e): string {
    return "Erro: " . $e->getMessage();
}

try {
    throw new SpecificException("Algo errado");
} catch (Exception|SpecificException $e) {
    echo handleException($e) . "\n";
}
