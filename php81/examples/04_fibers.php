<?php
/**
 * FIBERS (PHP 8.1+)
 * 
 * O que são:
 * São primitivos de concorrência que permitem pausar e retomar
 * a execução de funções em qualquer ponto
 * 
 * Diferença para Generators:
 * - Generators: podem pausar/yield, mas não podem retomar de fora
 * - Fibers: podem ser pausados e retomados de qualquer lugar
 * 
 * Casos de uso:
 * - Corrotinas
 * - Tasks assíncronas
 * - Concurrency cooperativa
 * - Facilita a implementação de green threads
 */

echo "=== Fibers - Basico ===\n";

$fiber = new Fiber(function(): void {
    echo "Fiber: Inicio\n";
    
    Fiber::suspend('pausado na fiber');
    
    echo "Fiber: Retomado\n";
    $result = Fiber::suspend('pausado novamente');
    
    echo "Fiber: Final com $result\n";
});

echo "Main: Antes de suspender\n";
$value = $fiber->start();
echo "Main: Recebido '$value'\n";

echo "Main: Retomando fiber\n";
$value = $fiber->resume('dados do resume');
echo "Main: Recebido '$value'\n";

$fiber->resume('dados finais');
echo "Main: Fiber concluida\n";

echo "\n=== Fiber com dados complexos ===\n";

function fetchUserData(): mixed {
    $id = Fiber::suspend('preciso do id');
    
    // Simulando fetch de banco de dados
    $user = ['id' => $id, 'name' => 'João', 'email' => 'joao@email.com'];
    
    return Fiber::suspend($user);
}

function sendEmail(): mixed {
    $userData = Fiber::suspend('preciso dos dados do usuario');
    
    // Simulando envio de email
    echo "Enviando email para {$userData['email']}...\n";
    
    return Fiber::suspend('email enviado');
}

$fiber = new Fiber(fetchUserData(...));
$value = $fiber->start();
echo "Paused: $value\n";

$value = $fiber->resume(123);
echo "Paused: " . print_r($value, true);

$value = $fiber->resume($value);
echo "Paused: $value\n";

$fiber->resume('ok');

echo "\n=== Fiber com tratamento de erro ===\n";

function riskyOperation(): void {
    try {
        echo "Fiber: Iniciando operacao arriscada\n";
        $result = Fiber::suspend('preciso de dados');
        
        if ($result === 'erro') {
            throw new Exception('Algo deu errado!');
        }
        
        echo "Fiber: Operacao concluida\n";
    } catch (Exception $e) {
        echo "Fiber: Erro capturado - {$e->getMessage()}\n";
    }
}

$fiber = new Fiber(riskyOperation(...));
$fiber->start();
$fiber->resume('erro');
$fiber->resume('sucesso');

echo "\n=== Fiber x Generator ===\n";

function gen(): Generator {
    yield 1;
    yield 2;
    yield 3;
}

$gen = gen();
echo "Generator: " . $gen->current() . "\n";
$gen->next();
echo "Generator: " . $gen->current() . "\n";

// Fibers podem ser controlados de fora, generators não

echo "\n=== Casos de uso pratico ===\n";

// Simulação de pool de workers
class FiberPool {
    private array $fibers = [];
    private int $index = 0;

    public function schedule(callable $task): void {
        $this->fibers[] = new Fiber($task);
    }

    public function runAll(): void {
        foreach ($this->fibers as $fiber) {
            if (!$fiber->isStarted()) {
                $fiber->start();
            } elseif (!$fiber->isTerminated()) {
                $fiber->resume();
            }
        }
    }
}

$pool = new FiberPool();
$pool->schedule(function(): void {
    echo "Task 1: Inicio\n";
    Fiber::suspend('Task 1 pausou');
    echo "Task 1: Fim\n";
});

$pool->schedule(function(): void {
    echo "Task 2: Inicio\n";
    Fiber::suspend('Task 2 pausou');
    echo "Task 2: Fim\n";
});

$pool->runAll();
$pool->runAll();

echo "\n=== Limitacoes ===\n";
echo "Fibers nao podem ser crossados entre threads\n";
echo "Cada fiber tem seu proprio stack de chamadas\n";
