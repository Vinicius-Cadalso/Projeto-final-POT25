<?php

require_once __DIR__ . '/../models/Quarto.php';

if (isset($_GET['id'])) {
    $quarto = new Quarto();
    $quarto->excluir($_GET['id']);
}

header('Location: /projeto-final-pot/views/quartos/quartos.php');
exit;