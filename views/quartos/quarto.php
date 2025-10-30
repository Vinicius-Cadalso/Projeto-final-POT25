<?php
require_once __DIR__ . '/../../models/Quarto.php';

$dados = [
    'numero' => '',
    'tipo' => '',
    'preco' => '',
    'descricao' => '',
    'ativo' => 1
];

if (isset($_GET['id'])) {
    $quarto = new Quarto();
    $quartoData = $quarto->buscarPorId($_GET['id']);
    if ($quartoData) {
        $dados = $quartoData;
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastrar Quarto</title>
    <link rel="stylesheet" href="/projeto-final-pot/assets/CSS/quarto.css">
</head>
<body>

<?php include_once __DIR__ . '/../includes/inc_header.html'; ?>

    <main>
        <h2>Cadastrar Quarto</h2>
    <form action="/projeto-final-pot/controllers/processar_quarto.php" method="post">
        <?php if (!empty($dados['id'])): ?>
            <input type="hidden" name="id" value="<?php echo $dados['id']; ?>">
        <?php endif; ?>

        <div class="form-group">
            <label for="numero">Número do Quarto*</label>
            <input type="text" id="numero" name="numero" required value="<?php echo htmlspecialchars($dados['numero']); ?>">
        </div>

        <div class="form-group">
            <label for="tipo">Tipo*</label>
            <select name="tipo" id="tipo" required>
                <option value="">Selecione o tipo</option>
                <option value="Standard" <?php if($dados['tipo']=='Standard') echo 'selected'; ?>>Standard</option>
                <option value="Luxo" <?php if($dados['tipo']=='Luxo') echo 'selected'; ?>>Luxo</option>
                <option value="Suíte" <?php if($dados['tipo']=='Suíte') echo 'selected'; ?>>Suíte</option>
            </select>
        </div>

        <div class="form-group">
            <label for="preco">Preço (R$)*</label>
            <input type="number" id="preco" name="preco" step="0.01" required value="<?php echo htmlspecialchars($dados['preco']); ?>">
        </div>

        <div class="form-group">
            <label for="descricao">Descrição</label>
            <textarea id="descricao" name="descricao"><?php echo htmlspecialchars($dados['descricao']); ?></textarea>
        </div>

        <div class="form-group">
            <label for="ativo">Quarto Ativo</label>
            <input type="checkbox" id="ativo" name="ativo" value="1" <?php echo ($dados['activo'] ?? $dados['ativo']) ? 'checked' : ''; ?>>
        </div>

        <div class="form-actions">
        <button type="button" class="cancel"
                onclick="window.location.href='/projeto-final-pot/views/quartos/quartos.php'">
            Cancelar
        </button>
        <button type="submit">Cadastrar</button>
    </div>
    </form>
    </main>

    <?php include_once __DIR__ . '/../includes/inc_footer.html'; ?>
</body>
</html>