<?php
require_once __DIR__ . '/../models/Quarto.php';
    
$dados = [
    'numero' => $_POST['numero'],
    'tipo' => $_POST['tipo'],
    'preco' => $_POST['preco'],
    'descricao' => $_POST['descricao'],
    'ativo' => (isset($_POST['ativo']) ? 1 : 0)
];

$quarto = new Quarto();

if (!empty($_POST['id'])) {
    // Edição
    $quarto->atualizar($_POST['id'], $dados);
    header('Location: /projeto-final-pot/views/quartos/quartos.php');
    exit;
} else {
    // Cadastro
    $id = $quarto->criar($dados);
    header('Location: /projeto-final-pot/views/quartos/quartos.php');
    exit;
}