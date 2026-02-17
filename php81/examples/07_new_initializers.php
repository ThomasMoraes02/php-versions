<?php
/**
 * NEW IN INITIALIZERS (PHP 8.1+)
 * 
 * O que é:
 * Permite usar o operador new para criar objetos diretamente
 * como valores padrão de parâmetros, sem necessidade de factories
 * 
 * Antes (PHP 8.0 e anteriores):
 * function foo(DateTime $date = new DateTime()) // ERRO
 * 
 * Depois (PHP 8.1+):
 * function foo(DateTime $date = new DateTime()) // OK
 * 
 * Casos de uso:
 * - Valores padrão de parâmetros
 * - Valores padrão de propriedades
 * - Em atributos (PHP 8.0+)
 * - Em expressões constantizadas
 */

echo "=== New in Initializers - Basico ===\n";

class Logger {
    public function __construct(
        public string $prefix = 'APP',
        public DateTime $startedAt = new DateTime()
    ) {}

    public function log(string $message): void {
        echo "[{$this->prefix}] {$this->startedAt->format('H:i:s')} - $message\n";
    }
}

// Agora pode usar new diretamente no valor padrão!
$logger = new Logger();
$logger->log('Aplicação iniciada');

// Com parâmetros customizados
$customLogger = new Logger('CUSTOM', new DateTime('2024-01-01 10:00:00'));
$customLogger->log('Mensagem customizada');

echo "\n=== New em atributos (PHP 8.0+) ===\n";

// Atributos aceitam new em seus argumentos
#[Attribute(Attribute::TARGET_CLASS | Attribute::TARGET_METHOD)]
class ConfigAttribute {
    public function __construct(
        public string $name,
        public array $options = ['default' => true]
    ) {}
}

#[ConfigAttribute('database', options: ['host' => 'localhost'])]
class DatabaseConnection {}

echo "Atributo com new funcionando\n";

echo "\n=== New em parametros de atributos ===\n";

#[Entity(table: new TableName('users'))]
class User {}

class TableName {
    public function __construct(public string $name) {}
}

echo "Atributos aceitam objetos em parâmetros\n";

echo "\n=== New com objetos complexos ===\n";

class EmailService {
    public function __construct(
        public string $from = 'noreply@example.com',
        public EmailAddress|string $replyTo = 'support@example.com'
    ) {}
}

class EmailAddress {
    public function __construct(public string $address) {}
}

$service = new EmailService();
$service = new EmailService(replyTo: new EmailAddress('admin@example.com'));

echo "Email de reply: {$service->replyTo->address}\n";

echo "\n=== New em expressoes constantizadas ===\n";

// new pode ser usado em contextos onde uma expressão constante é esperada
const DEFAULT_DATE = new DateTime('2024-01-01');
echo "Constante com new: " . DEFAULT_DATE->format('Y-m-d') . "\n";

echo "\n=== New em propriedades de trait ===\n";

trait TimestampableTrait {
    public DateTime $createdAt;
    
    public function __construct() {
        $this->createdAt = new DateTime();
    }
}

// Agora com constructor promotion (PHP 8.1+)
class Article {
    public function __construct(
        public string $title,
        public DateTime $publishedAt = new DateTime()
    ) {}
}

$article = new Article('Meu Artigo');
echo "Publicado em: {$article->publishedAt->format('Y-m-d H:i:s')}\n";

echo "\n=== Limitacoes ===\n";
echo "- new só funciona com classes que não exigem argumentos do construtor\n";
echo "- ou com argumentos opcionais\n";
echo "- Não funciona com new SomeClass($param) onde $param é dinámico\n";
