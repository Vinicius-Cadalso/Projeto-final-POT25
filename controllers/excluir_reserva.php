<?php

require_once __DIR__ . '/../models/Reserva.php';

if (isset($_GET['id'])) {
    $reserva = new Reserva();
    $reserva->excluir($_GET['id']);
}

header('Location: /projeto-final-pot/views/reservas/reservas.php');
exit;