<?php
require_once __DIR__ . '/../../models/Quarto.php';

$quarto = new Quarto();
$quartos = $quarto->listarTodos();
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Gerenciar Quartos</title>
    <link rel="stylesheet" href="/projeto-final-pot/assets/CSS/quartos.css">
</head>

<body>

    <?php include_once __DIR__ . '/../includes/inc_header.html'; ?>

    <div class="titulo">
        <h2>Gerenciar Quartos</h2>
    </div>

    <div id="btnovo">
        <a class="novo-quarto-btn" href="quarto.php">Novo Quarto</a>
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Número</th>
                <th>Tipo</th>
                <th>Preço</th>
                <th>Descrição</th>
                <th>Status</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if ($quartos && count($quartos) > 0) {
                usort($quartos, function ($a, $b) {
                    return $a['id'] <=> $b['id'];
                });
                foreach ($quartos as $q) {
                    echo "<tr>";
                    echo "<td>{$q['id']}</td>";
                    echo "<td>{$q['numero']}</td>";
                    echo "<td>{$q['tipo']}</td>";
                    echo "<td>R$ " . number_format($q['preco'], 2, ',', '.') . "</td>";
                    echo "<td>{$q['descricao']}</td>";
                    echo "<td>" . ($q['ativo'] ? 'Ativo' : 'Inativo') . "</td>";
                    echo "<td>
                        <a class='editar-btn' href='quarto.php?id={$q['id']}'>Editar</a>
                        <a class='excluir-btn' href='/projeto-final-pot/controllers/excluir_quarto.php?id={$q['id']}'>Excluir</a>
                    </td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='7'>Nenhum quarto cadastrado.</td></tr>";
            }
            ?>
        </tbody>
    </table>

    <?php include_once __DIR__ . '/../includes/inc_footer.html'; ?>
</body>

</html>