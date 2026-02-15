# PHP 8.0 - Novas Funcionalidades

## Visão Geral
PHP 8.0 foi lançado em 26 de novembro de 2020. É uma versão maior com muitas mudanças significativas.

## Funcionalidades Principais

### 1. Named Arguments
- Argumentos passados pelo nome
- Ordem independente
- Pular parâmetros opcionais

### 2. Attributes (Atributos)
- Metadados estruturados para classes, métodos, propriedades
- Substituem PHPDoc annotations
- Sintaxe nativa `#[Attribute]`

### 3. Constructor Property Promotion
- Sintaxe curta para definir propriedades no construtor
-减少 boilerplate código

### 4. Union Types
- Múltiplos tipos para um parâmetro ou retorno
- Sintaxe: `int|float`, `string|null`

### 5. Match Expression
- Switch mais poderoso e seguro
- Retorna valor
- Comparação estrita

### 6. Nullsafe Operator (?->)
- Encadeamento seguro de null
- Substitui verificações condicionais

### 7. JIT (Just-In-Time Compilation)
- Compilação em tempo de execução
- Melhora performance em aplicações CPU-bound

### 8. Novas Funções
- `str_contains()`, `str_starts_with()`, `str_ends_with()`
- `fdiv()` - divisão IEEE 754
- `get_resource_id()`

---

## Como Executar

```bash
docker-compose up -d php80
docker-compose exec php80 php /app/examples/01_named_arguments.php
```
