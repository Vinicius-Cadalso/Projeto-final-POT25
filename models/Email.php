<?php

require_once __DIR__ . '/../vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

function enviarEmailConfirmacao(array $dados_reserva): bool
{
    try {
        $mail = new PHPMailer(true);

        // Configurações do servidor SMTP
        $mail->isSMTP();
        $mail->Host       = '**SEU_HOST_SMTP**';
        $mail->SMTPAuth   = true;
        $mail->Username   = '**SEU_USERNAME**';
        $mail->Password   = '***SUA-SENHA***';
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;
        $mail->CharSet    = 'UTF-8';


        $mail->setFrom('<SEU_EMAIL>', 'Reservas Hotel');
        $mail->addAddress($dados_reserva['email'], $dados_reserva['nome_cliente']);

        $mail->isHTML(true);
        $mail->Subject = 'Confirmação da sua Reserva #' . $dados_reserva['id'];

        $data_checkin = date('d/m/Y', strtotime($dados_reserva['data_checkin']));
        $data_checkout = date('d/m/Y', strtotime($dados_reserva['data_checkout']));

        // Mesnsagem do email
        $mail->Body = "
            <div>
            <p>Reserva confirmada.</p>
            <p>Entrada: {$data_checkin}<br>Saída: {$data_checkout}</p>
            </div>
        ";

        $mail->send();
        return true;
    } 
    
    catch (Exception $e) {
        error_log("Erro ao enviar e-mail de confirmação: {$mail->ErrorInfo}");
        return false;
    }
}
