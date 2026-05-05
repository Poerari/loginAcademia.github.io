<?php
// Arquivo: autenticar.php

// 1. Inicia a sessão
session_start();

// Inclui o script de conexão com o banco de dados
require_once 'conexao.php';

// Verifica se os dados do formulário foram enviados
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Filtra e pega os dados do POST
    $usuario = filter_input(INPUT_POST, 'usuario', FILTER_SANITIZE_SPECIAL_CHARS);
    $senha = filter_input(INPUT_POST, 'senha'); // A senha não é sanitizada para manter caracteres
    
    if (empty($usuario) || empty($senha)) {
        header("Location: login.html?erro=1");
        exit();
    }

    try {
        // 2. Prepara a consulta SQL (Prevenção contra Injeção de SQL)
        $stmt = $pdo->prepare("SELECT id_usuario, senha_hash, nivel_acesso FROM Usuarios WHERE usuario = :usuario");
        $stmt->bindParam(':usuario', $usuario);
        $stmt->execute();
        
        $user = $stmt->fetch();

        // 3. Verifica se o usuário existe e se a senha está correta
        if ($user && password_verify($senha, $user['senha_hash'])) {
            
            // 4. Autenticação bem-sucedida: configura a sessão
            $_SESSION['logado'] = true;
            $_SESSION['id_usuario'] = $user['id_usuario'];
            $_SESSION['usuario'] = $usuario;
            $_SESSION['nivel_acesso'] = $user['nivel_acesso'];

            // 5. Redireciona para a Dashboard
            header("Location: dashboard.php");
            exit();

        } else {
            // Senha ou usuário incorretos
            header("Location: login.html?erro=1");
            exit();
        }

    } catch (PDOException $e) {
        // Erro no banco de dados
        // Em um ambiente de produção, logue $e->getMessage()
        header("Location: login.html?erro=2"); 
        exit();
    }
} else {
    // Acesso direto ao script sem POST
    header("Location: login.html");
    exit();
}
?>