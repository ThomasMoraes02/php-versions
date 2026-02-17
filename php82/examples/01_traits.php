<?php
/**
 * TRAIT CONSTANTS (PHP 8.2+)
 * 
 * O que são Traits?
 * Traits são um mecanismo de reutilização de código que permite
 * criar classes que podem usar métodos de outras classes.
 * 
 * Diferença de Herança:
 * - Herança: "é um" (extends)
 * - Trait: "faz parte" ou "tem a capacidade de"
 * - Uma classe pode usar múltiplos traits
 * 
 * O que são Trait Constants?
 * A partir do PHP 8.2, traits podem definir constantes que
 * podem ser usadas nas classes que utilizam o trait
 * 
 * Antes (PHP 8.1 e anteriores):
 * - Traits não podiam ter constantes
 * - Precisava usar classes abstratas ou interfaces
 * 
 * Depois (PHP 8.2+):
 * - Traits podem ter constantes
 * - Classes que usam o trait herdam as constantes
 */

echo "=== O que são Traits? ===\n";

/**
 * Trait básico - fornece funcionalidade de logging
 */
trait LoggerTrait {
    public function log(string $message): void {
        echo "[LOG] " . date('Y-m-d H:i:s') . " - $message\n";
    }

    public function error(string $message): void {
        echo "[ERROR] " . date('Y-m-d H:i:s') . " - $message\n";
    }
}

/**
 * Trait que faz requisições HTTP
 */
trait HttpClientTrait {
    private string $baseUrl = '';

    public function setBaseUrl(string $url): void {
        $this->baseUrl = $url;
    }

    public function get(string $endpoint): string {
        return "GET {$this->baseUrl}$endpoint";
    }

    public function post(string $endpoint, array $data): string {
        return "POST {$this->baseUrl}$endpoint";
    }
}

// Classe que usa múltiplos traits
class ApiService {
    use LoggerTrait;
    use HttpClientTrait;

    public function fetchUsers(): void {
        $this->log('Fetching users...');
        $response = $this->get('/users');
        $this->log("Response: $response");
    }
}

$api = new ApiService();
$api->setBaseUrl('https://api.example.com');
$api->fetchUsers();

echo "\n=== Trait Constants - Basico ===\n";

// Traits com constantes (PHP 8.2+)
trait DatabaseTrait {
    public const DRIVER_MYSQL = 'mysql';
    public const DRIVER_PGSQL = 'pgsql';
    public const DRIVER_SQLITE = 'sqlite';

    private string $driver = self::DRIVER_MYSQL;

    public function setDriver(string $driver): void {
        if (!in_array($driver, [self::DRIVER_MYSQL, self::DRIVER_PGSQL, self::DRIVER_SQLITE])) {
            throw new InvalidArgumentException("Driver inválido: $driver");
        }
        $this->driver = $driver;
    }

    public function getDriver(): string {
        return $this->driver;
    }
}

class Repository {
    use DatabaseTrait;

    public function connect(): void {
        echo "Conectando ao banco usando {$this->getDriver()}\n";
    }
}

$repo = new Repository();
$repo->setDriver(Repository::DRIVER_PGSQL);
$repo->connect();
echo "Driver: " . Repository::DRIVER_PGSQL . "\n";

echo "\n=== Trait Constants com Heranca ===\n";

trait TimestampableTrait {
    public const DEFAULT_FORMAT = 'Y-m-d H:i:s';

    public function timestamp(): string {
        return date(self::DEFAULT_FORMAT);
    }
}

class Entity {
    use TimestampableTrait;
}

$entity = new Entity();
echo "Timestamp: {$entity->timestamp()}\n";
echo "Formato padrão: " . Entity::DEFAULT_FORMAT . "\n";

echo "\n=== Múltiplos Traits com Constantes ===\n";

trait CacheTrait {
    public const CACHE_ENABLED = true;
    public const CACHE_TTL = 3600;
}

trait ValidationTrait {
    public const EMAIL_REGEX = '/^[^\s@]+@[^\s@]+\.[^\s@]+$/';
    public const MIN_PASSWORD_LENGTH = 8;
}

class UserService {
    use CacheTrait;
    use ValidationTrait;

    public function validateEmail(string $email): bool {
        return (bool)preg_match(self::EMAIL_REGEX, $email);
    }

    public function isCacheEnabled(): bool {
        return self::CACHE_ENABLED;
    }
}

$service = new UserService();
echo "Email válido? " . ($service->validateEmail('test@email.com') ? 'Sim' : 'Não') . "\n";
echo "Cache habilitado? " . ($service->isCacheEnabled() ? 'Sim' : 'Não') . "\n";
echo "Comprimento mínimo de senha: " . UserService::MIN_PASSWORD_LENGTH . "\n";

echo "\n=== Trait Constants vs Constantes de Classe ===\n";

class BaseClass {
    public const BASE_VALUE = 'base';
}

trait ValueTrait {
    public const TRAIT_VALUE = 'trait';
}

class ExtendedClass extends BaseClass {
    use ValueTrait;
}

echo "Valor da classe base: " . ExtendedClass::BASE_VALUE . "\n";
echo "Valor do trait: " . ExtendedClass::TRAIT_VALUE . "\n";

echo "\n=== Overriding de Constants ===\n";

trait ConfigTrait {
    public const CONFIG_KEY = 'default';
}

class AppConfig {
    use ConfigTrait;
    
    // Sobrescreve a constante do trait
    public const CONFIG_KEY = 'custom';
}

echo "Constante sobrescrita: " . AppConfig::CONFIG_KEY . "\n";

echo "\n=== Casos de Uso Práticos ===\n";

// 1. Constants compartilhadas entre serviços
trait ApiConstantsTrait {
    public const VERSION = 'v1';
    public const TIMEOUT = 30;
    public const RETRY_COUNT = 3;
}

class Client {
    use ApiConstantsTrait;

    public function call(): void {
        echo "Chamando API " . self::VERSION . " com timeout de " . self::TIMEOUT . "s\n";
    }
}

// 2. Status codes compartilhados
trait HttpStatusTrait {
    public const HTTP_OK = 200;
    public const HTTP_CREATED = 201;
    public const HTTP_NOT_FOUND = 404;
    public const HTTP_SERVER_ERROR = 500;
}

class Response {
    use HttpStatusTrait;

    public function __construct(public int $statusCode) {}

    public function isSuccess(): bool {
        return $this->statusCode >= 200 && $this->statusCode < 300;
    }
}

$response = new Response(Response::HTTP_OK);
echo "Sucesso? " . ($response->isSuccess() ? 'Sim' : 'Não') . "\n";

echo "\n=== Limitacoes ===\n";
echo "- Traits não podem instanciar a si mesmos\n";
echo "- Traits não podem ter estado (propriedades concretas)\n";
echo "- Traits não podem sobrescrever métodos da classe que os usa\n";
echo "- Traits constants podem ser sobrescritas pela classe\n";
