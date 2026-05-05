<?php
// Arquivo: conexao.php

// Variáveis de configuração
$host = '127.0.0.1'; // Geralmente 'localhost'
$db   = 'academia_fitflow';
$user = 'root';      // Altere para seu usuário MySQL
$pass = '';          // Altere para sua senha MySQL
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
    // echo "Conexão estabelecida com sucesso!"; // Remova após o teste
} catch (\PDOException $e) {
    // Em produção, você deve logar o erro e mostrar uma mensagem genérica
    throw new \PDOException($e->getMessage(), (int)$e->getCode());
}
?>