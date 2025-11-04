<?php

namespace Source\App\Api;

use Source\Models\User;
use Source\Support\Mailer;

class PasswordController extends Api
{
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Solicita recuperação de senha
     * Envia e-mail com link contendo o token
     */
    public function recuperar($data): void
    {
        // Lê o corpo cru da requisição (caso venha via fetch/Axios em JSON)
        $input = file_get_contents("php://input");
        $body = json_decode($input, true);

        // Junta dados vindos do Router e do JSON
        $data = array_merge((array) $data, (array) $body);

        // Para debug (pode remover depois)
        // var_dump($data);
        // var_dump($_POST);

        // Valida o e-mail
        $email = filter_var($data['email'] ?? '', FILTER_VALIDATE_EMAIL);
        if (!$email) {
            $this->back([
                "type" => "error",
                "message" => "E-mail inválido."
            ], 400);
            return;
        }

        // Busca o usuário pelo e-mail
        $user = User::findByEmail($email);
        if (!$user) {
            // Por segurança, nunca informar se o e-mail existe ou não
            http_response_code(200);
            echo json_encode([
                "success" => "Se o e-mail estiver cadastrado, você receberá as instruções de recuperação."
            ], JSON_UNESCAPED_UNICODE);
            return;
        }

        // Gera token de recuperação
        $token = bin2hex(random_bytes(32));
        $expira = date('Y-m-d H:i:s', strtotime('+1 hour'));

        $user->setTokenRecuperacao($token);
        $user->setTokenExpira($expira);

        if (!$user->saveRecoveryToken()) {
            $this->back([
                "type" => "error",
                "message" => "Erro ao processar solicitação. Tente novamente."
            ], 500);
            return;
        }

        // Monta link e HTML do e-mail
        $baseUrl = 'http://localhost/mvc-project-tarde/';
        $link = "{$baseUrl}web/newpass?token={$token}";

        $mensagem = "
        <!DOCTYPE html>
        <html lang='pt-BR'>
        <head>
            <meta charset='UTF-8'>
            <style>
                body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                .header { background: #4A3428; color: white; padding: 20px; text-align: center; border-radius: 8px 8px 0 0; }
                .content { background: #f9f9f9; padding: 30px; border-radius: 0 0 8px 8px; }
                .button { display: inline-block; background: #D4A574; color: white; padding: 12px 30px; 
                         text-decoration: none; border-radius: 5px; margin: 20px 0; }
                .footer { text-align: center; color: #666; font-size: 12px; margin-top: 30px; }
                .warning { background: #fff3cd; border-left: 4px solid #ffc107; padding: 10px; margin: 15px 0; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h2>☕ Hello Café</h2>
                </div>
                <div class='content'>
                    <h3>Recuperação de Senha</h3>
                    <p>Olá, <strong>{$user->getName()}</strong>!</p>
                    <p>Recebemos uma solicitação para redefinir a senha da sua conta.</p>
                    <p>Clique no botão abaixo para criar uma nova senha:</p>
                    
                    <a href='{$link}' class='button'>Redefinir Senha</a>
                    
                    <p>Ou copie e cole este link no seu navegador:</p>
                    <p style='background: white; padding: 10px; border: 1px solid #ddd; word-break: break-all;'>{$link}</p>
                    
                    <div class='warning'>
                        ⚠️ <strong>Importante:</strong> Este link é válido por apenas 1 hora.
                    </div>
                    
                    <p style='margin-top: 20px;'>Se você não solicitou a recuperação de senha, ignore este e-mail. Sua senha permanecerá inalterada.</p>
                </div>
                <div class='footer'>
                    <p>© " . date('Y') . " Hello Café - Todos os direitos reservados</p>
                    <p>Este é um e-mail automático, por favor não responda.</p>
                </div>
            </div>
        </body>
        </html>
    ";

        // Envia o e-mail
        if (Mailer::enviar($user->getEmail(), "Recuperação de Senha - Hello Café", $mensagem)) {
            $this->back([
                "type" => "success",
                "message" => "E-mail de recuperação enviado! Verifique sua caixa de entrada.",
            ], 200);
        } else {
            $this->back([
                "type" => "error",
                "message" => "Erro ao enviar o e-mail. Tente novamente mais tarde.",
            ], 500);
        }
    }


    /**
     * Valida o token de recuperação
     */
    public function validarToken($data): void
    {
        $json = file_get_contents('php://input');
        $requestData = json_decode($json, true);

        $token = $requestData['token'] ?? null;

        if (!$token) {
            http_response_code(400);
            echo json_encode(["error" => "Token não fornecido."], JSON_UNESCAPED_UNICODE);
            return;
        }

        $user = User::findByToken($token);

        if (!$user) {
            http_response_code(404);
            echo json_encode(["error" => "Token inválido."], JSON_UNESCAPED_UNICODE);
            return;
        }

        if (!$user->isTokenValid()) {
            http_response_code(410);
            echo json_encode(["error" => "Token expirado."], JSON_UNESCAPED_UNICODE);
            return;
        }

        http_response_code(200);
        echo json_encode([
            "success" => "Token válido.",
            "email" => $user->getEmail()
        ], JSON_UNESCAPED_UNICODE);
    }

    /**
     * Redefine a senha usando o token
     */
    public function redefinir($data): void
    {
        $json = file_get_contents('php://input');
        $requestData = json_decode($json, true);

        $token = $requestData['token'] ?? null;
        $novaSenha = $requestData['senha'] ?? null;
        $confirmaSenha = $requestData['confirma_senha'] ?? null;

        // Validações
        if (!$token || !$novaSenha) {
            http_response_code(400);
            echo json_encode(["error" => "Token ou senha ausente."], JSON_UNESCAPED_UNICODE);
            return;
        }

        if ($novaSenha !== $confirmaSenha) {
            http_response_code(400);
            echo json_encode(["error" => "As senhas não coincidem."], JSON_UNESCAPED_UNICODE);
            return;
        }

        if (strlen($novaSenha) < 6) {
            http_response_code(400);
            echo json_encode(["error" => "A senha deve ter pelo menos 6 caracteres."], JSON_UNESCAPED_UNICODE);
            return;
        }

        $user = User::findByToken($token);

        if (!$user) {
            http_response_code(404);
            echo json_encode(["error" => "Token inválido."], JSON_UNESCAPED_UNICODE);
            return;
        }

        if (!$user->isTokenValid()) {
            http_response_code(410);
            echo json_encode(["error" => "Token expirado. Solicite uma nova recuperação de senha."], JSON_UNESCAPED_UNICODE);
            return;
        }

        // Redefine senha e limpa token
        if (!$user->resetPassword($novaSenha)) {
            http_response_code(500);
            echo json_encode(["error" => "Erro ao redefinir senha. Tente novamente."], JSON_UNESCAPED_UNICODE);
            return;
        }

        // Envia e-mail de confirmação
        $mensagemConfirmacao = "
            <!DOCTYPE html>
            <html>
            <head>
                <meta charset='UTF-8'>
                <style>
                    body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
                    .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                    .header { background: #4A3428; color: white; padding: 20px; text-align: center; }
                    .content { background: #f9f9f9; padding: 30px; border-radius: 8px; margin-top: 20px; }
                    .success { background: #d4edda; border-left: 4px solid #28a745; padding: 15px; margin: 15px 0; }
                    .footer { text-align: center; color: #666; font-size: 12px; margin-top: 30px; }
                </style>
            </head>
            <body>
                <div class='container'>
                    <div class='header'>
                        <h2>☕ Hello Café</h2>
                    </div>
                    <div class='content'>
                        <div class='success'>
                            ✅ <strong>Senha Alterada com Sucesso!</strong>
                        </div>
                        <p>Olá, <strong>{$user->getName()}</strong>!</p>
                        <p>Sua senha foi alterada com sucesso em <strong>" . date('d/m/Y \à\s H:i') . "</strong>.</p>
                        <p>Se você não realizou esta alteração, entre em contato conosco imediatamente.</p>
                        <p style='margin-top: 30px;'>Agora você já pode fazer login com sua nova senha.</p>
                    </div>
                    <div class='footer'>
                        <p>© " . date('Y') . " Hello Café - Todos os direitos reservados</p>
                    </div>
                </div>
            </body>
            </html>
        ";

        Mailer::enviar($user->getEmail(), "Senha Alterada - Hello Café", $mensagemConfirmacao);

        http_response_code(200);
        echo json_encode(["success" => "Senha redefinida com sucesso! Você já pode fazer login."], JSON_UNESCAPED_UNICODE);
    }
}