<?php
require_once __DIR__ . '/../config/conexao.php';

class Reserva {
    private $pdo;

    public function __construct() {
        $con = new Conexao();
        $this->pdo = $con->getPdo();
    }

    // Criar
    public function criar(array $dados) {
        $sql = "INSERT INTO reservas
            (quarto_id, nome_cliente, email, telefone, cpf, data_checkin, data_checkout, status)
            VALUES (:quarto_id, :nome, :email, :telefone, :cpf, :checkin, :checkout, :status)";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            ':quarto_id' => isset($dados['quarto_id']) ? $dados['quarto_id'] : null,
            ':nome' => $dados['nome_cliente'],
            ':email' => $dados['email'],
            ':telefone' => $dados['telefone'],
            ':cpf' => $dados['cpf'] ?? null,
            ':checkin' => $dados['data_checkin'],
            ':checkout' => $dados['data_checkout'],
            ':status' => $dados['status'] ?? 'confirmada'
        ]);
        return $this->pdo->lastInsertId();
    }

    // Ler todos
    public function listarTodos() {
        $sql = "SELECT * FROM reservas ORDER BY id";
        $stmt = $this->pdo->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Ler por id
    public function buscarPorId($id) {
        $sql = "SELECT * FROM reservas WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Atualizar
    public function atualizar($id, array $dados) {
        $sql = "UPDATE reservas SET
                    quarto_id = :quarto_id,
                    nome_cliente = :nome,
                    email = :email,
                    telefone = :telefone,
                    cpf = :cpf,
                    data_checkin = :checkin,
                    data_checkout = :checkout,
                    status = :status
                WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            ':quarto_id' => isset($dados['quarto_id']) ? $dados['quarto_id'] : null,
            ':nome' => $dados['nome_cliente'],
            ':email' => $dados['email'],
            ':telefone' => $dados['telefone'],
            ':cpf' => $dados['cpf'] ?? null,
            ':checkin' => $dados['data_checkin'],
            ':checkout' => $dados['data_checkout'],
            ':status' => $dados['status'] ?? 'confirmada',
            ':id' => $id
        ]);
    }

    // Excluir
    public function excluir($id) {
        $sql = "DELETE FROM reservas WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([':id' => $id]);
    }

    // Busca quartos disponíveis 
    public function buscarQuartosDisponiveis($dataEntrada, $dataSaida, $tipo = null) {
        $sql = "SELECT q.* FROM quartos q
                WHERE (:tipo IS NULL OR q.tipo = :tipo)
                  AND q.id NOT IN (
                      SELECT quarto_id FROM reservas
                      WHERE status = 'confirmada'
                        AND (:dataEntrada < data_checkout AND :dataSaida > data_checkin)
                  )";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            ':tipo' => $tipo,
            ':dataEntrada' => $dataEntrada,
            ':dataSaida' => $dataSaida
        ]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Confere disponibilidade
    public function isDisponivel($quarto_id, $dataEntrada, $dataSaida, $excludeReservaId = null) {
        $sql = "SELECT COUNT(*) FROM reservas
                WHERE quarto_id = :quarto_id
                  AND status = 'confirmada'
                  AND (:dataEntrada < data_checkout AND :dataSaida > data_checkin)";
        if ($excludeReservaId) {
            $sql .= " AND id != :exclude";
        }
        $stmt = $this->pdo->prepare($sql);
        $params = [
            ':quarto_id' => $quarto_id,
            ':dataEntrada' => $dataEntrada,
            ':dataSaida' => $dataSaida
        ];
        if ($excludeReservaId) $params[':exclude'] = $excludeReservaId;
        $stmt->execute($params);
        return $stmt->fetchColumn() == 0;
    }
}