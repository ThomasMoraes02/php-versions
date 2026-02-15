# PHP 8.1 - Novas Funcionalidades

## Funcionalidades Principais

### 1. Enums
- Tipos enumerados nativos
- Backed Enums (com valores)

### 2. Readonly Properties
- Propriedades que podem ser atribuídas uma vez
- Imutabilidade para DTOs

### 3. First-class Callable Syntax
- Sintaxe `$fn = fn(...) => ...`
- Substitui `Closure::fromCallable()`

### 4. Fibers
- Concorrência leve (async/await)

### 5. Intersection Types
- Múltiplos tipos simultâneos (implementa X E Y)

### 6. never return type
- Funções que não retornam (lançam exceção ou exit)

### 7. new em Initializers
- Usar `new Class()` como valor padrão

### 8. Final class constants
- Constantes que não podem ser sobrescritas

---

## Como Executar

```bash
docker-compose up -d php81
docker-compose exec php81 php /app/examples/01_enums.php
```
