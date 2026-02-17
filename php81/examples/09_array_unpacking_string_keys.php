<?php
/**
 * ARRAY UNPACKING WITH STRING KEYS (PHP 8.1+)
 * 
 * O que é:
 * Permite desempacotar arrays com chaves de string usando o 
 * operador spread (...$array)
 * 
 * Antes (PHP 7.4+):
 * - Só funcionava com chaves numéricas inteiras
 * - Spread operator em arrays apenas com índices numéricos
 * 
 * Depois (PHP 8.1+):
 * - Funciona com qualquer tipo de chave
 * - Mesma sintaxe para arrays associativos
 * 
 * Casos de uso:
 * - Merge de configurações
 * - Overriding de valores
 * - Herança de configurações
 */

echo "=== Array Unpacking com String Keys - Basico ===\n";

// Arrays com chaves string
$defaults = [
    'host' => 'localhost',
    'port' => 3306,
    'database' => 'myapp',
    'charset' => 'utf8mb4'
];

$overrides = [
    'host' => '127.0.0.1',
    'debug' => true
];

// Mesclar usando unpacking
$config = [...$defaults, ...$overrides];

echo "Configuração mesclada:\n";
print_r($config);

echo "\n=== Unpacking para heranca de config ===\n";

$baseConfig = [
    'app_name' => 'MyApp',
    'version' => '1.0.0',
    'debug' => false,
    'timezone' => 'UTC'
];

$envConfig = [
    'debug' => true,
    'timezone' => 'America/Sao_Paulo'
];

$finalConfig = [...$baseConfig, ...$envConfig];
echo "App: {$finalConfig['app_name']}\n";
echo "Debug: " . ($finalConfig['debug'] ? 'true' : 'false') . "\n";
echo "Timezone: {$finalConfig['timezone']}\n";

echo "\n=== Unpacking em funcoes ===\n";

function setupDatabase(array $config): void {
    echo "Conectando a {$config['host']}:{$config['port']}\n";
    echo "Database: {$config['database']}\n";
    echo "Charset: {$config['charset']}\n";
}

$dbConfig = [...$defaults, 'host' => 'mysql.local'];
setupDatabase($dbConfig);

echo "\n=== Unpacking com objetos que implementam ArrayAccess ===\n";

// Objetos que implementam ArrayAccess também funcionam
class ConfigObject implements ArrayAccess {
    private array $data = [];

    public function offsetSet($offset, $value): void {
        $this->data[$offset] = $value;
    }

    public function offsetGet($offset): mixed {
        return $this->data[$offset] ?? null;
    }

    public function offsetExists($offset): bool {
        return isset($this->data[$offset]);
    }

    public function offsetUnset($offset): void {
        unset($this->data[$offset]);
    }

    public function toArray(): array {
        return $this->data;
    }
}

$obj1 = new ConfigObject();
$obj1['name'] = 'App';
$obj1['version'] = '1.0';

$obj2 = new ConfigObject();
$obj2['version'] = '2.0';
$obj2['env'] = 'production';

$merged = [...$obj1->toArray(), ...$obj2->toArray()];
print_r($merged);

echo "\n=== Unpacking recursivo ===\n";

$base = [
    'db' => ['host' => 'localhost', 'port' => 3306],
    'cache' => ['enabled' => true]
];

$override = [
    'db' => ['host' => 'production.db.com'],
    'cache' => ['ttl' => 3600]
];

$merged = [...$base, ...$override];
print_r($merged);

echo "\n=== Unpacking com valor padrao ===\n";

function createUser(array $data): array {
    $defaults = [
        'name' => 'Anonymous',
        'email' => 'no-reply@example.com',
        'role' => 'user'
    ];
    
    // Unpacking sobrescreve defaults
    return [...$defaults, ...$data];
}

$user1 = createUser(['name' => 'João', 'email' => 'joao@email.com']);
$user2 = createUser(['name' => 'Maria']);

print_r($user1);
print_r($user2);

echo "\n=== Limitacoes ===\n";
echo "- Chaves duplicadas: a última sobrescreve a anterior\n";
echo "- Não funciona com objetos (use (array) ou toArray())\n";
echo "- Requer PHP 8.1+ para string keys\n";
