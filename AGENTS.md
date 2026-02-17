# AGENTS.md - PHP Study Project

## Project Overview

This is a PHP study project demonstrating features across PHP versions 7.4 through 8.4. Each version has its own directory with examples and a dedicated Docker container.

## Directory Structure

```
php-project/
├── docker-compose.yml    # Docker orchestration
├── Makefile             # Convenience commands
├── php74/               # PHP 7.4 examples
├── php80/               # PHP 8.0 examples
├── php81/               # PHP 8.1 examples
├── php82/               # PHP 8.2 examples
├── php83/               # PHP 8.3 examples
└── php84/               # PHP 8.4 examples
```

## Build/Lint/Test Commands

### Running Examples

```bash
# Start all containers
make up

# Run a specific example (use correct PHP version)
make run74 file=01_arrow_functions
make run80 file=01_named_arguments
make run81 file=01_enums
make run82 file=01_*
make run83 file=01_*
make run84 file=01_*

# List available examples for a version
make test74
make test80

# Access shell in container
make shell74
make shell80
```

### Direct Docker Commands

```bash
# Run example directly
docker compose exec php80 php /app/examples/01_named_arguments.php

# Access container shell
docker compose exec php80 sh

# View logs
docker compose logs -f

# Stop all
docker compose down
```

### Single Test Execution

To run a single example, use:

```bash
# Via Makefile
make run80 file=01_named_arguments

# Via Docker directly
docker compose exec php80 php /app/examples/01_named_arguments.php
```

Note: This project does NOT have PHPUnit or formal tests. Examples are standalone PHP files demonstrating language features.

## Code Style Guidelines

### General Conventions

- **PHP Opening Tag**: Use `<?php` (not short tags `<?`)
- **Indentation**: 4 spaces (no tabs)
- **Line Endings**: Unix-style LF
- **File Encoding**: UTF-8
- **Closing Tag**: Omit `?>` at end of pure PHP files

### Naming Conventions

- **Classes**: PascalCase (e.g., `UserService`, `OrderController`)
- **Methods**: camelCase (e.g., `getUser()`, `processOrder()`)
- **Variables**: camelCase (e.g., `$userName`, `$orderList`)
- **Constants**: UPPER_CASE with underscores (e.g., `MAX_RETRY_COUNT`)
- **Functions**: camelCase (e.g., `calculateTotal()`)
- **Enums**: PascalCase (e.g., `OrderStatus`, `Priority`)
- **Enum Cases**: PascalCase (e.g., `OrderStatus::Pending`)

### Type Declarations

- Always use return type hints when possible
- Use nullable types with `?` prefix (e.g., `?string`)
- Use union types for multiple types (PHP 8.0+, e.g., `int|string`)
- Use `mixed` sparingly (PHP 8.0+)
- Use `never` for functions that never return (PHP 8.1+)

```php
// Good examples
public function getName(): string
public function findById(?int $id): ?User
public function process(): never
public function setConfig(array|string $config): void
```

### Properties

- Always declare types for properties (PHP 7.4+ typed properties)
- Use visibility keywords: `public`, `protected`, `private`
- Consider readonly for immutable properties (PHP 8.1+)
- Use constructor property promotion when appropriate (PHP 8.0+)

```php
// Good examples
public string $name;
public ?string $email = null;
public readonly int $id;
public function __construct(
    public string $name,
    private string $apiKey,
) {}
```

### Control Structures

- Always use braces even for single-line statements
- Use `elseif` instead of `else if`
- Use match expression instead of switch when appropriate (PHP 8.0+)

```php
// Good
if ($condition) {
    doSomething();
}

// Match expression (PHP 8.0+)
$result = match ($status) {
    Status::Pending => 'Aguardando',
    Status::Active => 'Ativo',
    default => 'Desconhecido',
};
```

### Arrays and Collections

- Use short array syntax `[]` instead of `array()`
- Use trailing comma after last element (PHP 8.0+)
- Consider using enum instead of const arrays for fixed values (PHP 8.1+)

### Error Handling

- Use exceptions for error handling
- Use try-catch blocks for recoverable errors
- Consider custom exception classes for domain errors

### Comments and Documentation

- Use DocBlocks (`/** */`) for classes, methods, and complex functions
- Document return types, parameter types, and exceptions
- Comments in this project are in Portuguese
- Include practical examples in DocBlocks

### Best Practices

1. **Single Responsibility**: Each class/function should do one thing
2. **Dependency Injection**: Inject dependencies via constructor
3. **Early Returns**: Return early when conditions are not met
4. **Meaningful Names**: Use descriptive, intent-revealing names
5. **Magic Numbers**: Use constants instead of hardcoded values
6. **Type Safety**: Leverage PHP's type system fully

### PSR Standards

This project follows PSR-4 autoloading:

```json
{
    "autoload": {
        "psr-4": {
            "App\\": "src/"
        }
    }
}
```

### Adding New Examples

1. Create file in appropriate version directory: `phpXX/examples/`
2. Use descriptive name: `XX_feature_name.php`
3. Add documentation block at top explaining the feature
4. Include Portuguese comments explaining the code
5. Test by running: `make runXX file=XX_feature_name`

### Git Conventions

- Commit messages in English
- Use meaningful commit descriptions
- This is a study project - commits are optional

## Environment Notes

- Uses official PHP CLI Docker images
- Each PHP version has isolated container
- Containers persist with `sleep infinity` command
- No database or external services required
