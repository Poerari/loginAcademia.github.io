<?php
// Arquivo: dashboard.php

session_start();

// 1. CHECAGEM DE AUTENTICAÇÃO
if (!isset($_SESSION['logado']) || $_SESSION['logado'] !== true) {
    header('Location: login.html'); // Redireciona se não estiver logado
    exit();
}

// Inclui o menu de navegação
include 'navbar.php'; 

$usuario_logado = $_SESSION['usuario'];
$nivel_acesso = $_SESSION['nivel_acesso'];
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FitFlow | Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h1>Dashboard Principal</h1>
        <p class="lead">Esta é a área restrita do sistema. Você está logado como: **<?php echo htmlspecialchars($usuario_logado); ?>**.</p>
        
        <div class="row mt-4">
            <div class="col-md-6">
                <div class="card text-center bg-info text-white">
                    <div class="card-body">
                        <h5 class="card-title">Gerenciar Alunos</h5>
                        <p class="card-text">Adicione, edite ou remova matrículas.</p>
                        <a href="alunos.php" class="btn btn-light">Acessar Alunos</a>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card text-center bg-warning text-dark">
                    <div class="card-body">
                        <h5 class="card-title">Gerenciar Planos</h5>
                        <p class="card-text">Configure preços e durações dos planos.</p>
                        <a href="planos.php" class="btn btn-dark">Acessar Planos</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>