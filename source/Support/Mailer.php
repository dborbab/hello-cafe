<?php

namespace Source\Support;

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use Source\App\Api\Api;

class Mailer extends Api
{
        public function __construct()
    {
        parent::__construct();
    }

    public static function enviar($destinatario, $assunto, $mensagemHTML): bool
    {
        $mail = new PHPMailer(true);

        try {
            // Configurações do servidor Gmail
            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com';
            $mail->SMTPAuth = true;
            $mail->Username = 'eduarda06032007@gmail.com'; // seu e-mail
            $mail->Password = 'vjtu tlrx fuxu jtmn'; // senha de app do Gmail
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port = 587;

            // Remetente e destinatário
            $mail->setFrom('eduarda06032007@gmail.com', 'Equipe Hello Café');
            $mail->addAddress($destinatario);

            // Conteúdo
            $mail->isHTML(true);
            $mail->Subject = $assunto;
            $mail->Body    = $mensagemHTML;

            $mail->send();
            return true;
        } catch (Exception $e) {
            error_log("Erro ao enviar e-mail: {$mail->ErrorInfo}");
            return false;
        }
    }
}
