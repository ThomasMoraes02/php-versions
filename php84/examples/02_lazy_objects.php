<?php
/**
 * LAZY OBJECTS (PHP 8.4+)
 * 
 * O que são:
 * Objetos que postergam (lazy) a inicialização de suas propriedades
 * até que sejam realmente acessadas
 * 
 * Antes (PHP 8.3 e anteriores):
 * - Precisava usar padrões como Proxy, Virtual Proxy
 * - Mais código boilerplate
 * - Libraries externas (Doctrine Proxy)
 * 
 * Depois (PHP 8.4+):
 * - Suporte nativo com #[\Lazy]
 * - Inicialização preguiçosa automática
 * - Excelente para heavy objects
 * 
 * Casos de uso:
 * - Relacionamentos que podem não ser usados
 * - Objetos caros para criar
 * - Dependency Injection
 */

echo "=== Lazy Objects - Basico ===\n";

// Para demonstrar, precisamos usar o attribute Lazy
// Nota: Lazy Objects requerem extensões específicas

echo "Nota: Lazy Objects requerem PHP 8.4+ com extensao aproprieda\n";

// Exemplo conceitual - como lazy objects funcionam
class HeavyResource {
    public function __construct() {
        echo "HeavyResource inicializado (expensive!)\n";
    }

    public function doSomething(): string {
        return "Doing something heavy...\n";
    }
}

class LazyHolder {
    private ?HeavyResource $_resource = null;

    public function getResource(): HeavyResource {
        if ($this->_resource === null) {
            echo "Inicializando recurso...\n";
            $this->_resource = new HeavyResource();
        }
        return $this->_resource;
    }
}

// Simulação de lazy loading
$holder = new LazyHolder();
echo "Holder criado, recurso ainda nao inicializado\n";

// Aqui o recurso seria inicializado
$resource = $holder->getResource();
echo $resource->doSomething();

echo "\n=== Proxy Pattern (antes de PHP 8.4) ===\n";

interface RepositoryInterface {
    public function find(int $id): ?array;
    public function findAll(): array;
}

class RealRepository implements RepositoryInterface {
    public function __construct() {
        echo "Conectando ao banco de dados...\n";
    }

    public function find(int $id): ?array {
        return ['id' => $id, 'name' => "Item $id"];
    }

    public function findAll(): array {
        return [['id' => 1, 'name' => 'Item 1']];
    }
}

class LazyRepositoryProxy implements RepositoryInterface {
    private ?RealRepository $_realRepo = null;

    public function getRealRepository(): RealRepository {
        if ($this->_realRepo === null) {
            $this->_realRepo = new RealRepository();
        }
        return $this->_realRepo;
    }

    public function find(int $id): ?array {
        return $this->getRealRepository()->find($id);
    }

    public function findAll(): array {
        return $this->getRealRepository()->findAll();
    }
}

// Uso
echo "Criando proxy...\n";
$proxy = new LazyRepositoryProxy();
echo "Proxy criado, banco ainda nao conectado\n";

// Agora sim usa o banco
$item = $proxy->find(1);
print_r($item);

echo "\n=== Casos de uso pratico ===\n";

// 1. Dependency Injection preguiçoso
class DatabaseConnection {
    public function __construct() {
        echo "Conectando ao banco...\n";
    }

    public function query(string $sql): array {
        return [];
    }
}

class UserService {
    private ?DatabaseConnection $_db = null;

    public function getDb(): DatabaseConnection {
        $this->_db ??= new DatabaseConnection();
        return $this->_db;
    }

    public function findUser(int $id): ?array {
        return $this->getDb()->query("SELECT * FROM users WHERE id = $id");
    }
}

$service = new UserService();
echo "Servico criado\n";
// So cria conexao quando necessario

// 2. Relacionamentos lazy
class Post {
    public function __construct(
        public int $id,
        public string $title,
        private ?Author $_author = null
    ) {}

    public function getAuthor(): Author {
        $this->_author ??= new Author($this->id);
        return $this->_author;
    }
}

class Author {
    public function __construct(int $postId) {
        echo "Carregando autor do post $postId...\n";
    }
}

$post = new Post(1, 'Hello World');
echo "Post criado, autor ainda nao carregado\n";
// So carrega autor quando necessario
$author = $post->getAuthor();

echo "\n=== Performance com Lazy ===\n";

// Exemplo de inicialização tardia para performance
class Cache {
    private array $store = [];
    private array $lazyValues = [];

    public function set(string $key, callable $factory): void {
        $this->lazyValues[$key] = $factory;
    }

    public function get(string $key): mixed {
        if (!isset($this->store[$key])) {
            if (isset($this->lazyValues[$key])) {
                echo "Executando factory para: $key\n";
                $this->store[$key] = ($this->lazyValues[$key])();
            }
        }
        return $this->store[$key] ?? null;
    }
}

$cache = new Cache();
$cache->set('expensive', function() {
    sleep(1); // Simulando operacao cara
    return 'Resultado caro';
});

echo "Cache configurado\n";
echo "Valor: " . $cache->get('expensive') . "\n";
echo "Valor (em cache): " . $cache->get('expensive') . "\n";

echo "\n=== PHP 8.4 Lazy Attribute ===\n";

// Em PHP 8.4+, pode-se usar #[ReturnNever] ou #[\Lazy] em factories
// O comportamento exato depende da implementacao

echo "PHP 8.4 introduz suporte nativo a objetos lazy\n";
echo "Consulte a documentação oficial para detalhes\n";

echo "\n=== Limitacoes ===\n";
echo "- Lazy Objects sao inicializados apenas uma vez\n";
echo "- Requerem extensao PHP especifica (lazy_objects)\n";
echo "- Podem causar issues com serializacao\n";
echo "- Excelente para objetos pesados ou dependencias opcionais\n";
