<?php
/**
 * INTERSECTION TYPES (PHP 8.1+)
 * 
 * O que são:
 * Permitem combinar múltiplos tipos em um único parâmetro ou retorno
 * O valor DEVE implementar TODOS os tipos especificados
 * 
 * Sintaxe:
 * Type1&Type2&Type3
 * 
 * Diferença de Union Types (|):
 * - Union: aceita um OU outro tipo
 * - Intersection: deve ser ambos os tipos simultaneamente
 * 
 * Casos de uso:
 * - Interfaces múltiplas
 * - Classes que extendem e implementam
 * - Traços (traits)
 */

echo "=== Intersection Types - Basico ===\n";

interface Serializable {
    public function serialize(): string;
}

interface Loggable {
    public function log(): string;
}

// Uma classe pode implementar múltiplas interfaces
class User implements Serializable, Loggable {
    public function __construct(
        public string $name,
        public string $email
    ) {}

    public function serialize(): string {
        return json_encode(['name' => $this->name, 'email' => $this->email]);
    }

    public function log(): string {
        return "User: {$this->name} ({$this->email})";
    }
}

class Product implements Serializable {
    public function __construct(public string $title) {}

    public function serialize(): string {
        return json_encode(['title' => $this->title]);
    }
}

function processItem(Serializable&Loggable $item): void {
    echo "Serializado: {$item->serialize()}\n";
    echo "Logavel: {$item->log()}\n";
}

$user = new User('João', 'joao@email.com');
processItem($user);

// Product não implementa Loggable, então daria erro:
// processItem(new Product('Livro'));

echo "\n=== Intersection com classes abstratas ===\n";

abstract class Animal {
    abstract public function speak(): string;
}

abstract class Named {
    abstract public function getName(): string;
}

// Classe concreta que extende Animal E implementa Named
class Dog extends Animal implements Named {
    public function speak(): string {
        return 'Au au!';
    }

    public function getName(): string {
        return 'Rex';
    }
}

function introduce(Animal&Named $entity): void {
    echo "{$entity->getName()} diz: {$entity->speak()}\n";
}

$dog = new Dog();
introduce($dog);

echo "\n=== Intersection em retorno de funcao ===\n";

interface Reader {
    public function read(): string;
}

interface Writer {
    public function write(string $data): void;
}

// Retorna algo que é tanto Reader quanto Writer
function createFileHandler(): Reader&Writer {
    return new class implements Reader, Writer {
        private string $content = '';

        public function read(): string {
            return $this->content;
        }

        public function write(string $data): void {
            $this->content = $data;
        }
    };
}

$handler = createFileHandler();
$handler->write('Hello, World!');
echo "Lido: {$handler->read()}\n";

echo "\n=== Intersection com Trais ===\n";

trait TimestampTrait {
    public function getCreatedAt(): DateTime {
        return new DateTime();
    }
}

trait IdTrait {
    public function getId(): int {
        return 1;
    }
}

class Entity {
    use TimestampTrait;
    use IdTrait;
}

function getEntityInfo(Entity&TimestampTrait&IdTrait $entity): void {
    echo "ID: {$entity->getId()}\n";
    echo "Criado em: {$entity->getCreatedAt()->format('Y-m-d H:i:s')}\n";
}

$entity = new Entity();
getEntityInfo($entity);

echo "\n=== Limitacoes ===\n";

// Intersection types não funcionam com:
// - Tipos primitivos (int, string, etc.)
// - Tipos nullable (?Type)
// - void como tipo único
// - self, parent, static

echo "Intersection types são úteis para tipagem forte de classes\n";
echo "que precisam satisfazer múltiplas interfaces simultaneamente\n";
