<?php
// Arquivo: alunos.php (READ e Interface para CREATE/UPDATE)

session_start();

// 1. Controle de Acesso
if (!isset($_SESSION['logado']) || $_SESSION['logado'] !== true) {
    header('Location: login.html');
    exit();
}

// 2. Dependências
require_once 'conexao.php';
require_once 'AlunoDAO.php';
require_once 'PlanoDAO.php'; // Necessário para listar os planos no formulário

$alunoDAO = new AlunoDAO($pdo);
$planoDAO = new PlanoDAO($pdo);

// 3. Lógica para EDITAR (preencher o formulário)
$aluno_editar = null;
if (isset($_GET['acao']) && $_GET['acao'] == 'editar' && isset($_GET['id'])) {
    $matricula_editar = filter_input(INPUT_GET, 'id', FILTER_SANITIZE_NUMBER_INT);
    $aluno_editar = $alunoDAO->buscarPorMatricula($matricula_editar);
    if (!$aluno_editar) {
        header('Location: alunos.php?msg=Aluno+não+encontrado');
        exit();
    }
}

// 4. Lógica para LISTAR
$alunos = $alunoDAO->listarTodos();
$planos_disponiveis = $planoDAO->listarTodos(); // Lista de planos para o <select>

// Define o título e texto do botão do formulário
$titulo_form = $aluno_editar ? 'Editar Aluno' : 'Novo Aluno';
$btn_texto = $aluno_editar ? 'Salvar Alterações' : 'Cadastrar Aluno';

?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FitFlow | Gerenciar Alunos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <?php include 'navbar.php'; ?>

    <div class="container-fluid mt-5">
        <h1>Gerenciar Alunos</h1>
        
        <?php if (isset($_GET['msg'])): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?php echo htmlspecialchars($_GET['msg']); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <div class="row">
            <div class="col-md-4">
                <div class="card mb-4">
                    <div class="card-header bg-success text-white">
                        <?php echo $titulo_form; ?>
                    </div>
                    <div class="card-body">
                        <form action="processa_aluno.php" method="POST">
                            
                            <input type="hidden" name="matricula" value="<?php echo $aluno_editar['matricula'] ?? ''; ?>">
                            <input type="hidden" name="acao" value="<?php echo $aluno_editar ? 'atualizar' : 'inserir'; ?>">

                            <div class="mb-3">
                                <label for="nome" class="form-label">Nome Completo</label>
                                <input type="text" class="form-control" id="nome" name="nome" required 
                                       value="<?php echo $aluno_editar['nome'] ?? ''; ?>">
                            </div>
                            <div class="mb-3">
                                <label for="cpf" class="form-label">CPF</label>
                                <input type="text" class="form-control" id="cpf" name="cpf" required minlength="11" maxlength="11"
                                       value="<?php echo $aluno_editar['cpf'] ?? ''; ?>" 
                                       <?php echo $aluno_editar ? 'readonly' : ''; // Não permitir mudar CPF na edição? Opcional }>
                            < /div>
                            <div class="mb-3">
                                <label for="data_nascimento" class="form-label">Data Nasc.</label>
                                <input type="date" class="form-control" id="data_nascimento" name="data_nascimento" required 
                                       value="<?php echo $aluno_editar['data_nascimento'] ?? ''; ?>">
                            </div>
                            
                            <div class= "mb-3">
                                <label for="id_plano" class="form-label">Plano</label>
                                <select class="form-select" id="id_plano" name="id_plano" required>
                                    <option value="">Selecione um Plano</option>
                                    <?php foreach ($planos_disponiveis as $plano): ?>
                                        < option value="<?php echo $plano['id_plano']; ?>"
                                            <?php 
                                                if ($aluno_editar && $aluno_editar['id_plano'] == $plano['id_plano']) {
                                                    echo 'selected';
                                                }
                                            ?>>
                                            <?php echo htmlspecialchars($plano['nome']) . " (R$ " . number_format($plano['valor'], 2, ',', '.') . ")"; ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            
                            <?php if ($aluno_editar): ?>
                                <div class="mb-3">
                                    <label for="status" class="form-label">Status</label>
                                    <select class="form-select" id="status" name="status" required>
                                        <option value="Ativo" <?php echo ($aluno_editar['status'] == 'Ativo') ? 'selected' : ''; ?>>Ativo</option>
                                        <option value="Inativo" <?php echo ($aluno_editar['status'] == 'Inativo') ? 'selected' : ''; ?>>Inativo</option>
                                        <option value="Suspenso" <?php echo ($aluno_editar['status'] == 'Suspenso') ? 'selected' : ''; ?>>Suspenso</option>
                                    </select>
                                </div>
                            <?php endif; ?>

                            <button type="submit" class="btn btn-success w-100"><?php echo $btn_texto; ?></button>

                            <?php if ($aluno_editar): ?>
                                <a href="alunos.php" class="btn btn-secondary w-100 mt-2">Cancelar Edição</a>
                            <?php endif; ?>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-md-8">
                <h2>Lista de Alunos (<?php echo count($alunos); ?>)</h2>
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th>Matrícula</th>
                                <th>Nome</th>
                                <th>CPF</th>
                                <th>Plano (Valor)</th>
                                <th>Adesão</th>
                                <th>Status</th>
                                <th>Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (count($alunos) > 0): ?>
                                <?php foreach ($alunos as $aluno): ?>
                                    <tr>
                                        <td><?php echo $aluno['matricula']; ?></td>
                                        <td><?php echo htmlspecialchars($aluno['aluno_nome']); ?></td>
                                        <td><?php echo $aluno['cpf']; ?></td>
                                        <td><?php echo htmlspecialchars($aluno['plano_nome']) . " (R$ " . number_format($aluno['valor'], 2, ',', '.') . ")"; ?></td>
                                        <td><?php echo date('d/m/Y', strtotime($aluno['data_adesao'])); ?></td>
                                        <td>
                                            <span class="badge 
                                                <?php 
                                                    if ($aluno['status'] == 'Ativo') echo 'bg-success';
                                                    elseif ($aluno['status'] == 'Inativo') echo 'bg-danger';
                                                    else echo 'bg-warning text-dark';
                                                ?>">
                                                <?php echo $aluno['status']; ?>
                                            </span>
                                        </td>
                                        <td>
                                            <a href="alunos.php?acao=editar&id=<?php echo $aluno['matricula']; ?>" class="btn btn-warning btn-sm me-2">Editar</a>
                                            <a href="processa_aluno.php?acao=excluir&id=<?php echo $aluno['matricula']; ?>" 
                                               class="btn btn-danger btn-sm"
                                               onclick="return confirm('Tem certeza que deseja EXCLUIR o aluno <?php echo $aluno['aluno_nome']; ?>?');">Excluir</a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="7" class="text-center">Nenhum aluno matriculado.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>