<?php
/**
 * TYPED CLASS CONSTANTS (PHP 8.3+)
 * 
 * O que são:
 * Permitem adicionar tipos às constantes de classe, interface e trait
 * 
 * Antes (PHP 8.2 e anteriores):
 * - Constantes eram sempre sem tipo (mixed implicitamente)
 * - Não havia verificação de tipo em tempo de execução
 * 
 * Depois (PHP 8.3+):
 * - Pode declarar tipos para constantes
 * - type safety em tempo de compilação
 * - Suporta todos os tipos escalares e arrays
 * 
 * Casos de uso:
 * - Impedir atribuição de valores incorretos
 * - Documentação de tipos
 * - Análise estática mais precisa
 */

echo "=== Typed Class Constants - Basico ===\n";

class Config {
    // Constantes tipadas
    public const string APP_NAME = 'MyApp';
    public const int MAX_RETRY = 3;
    public const bool DEBUG = true;
    public const float VERSION = 1.0;
    public const array ALLOWED_ROLES = ['user', 'admin', 'moderator'];
}

echo "App: " . Config::APP_NAME . "\n";
echo "Max Retry: " . Config::MAX_RETRY . "\n";
echo "Debug: " . (Config::DEBUG ? 'true' : 'false') . "\n";
echo "Versão: " . Config::VERSION . "\n";
print_r(Config::ALLOWED_ROLES);

echo "\n=== Typed Constants em Interfaces ===\n";

interface PaymentGateway {
    public const string CURRENCY = 'BRL';
    public const int TIMEOUT_SECONDS = 30;
    public const array SUPPORTED_METHODS = ['credit_card', 'pix', 'boleto'];
}

echo "Moeda: " . PaymentGateway::CURRENCY . "\n";
echo "Timeout: " . PaymentGateway::TIMEOUT_SECONDS . "s\n";
print_r(PaymentGateway::SUPPORTED_METHODS);

echo "\n=== Typed Constants em Traits ===\n";

trait StatusTrait {
    public const int STATUS_DRAFT = 0;
    public const int STATUS_PUBLISHED = 1;
    public const int STATUS_ARCHIVED = 2;
}

class Article {
    use StatusTrait;

    public function __construct(public int $status = self::STATUS_DRAFT) {}

    public function getStatusLabel(): string {
        return match ($this->status) {
            self::STATUS_DRAFT => 'Rascunho',
            self::STATUS_PUBLISHED => 'Publicado',
            self::STATUS_ARCHIVED => 'Arquivado',
        };
    }
}

$article = new Article(Article::STATUS_PUBLISHED);
echo "Status: {$article->getStatusLabel()}\n";

echo "\n=== Constantes com Enum (PHP 8.1+) ===\n";

enum OrderStatus: string {
    case Pending = 'pending';
    case Processing = 'processing';
    case Completed = 'completed';
}

class Order {
    public function __construct(
        public OrderStatus $status = OrderStatus::Pending
    ) {}

    public function isCompleted(): bool {
        return $this->status === OrderStatus::Completed;
    }
}

$order = new Order(OrderStatus::Completed);
echo "Pedido completo? " . ($order->isCompleted() ? 'Sim' : 'Não') . "\n";
echo "Status: {$order->status->value}\n";

echo "\n=== Typed Constants com Heranca ===\n";

class BaseConstants {
    public const string BASE_TYPE = 'base';
}

class UserConstants extends BaseConstants {
    public const string BASE_TYPE = 'user';
    public const int MAX_LOGIN_ATTEMPTS = 5;
}

class AdminConstants extends BaseConstants {
    public const string BASE_TYPE = 'admin';
    public const int MAX_LOGIN_ATTEMPTS = 10;
}

echo "User type: " . UserConstants::BASE_TYPE . "\n";
echo "Admin type: " . AdminConstants::BASE_TYPE . "\n";

echo "\n=== Typed Constants com objetos ===\n";

// Para strings simples:
class TimeFormats {
    public const string DATE = 'Y-m-d';
    public const string DATETIME = 'Y-m-d H:i:s';
    public const string TIME = 'H:i:s';

    public function format(string $format): string {
        return date($format);
    }
}

echo "Data: " . (new TimeFormats())->format(TimeFormats::DATE) . "\n";

echo "\n=== Casos de uso pratico ===\n";

// Configuração tipada
class AppConfig {
    public const string ENV_PRODUCTION = 'production';
    public const string ENV_STAGING = 'staging';
    public const string ENV_DEVELOPMENT = 'development';

    public function __construct(
        public string $environment
    ) {}

    public function isProduction(): bool {
        return $this->environment === self::ENV_PRODUCTION;
    }
}

$config = new AppConfig(AppConfig::ENV_DEVELOPMENT);
echo "E producao? " . ($config->isProduction() ? 'Sim' : 'Nao') . "\n";

// Codigos de erro
class ErrorCodes {
    public const int ERR_NOT_FOUND = 404;
    public const int ERR_UNAUTHORIZED = 401;
    public const int ERR_SERVER_ERROR = 500;
}

function handleError(int $code): void {
    match ($code) {
        ErrorCodes::ERR_NOT_FOUND => print "Nao encontrado\n",
        ErrorCodes::ERR_UNAUTHORIZED => print "Nao autorizado\n",
        ErrorCodes::ERR_SERVER_ERROR => print "Erro no servidor\n",
    };
}

handleError(ErrorCodes::ERR_NOT_FOUND);

echo "\n=== Limitacoes ===\n";
echo "- Tipos suportados: int, float, string, bool, array\n";
echo "- Nao suporta objetos diretamente (apenas arrays)\n";
echo "- Nao suporta tipos compostos (union types)\n";
echo "- Melhora a analise estatica e documentacao\n";
