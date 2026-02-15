<?php
/**
 * NULL COALESCING ASSIGNMENT OPERATOR (??=) - PHP 7.4+
 * 
 * O que é:
 * Operador de atribuição condicional que atribui valor apenas se a variável for null
 * Combina ?? (null coalescing) com =
 * 
 * Sintaxe: $var ??= valor
 * Equivalente a: $var = $var ?? valor
 */

// ============================================
// EXEMPLO BÁSICO
// ============================================

$config = [];

// ANTES (PHP 7.0+)
if (!isset($config['host'])) {
    $config['host'] = 'localhost';
}

// DEPOIS (PHP 7.4+)
$config['host'] ??= 'localhost';

// Com operador ??=
$settings = [];
$settings['debug'] ??= false;
$settings['timeout'] ??= 30;
$settings['limit'] ??= 100;

echo "=== Null Coalescing Assignment ===\n";
print_r($settings);


// ============================================
// USO COM VARIÁVEIS
// ============================================

$userInput = null;
$userInput ??= 'Valor Padrão';

echo "=== Com Variáveis ===\n";
echo "userInput: $userInput\n";

// Não atribui se já tiver valor
$existingValue = "já existe";
$existingValue ??= 'não vai atribuir';

echo "existingValue: $existingValue\n";


// ============================================
// USO EM CONFIGURAÇÕES
// ============================================

class AppConfig {
    public array $settings = [];

    public function get(string $key, $default = null) {
        return $this->settings[$key] ?? $default;
    }

    public function setDefault(string $key, $value): void {
        $this->settings[$key] ??= $value;
    }
}

$config = new AppConfig();
$config->setDefault('database', 'mysql');
$config->setDefault('host', 'localhost');
$config->setDefault('port', 3306);

echo "=== Configurações ===\n";
echo $config->get('database') . "\n";
echo $config->get('host') . "\n";


// ============================================
// COM ARRAYS MULTIDIMENSIONAIS
// ============================================

$data = [
    'user' => [
        'name' => 'João',
        // 'email' não existe
    ]
];

$data['user']['email'] ??= 'sem email';
$data['user']['age'] ??= 18;

echo "=== Arrays Multidimensionais ===\n";
print_r($data['user']);


// ============================================
// COM OBJETOS
// ============================================

class Session {
    public array $data = [];

    public function setIfNotExists(string $key, $value): void {
        $this->data[$key] ??= $value;
    }

    public function get(string $key, $default = null) {
        return $this->data[$key] ?? $default;
    }
}

$session = new Session();
$session->setIfNotExists('user_id', 123);
$session->setIfNotExists('user_id', 456); // Não substitui

echo "=== Com Objetos ===\n";
echo "user_id: " . $session->get('user_id') . "\n";


// ============================================
// COM OPERADOR TERNÁRIO TRADICIONAL (对比)
// ============================================

$options = [
    'a' => 1,
    'b' => null,
];

// Todas as formas são equivalentes:
$result1 = $options['a'] ?? 'default';
$result2 = $options['b'] ?? 'default';
$result3 = $options['c'] ?? 'default';

// Atribuição
$options['a'] ??= 'default';
$options['b'] ??= 'default';
$options['c'] ??= 'default';

echo "=== Comparativo ===\n";
echo "result1: $result1\n";
echo "result2: $result2\n";
echo "result3: $result3\n";
print_r($options);
