<?php
/**
 * NEVER RETURN TYPE (PHP 8.1+)
 * 
 * O que é:
 * Tipo de retorno que indica que a função NÃO retorna normalmente
 * - Pode lançar exceção
 * - Pode chamar exit/die
 * - Pode loop infinitamente
 * 
 * Diferença de void:
 * - void: pode retornar null (implicitamente) ou não retornar nada
 * - never: NUNCA retorna controle para o chamador
 * 
 * Casos de uso:
 * - Funções que terminam com exit()
 * - Funções que sempre lançam exceção
 * - Funções com loop infinito
 */

echo "=== Never Return Type - Basico ===\n";

// Função que sempre lança exceção
function alwaysThrows(string $message): never {
    throw new RuntimeException($message);
}

// Função que termina com exit
function fatalError(string $message): never {
    echo "FATAL: $message\n";
    exit(1);
}

try {
    echo "Antes de throw\n";
    alwaysThrows('Erro crítico');
    echo "Depois de throw - nunca executado\n";
} catch (RuntimeException $e) {
    echo "Exceção capturada: {$e->getMessage()}\n";
}

echo "\n=== Never em validacao ===\n";

function assertPositive(int $number): void {
    if ($number <= 0) {
        throw new InvalidArgumentException('Número deve ser positivo');
    }
}

function calculateSquareRoot(int $number): int {
    assertPositive($number);
    return (int)sqrt($number);
}

echo "Raiz quadrada de 16: " . calculateSquareRoot(16) . "\n";

echo "\n=== Never vs Void ===\n";

function voidFunction(): void {
    echo "Void pode retornar\n";
    return; // opcional
}

voidFunction();

function exitWithMessage(string $msg): never {
    echo "$msg\n";
    exit(0);
}

echo "Exemplo de never com exit:\n";
// exitWithMessage('Encerrando');

echo "\n=== Never com match expression ===\n";

function handleError(string $code): never {
    match ($code) {
        '404' => exit('Página não encontrada'),
        '500' => exit('Erro interno do servidor'),
        default => exit('Erro desconhecido'),
    };
}

echo "Para testar handleError, descomente a linha abaixo:\n";
// handleError('404');

echo "\n=== Never para funcoes que param execution ===\n";

function stopExecution(): never {
    echo "Encerrando aplicação...\n";
    exit;
}

// never indica que após esta função, nada mais acontece

echo "\n=== Utilidade do never ===\n";
echo "- Análise estática de código (PHPStan, Psalm)\n";
echo "- O compilador sabe que código após chamada never é unreachable\n";
echo "- Ajuda a detectar erros de lógica\n";
echo "- Melhora performance (otimizações do JIT)\n";

echo "\n=== Limitacoes ===\n";
echo "- never não pode ser usado como tipo de propriedade\n";
echo "- never não pode ser usado em unions em parâmetros\n";
echo "- Função com never não pode ter return explícito\n";
