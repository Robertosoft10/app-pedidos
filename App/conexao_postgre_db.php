<?php
$host = "localhost";
$dbname = "db_pedidos";
$user = "postgres";
$pass = "123";
$port = '5433'; // Porta padrão

try {
    $conexao = new PDO("pgsql:host=$host;port=$port;dbname=$dbname", $user, $pass,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
        ]
    );
} catch (PDOException $e) {
    die("Erro na conexão: " . $e->getMessage());
}

?>