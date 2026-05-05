<?php
// Arquivo: navbar.php
// Este script espera que a sessão já tenha sido iniciada antes de ser incluído.

$usuario_logado = $_SESSION['usuario'] ?? 'Visitante';
$nivel_acesso = $_SESSION['nivel_acesso'] ?? 'N/A';

// Função auxiliar para marcar o item de menu ativo
function active_if_current($page_name) {
    // Pega o nome do script atual (ex: planos.php)
    $current_page = basename($_SERVER['PHP_SELF']); 
    return ($current_page === $page_name) ? 'active' : '';
}
?>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container-fluid">
        <a class="navbar-brand" href="dashboard.php">FitFlow</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link <?php echo active_if_current('alunos.php'); ?>" href="alunos.php">Alunos</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo active_if_current('planos.php'); ?>" href="planos.php">Planos</a>
                </li>
            </ul>
            <span class="navbar-text me-3">
                Bem-vindo, **<?php echo htmlspecialchars($usuario_logado); ?>** (<?php echo $nivel_acesso; ?>)
            </span>
            <a href="logout.php" class="btn btn-outline-danger">Sair</a>
        </div>
    </div>
</nav>