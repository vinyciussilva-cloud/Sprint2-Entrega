<?php
/*
 * geraSenha.php — Gera hash bcrypt para uma senha informada.
 * Uso: php geraSenha.php "sua_senha"
 * Exemplo: php geraSenha.php "123"
 */

if (php_sapi_name() !== 'cli') {
    http_response_code(403);
    exit('Este script deve ser executado via linha de comando (CLI).');
}

if ($argc < 2) {
    echo "Uso: php geraSenha.php \"sua_senha\"\n";
    echo "Exemplo: php geraSenha.php \"123\"\n";
    exit(1);
}

$senha = $argv[1];
$hash = password_hash($senha, PASSWORD_BCRYPT);

echo "Senha: $senha\n";
echo "Hash:  $hash\n";