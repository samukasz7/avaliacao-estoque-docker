<?php

$host = 'db';
$usuario = 'root';
$senha = 'root';
$banco = 'db_estoque_ti';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$banco;charset=utf8mb4", $usuario, $senha);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Falha na conexao com o banco de dados: " . $e->getMessage());
}
?>
