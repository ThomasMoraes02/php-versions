<?php
/**
 * FINAL CLASS CONSTANTS (PHP 8.1+)
 * 
 * O que são:
 * Constantes de classe que não podem ser sobrescritas por classes filhas
 * 
 * Antes (PHP 8.0 e anteriores):
 * - Todas as constantes podiam ser sobrescritas
 * - Não havia como prevenir herança de constantes
 * 
 * Depois (PHP 8.1+):
 * - Usa-se a palavra-chave final antes da constante
 * - classes final não podem ter constantes, apenas métodos e classes
 * 
 * Casos de uso:
 * - Definir valores imutáveis que não devem mudar
 * - Criar constants base para enums
 * - Prevenir sobrescrita acidental de valores em subclasses
 */

echo "=== Final Class Constants - Basico ===\n";

class Vehicle {
    final public const TYPE = 'vehicle';
    
    public function getType(): string {
        return static::TYPE;
    }
}

class Car extends Vehicle {
    // Esta sobrescrita gera erro:
    // final public const TYPE = 'car';
    
    // Mas pode sobrescrever se não for final:
    public const WHEELS = 4;
}

$car = new Car();
echo "Tipo (herdado): {$car->getType()}\n";
echo "Rodas: {$car::WHEELS}\n";

echo "\n=== Final constants com heranca ===\n";

abstract class PaymentGateway {
    final public const CURRENCY = 'BRL';
    
    abstract public function process(float $amount): bool;
}

class CreditCardGateway extends PaymentGateway {
    public function process(float $amount): bool {
        echo "Processando R$ " . number_format($amount, 2, ',', '.') . " via cartão\n";
        return true;
    }
}

$gateway = new CreditCardGateway();
$gateway->process(150.00);
echo "Moeda: {$gateway::CURRENCY}\n";

echo "\n=== Final constants em interfaces (PHP 8.3+) ===\n";

// Interfaces podem ter final constants a partir do PHP 8.3
// No PHP 8.1, constantes de interface já podem ser sobrescritas

interface StatusInterface {
    // PHP 8.1: apenas const (não final)
    const PENDING = 'pending';
    const APPROVED = 'approved';
    const REJECTED = 'rejected';
}

class OrderStatus implements StatusInterface {
    public function __construct(public string $status) {}
    
    public function isPending(): bool {
        return $this->status === self::PENDING;
    }
}

$order = new OrderStatus('pending');
echo "Status é pendente? " . ($order->isPending() ? 'Sim' : 'Não') . "\n";

echo "\n=== Final constants para valores base ===\n";

abstract class BaseEnum {
    final public const DEFAULT_VALUE = 'default';
}

class Status extends BaseEnum {
    // Pode definir novos valores
    public const ACTIVE = 'active';
    public const INACTIVE = 'inactive';
    
    // Mas não pode sobrescrever DEFAULT_VALUE
    // final public const DEFAULT_VALUE = 'custom'; // ERRO
}

echo "Constante base: " . Status::DEFAULT_VALUE . "\n";
echo "Constante nova: " . Status::ACTIVE . "\n";

echo "\n=== Final constants com trait ===\n";

trait LoggableTrait {
    final public const LOG_LEVEL_INFO = 'info';
    final public const LOG_LEVEL_ERROR = 'error';
    final public const LOG_LEVEL_DEBUG = 'debug';
    
    public function log(string $message, string $level = self::LOG_LEVEL_INFO): void {
        echo "[$level] $message\n";
    }
}

class ApiService {
    use LoggableTrait;
    
    // Pode usar as constantes
    public function connect(): void {
        $this->log('Conectando ao serviço', self::LOG_LEVEL_DEBUG);
    }
}

$api = new ApiService();
$api->connect();

echo "\n=== Limitacoes ===\n";
echo "- Classes final não podem ter constantes final\n";
echo "- Constantes final não podem ser sobrescritas\n";
echo "- Útil para definir valores imutáveis em hierarquias de classes\n";
