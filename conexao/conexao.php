<?php
$host = "localhost";
$username = "root";     // usuário do MySQL
$password = "root";     // senha do MySQL (ou "" se não tiver)
$dbname = "servico_db";

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,   // mostra erros
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC, // retorna array associativo por padrão
            PDO::ATTR_EMULATE_PREPARES => false            // usa prepared statements reais
        ]
    );
} catch (PDOException $e) {
    die("Erro na conexão: " . $e->getMessage());
}
