<?php
/**
 * #[\DEPRECATED] ATTRIBUTE (PHP 8.4+)
 * 
 * O que é:
 * Atributo para marcar classes, métodos, funções ou constantes
 * como depreciadas (obsoletas)
 * 
 * Antes (PHP 8.3 e anteriores):
 * - Precisava usar @deprecated no DocBlock
 * - Não era machine readable
 * - Apenas warning em runtime
 * 
 * Depois (PHP 8.4+):
 * - Atributo formal #[\Deprecated]
 * - Pode incluir mensagem de substituição
 * - Facilita migração e tooling
 * 
 * Casos de uso:
 * - Alertar sobre APIs obsoletas
 * - Guiarem migração para novo código
 * - Deprecation notices mais robustas
 */

echo "=== #[\Deprecated] Attribute - Basico ===\n";

echo "PHP 8.4 permite marcar codigo como deprecated com atributo\n";
echo "Sintaxe: #[\Deprecated('mensagem', 'versao')]\n";

echo "\n=== Deprecated em classes ===\n";

echo "Classe deprecated:\n";
echo "#[\Deprecated('Use NewApi instead', 'v2.0')]\n";
echo "class OldApi { }\n";

echo "\n=== Deprecated em metodos ===\n";

echo "Metodo deprecated:\n";
echo "#[\Deprecated('Use add() instead', 'v2.0')]\n";
echo "public function sum() { }\n";

echo "\n=== Deprecated em funcoes ===\n";

echo "Funcao deprecated:\n";
echo "#[\Deprecated('Use calculateTotal() instead', 'v3.0')]\n";
echo "function calculate() { }\n";

echo "\n=== Mensagem de deprecacao ===\n";

echo "A mensagem de deprecated inclui:\n";
echo "- O que usar em vez do codigo obsoleto\n";
echo "- A versao em que foi depreciado\n";
echo "- Pode ser recuperada via Reflection\n";

echo "\n=== Casos de uso pratico ===\n";

// 1. Migracao gradual de API
echo "1. Migracao de API:\n";
echo "   #[\Deprecated('Use processPayment() instead', 'v2.0')]\n";
echo "   public function pay() { }\n\n";

// 2. Renomeacao de metodos
echo "2. Renomeacao de metodos:\n";
echo "   #[\Deprecated('Use findById() instead', 'v3.0')]\n";
echo "   public function getUser() { }\n\n";

// 3. Substituicao de classes
echo "3. Substituicao de classes:\n";
echo "   #[\Deprecated('Use LoggerInterface from psr/log')]\n";
echo "   class LegacyLogger { }\n";

echo "\n=== Beneficios ===\n";

echo "- IDEs podem mostrar warnings\n";
echo "- Analise estatica pode detectar uso\n";
echo "- Documentacao automatica gerada\n";
echo "- Migracoes mais faceis de rastrear\n";
echo "- Suporte a mensagem de substituicao\n";

echo "\n=== Como migrar ===\n";

echo "1. Adicione #[\Deprecated] ao codigo antigo\n";
echo "2. Crie o novo codigo\n";
echo "3. O codigo antigo chama o novo (forward)\n";
echo "4. Remova gradualmente o codigo antigo\n";

echo "\n=== Limitacoes ===\n";
echo "- #[\Deprecated] requer PHP 8.4+\n";
echo "- Funciona em classes, metodos, funcoes e constantes\n";
echo "-Excelente para manutencao e migracao\n";
