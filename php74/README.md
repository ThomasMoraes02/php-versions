# PHP 7.4 - Novas Funcionalidades

## Visão Geral
PHP 7.4 foi lançado em 28 de novembro de 2019. É a última versão da linha 7.x antes do PHP 8.

## Funcionalidades Principais

### 1. Arrow Functions (Funções de Seta)
- Sintaxe mais concisa para funções anônimas
- Captura automática de variáveis do escopo pai por valor
- Ideal para operações de array_map, filter, reduce

### 2. Typed Properties (Propriedades Tipadas)
- Declaração de tipos em propriedades de classe
- Suporta: int, float, string, bool, array, object, iterable, self, parent, classes

### 3. Null Coalescing Assignment Operator (??=)
- Atribuição condicional quando valor é null

### 4. Spread Operator in Arrays
- Unpack de arrays dentro de outros arrays

### 5. Numeric Literal Separator
- Separadores numéricos com underscore para legibilidade

### 6. Covariant Returns e Contravariant Parameters
- Melhora no sistema de tipos para herança

### 7. Preloading
- Melhora de performance carregando arquivos no OPcache antecipadamente

### 8. Foreign Function Interface (FFI)
- Permite chamar funções C diretamente do PHP

---

## Como Executar os Exemplos

```bash
# Subir o container
docker-compose up -d php74

# Executar dentro do container
docker-compose exec php74 php /app/examples/arrow_functions.php
docker-compose exec php74 php /app/examples/typed_properties.php

# Ou simplesmente entrar no container
docker-compose exec php74 sh
php exemplos/arrow_functions.php
```
