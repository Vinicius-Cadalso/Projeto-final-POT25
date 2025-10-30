<?php

require_once __DIR__ . '/../models/Reserva.php';
require_once __DIR__ . '/../models/Email.php';

$reserva = new Reserva();

function validarDataIso(string $d): bool
{
    $dt = DateTime::createFromFormat('Y-m-d', $d);
    return $dt && $dt->format('Y-m-d') === $d;
}

$errors = [];
$fieldErrors = [];
$savedId = null;
$quartosDisponiveis = [];

$data_entrada = trim((string)($_REQUEST['data_entrada'] ?? ''));
$data_saida   = trim((string)($_REQUEST['data_saida'] ?? ''));
$tipo_quarto  = trim((string)($_REQUEST['tipo_quarto'] ?? ''));
$adulto       = filter_var($_REQUEST['adulto'] ?? 1, FILTER_VALIDATE_INT) ?: 1;
$crianca      = filter_var($_REQUEST['crianca'] ?? 0, FILTER_VALIDATE_INT) ?: 0;

// Carrega edição de reserva existente
$editReserva = null;
if (!empty($_GET['id'])) {
    $idEdit = filter_var($_GET['id'], FILTER_VALIDATE_INT);
    if ($idEdit) {
        $editReserva = $reserva->buscarPorId($idEdit);
        if ($editReserva) {
            // Preenche dados da reserva
            $_POST['quarto_id'] = $editReserva['quarto_id'];
            $_POST['nome_completo'] = $editReserva['nome_cliente'];
            $_POST['cpf'] = $editReserva['cpf'];
            $_POST['email'] = $editReserva['email'];
            $_POST['telefone'] = $editReserva['telefone'];

            if (empty($data_entrada)) $data_entrada = $editReserva['data_checkin'] ?? '';
            if (empty($data_saida)) $data_saida = $editReserva['data_checkout'] ?? '';
        }
    }
}

// Envio de formulário
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['nome_completo'])) {
    $quarto_id = filter_var($_POST['quarto_id'] ?? null, FILTER_VALIDATE_INT);
    $nome = trim((string)($_POST['nome_completo'] ?? ''));
    $cpf_raw = trim((string)($_POST['cpf'] ?? ''));
    $email = trim((string)($_POST['email'] ?? ''));
    $telefone = trim((string)($_POST['telefone'] ?? ''));
    $idPost = !empty($_POST['id']) ? filter_var($_POST['id'], FILTER_VALIDATE_INT) : null;

    // Validação serverside
    if (!validarDataIso($data_entrada) || !validarDataIso($data_saida) || $nome === '' || !$quarto_id) {
        $errors[] = 'Dados faltando ou datas inválidas.';
    }

    // CPF
    $cpf = preg_replace('/\D+/', '', $cpf_raw);
    if ($cpf_raw !== '' && !preg_match('/^\d{11}$/', $cpf)) {
        $errors[] = 'CPF inválido. Informe 11 dígitos.';
        $fieldErrors['cpf'] = true;
    }

    // Email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'E-mail inválido.';
        $fieldErrors['email'] = true;
    }

    // Telefone
    $tel_digits = preg_replace('/\D+/', '', $telefone);
    if (strlen($tel_digits) !== 11) {
        $errors[] = 'Telefone inválido. Deve conter 11 dígitos.';
        $fieldErrors['telefone'] = true;
    }

    // Disponibilidade
    if (empty($errors) && method_exists($reserva, 'isDisponivel')) {
        if (!$reserva->isDisponivel($quarto_id, $data_entrada, $data_saida, $idPost)) {
            $errors[] = 'Quarto não disponível.';
        }
    }

    if (empty($errors)) {
        $dados = [
            'quarto_id' => $quarto_id,
            'nome_cliente' => $nome,
            'cpf' => $cpf ?: null,
            'email' => $email,
            'telefone' => $telefone,
            'data_checkin' => $data_entrada,
            'data_checkout' => $data_saida,
            'status' => 'confirmada'
        ];

        try {
            if ($idPost) {
                $ok = $reserva->atualizar($idPost, $dados);
                if ($ok) {
                    $savedId = $idPost;
                } else $errors[] = 'Erro ao atualizar reserva.';
            }

            // Salva e envia email de confirmação
            else {
                $savedId = $reserva->criar($dados);
                if ($savedId) {
                    $dados['id'] = $savedId;
                    enviarEmailConfirmacao($dados);
                }
            }
        } catch (Exception $e) {
            $errors[] = 'Erro ao salvar reserva.';
        }
    }
}

// Busca quartos
if (validarDataIso($data_entrada) && validarDataIso($data_saida) && $data_entrada <= $data_saida) {
    $quartosDisponiveis = $reserva->buscarQuartosDisponiveis($data_entrada, $data_saida, $tipo_quarto ?: null);
}
?>