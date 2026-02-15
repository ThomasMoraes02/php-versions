# PHP 8.2 - Novas Funcionalidades

## Funcionalidades Principais

### 1. Readonly Classes
- Classe inteira como readonly
- Todas as propriedades automaticamente readonly

### 2. Trait Constants
- Definir constantes em traits

### 3. DNF Types (Disjoint Normal Form)
- Combinação de union e intersection types

### 4. null, false, true como tipos independentes

### 5. Deprecation of Dynamic Properties
- properties dinâmicas serão removidas no PHP 9.0

---

## Como Executar

```bash
docker-compose up -d php82
docker-compose exec php82 php /app/examples/01_readonly_classes.php
```
