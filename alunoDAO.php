<?php
// Arquivo: AlunoDAO.php

require_once 'conexao.php'; 

class AlunoDAO {
    private $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    /**
     * READ: Lista todos os alunos, juntando os dados do Plano.
     */
    public function listarTodos() {
        try {
            // Utilizamos JOIN para trazer o nome do plano (Planos.nome) junto com os dados do aluno
            $sql = "SELECT 
                        A.matricula, A.nome AS aluno_nome, A.cpf, A.data_nascimento, A.data_adesao, A.status,
                        P.nome AS plano_nome, P.valor
                    FROM Alunos A
                    JOIN Planos P ON A.id_plano = P.id_plano
                    ORDER BY A.nome ASC";
            $stmt = $this->pdo->query($sql);
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            echo "Erro ao listar alunos: " . $e->getMessage();
            return [];
        }
    }

    /**
     * READ: Busca um aluno pela matrícula.
     */
    public function buscarPorMatricula($matricula) {
        try {
            $sql = "SELECT * FROM Alunos WHERE matricula = :matricula";
            $stmt = $this->pdo->prepare($sql);
            $stmt->bindParam(':matricula', $matricula, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetch();
        } catch (PDOException $e) {
            echo "Erro ao buscar aluno: " . $e->getMessage();
            return false;
        }
    }

    /**
     * CREATE: Insere um novo aluno.
     */
    public function inserir($nome, $cpf, $data_nascimento, $id_plano) {
        try {
            // Data de adesão é sempre a data atual
            $data_adesao = date('Y-m-d');
            $stmt = $this->pdo->prepare("INSERT INTO Alunos (nome, cpf, data_nascimento, id_plano, data_adesao) VALUES (:nome, :cpf, :dt_nasc, :id_plano, :dt_adesao)");
            
            $stmt->bindParam(':nome', $nome);
            $stmt->bindParam(':cpf', $cpf);
            $stmt->bindParam(':dt_nasc', $data_nascimento);
            $stmt->bindParam(':id_plano', $id_plano, PDO::PARAM_INT);
            $stmt->bindParam(':dt_adesao', $data_adesao);
            
            return $stmt->execute();
        } catch (PDOException $e) {
            // Verifica erro de CPF duplicado (integridade)
             if ($e->errorInfo[1] == 1062) {
                echo "<script>alert('Erro: Já existe um aluno cadastrado com este CPF.'); window.location.href='alunos.php';</script>";
                return false;
            }
            echo "Erro ao inserir aluno: " . $e->getMessage();
            return false;
        }
    }

    /**
     * UPDATE: Atualiza os dados de um aluno.
     */
    public function atualizar($matricula, $nome, $cpf, $data_nascimento, $id_plano, $status) {
        try {
            $sql = "UPDATE Alunos SET 
                        nome = :nome, 
                        cpf = :cpf, 
                        data_nascimento = :dt_nasc, 
                        id_plano = :id_plano,
                        status = :status
                    WHERE matricula = :matricula";
            $stmt = $this->pdo->prepare($sql);
            
            $stmt->bindParam(':nome', $nome);
            $stmt->bindParam(':cpf', $cpf);
            $stmt->bindParam(':dt_nasc', $data_nascimento);
            $stmt->bindParam(':id_plano', $id_plano, PDO::PARAM_INT);
            $stmt->bindParam(':status', $status);
            $stmt->bindParam(':matricula', $matricula, PDO::PARAM_INT);
            
            return $stmt->execute();
        } catch (PDOException $e) {
            // Verifica erro de CPF duplicado (integridade)
             if ($e->errorInfo[1] == 1062) {
                echo "<script>alert('Erro: Já existe um aluno cadastrado com este CPF.'); window.location.href='alunos.php?acao=editar&id={$matricula}';</script>";
                return false;
            }
            echo "Erro ao atualizar aluno: " . $e->getMessage();
            return false;
        }
    }

    /**
     * DELETE: Exclui um aluno.
     */
    public function excluir($matricula) {
        try {
            $stmt = $this->pdo->prepare("DELETE FROM Alunos WHERE matricula = :matricula");
            $stmt->bindParam(':matricula', $matricula, PDO::PARAM_INT);
            return $stmt->execute();
        } catch (PDOException $e) {
            echo "Erro ao excluir aluno: " . $e->getMessage();
            return false;
        }
    }
}
?>