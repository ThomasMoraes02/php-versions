<?php
/**
 * NULL, FALSE, TRUE AS TYPES (PHP 8.2+)
 * 
 * O que são:
 * Os valores escalares null, false e true agora podem ser usados
 * como tiposstandalone em type declarations
 * 
 * Antes (PHP 8.1 e anteriores):
 * - null era usado apenas como nullable prefix (?Type)
 * - false e true não eram tipos válidos
 * 
 * Depois (PHP 8.2+):
 * - null como tipo standalone
 * - false como tipo standalone
 * - true como tipo standalone
 * - Útil para funções que retornam exatamente false ou true
 * 
 * Casos de uso:
 * - Tipos de retorno mais precisos
 * - Prevenir erros comuns
 * - Type safety para funções de validação
 */

echo "=== Null, False, True como Tipos - Basico ===\n";

// Função que retorna exatamente null
function findUser(?int $id): null {
    if ($id === null) {
        return null;
    }
    // Simulação de busca
    return null;
}

// Função que retorna exatamente false (não nullable)
function validateEmail(string $email): false {
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return false;
    }
    // Retorna false para emails inválidos específicos
    return false;
}

// Função que retorna exatamente true
function checkPermission(string $permission): true {
    // Lógica de verificação
    return true;
}

// Demonstração
$result = findUser(null);
var_dump($result); // null

echo "\n=== Combinando com Union Types ===\n";

// Retorna int ou null (equivalente a ?int)
function getId(): int|null {
    return null;
}

// Retorna string ou false
function getName(): string|false {
    return false;
}

// Retorna bool ou null (equivalente a ?bool)
function isActive(): bool|null {
    return null;
}

echo "ID: " . var_export(getId(), true) . "\n";
echo "Name: " . var_export(getName(), true) . "\n";
echo "Active: " . var_export(isActive(), true) . "\n";

echo "\n=== False como tipo em validacoes ===\n";

// Função que pode retornar false (erro) ou string (sucesso)
function parseJson(string $json): array|false {
    $result = json_decode($json, true);
    if (json_last_error() !== JSON_ERROR_NONE) {
        return false;
    }
    return $result;
}

$validJson = '{"name": "John", "age": 30}';
$invalidJson = '{invalid json}';

$data = parseJson($validJson);
if ($data !== false) {
    echo "Parse válido: ";
    print_r($data);
} else {
    echo "Parse falhou\n";
}

$data = parseJson($invalidJson);
if ($data === false) {
    echo "JSON inválido detectado\n";
}

echo "\n=== True como tipo em confirmacoes ===\n";

// Função que confirma algo e retorna true ou lança exceção
function confirmTransaction(int $amount): true {
    if ($amount <= 0) {
        throw new InvalidArgumentException('Valor deve ser positivo');
    }
    if ($amount > 10000) {
        throw new InvalidArgumentException('Valor excede limite');
    }
    return true;
}

try {
    $result = confirmTransaction(5000);
    var_dump($result); // true
} catch (Exception $e) {
    echo "Erro: {$e->getMessage()}\n";
}

echo "\n=== Null como tipo standalone ===\n";

// Útil para indicar explicitamente que algo pode ser null
class Config {
    public function __construct(
        public null $defaultValue = null
    ) {}
}

$config = new Config();
var_dump($config->defaultValue); // null

// Equivalente a ?string
function getOptional(): null|string {
    return null;
}

echo "\n=== Boolean como false|true ===\n";

// Bool é equivalente a false|true
// Agora pode ser mais específico

function getStatus(): false {
    return false;
}

function getFlag(): true {
    return true;
}

// bool ainda funciona para compatibilidade
function getLegacy(): bool {
    return true;
}

echo "Status: " . var_export(getStatus(), true) . "\n";
echo "Flag: " . var_export(getFlag(), true) . "\n";

echo "\n=== Casos de uso pratico ===\n";

// Função que retorna o objeto ou false
class UserFinder {
    public function findById(int $id): User|false {
        if ($id <= 0) {
            return false;
        }
        return new User("User $id");
    }
}

// Função que retorna true se válido, false se não
function validatePassword(string $password): false|true {
    if (strlen($password) < 8) {
        return false;
    }
    return true;
}

// Função que pode retornar null (não encontrado) ou objeto
class PostFinder {
    public function findBySlug(string $slug): null|Post {
        if (empty($slug)) {
            return null;
        }
        return new Post($slug);
    }
}

class User {
    public function __construct(public string $name) {}
}

class Post {
    public function __construct(public string $slug) {}
}

$finder = new UserFinder();
$user = $finder->findById(1);
if ($user !== false) {
    echo "Usuário encontrado: {$user->name}\n";
}

echo "\n=== Limitacoes ===\n";
echo "- null, false, true são tipos exatos\n";
echo "- bool é diferente de false|true (bool cobre ambos)\n";
echo "- Útil para APIs que retornam valores específicos\n";
echo "- Melhora a análise estática de código\n";
