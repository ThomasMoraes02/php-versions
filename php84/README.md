# PHP 8.4 - Novas Funcionalidades

## Funcionalidades Principais

### 1. Property Hooks
- Getters/setters integrados às propriedades
- Sintaxe nativa para computed properties

### 2. Lazy Objects
- Objetos com inicialização adiada

### 3. Asymmetric Visibility
- Visibilidade diferente para get e set

### 4. Pipe Operator (|>)
- Operador pipe para chaining de funções

### 5. #[\Deprecated] Attribute
- Marcar funcionalidades como deprecated

---

## Como Executar

```bash
docker-compose up -d php84
docker-compose exec php84 php /app/examples/01_property_hooks.php
```
