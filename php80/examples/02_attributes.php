<?php
/**
 * ATTRIBUTES (PHP 8.0+)
 * 
 * O que são:
 * Metadados estruturados para classes, métodos, propriedades, parâmetros
 * Substituem as PHPDoc annotations
 * 
 * Sintaxe: #[AttributeName(arg1, arg2)]
 * 
 * Vantagens sobre annotations:
 * - Parser nativo, não precisa de regex
 * - Tipo-safe
 * - Available em runtime via Reflection
 */

echo "=== Attributes - Exemplo Basico ===\n";

// Definir um attribute
#[Attribute]
class Route {
    public string $path;
    public array $methods;

    public function __construct(string $path, array $methods = ['GET']) {
        $this->path = $path;
        $this->methods = $methods;
    }
}

// Usar o attribute em uma classe
#[Route('/users', methods: ['GET', 'POST'])]
#[Route('/users/{id}', methods: ['GET', 'PUT', 'DELETE'])]
class UserController {
    #[Route('/users', methods: ['GET'])]
    public function index(): string {
        return "Listando usuários";
    }

    #[Route('/users/{id}', methods: ['GET'])]
    public function show(int $id): string {
        return "Mostrando usuário $id";
    }
}

echo "Atributos definidos na classe\n";

echo "\n=== Ler Atributos com Reflection ===\n";

$reflectionClass = new ReflectionClass(UserController::class);

// Pegar atributos da classe
$classAttrs = $reflectionClass->getAttributes();
echo "Atributos da classe:\n";
foreach ($classAttrs as $attr) {
    echo "  - " . $attr->getName() . "\n";
    $instance = $attr->newInstance();
    echo "    Path: {$instance->path}\n";
    echo "    Methods: " . implode(', ', $instance->methods) . "\n";
}

// Pegar atributos dos métodos
echo "\nAtributos dos metodos:\n";
$methods = $reflectionClass->getMethods();
foreach ($methods as $method) {
    $attrs = $method->getAttributes();
    if (!empty($attrs)) {
        echo "  - {$method->getName()}:\n";
        foreach ($attrs as $attr) {
            $instance = $attr->newInstance();
            echo "      Path: {$instance->path}\n";
        }
    }
}

echo "\n=== Multiple Attributes ===\n";

// Definir mais attributes
#[Attribute]
class Middleware {
    public array $middleware;

    public function __construct(string ...$middleware) {
        $this->middleware = $middleware;
    }
}

#[Attribute]
class Auth {
    public string $role;

    public function __construct(string $role = 'user') {
        $this->role = $role;
    }
}

// Usar múltiplos attributes
#[Route('/admin')]
#[Auth(role: 'admin')]
#[Middleware('log', 'cache')]
class AdminController {
    public function dashboard(): string {
        return "Dashboard Admin";
    }
}

$reflection = new ReflectionClass(AdminController::class);
foreach ($reflection->getAttributes() as $attr) {
    $instance = $attr->newInstance();
    echo get_class($instance) . ": ";
    if (method_exists($instance, 'role')) {
        echo $instance->role . "\n";
    } elseif (method_exists($instance, 'middleware')) {
        echo implode(', ', $instance->middleware) . "\n";
    } elseif (property_exists($instance, 'path')) {
        echo $instance->path . "\n";
    }
}

echo "\n=== Attribute em Propriedades ===\n";

#[Attribute]
class Length {
    public int $min;
    public int $max;

    public function __construct(int $min = 0, int $max = PHP_INT_MAX) {
        $this->min = $min;
        $this->max = $max;
    }
}

class User {
    #[Length(min: 3, max: 50)]
    public string $name;

    #[Length(min: 5, max: 100)]
    public string $email;
}

$reflectionProp = new ReflectionProperty(User::class, 'name');
$attrs = $reflectionProp->getAttributes();
foreach ($attrs as $attr) {
    $length = $attr->newInstance();
    echo "Nome: min={$length->min}, max={$length->max}\n";
}

echo "\n=== Attribute com Targets Multiplos ===\n";

#[Attribute(Attribute::TARGET_CLASS | Attribute::TARGET_METHOD)]
class Deprecated {
    public string $message;

    public function __construct(string $message = '') {
        $this->message = $message;
    }
}

#[Deprecated('Use NewService instead')]
class OldService {
    #[Deprecated('Use newMethod instead')]
    public function oldMethod(): void {
        echo "Metodo antigo\n";
    }
}

echo "\n=== Validacao de Atributos ===\n";

// Criar attribute com validação
#[Attribute(Attribute::TARGET_METHOD)]
class Cache {
    public int $ttl; // Time to live em segundos

    public function __construct(int $ttl = 3600) {
        if ($ttl < 0) {
            throw new InvalidArgumentException('TTL must be positive');
        }
        $this->ttl = $ttl;
    }
}

class ProductService {
    #[Cache(ttl: 600)]
    public function getProducts(): array {
        return ['Product 1', 'Product 2'];
    }

    #[Cache(ttl: 1800)]
    public function getProduct(int $id): string {
        return "Product $id";
    }
}

$method = new ReflectionMethod(ProductService::class, 'getProducts');
$cacheAttr = $method->getAttributes(Cache::class)[0] ?? null;
if ($cacheAttr) {
    $cache = $cacheAttr->newInstance();
    echo "TTL: {$cache->ttl} segundos\n";
}

echo "\n=== Uso Pratico: Router Simples ===\n";

class Router {
    private array $routes = [];

    public function register(object $controller): void {
        $class = new ReflectionClass($controller);
        
        foreach ($class->getMethods() as $method) {
            foreach ($method->getAttributes(Route::class) as $attr) {
                $route = $attr->newInstance();
                $this->routes[] = [
                    'path' => $route->path,
                    'methods' => $route->methods,
                    'handler' => $class->getName() . '::' . $method->getName(),
                ];
            }
        }
    }

    public function getRoutes(): array {
        return $this->routes;
    }
}

$router = new Router();
$router->register(new UserController());

echo "Rotas registradas:\n";
foreach ($router->getRoutes() as $route) {
    echo "  " . implode(', ', $route['methods']) . " {$route['path']} => {$route['handler']}\n";
}
