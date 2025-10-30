<?php require_once __DIR__ . '/../../controllers/cont_dados_reserva.php'; ?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="utf-8">
    <title>Dados da Reserva</title>
    <link rel="stylesheet" href="../../assets/CSS/dados_reserva.css">

</head>

<body>

    <?php include_once __DIR__ . '/../includes/inc_header.html'; ?>
    <main>
        <h2>Dados da Reserva</h2>

        <?php if ($errors && !$savedId): ?>
            <div class="error">
                <?php foreach ($errors as $err): ?>
                    <div><?= htmlspecialchars($err) ?></div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <?php if (empty($quartosDisponiveis) && !$savedId && !$editReserva): ?>
            <p>Nenhum quarto disponível para esta data.</p>
            <button class="btn"><a href="/projeto-final-pot/views/reservas/index.php">Voltar</a></button>
            <?php exit; ?>
        <?php endif; ?>

        <?php if ($savedId): ?>
            <div id="modal-sucesso" class="modal-overlay" role="dialog" aria-modal="true" aria-labelledby="modal-title">
                <div class="modal-card">
                    <h3 id="modal-title"><?= $idPost ? 'Reserva atualizada' : 'Reserva confirmada' ?></h3>
                    <p>Reserva cadastrada com sucesso.</p>
                    <a class="btn" href="/projeto-final-pot/views/reservas/index.php">Retornar à página inicial</a>
                </div>
            </div>
        <?php endif; ?>

        <?php if (!$savedId): ?>
            <form id="reserva-form" action="dados_reserva.php" method="post" novalidate>
                <?php if (!empty($editReserva['id']) || !empty($_POST['id'])): ?>
                    <input type="hidden" name="id" value="<?= htmlspecialchars($editReserva['id'] ?? $_POST['id']) ?>">
                <?php endif; ?>

                <input type="hidden" name="data_entrada" value="<?= htmlspecialchars($data_entrada) ?>">
                <input type="hidden" name="data_saida" value="<?= htmlspecialchars($data_saida) ?>">
                <input type="hidden" name="tipo_quarto" value="<?= htmlspecialchars($tipo_quarto) ?>">
                <input type="hidden" name="adulto" value="<?= htmlspecialchars($adulto) ?>">
                <input type="hidden" name="crianca" value="<?= htmlspecialchars($crianca) ?>">

                <h3>Quartos disponíveis</h3>
                <?php foreach ($quartosDisponiveis as $q): ?>
                    <label>
                        <input type="radio" name="quarto_id" value="<?= (int)$q['id'] ?>" <?= ((string)($_POST['quarto_id'] ?? '') === (string)$q['id'] || (isset($editReserva['quarto_id']) && $editReserva['quarto_id'] == $q['id'])) ? 'checked' : '' ?> required>
                        <?= htmlspecialchars($q['numero'] ?? ('Quarto ' . $q['id'])) ?> — <?= htmlspecialchars($q['tipo'] ?? '') ?>
                    </label>
                <?php endforeach; ?>

                <h3>Dados do hóspede</h3>

                <label for="nome">Nome completo</label>
                <input id="nome" name="nome_completo" type="text" value="<?= htmlspecialchars($_POST['nome_completo'] ?? $editReserva['nome_cliente'] ?? '') ?>" required>

                <label for="cpf">CPF</label>
                <input id="cpf" name="cpf" type="text" value="<?= htmlspecialchars($_POST['cpf'] ?? $editReserva['cpf'] ?? '') ?>" placeholder="Somente números" class="<?= isset($fieldErrors['cpf']) ? 'input-error' : '' ?>">

                <label for="email">E-mail</label>
                <input id="email" name="email" type="email" value="<?= htmlspecialchars($_POST['email'] ?? $editReserva['email'] ?? '') ?>" required class="<?= isset($fieldErrors['email']) ? 'input-error' : '' ?>">

                <label for="telefone">Telefone</label>
                <input id="telefone" name="telefone" type="text" value="<?= htmlspecialchars($_POST['telefone'] ?? $editReserva['telefone'] ?? '') ?>" required placeholder="(DD) 9xxxx-xxxx" class="<?= isset($fieldErrors['telefone']) ? 'input-error' : '' ?>">

                <div class="actions">
                    <a href="views/reservas/index.php" class="btn">Voltar</a>
                    <button type="submit" class="btn"><?= !empty($editReserva) || !empty($_POST['id']) ? 'Atualizar Reserva' : 'Cadastrar Reserva' ?></button>
                </div>
            </form>
        <?php endif; ?>
    </main>
            
    <?php include_once __DIR__ . '/../includes/inc_footer.html'; ?>
    <script src="/projeto-final-pot/assets/js/validacao_reserva.js"></script>
</body>

</html>