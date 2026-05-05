<?php
// Arquivo: processa_plano.php (CREATE, UPDATE, DELETE)

session_start();

// 1. Controle de Acesso
if (!isset($_SESSION['logado']) || $_SESSION['logado'] !== true) {
    header('Location: login.html');
    exit();
}

// 2. Dependências
require_once 'conexao.php';
require_once 'PlanoDAO.php';

$planoDAO = new PlanoDAO($pdo);

// Filtra a Ação
$acao = filter_input(INPUT_POST, 'acao', FILTER_SANITIZE_SPECIAL_CHARS);
if (!$acao) {
    $acao = filter_input(INPUT_GET, 'acao', FILTER_SANITIZE_SPECIAL_CHARS);
}

// Inicializa a variável de sucesso
$sucesso = false;
$mensagem = "Operação realizada com sucesso!";

try {
    switch ($acao) {
        case 'inserir':
            $nome = filter_input(INPUT_POST, 'nome', FILTER_SANITIZE_SPECIAL_CHARS);
            $valor = filter_input(INPUT_POST, 'valor', FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
            $duracao = filter_input(INPUT_POST, 'duracao_dias', FILTER_SANITIZE_NUMBER_INT);

            if (empty($nome) || empty($valor) || empty($duracao)) {
                throw new Exception("Dados incompletos para inserção.");
            }

            $sucesso = $planoDAO->inserir($nome, $valor, $duracao);
            $mensagem = "Plano **{$nome}** cadastrado com sucesso!";
            break;

        case 'atualizar':
            $id = filter_input(INPUT_POST, 'id_plano', FILTER_SANITIZE_NUMBER_INT);
            $nome = filter_input(INPUT_POST, 'nome', FILTER_SANITIZE_SPECIAL_CHARS);
            $valor = filter_input(INPUT_POST, 'valor', FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
            $duracao = filter_input(INPUT_POST, 'duracao_dias', FILTER_SANITIZE_NUMBER_INT);

            if (empty($id) || empty($nome) || empty($valor) || empty($duracao)) {
                throw new Exception("Dados incompletos para atualização.");
            }

            $sucesso = $planoDAO->atualizar($id, $nome, $valor, $duracao);
            $mensagem = "Plano ID **{$id}** atualizado com sucesso!";
            break;

        case 'excluir':
            $id = filter_input(INPUT_GET, 'id', FILTER_SANITIZE_NUMBER_INT);
            if (empty($id)) {
                throw new Exception("ID do plano para exclusão não fornecido.");
            }

            $sucesso = $planoDAO->excluir($id);
            if ($sucesso) {
                $mensagem = "Plano ID **{$id}** excluído com sucesso!";
            } else {
                // A mensagem de erro de FK já é tratada dentro do PlanoDAO
                exit(); 
            }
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

// Redireciona de volta para a lista de planos com uma mensagem
$url = "planos.php?msg=" . urlencode($mensagem);
header("Location: $url");
exit();

?>