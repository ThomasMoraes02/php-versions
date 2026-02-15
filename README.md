# PHP Study Project

Projeto de estudos das versões do PHP a partir da 7.4, com exemplos práticos das novas funcionalidades de cada versão.

## Estrutura do Projeto

```
php-study/
├── docker-compose.yml      # Orquestrador de containers
├── Makefile               # Comandos úteis
├── php74/                # PHP 7.4
│   ├── examples/         # Exemplos práticos
│   ├── composer.json     # Dependências (um por versão)
│   └── README.md        # Documentação da versão
├── php80/                # PHP 8.0
├── php81/                # PHP 8.1
├── php82/                # PHP 8.2
├── php83/                # PHP 8.3
└── php84/                # PHP 8.4
```

## Por que Docker?

- **Isolamento**: Cada versão do PHP em seu próprio container
- **Leveza**: Imagens oficiais PHP CLI
- **Consistência**: Funciona em qualquer ambiente
- **Simplicidade**: Sem necessidade de instalar PHP localmente

## Começando

### 1. Subir todos os containers

```bash
# Subir todos
docker-compose up -d

# Ou apenas uma versão específica
docker-compose up -d php74
docker-compose up -d php80
docker-compose up -d php81
docker-compose up -d php82
docker-compose up -d php83
docker-compose up -d php84
```

### 2. Executar Exemplos

```bash
# PHP 7.4
docker-compose exec php74 php /app/examples/01_arrow_functions.php

# PHP 8.0
docker-compose exec php80 php /app/examples/01_named_arguments.php

# PHP 8.1
docker-compose exec php81 php /app/examples/01_enums.php
```

### 3. Usando o Makefile

```bash
# Listar todos os comandos disponíveis
make help

# Executar exemplo específico
make run74 file=01_arrow_functions

# Executar todos os exemplos de uma versão
make test74
```

### 4. Acessar Terminal Interativo

```bash
docker-compose exec php80 sh
php exemplos/01_named_arguments.php
```

## Funcionalidades por Versão

### PHP 7.4 (Novembro 2019)
- Arrow Functions (`fn() =>`)
- Typed Properties
- Null Coalescing Assignment (`??=`)
- Spread Operator em Arrays
- Numeric Literal Separator (`1_000_000`)
- Preloading
- FFI (Foreign Function Interface)

### PHP 8.0 (Novembro 2020)
- Named Arguments
- Attributes (Atributos)
- Constructor Property Promotion
- Union Types (`int|string`)
- Match Expression
- Nullsafe Operator (`?->`)
- JIT Compiler
- str_contains(), str_starts_with(), str_ends_with()

### PHP 8.1 (Novembro 2021)
- Enums
- Readonly Properties
- First-class Callable Syntax (`fn(...)`)
- Fibers (concorrência)
- Intersection Types (`Type1&Type2`)
- never return type
- new em Initializers
- Final class constants
- Array unpacking com string keys

### PHP 8.2 (Dezembro 2022)
- Readonly Classes
- Trait Constants
- DNF Types
- null, false, true como tipos
- Deprecation of Dynamic Properties

### PHP 8.3 (Novembro 2023)
- Typed Class Constants
- Readonly Amendments (cloning)
- Dynamic Class Constant Fetch
- json_validate()
- #[\Override] Attribute

### PHP 8.4 (Novembro 2024)
- Property Hooks
- Lazy Objects
- Asymmetric Visibility
- Pipe Operator (`|>`)
- #[\Deprecated] Attribute
- Constructor promotion para final properties

## Composer

Cada diretório tem seu próprio `composer.json` porque:
- Cada versão do PHP pode precisar de versões diferentes de packages
- Mantém o ambiente isolado e limpo
- Permite testar compatibilidade de bibliotecas por versão

## Adicionar Novos Exemplos

1. Crie o arquivo em `phpXX/examples/`
2. Use o nome descritivo: `XX_feature_name.php`
3. Adicione documentação no topo do arquivo
4. Execute para testar

## Dicas

- Use `docker-compose logs -f php74` para ver logs
- Use `docker-compose down` para parar tudo
- Cada container usa imagem oficial `php:X-cli`
- Os containers usam `sleep infinity` para ficar ativos

## Referências

- [PHP Manual - Migration Guides](https://www.php.net/manual/en/migration74.new-features.php)
- [PHP 8 Features](https://stitcher.io/blog/new-in-php-74)
- [PHP Watch - Versions](https://php.watch/versions)

---

**Nota**: Este é um projeto de estudos. Os exemplos são para aprendizado prático das funcionalidades de cada versão do PHP.
