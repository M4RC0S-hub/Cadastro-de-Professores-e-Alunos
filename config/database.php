<?php

// Conexão com o MySQL usando MySQLi
    $conexao = new mysqli($_ENV['DB_HOST'],$_ENV['DB_USER'], $_ENV['DB_PASS'], $_ENV['DB_NAME'], (int) $_ENV['DB_PORT']);

    // Checando erros de conexão
    if ($conexao->connect_error) {
        die("Falha na conexão: " . $conexao->connect_error);
    }

?>