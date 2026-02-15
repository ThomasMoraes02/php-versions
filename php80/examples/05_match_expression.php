<?php
/**
 * MATCH EXPRESSION (PHP 8.0+)
 * 
 * O que é:
 * Expressão mais poderosa que o switch tradicional
 * 
 * Diferenças do switch:
 * - Retorna valor
 * - Não precisa de break
 * - Comparação estrita (===)
 * - Suporta múltiplas condições
 * - Não permite comparações complejas
 */

echo "=== Match Expression - Basico ===\n";

$status = 'pending';

$result = match ($status) {
    'success' => 'Operação bem-sucedida',
    'pending' => 'Aguardando processamento',
    'error' => 'Ocorreu um erro',
    default => 'Status desconhecido',
};

echo "$result\n";

echo "\n=== Switch vs Match ===\n";

// Com switch (antes)
$status = 'active';
switch ($status) {
    case 'active':
        $result = 'Ativo';
        break;
    case 'inactive':
        $result = 'Inativo';
        break;
    default:
        $result = 'Desconhecido';
}
echo "Switch: $result\n";

// Com match (PHP 8.0+)
$result = match ($status) {
    'active' => 'Ativo',
    'inactive' => 'Inativo',
    default => 'Desconhecido',
};
echo "Match: $result\n";

echo "\n=== Comparacao Estrita ===\n";

// Switch faz comparação frouxa (==)
// Match faz comparação estrita (===)

$input = '8';

// Switch: '8' == 8 é true
switch ($input) {
    case 8:
        echo "Switch: Entrou no case 8\n";
        break;
}

// Match: '8' === 8 é false
match ($input) {
    8 => echo "Match: Entrou no case 8\n",
    default => echo "Match: Default\n",
};

echo "\n=== Multiplas Condicoes ===\n";

$code = 'A';

$result = match ($code) {
    'A', 'B', 'C' => 'Primeiras letras',
    'D', 'E', 'F' => 'Letras do meio',
    default => 'Outras letras',
};

echo "$result\n";

echo "\n=== Expressoes como Condicoes ===\n";

$score = 85;

$grade = match (true) {
    $score >= 90 => 'A',
    $score >= 80 => 'B',
    $score >= 70 => 'C',
    $score >= 60 => 'D',
    default => 'F',
};

echo "Score: $score, Grade: $grade\n";

echo "\n=== Sem Default ===\n";

$status = 'cancelled';

// Match SEM default - lança exceção se não encontrar
try {
    $result = match ($status) {
        'active' => 'Ativo',
        'pending' => 'Pendente',
    };
} catch (UnhandledMatchError $e) {
    echo "Exceção: Status não encontrado\n";
}

echo "\n=== Retornando Valores Diferentes ===\n";

class HttpResponse {
    public static function create(int $code) {
        return match ($code) {
            200 => new self('OK', 200),
            201 => new self('Created', 201),
            404 => new self('Not Found', 404),
            500 => new self('Internal Error', 500),
            default => new self('Unknown', $code),
        };
    }

    public function __construct(
        public string $message,
        public int $code
    ) {}
}

$response = HttpResponse::create(201);
echo "Response: {$response->code} - {$response->message}\n";

echo "\n=== Match com Arrays/Objects ===\n";

$type = ['user', 'admin'];

// Não funciona com arrays/objetos diretamente
// match ($type) {
//     ['user'] => ... // ERRO
// }

echo "\n=== Verificacao de Tipo ===\n";

$value = '42';

$result = match (true) {
    is_int($value) => "Inteiro: $value",
    is_float($value) => "Float: $value",
    is_string($value) => "String: $value",
    is_bool($value) => "Boolean: " . ($value ? 'true' : 'false'),
    is_array($value) => "Array",
    is_null($value) => "Null",
    default => "Outro tipo",
};

echo "$result\n";

echo "\n=== Uso em Funcoes ===\n";

function getStatusMessage(string $status): string {
    return match ($status) {
        'draft' => 'Rascunho',
        'published' => 'Publicado',
        'archived' => 'Arquivado',
        default => 'Status desconhecido',
    };
}

echo getStatusMessage('published') . "\n";

echo "\n=== Match com short closures ===\n";

// Match pode ser usado dentro de arrow functions
$getLabel = fn(string $status): string => match ($status) {
    'on' => 'Ligado',
    'off' => 'Desligado',
    default => 'Desconhecido',
};

echo $getLabel('on') . "\n";

echo "\n=== Match expression e Escopo ===\n";

$prefix = 'Order';

$id = 123;
$result = match ($id % 2) {
    0 => "$prefix #{$id} é par",
    1 => "$prefix #{$id} é ímpar",
};

echo "$result\n";
