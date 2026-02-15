<?php
/**
 * ENUMS (PHP 8.1+)
 * 
 * O que são:
 * Tipos enumerados que definem um conjunto fixo de valores
 * Substituem constantes para representar valores limitados
 * 
 * Tipos:
 * - Unit Enums: apenas casos (cases)
 * - Backed Enums: casos com valores (int|string)
 */

echo "=== Unit Enum - Basico ===\n";

enum Status {
    case Draft;
    case Published;
    case Archived;
}

function getStatusLabel(Status $status): string {
    return match ($status) {
        Status::Draft => 'Rascunho',
        Status::Published => 'Publicado',
        Status::Archived => 'Arquivado',
    };
}

$postStatus = Status::Published;
echo "Status: " . getStatusLabel($postStatus) . "\n";
echo "Nome: " . $postStatus->name . "\n";

echo "\n=== Backed Enum (com valores) ===\n";

enum OrderStatus: string {
    case Pending = 'pending';
    case Processing = 'processing';
    case Completed = 'completed';
    case Cancelled = 'cancelled';
}

function processOrder(OrderStatus $status): void {
    echo "Processando pedido com status: {$status->value}\n";
    
    // Comparar com valor
    if ($status === OrderStatus::Pending) {
        echo "Aguardando pagamento\n";
    }
}

processOrder(OrderStatus::Pending);
echo "Value: " . OrderStatus::Pending->value . "\n";

echo "\n=== Backed Enum com Inteiros ===\n";

enum Priority: int {
    case Low = 1;
    case Medium = 5;
    case High = 10;
    case Critical = 100;
}

$ticket = Priority::High;
echo "Prioridade: {$ticket->value}\n";

echo "\n=== Enum from() e tryFrom() ===\n";

$status = OrderStatus::from('completed');
echo "from(): $status->value\n";

$status2 = OrderStatus::tryFrom('invalid');
echo "tryFrom(null): " . var_export($status2, true) . "\n";

echo "\n=== Enum com Metodos ===\n";

enum HttpCode: int {
    case OK = 200;
    case Created = 201;
    case NotFound = 404;
    case ServerError = 500;
    
    public function getMessage(): string {
        return match ($this) {
            self::OK => 'OK',
            self::Created => 'Created',
            self::NotFound => 'Not Found',
            self::ServerError => 'Internal Server Error',
        };
    }
    
    public function isSuccess(): bool {
        return $this->value >= 200 && $this->value < 300;
    }
}

$code = HttpCode::Created;
echo "Mensagem: {$code->getMessage()}\n";
echo "Sucesso: " . ($code->isSuccess() ? 'Sim' : 'Nao') . "\n";

echo "\n=== Enum com Constantes ===\n";

enum Color {
    case Red;
    case Green;
    case Blue;
    
    public const PRIMARY = self::Red;
}

echo "Cor primaria: " . Color::PRIMARY->name . "\n";

echo "\n=== Enum em switch/match ===\n";

$priority = Priority::Critical;

$result = match ($priority) {
    Priority::Low => 'Baixa',
    Priority::Medium => 'Media',
    Priority::High => 'Alta',
    Priority::Critical => 'Critica',
};

echo "Prioridade: $result\n";

echo "\n=== Enum com Interfaces ===\n";

interface Labeled {
    public function getLabel(): string;
}

enum ShipmentStatus implements Labeled {
    case Preparing;
    case Shipped;
    case Delivered;
    
    public function getLabel(): string {
        return match ($this) {
            self::Preparing => 'Em preparacao',
            self::Shipped => 'Enviado',
            self::Delivered => 'Entregue',
        };
    }
}

$status = ShipmentStatus::Shipped;
echo "Status: {$status->getLabel()}\n";

echo "\n=== Enum com Traits ===\n";

trait EnumTrait {
    public function isOneOf(...$cases): bool {
        return in_array($this, $cases);
    }
}

enum PaymentMethod {
    use EnumTrait;
    
    case CreditCard;
    case DebitCard;
    case Pix;
    case Boleto;
}

$method = PaymentMethod::Pix;
echo "E Pix ou Boleto: " . ($method->isOneOf(PaymentMethod::Pix, PaymentMethod::Boleto) ? 'Sim' : 'Nao') . "\n";

echo "\n=== Iterar sobre Enum ===\n";

echo "Todos os status de pedido:\n";
foreach (OrderStatus::cases() as $case) {
    echo "  - {$case->name} = {$case->value}\n";
}

echo "\n=== Enum como Tipo em Funcoes ===\n";

function setStatus(OrderStatus $status): void {
    echo "Status definido para: {$status->value}\n";
}

setStatus(OrderStatus::Completed);

echo "\n=== Comparacao ===\n";

$a = Status::Draft;
$b = Status::Draft;
$c = Status::Published;

var_dump($a === $b); // true
var_dump($a === $c); // false
var_dump($a == $b);  // true

echo "\n=== Serializacao ===\n";

$serialized = serialize(OrderStatus::Pending);
echo "Serialized: $serialized\n";

$unserialized = unserialize($serialized);
echo "Unserialized: {$unserialized->value}\n";

echo "\n=== Limitacoes ===\n";

// Enum nao pode ter propriedades publicas
// Enum nao pode estender outra classe
// Enum nao pode implementarSerializable
// Enum backed precisa de valor unico
