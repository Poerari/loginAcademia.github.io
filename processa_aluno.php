<?php
// Arquivo: processa_aluno.php (CREATE, UPDATE, DELETE)

session_start();

// 1. Controle de Acesso
if (!isset($_SESSION['logado']) || $_SESSION['logado'] !== true) {
    header('Location: login.html');
    exit();
}

// 2. Dependências
require_once 'conexao.php';
require_once 'AlunoDAO.php';

$alunoDAO = new AlunoDAO($pdo);

// Filtra a Ação
$acao = filter_input(INPUT_POST, 'acao', FILTER_SANITIZE_SPECIAL_CHARS);
if (!$acao) {
    $acao = filter_input(INPUT_GET, 'acao', FILTER_SANITIZE_SPECIAL_CHARS);
}

// Inicializa variáveis
$sucesso = false;
$mensagem = "Operação realizada com sucesso!";

try {
    switch ($acao) {
        case 'inserir':
            $nome = filter_input(INPUT_POST, 'nome', FILTER_SANITIZE_SPECIAL_CHARS);
            $cpf = filter_input(INPUT_POST, 'cpf', FILTER_SANITIZE_NUMBER_INT);
            $data_nascimento = filter_input(INPUT_POST, 'data_nascimento', FILTER_SANITIZE_SPECIAL_CHARS);
            $id_plano = filter_input(INPUT_POST, 'id_plano', FILTER_SANITIZE_NUMBER_INT);

            if (empty($nome) || empty($cpf) || empty($data_nascimento) || empty($id_plano)) {
                throw new Exception("Dados incompletos para a matrícula.");
            }

            $sucesso = $alunoDAO->inserir($nome, $cpf, $data_nascimento, $id_plano);
            if (!$sucesso) {
                 // A mensagem de erro de CPF duplicado já é tratada dentro do DAO
                 exit();
            }
            $mensagem = "Aluno **{$nome}** matriculado com sucesso!";
            break;

        case 'atualizar':
            $matricula = filter_input(INPUT_POST, 'matricula', FILTER_SANITIZE_NUMBER_INT);
            $nome = filter_input(INPUT_POST, 'nome', FILTER_SANITIZE_SPECIAL_CHARS);
            $cpf = filter_input(INPUT_POST, 'cpf', FILTER_SANITIZE_NUMBER_INT); // Se permitido mudar
            $data_nascimento = filter_input(INPUT_POST, 'data_nascimento', FILTER_SANITIZE_SPECIAL_CHARS);
            $id_plano = filter_input(INPUT_POST, 'id_plano', FILTER_SANITIZE_NUMBER_INT);
            $status = filter_input(INPUT_POST, 'status', FILTER_SANITIZE_SPECIAL_CHARS);

            if (empty($matricula) || empty($nome) || empty($cpf) || empty($id_plano) || empty($status)) {
                throw new Exception("Dados incompletos para atualização.");
            }

            $sucesso = $alunoDAO->atualizar($matricula, $nome, $cpf, $data_nascimento, $id_plano, $status);
            if (!$sucesso) {
                // A mensagem de erro de CPF duplicado já é tratada dentro do DAO
                 exit();
            }
            $mensagem = "Matrícula **{$matricula}** atualizada com sucesso!";
            break;

        case 'excluir':
            $matricula = filter_input(INPUT_GET, 'id', FILTER_SANITIZE_NUMBER_INT);
            if (empty($matricula)) {
                throw new Exception("Matrícula para exclusão não fornecida.");
            }

            $sucesso = $alunoDAO->excluir($matricula);
            $mensagem = "Aluno de matrícula **{$matricula}** excluído com sucesso!";
            break;

        default:
            $mensagem = "Ação inválida.";
            break;
    }

} catch (Exception $e) {
    // Captura erros de validação ou de lógica de programação
    $mensagem = "Erro: " . $e->getMessage();
    $sucesso = false;
}

// Redireciona de volta para a lista de alunos com uma mensagem
$url = "alunos.php?msg=" . urlencode($mensagem);
header("Location: $url");
exit();

?>