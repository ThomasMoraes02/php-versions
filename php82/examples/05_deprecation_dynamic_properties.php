<?php
/**
 * DEPRECIATION OF DYNAMIC PROPERTIES (PHP 8.2+)
 * 
 * O que são Dynamic Properties?
 * Propriedades que não são declaradas na classe, mas podem ser
 * adicionadas dinamicamente a objetos em tempo de execução.
 * 
 * O que mudou no PHP 8.2:
 * - Dynamic properties são DEPRECATED em classes normais
 * - Ainda funcionam em stdClass e classes que implementam ArrayAccess
 * - Geram warning E_DEPRECATED quando usadas
 * 
 * O que fazer:
 * - Declarar propriedades explicitamente
 - Usar classesreadonly quando possível
 - Usar ArrayAccess se precisar de acesso dinâmico
 */

echo "=== Dynamic Properties - O que sao ===\n";

// Em PHP 8.2+,dynamic properties geram deprecated
// Antes (PHP 8.1 e anteriores):
// $obj = new stdClass();
// $obj->dynamicProperty = 'value'; // Funciona

// Com classes normais - DEPRECATED
class OldStyle {
    public string $name = 'default';
}

// Isso vai gerar deprecated em PHP 8.2+
$obj = new OldStyle();
$obj->name = 'John';
// $obj->dynamic = 'value'; // Deprecated!

echo "Propriedade declarada: {$obj->name}\n";

echo "\n=== stdClass ainda funciona ===\n";

// stdClass continua suportando dynamic properties
$dynamic = new stdClass();
$dynamic->name = 'Dynamic';
$dynamic->value = 123;
$dynamic->nested = new stdClass();
$dynamic->nested->deep = 'deep value';

echo "Nome: {$dynamic->name}\n";
echo "Valor: {$dynamic->value}\n";
echo "Aninhado: {$dynamic->nested->deep}\n";

echo "\n=== ArrayAccess ainda funciona ===\n";

// Classes que implementam ArrayAccess também funcionam
class DynamicContainer implements ArrayAccess {
    private array $data = [];

    public function offsetSet($offset, $value): void {
        $this->data[$offset] = $value;
    }

    public function offsetGet($offset): mixed {
        return $this->data[$offset] ?? null;
    }

    public function offsetExists($offset): bool {
        return isset($this->data[$offset]);
    }

    public function offsetUnset($offset): void {
        unset($this->data[$offset]);
    }
}

$container = new DynamicContainer();
$container['key'] = 'value';
$container['another'] = ['nested' => 'array'];

echo "Chave: {$container['key']}\n";
echo "Aninhado: {$container['another']['nested']}\n";

echo "\n=== #[\AllowDynamicProperties] ===\n";

#[AllowDynamicProperties]
class FlexibleClass {
    public string $declared = 'I exist';
}

$flex = new FlexibleClass();
$flex->declared = 'Changed';
$flex->dynamic = 'Added'; // Funciona com o atributo

echo "Declarado: {$flex->declared}\n";
echo "Dinâmico: {$flex->dynamic}\n";

echo "\n=== Padrao correto para classes ===\n";

// Correct way: declare all properties
class User {
    public function __construct(
        public string $name,
        public string $email,
        public ?string $phone = null,
        public array $roles = ['user'],
        private ?string $passwordHash = null
    ) {}

    public function setPassword(string $password): void {
        $this->passwordHash = password_hash($password, PASSWORD_BCRYPT);
    }

    public function getPhone(): ?string {
        return $this->phone;
    }
}

$user = new User('João', 'joao@email.com', '11999999999', ['admin']);
echo "Nome: {$user->name}\n";
echo "Telefone: {$user->getPhone()}\n";

echo "\n=== Migration path ===\n";

// Se você tem código legado com dynamic properties:

#[AllowDynamicProperties]
class LegacyUser {
    private array $properties = [];

    public function __get(string $name): mixed {
        return $this->properties[$name] ?? null;
    }

    public function __set(string $name, mixed $value): void {
        $this->properties[$name] = $value;
    }

    public function __isset(string $name): bool {
        return isset($this->properties[$name]);
    }
}

// Isso funciona sem deprecated
$legacy = new LegacyUser();
$legacy->name = 'Legacy User';
$legacy->customField = 'custom value';

echo "Nome: {$legacy->name}\n";
echo "Custom: {$legacy->customField}\n";

echo "\n=== Anonymous classes ===\n";

// Anonymous classes também suportam dynamic properties
// Mas isso gera deprecated
$anon = new class {
    public string $fixed = 'fixed';
};
// $anon->dynamic = 'deprecated'; // Deprecated!

echo "Fixo: {$anon->fixed}\n";

echo "\n=== Best Practices ===\n";

echo "1. Sempre declare propriedades explicitamente\n";
echo "2. Use #[AllowDynamicProperties] apenas quando necessário\n";
echo "3. Para dados flexíveis, use ArrayAccess ou stdClass\n";
echo "4. Considere usar readonly classes para imutabilidade\n";
echo "5. Migre código legado para usar propriedades declaradas\n";

echo "\n=== Detectando dynamic properties ===\n";

class TestClass {
    public string $public = 'public';
    protected string $protected = 'protected';
    private string $private = 'private';
}

$test = new TestClass();
// $test->nonexistent = 'value'; // Deprecated!

echo "Propriedades declaradas existem normalmente\n";
