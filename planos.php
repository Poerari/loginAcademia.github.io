<?php
// Arquivo: planos.php (READ e Interface para CREATE/UPDATE)

session_start();

// 1. Controle de Acesso
if (!isset($_SESSION['logado']) || $_SESSION['logado'] !== true) {
    header('Location: login.html');
    exit();
}

// 2. Dependências
require_once 'conexao.php';      // Conexão PDO
require_once 'PlanoDAO.php';     // Funções CRUD

$planoDAO = new PlanoDAO($pdo);

// 3. Lógica para EDITAR (preencher o formulário)
$plano_editar = null;
if (isset($_GET['acao']) && $_GET['acao'] == 'editar' && isset($_GET['id'])) {
    $id_editar = filter_input(INPUT_GET, 'id', FILTER_SANITIZE_NUMBER_INT);
    $plano_editar = $planoDAO->buscarPorId($id_editar);
    if (!$plano_editar) {
        header('Location: planos.php?msg=Plano+não+encontrado');
        exit();
    }
}

// 4. Lógica para LISTAR todos os planos
$planos = $planoDAO->listarTodos();

// Define o título do formulário
$titulo_form = $plano_editar ? 'Editar Plano' : 'Novo Plano';
$btn_texto = $plano_editar ? 'Salvar Alterações' : 'Cadastrar Plano';

?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FitFlow | Gerenciar Planos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <?php include 'navbar.php'; // Vamos criar este arquivo para o menu de navegação ?>

    <div class="container mt-5">
        <h1>Gerenciar Planos</h1>
        
        <?php if (isset($_GET['msg'])): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?php echo htmlspecialchars($_GET['msg']); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <div class="row">
            <div class="col-md-4">
                <div class="card mb-4">
                    <div class="card-header bg-primary text-white">
                        <?php echo $titulo_form; ?>
                    </div>
                    <div class="card-body">
                        <form action="processa_plano.php" method="POST">
                            
                            <input type="hidden" name="id_plano" value="<?php echo $plano_editar['id_plano'] ?? ''; ?>">
                            <input type="hidden" name="acao" value="<?php echo $plano_editar ? 'atualizar' : 'inserir'; ?>">

                            <div class="mb-3">
                                <label for="nome" class="form-label">Nome do Plano</label>
                                <input type="text" class="form-control" id="nome" name="nome" required 
                                       value="<?php echo $plano_editar['nome'] ?? ''; ?>">
                            </div>
                            <div class="mb-3">
                                <label for="valor" class="form-label">Valor (R$)</label>
                                <input type="number" step="0.01" class="form-control" id="valor" name="valor" required 
                                       value="<?php echo $plano_editar['valor'] ?? ''; ?>">
                            </div>
                            <div class="mb-3">
                                <label for="duracao_dias" class="form-label">Duração (dias)</label>
                                <input type="number" class="form-control" id="duracao_dias" name="duracao_dias" required 
                                       value="<?php echo $plano_editar['duracao_dias'] ?? ''; ?>">
                            </div>
                            <button type="submit" class="btn btn-success w-100"><?php echo $btn_texto; ?></button>

                            <?php if ($plano_editar): ?>
                                <a href="planos.php" class="btn btn-secondary w-100 mt-2">Cancelar Edição</a>
                            <?php endif; ?>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-md-8">
                <h2>Lista de Planos Cadastrados</h2>
                <table class="table table-striped table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Nome</th>
                            <th>Valor</th>
                            <th>Duração (dias)</th>
                            <th>Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($planos) > 0): ?>
                            <?php foreach ($planos as $plano): ?>
                                <tr>
                                    <td><?php echo $plano['id_plano']; ?></td>
                                    <td><?php echo htmlspecialchars($plano['nome']); ?></td>
                                    <td>R$ <?php echo number_format($plano['valor'], 2, ',', '.'); ?></td>
                                    <td><?php echo $plano['duracao_dias']; ?></td>
                                    <td>
                                        <a href="planos.php?acao=editar&id=<?php echo $plano['id_plano']; ?>" class="btn btn-warning btn-sm me-2">Editar</a>
                                        <a href="processa_plano.php?acao=excluir&id=<?php echo $plano['id_plano']; ?>" 
                                           class="btn btn-danger btn-sm"
                                           onclick="return confirm('Tem certeza que deseja excluir este plano?');">Excluir</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="text-center">Nenhum plano cadastrado.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>