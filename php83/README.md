# PHP 8.3 - Novas Funcionalidades

## Funcionalidades Principais

### 1. Typed Class Constants
- Constantes de classe com tipos declarados

### 2. Readonly Amendments
- Reinitialization during cloning
- Anonymous classes readonly

### 3. Dynamic Class Constant Fetch
- Acesso dinâmico: `Class::{$name}`

### 4. json_validate()
- Validar JSON sem decodificar

### 5. #[\Override] Attribute
- Garantir override de método pai

---

## Como Executar

```bash
docker-compose up -d php83
docker-compose exec php83 php /app/examples/01_typed_class_constants.php
```
