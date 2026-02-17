<?php
/**
 * CONSTRUCTOR PROMOTION FOR FINAL PROPERTIES (PHP 8.4+)
 * 
 * O que é:
 * Permite combinar constructor promotion com properties declaradas
 * como final em classes readonly
 * 
 * Antes (PHP 8.3 e anteriores):
 * - Constructor promotion (PHP 8.0+): public function __construct(public string $name)
 * - Final properties (PHP 8.3+): readonly public final string $name
 * - Não era possível combinar os dois
 * 
 * Depois (PHP 8.4+):
 * - public final function __construct(public readonly string $name)
 * - readonly public function __construct(public final string $name)
 * - Sintaxe mais concisa para Value Objects
 * 
 * Casos de uso:
 * - Value Objects imutáveis
 * - DTOs com validação
 * - Classes com propriedades finais
 */

echo "=== Constructor Promotion + Final Properties ===\n";

// PHP 8.4 permite:
// readonly class com constructor promotion

echo "PHP 8.4 combina:\n";
echo "- Constructor promotion: public string \$name\n";
echo "- Readonly: torna propriedade imutavel\n";
echo "- Final: nao pode ser sobrescrita em subclasses\n";

echo "\n=== Exemplo pratico (PHP 8.4) ===\n";

// Exemplo conceitual (PHP 8.4)
echo "
// Em PHP 8.4:
// readonly class User {
//     public function __construct(
//         public final string \$name,
//         public final string \$email
//     ) {}
// }

// A classe acima cria:
// - Properties name e email (readonly)
// - Sao automaticamente final (nao podem ser sobrescritas)
// - Construtor com promotion
";

echo "\n=== Comparacao de versoes ===\n";

// PHP 8.0 - Constructor Promotion
class User80 {
    public function __construct(
        public string $name,
        public string $email
    ) {}
}

// PHP 8.1 - Readonly Properties
class User81 {
    public function __construct(
        public readonly string $name,
        public readonly string $email
    ) {}
}

// PHP 8.3 - Readonly Class
readonly class User83 {
    public function __construct(
        public string $name,
        public string $email
    ) {}
}

// PHP 8.4 - Final Properties + Promotion (CONCEITUAL)
echo "PHP 8.4 permitira:\n";
echo "readonly class User84 {\n";
echo "    public function __construct(\n";
echo "        public final string \$name,\n";
echo "        public final string \$email\n";
echo "    ) {}\n";
echo "}\n";

echo "\n=== Value Objects com PHP 8.4 ===\n";

// Value Object completo (PHP 8.4 conceito)
echo "
// readonly class Money {
//     public function __construct(
//         public final float \$amount,
//         public final string \$currency = 'BRL'
//     ) {}
// }
";

echo "\n=== Beneficios ===\n";

echo "1. Menos codigo boilerplate\n";
echo "2. Propriedades automaticamente readonly\n";
echo "3. Final previne sobrescrita em subclasses\n";
echo "4. Excelente para Value Objects\n";
echo "5. Imutabilidade garantida\n";

echo "\n=== Exemplo completo (PHP 8.4+) ===\n";

echo "
// Value Object: Dinheiro
readonly class Money {
    public function __construct(
        public final float \$amount,
        public final string \$currency = 'BRL'
    ) {}

    public function add(Money \$other): Money {
        if (\$other->currency !== \$this->currency) {
            throw new InvalidArgumentException('Moedas diferentes');
        }
        return new Money(\$this->amount + \$other->amount, \$this->currency);
    }

    public function format(): string {
        return number_format(\$this->amount, 2, ',', '.') . ' ' . \$this->currency;
    }
}

// Value Object: Endereco
readonly class Address {
    public function __construct(
        public final string \$street,
        public final string \$city,
        public final string \$state,
        public final string \$zipCode
    ) {}

    public function toString(): string {
        return \"\$this->street, \$this->city - \$this->state, \$this->zipCode\";
    }
}
";

echo "\n=== Limitacoes (PHP 8.4) ===\n";
echo "- Requer PHP 8.4+\n";
echo "- Apenas funciona em classes readonly\n";
echo "- Final properties nao podem ter valor padrao (exceto se nullable)\n";
echo "- Excelente para Value Objects e DTOs imutaveis\n";
