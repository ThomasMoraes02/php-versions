<?php
/**
 * DYNAMIC CLASS CONSTANT FETCH (PHP 8.3+)
 * 
 * O que é:
 * Permite acessar constantes de classe usando valores dinâmicos (variáveis)
 * através da sintaxe $class::$constName ou $class::{$variable}
 * 
 * Antes (PHP 8.2 e anteriores):
 * - Constantes precisavam ser acessadas estaticamente
 * - $class::$const (onde $class é string) não funcionava
 * 
 * Depois (PHP 8.3+):
 * - $className::$constName funciona
 * - $className::{$variable} funciona
 * - Útil para factories e sistemas plugin
 * 
 * Casos de uso:
 * - Acesso dinâmico a constantes
 * - Sistemas de plugins
 * - Factories baseadas em configuração
 */

echo "=== Dynamic Constant Fetch - Basico ===\n";

class Status {
    public const DRAFT = 'draft';
    public const PUBLISHED = 'published';
    public const ARCHIVED = 'archived';
}

$constName = 'PUBLISHED';

// Acesso dinâmico (PHP 8.3+)
echo "Constante via variavel: " . Status::$$constName . "\n";

// Com string direta
$className = 'Status';
echo "Via nome da classe: " . $className::DRAFT . "\n";
echo "Via variavel: " . $className::$$constName . "\n";

echo "\n=== Com interfaces ===\n";

interface PaymentStatus {
    public const PENDING = 'pending';
    public const COMPLETED = 'completed';
    public const FAILED = 'failed';
}

$status = 'COMPLETED';
echo "Status do pagamento: " . PaymentStatus::$$status . "\n";

echo "\n=== Dynamic fetch com switch/match ===\n";

class HttpCode {
    public const OK = 200;
    public const CREATED = 201;
    public const NOT_FOUND = 404;
    public const SERVER_ERROR = 500;
}

function getMessageForCode(int $code): string {
    $constName = match ($code) {
        200 => 'OK',
        201 => 'CREATED',
        404 => 'NOT_FOUND',
        500 => 'SERVER_ERROR',
        default => 'UNKNOWN'
    };
    
    // Acesso dinâmico
    return HttpCode::$$constName;
}

echo "Codigo 200: " . getMessageForCode(200) . "\n";
echo "Codigo 404: " . getMessageForCode(404) . "\n";

echo "\n=== Factory pattern ===\n";

abstract class Handler {
    public const TYPE_JSON = 'json';
    public const TYPE_XML = 'xml';
    public const TYPE_CSV = 'csv';
    
    abstract public function parse(string $data): mixed;
}

class JsonHandler extends Handler {
    public function parse(string $data): mixed {
        return json_decode($data, true);
    }
}

class XmlHandler extends Handler {
    public function parse(string $data): mixed {
        return simplexml_load_string($data);
    }
}

class CsvHandler extends Handler {
    public function parse(string $data): array {
        return str_getcsv($data);
    }
}

class HandlerFactory {
    public static function create(string $type): Handler {
        $className = match ($type) {
            Handler::TYPE_JSON => JsonHandler::class,
            Handler::TYPE_XML => XmlHandler::class,
            Handler::TYPE_CSV => CsvHandler::class,
            default => throw new InvalidArgumentException("Tipo desconhecido: $type")
        };
        
        return new $className();
    }
}

$jsonHandler = HandlerFactory::create(Handler::TYPE_JSON);
$data = $jsonHandler->parse('{"key": "value"}');
echo "Parser JSON: ";
print_r($data);

echo "\n=== Enum com dynamic fetch ===\n";

enum OrderStatus: string {
    case Pending = 'pending';
    case Processing = 'processing';
    case Completed = 'completed';
}

$statusName = 'Completed';
echo "Status: " . OrderStatus::$$statusName->value . "\n";

echo "\n=== Casos de uso pratico ===\n";

// Sistema de configuração
class AppConfig {
    public const ENV_PRODUCTION = 'production';
    public const ENV_STAGING = 'staging';
    public const ENV_DEVELOPMENT = 'development';
}

function getEnvConfig(string $env): string {
    $const = 'ENV_' . strtoupper($env);
    return AppConfig::$$const ?? AppConfig::ENV_DEVELOPMENT;
}

echo "Config dev: " . getEnvConfig('development') . "\n";
echo "Config prod: " . getEnvConfig('production') . "\n";

// Mapeamento de status
function getStatusLabel(string $status): string {
    $const = 'STATUS_' . strtoupper($status);
    return constant("Status::$const") ?? 'unknown';
}

class StatusLabel {
    public const ACTIVE = 'Ativo';
    public const INACTIVE = 'Inativo';
    public const PENDING = 'Pendente';
}

$label = StatusLabel::ACTIVE;
echo "Label: $label\n";

echo "\n=== Com trait ===\n";

trait LogLevelTrait {
    public const DEBUG = 'debug';
    public const INFO = 'info';
    public const WARNING = 'warning';
    public const ERROR = 'error';
}

class Logger {
    use LogLevelTrait;
    
    public function log(string $message, string $level = self::INFO): void {
        echo "[$level] $message\n";
    }
}

$logger = new Logger();
$level = 'WARNING';
$logger->log('Algo aconteceu', Logger::$$level);

echo "\n=== Limitacoes ===\n";
echo "- Não funciona com acesso a constantes de instância\n";
echo "- Requer que a constante exista (ou gera erro)\n";
echo "- Útil para código genérico e factories\n";
