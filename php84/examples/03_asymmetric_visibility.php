<?php
/**
 * ASYMMETRIC VISIBILITY (PHP 8.4+)
 * 
 * O que é:
 * Permite definir visibilidades diferentes para leitura (get)
 * e escrita (set) de uma propriedade
 * 
 * Antes (PHP 8.3 e anteriores):
 * - public, protected, private eram simétricos
 * - Precisava de getters/setters para controle granular
 * 
 * Depois (PHP 8.4+):
 * - public int $prop { get; private set; }
 * - protected string $data { private get; public set; }
 * - Leitura e escrita com visibilidades independentes
 * 
 * Casos de uso:
 * - Propriedades somente-leitura de fora
 * - Propriedades editáveis internamente mas legíveis publicamente
 * - Encapsulamento mais fino
 */

echo "=== Asymmetric Visibility - Conceito ===\n";

echo "PHP 8.4 introduz visibilidade assimetrica para propriedades\n\n";

// Em PHP 8.4, a sintaxe é:
// class User {
//     public string $name { get; private set; }
// }

// Isso permite:
// - Ler $user->name de qualquer lugar
// - Apenas a classe pode modificar $user->name

// Exemplo sem sintaxe nova (compatível)
class UserLegacy {
    private string $_name = '';

    public function __construct(string $name) {
        $this->_name = $name;
    }

    public function getName(): string {
        return $this->_name;
    }

    private function setName(string $name): void {
        $this->_name = $name;
    }
}

$user = new UserLegacy('João');
echo "Nome: {$user->getName()}\n";

echo "\n=== Getter-only (PHP 8.1+ readonly) ===\n";

// Com PHP 8.1+, readonly properties são getter-only
class Article {
    public function __construct(
        public readonly string $title,
        public readonly DateTime $publishedAt
    ) {}
}

$article = new Article('Hello World', new DateTime());
echo "Titulo: {$article->title}\n";
echo "Publicado: {$article->publishedAt->format('Y-m-d')}\n";
// $article->title = 'New'; // ERRO! Readonly

echo "\n=== Private setter com getter público ===\n";

// Padrão comum em PHP 8.4+
// class Product {
//     public float $price { get; private set; }
// }

class ProductLegacy {
    private float $_price = 0;

    public function __construct(float $price) {
        $this->setPrice($price);
    }

    public function getPrice(): float {
        return $this->_price;
    }

    private function setPrice(float $price): void {
        if ($price < 0) {
            throw new InvalidArgumentException('Preço não pode ser negativo');
        }
        $this->_price = $price;
    }
}

$product = new ProductLegacy(100);
echo "Preço: {$product->getPrice()}\n";

echo "\n=== Casos de uso prático ===\n";

// 1. Propriedade imutável após construção
class Config {
    public function __construct(
        private string $_environment,
        private string $_version
    ) {}

    public function getEnvironment(): string {
        return $this->_environment;
    }

    public function getVersion(): string {
        return $this->_version;
    }
}

$config = new Config('production', '1.0.0');
echo "Ambiente: {$config->getEnvironment()}\n";
echo "Versão: {$config->getVersion()}\n";

// 2. Logging de acessos
class SecureValue {
    private string $_value = 'secret';

    public function getValue(): string {
        echo "Valor acessado!\n";
        return $this->_value;
    }

    public function updateValue(string $value): void {
        echo "Valor modificado!\n";
        $this->_value = $value;
    }
}

$secure = new SecureValue();
echo $secure->getValue();
$secure->updateValue('newsecret');

echo "\n=== Quando PHP 8.4 estiver disponivel ===\n";

echo "Com PHP 8.4, a sintaxe será:\n\n";

echo "
// Getter público, setter privado
class User {
    public string \$name { get; private set; }
}

// Getter público, setter protegido (classe e subclasses)
class Article {
    public string \$title { get; protected set; }
}

// Apenas getter (leituraonly)
class Config {
    public string \$environment { get; }
}
";

echo "\n=== Limitacoes ===\n";
echo "- Asymmetric visibility requer PHP 8.4+\n";
echo "- Não funciona com static properties\n";
echo "- Combina bem com property hooks\n";
echo "- Melhora encapsulamento sem boilerplate\n";
