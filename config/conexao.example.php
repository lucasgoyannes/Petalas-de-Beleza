<?php
// Copie este arquivo para config/conexao.php e ajuste as credenciais
$host     = 'localhost';
$dbname   = 'petalas_de_beleza';
$username = 'root';
$password = '';

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password
    );
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die(json_encode(['erro' => 'Conexão falhou: ' . $e->getMessage()]));
}
