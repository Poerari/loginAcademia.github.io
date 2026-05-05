<?php
// Arquivo: PlanoDAO.php

// Inclui o arquivo de conexão com o PDO
require_once 'conexao.php';

class PlanoDAO {
    private $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    /**
     * READ: Lista todos os planos.
     */
    public function listarTodos() {
        try {
            $stmt = $this->pdo->query("SELECT * FROM Planos ORDER BY valor ASC");
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            echo "Erro ao listar planos: " . $e->getMessage();
            return [];
        }
    }

    /**
     * READ: Busca um plano pelo ID.
     */
    public function buscarPorId($id) {
        try {
            $stmt = $this->pdo->prepare("SELECT * FROM Planos WHERE id_plano = :id");
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetch();
        } catch (PDOException $e) {
            echo "Erro ao buscar plano: " . $e->getMessage();
            return false;
        }
    }

    /**
     * CREATE: Insere um novo plano.
     */
    public function inserir($nome, $valor, $duracao_dias) {
        try {
            $stmt = $this->pdo->prepare("INSERT INTO Planos (nome, valor, duracao_dias) VALUES (:nome, :valor, :duracao_dias)");
            $stmt->bindParam(':nome', $nome);
            $stmt->bindParam(':valor', $valor);
            $stmt->bindParam(':duracao_dias', $duracao_dias, PDO::PARAM_INT);
            return $stmt->execute();
        } catch (PDOException $e) {
            echo "Erro ao inserir plano: " . $e->getMessage();
            return false;
        }
    }

    /**
     * UPDATE: Atualiza os dados de um plano.
     */
    public function atualizar($id, $nome, $valor, $duracao_dias) {
        try {
            $stmt = $this->pdo->prepare("UPDATE Planos SET nome = :nome, valor = :valor, duracao_dias = :duracao_dias WHERE id_plano = :id");
            $stmt->bindParam(':nome', $nome);
            $stmt->bindParam(':valor', $valor);
            $stmt->bindParam(':duracao_dias', $duracao_dias, PDO::PARAM_INT);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            return $stmt->execute();
        } catch (PDOException $e) {
            echo "Erro ao atualizar plano: " . $e->getMessage();
            return false;
        }
    }

    /**
     * DELETE: Exclui um plano.
     */
    public function excluir($id) {
        try {
            // Verifica se há alunos vinculados (restrição da FK)
            // Se houver, a exclusão será bloqueada pelo BD (ON DELETE RESTRICT)
            $stmt = $this->pdo->prepare("DELETE FROM Planos WHERE id_plano = :id");
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            return $stmt->execute();
        } catch (PDOException $e) {
            // Mensagem mais amigável para erro de FK
            if (strpos($e->getMessage(), 'a foreign key constraint fails')) {
                echo "<script>alert('Não é possível excluir este plano, pois há alunos vinculados a ele.'); window.location.href='planos.php';</script>";
                return false;
            }
            echo "Erro ao excluir plano: " . $e->getMessage();
            return false;
        }
    }
}
?>