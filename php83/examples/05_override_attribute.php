<?php
/**
 * #[\OVERRIDE] ATTRIBUTE (PHP 8.3+)
 * 
 * O que é:
 * Atributo que marca explicitamente que um método deve sobrescrever
 * um método da classe pai ou interface
 * 
 * Antes (PHP 8.2 e anteriores):
 * - Precisava escrever @inheritDoc ou confiar em documentação
 * - Erro só aparecia em runtime se não houvesse método pai
 * 
 * Depois (PHP 8.3+):
 * - Erro em tempo de compilação se o método não existir na classe pai
 * - Melhora a manutenibilidade e catching de erros
 * - Mais explícito sobre intent
 * 
 * Casos de uso:
 * - Prevenir erros de digitação em sobrescritas
 * - Documentar intenção de sobrescrever
 * - Refactoring seguro
 */

echo "=== #[\Override] - Basico ===\n";

abstract class Animal {
    abstract public function speak(): string;
}

class Dog extends Animal {
    #[\Override]
    public function speak(): string {
        return 'Au au!';
    }
}

$dog = new Dog();
echo "Cachorro diz: {$dog->speak()}\n";

echo "\n=== Com interface ===\n";

interface Renderable {
    public function render(): string;
}

class Button implements Renderable {
    #[\Override]
    public function render(): string {
        return '<button>Click me</button>';
    }
}

$button = new Button();
echo $button->render() . "\n";

echo "\n=== Prevenindo erros ===\n";

class ParentClass {
    public function calculate(): int {
        return 10 + 5;
    }
}

// Erro: método calculate() não existe na classe pai
// class ChildClass extends ParentClass {
//     #[\Override]
//     public function calculate(); // ERRO! Método não existe no pai
// }

class CorrectChild extends ParentClass {
    #[\Override]
    public function calculate(): int {
        return 10 * 5;
    }
}

$child = new CorrectChild();
echo "Calculo: {$child->calculate()}\n";

echo "\n=== Com heranca multipla ===\n";

interface Readable {
    public function read(): string;
}

interface Writable {
    public function write(string $data): void;
}

class FileHandler implements Readable, Writable {
    #[\Override]
    public function read(): string {
        return 'file contents';
    }

    #[\Override]
    public function write(string $data): void {
        echo "Writing: $data\n";
    }
}

$handler = new FileHandler();
echo $handler->read();
$handler->write('new data');

echo "\n=== Com abstract classes ===\n";

abstract class Shape {
    abstract public function area(): float;
    public function describe(): string {
        return "Area: " . $this->area();
    }
}

class Circle extends Shape {
    public function __construct(public float $radius) {}

    #[\Override]
    public function area(): float {
        return pi() * $this->radius ** 2;
    }
}

$circle = new Circle(5);
echo $circle->describe() . "\n";

echo "\n=== Casos de uso pratico ===\n";

interface Repository {
    public function find(int $id): ?object;
    public function findAll(): array;
    public function save(object $entity): void;
    public function delete(int $id): void;
}

class UserRepository implements Repository {
    private array $users = [];

    #[\Override]
    public function find(int $id): ?object {
        return $this->users[$id] ?? null;
    }

    #[\Override]
    public function findAll(): array {
        return array_values($this->users);
    }

    #[\Override]
    public function save(object $entity): void {
        // Save logic
        echo "Salvando usuario\n";
    }

    #[\Override]
    public function delete(int $id): void {
        unset($this->users[$id]);
        echo "Usuario deletado\n";
    }
}

$repo = new UserRepository();
$repo->save(new stdClass());
$repo->delete(1);

echo "\n=== Com trait ===\n";

trait Timestampable {
    #[\Override]
    public function __get(string $name): mixed {
        if ($name === 'createdAt' || $name === 'updatedAt') {
            return new DateTime();
        }
        return null;
    }
}

class TimestampedEntity {
    use Timestampable;
}

$entity = new TimestampedEntity();
echo "Created at: " . $entity->createdAt->format('Y-m-d H:i:s') . "\n";

echo "\n=== Erros comuns que o #[\Override] captura ===\n";

// Erro 1: Nome do metodo errado
// class WrongName extends ParentClass {
//     #[\Override]
//     public function calculateTotal(): int { // ERRO! Nao existe no pai
//         return 100;
//     }
// }

// Erro 2: Assinatura diferente
// class WrongSignature extends ParentClass {
//     #[\Override]
//     public function calculate(string $x): int { // ERRO! Assinatura diferente
//         return 0;
//     }
// }

// Erro 3: Tentando sobrescrever metodo que nao existe
// class NoParentMethod extends ParentClass {
//     #[\Override]
//     public function nonexistent(): void {} // ERRO!
// }

echo "Os erros acima seriam capturados em tempo de compilacao\n";

echo "\n=== Limitacoes ===\n";
echo "- So pode ser usado em metodos, nao em propriedades\n";
echo "- O metodo deve existir em classe pai ou interface\n";
echo "- A assinatura deve sercompativel (same signature)\n";
echo "- Melhora a deteccao de erros durante o desenvolvimento\n";
