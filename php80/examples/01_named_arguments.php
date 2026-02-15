<?php
/**
 * NAMED ARGUMENTS (PHP 8.0+)
 * 
 * O que são:
 * Permite passar argumentos para funções usando o nome do parâmetro
 * em vez da posição
 * 
 * Vantagens:
 * - Ordem independente
 * - Auto-documentável
 * - Pode pular parâmetros opcionais
 */

echo "=== Named Arguments - Basico ===\n";

// Função com parâmetros nomeados
function createUser(
    string $name,
    string $email,
    ?string $phone = null,
    bool $active = true,
    array $roles = ['user']
): array {
    return [
        'name' => $name,
        'email' => $email,
        'phone' => $phone,
        'active' => $active,
        'roles' => $roles,
    ];
}

// ANTES (PHP 7.x) - Positional arguments
$user1 = createUser('João', 'joao@email.com', null, true, ['admin']);

// DEPOIS (PHP 8.0+) - Named arguments
$user2 = createUser(
    name: 'Maria',
    email: 'maria@email.com',
    roles: ['admin', 'editor']
);

//-order: independent
$user3 = createUser(
    email: 'pedro@email.com',
    name: 'Pedro',
    active: false
);

print_r($user2);
print_r($user3);

echo "\n=== Com Funcoes Nativas ===\n";

// htmlspecialchars - exemplo clássico do RFC
$html = "<script>alert('xss')</script>";

// Todos os argumentos posicionais
$safe1 = htmlspecialchars($html, ENT_QUOTES | ENT_HTML401, 'UTF-8', true);

// Com named arguments
$safe2 = htmlspecialchars($html, double_encode: false);

echo "Com double_encode: false:\n";
echo $safe2 . "\n";

echo "\n=== Pular Parametros Opcionais ===\n";

function config(
    string $driver,
    int $port = 3306,
    string $host = 'localhost',
    bool $ssl = false
): array {
    return compact('driver', 'port', 'host', 'ssl');
}

// Pular parâmetros intermediários
$cfg = config('mysql', ssl: true);
print_r($cfg);

echo "\n=== Com Arrays ===\n";

$options = [
    'name' => 'Application',
    'version' => '1.0.0',
    'debug' => true,
];

// Função que aceita array
function setup(array $config): void {
    echo "Configurando: {$config['name']} v{$config['version']}\n";
    echo "Debug: " . ($config['debug'] ? 'Sim' : 'Nao') . "\n";
}

setup(config: $options);

echo "\n=== Combinando Positional e Named ===\n";

function process(string $input, string $output, bool $verbose = false, bool $overwrite = false): string {
    return "Processando $input -> $output (verbose: " . ($verbose ? 'sim' : 'nao') . ")";
}

// Alguns posicionais, alguns nomeados
$result = process('/input.txt', '/output.txt', overwrite: true);
echo "$result\n";

echo "\n=== Com Metodos ===\n";

class Builder {
    public function setHost(string $host): self {
        echo "Host: $host\n";
        return $this;
    }
    
    public function setPort(int $port = 80): self {
        echo "Port: $port\n";
        return $this;
    }
    
    public function setSSL(bool $ssl = false): self {
        echo "SSL: " . ($ssl ? 'sim' : 'nao') . "\n";
        return $this;
    }
    
    public function build(): array {
        return ['built' => true];
    }
}

$builder = new Builder();
$builder
    ->setSSL(ssl: true)
    ->setHost(host: 'example.com')
    ->setPort(port: 443)
    ->build();

echo "\n=== Restricoes ===\n";

// Não pode usar nomes duplicados
// Isto dá erro:
// $x = foo(a: 1, a: 2);

// Não pode misturar позиционais depois de nomeados
// Isto dá erro:
// $x = foo(1, name: 'test');

echo "Named arguments devem vir depois de posicionais se ambos forem usados\n";
echo "Ou usar todos nomeados\n";
