<?php
require_once __DIR__ . '/../../models/Reserva.php';
$resModel = new Reserva();
$reservas = $resModel->listarTodos();
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="utf-8">
    <title>Reservas</title>
    <link rel="stylesheet" href="/projeto-final-pot/assets/CSS/reservas.css">
</head>

<body>
    <?php include_once __DIR__ . '/../includes/inc_header.html'; ?>
    <div class="page">
        <div class="titulo">
            <h2>Gerenciar Reservas</h2>
        </div>
        <main>
        <table class="reservas-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Quarto</th>
                    <th>Nome</th>
                    <th>Email</th>
                    <th>Check-in</th>
                    <th>Check-out</th>
                    <th>Status</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($reservas && count($reservas) > 0): ?>
                    <?php foreach ($reservas as $r): ?>
                        <tr>
                            <td><?= htmlspecialchars($r['id']) ?></td>
                            <td><?= htmlspecialchars($r['quarto_id']) ?></td>
                            <td><?= htmlspecialchars($r['nome_cliente']) ?></td>
                            <td><?= htmlspecialchars($r['email']) ?></td>
                            <td><?= htmlspecialchars(!empty($r['data_checkin']) ? date('d/m/Y', strtotime($r['data_checkin'])) : '') ?></td>
                            <td><?= htmlspecialchars(!empty($r['data_checkout']) ? date('d/m/Y', strtotime($r['data_checkout'])) : '') ?></td>
                            <td class="status"><?= htmlspecialchars(ucfirst($r['status'])) ?></td>
                            <td class="acoes">
                                <a class="btn editar" href="/projeto-final-pot/controllers/dados_reserva.php?id=<?= (int)$r['id'] ?>">Editar</a>
                                <a class="btn excluir" href="/projeto-final-pot/controllers/excluir_reserva.php?id=<?= (int)$r['id'] ?>">Excluir</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                    <tr>
                        <td colspan="8" class="empty">Nenhuma reserva.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <?php include_once __DIR__ . '/../includes/inc_footer.html'; ?>
</body>

</html>