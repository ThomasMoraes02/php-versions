<?php
/**
 * JSON_VALIDATE() (PHP 8.3+)
 * 
 * O que é:
 * Função nativa que valida se uma string é JSON válido
 * Retorna true se for válido, false se não for
 * 
 * Antes (PHP 8.2 e anteriores):
 * - Precisava usar json_decode() + json_last_error()
 * - Mais verboso e propenso a erros
 * 
 * Depois (PHP 8.3+):
 * - Função simples e direta
 * - json_validate($string, $depth, $flags)
 * 
 * Benefícios:
 * - Sintaxe mais limpa
 * - Mais performant (não precisa decodificar)
 * - Maior clareza no intent do código
 */

echo "=== json_validate - Basico ===\n";

$validJson = '{"name": "John", "age": 30, "active": true}';
$invalidJson = '{name: "John"}';
$notJson = 'Hello World';

var_dump(json_validate($validJson));    // true
var_dump(json_validate($invalidJson));   // false
var_dump(json_validate($notJson));       // false

echo "\n=== Com variaveis ===\n";

function processJson(string $input): void {
    if (json_validate($input)) {
        $data = json_decode($input, true);
        echo "JSON válido! Conteúdo: ";
        print_r($data);
    } else {
        echo "JSON inválido!\n";
    }
}

processJson('{"key": "value"}');
processJson('not json');
processJson('{"nested": {"key": "value"}}');

echo "\n=== Com depth e flags ===\n";

$deepJson = json_encode([
    'level1' => [
        'level2' => [
            'level3' => [
                'value' => 'deep'
            ]
        ]
    ]
]);

// Por padrão, depth máximo é 512
var_dump(json_validate($deepJson)); // true

// Com depth menor (irá falhar se exceder)
$largeDepthJson = '{"a":{"b":{"c":{"d":"value"}}}}';
var_dump(json_validate($largeDepthJson, 512)); // true
var_dump(json_validate($largeDepthJson, 4));    // false (excede depth)

echo "\n=== Validacao de array JSON ===\n";

$validArray = '[1, 2, 3, 4, 5]';
$invalidArray = '[1, 2, 3,]';

var_dump(json_validate($validArray));    // true
var_dump(json_validate($invalidArray));  // false (trailing comma)

echo "\n===json_validate vs json_decode ===\n";

$json = '{"name": "Test"}';

// Método antigo
$result = json_decode($json);
if ($result !== null && json_last_error() === JSON_ERROR_NONE) {
    echo "Valido (metodo antigo)\n";
}

// Método novo (PHP 8.3+)
if (json_validate($json)) {
    echo "Valido (json_validate)\n";
}

echo "\n=== Casos de uso pratico ===\n";

// Validacao de API request
function isValidJsonRequest(string $body): bool {
    return json_validate($body, 512, JSON_INVALID_UTF8_IGNORE);
}

$requestBody = '{"user": "john", "email": "john@example.com"}';
echo "Request valido? " . (isValidJsonRequest($requestBody) ? 'Sim' : 'Nao') . "\n";

// Configuracao
function loadConfig(string $path): array|false {
    if (!file_exists($path)) {
        return false;
    }
    
    $content = file_get_contents($path);
    
    if (!json_validate($content)) {
        return false;
    }
    
    return json_decode($content, true);
}

// Validacao de dados externos
function validateWebhookPayload(string $payload): bool {
    return json_validate($payload);
}

$webhook = '{"event": "order.created", "data": {"id": 123}}';
echo "Webhook valido? " . (validateWebhookPayload($webhook) ? 'Sim' : 'Nao') . "\n";

echo "\n=== Combinando com json_decode ===\n";

function parseJsonSafely(string $json): ?array {
    if (!json_validate($json)) {
        return null;
    }
    return json_decode($json, true);
}

$data = parseJsonSafely('{"name": "Maria", "age": 25}');
if ($data !== null) {
    echo "Nome: {$data['name']}, Idade: {$data['age']}\n";
}

$data = parseJsonSafely('invalid');
var_dump($data); // null

echo "\n=== Performance ===\n";

// json_validate é mais rapido que json_decode
// porque não precisa construir a estrutura de dados

$simpleJson = '{"key": "value"}';

// Medir tempo (aproximado)
$start = microtime(true);
for ($i = 0; $i < 10000; $i++) {
    json_validate($simpleJson);
}
$validateTime = microtime(true) - $start;

$start = microtime(true);
for ($i = 0; $i < 10000; $i++) {
    json_decode($simpleJson);
}
$decodeTime = microtime(true) - $start;

echo "json_validate: " . number_format($validateTime, 4) . "s\n";
echo "json_decode: " . number_format($decodeTime, 4) . "s\n";

echo "\n=== Limitacoes ===\n";
echo "- json_validate() retorna boolean, nao o valor decoded\n";
echo "- Para obter o valor, use json_decode() apos validar\n";
echo "-Flags disponiveis: JSON_INVALID_UTF8_IGNORE, JSON_INVALID_UTF8_SUBSTITUTE\n";
echo "-Excelente para validacao rapida antes de processar\n";
