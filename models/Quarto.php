<?php

require_once __DIR__ . '/../config/conexao.php';

class Quarto {
    public $id;
    public $numero;
    public $tipo;
    public $preco;
    public $descricao;
    public $ativo;
    public $created_at;

    private $pdo;

    public function __construct() {
        $conexao = new Conexao();
        $this->pdo = $conexao->getPdo();
    }

    // Criar
    public function criar($dados) {
        $sql = "INSERT INTO quartos (numero, tipo, preco, descricao, ativo) 
                VALUES (:numero, :tipo, :preco, :descricao, :ativo)";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            ':numero' => $dados['numero'],
            ':tipo' => $dados['tipo'],
            ':preco' => $dados['preco'],
            ':descricao' => $dados['descricao'],
            ':ativo' => $dados['ativo']
        ]);
        return $this->pdo->lastInsertId();
    }

    // Ler todos
    public function listarTodos() {
        $sql = "SELECT * FROM quartos";
        $stmt = $this->pdo->query($sql);
        return $stmt->fetchAll();
    }

    // Ler por id
    public function buscarPorId($id) {
        $sql = "SELECT * FROM quartos WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    // Atualizar
    public function atualizar($id, $dados) {
        $sql = "UPDATE quartos SET 
                    numero = :numero,
                    tipo = :tipo,
                    preco = :preco,
                    descricao = :descricao,
                    ativo = :ativo
                WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            ':numero' => $dados['numero'],
            ':tipo' => $dados['tipo'],
            ':preco' => $dados['preco'],
            ':descricao' => $dados['descricao'],
            ':ativo' => $dados['ativo'],
            ':id' => $id
        ]);
    }

    // Excluir
    public function excluir($id) {
        $sql = "DELETE FROM quartos WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':id' => $id]);
    }
}