<?php

namespace Source\Support;

class EmailTemplates
{
    /**
     * Retorna o HTML do email de boas-vindas
     * @param string $nomeUsuario Nome do usuário
     * @return string HTML do email
     */
    public static function boasVindas(string $nomeUsuario): string
    {
        return '
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bem-vindo ao Hello Café</title>
</head>
<body style="margin: 0; padding: 0; font-family: Arial, sans-serif; background-color: #f4f4f4;">
    <table width="100%" cellpadding="0" cellspacing="0" style="background-color: #f4f4f4; padding: 20px;">
        <tr>
            <td align="center">
                <table width="600" cellpadding="0" cellspacing="0" style="background-color: #ffffff; border-radius: 10px; overflow: hidden; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
                    
                    <!-- Header com logo/banner -->
                    <tr>
                        <td style="background: linear-gradient(135deg, #6B4423 0%, #8B6434 100%); padding: 40px 20px; text-align: center;">
                            <h1 style="color: #ffffff; margin: 0; font-size: 32px; font-weight: bold;">
                                ☕ Hello Café
                            </h1>
                            <p style="color: #f0e6d2; margin: 10px 0 0 0; font-size: 16px;">
                                O melhor café está aqui!
                            </p>
                        </td>
                    </tr>
                    
                    <!-- Conteúdo principal -->
                    <tr>
                        <td style="padding: 40px 30px;">
                            <h2 style="color: #6B4423; margin: 0 0 20px 0; font-size: 24px;">
                                Olá, ' . htmlspecialchars($nomeUsuario) . '! 👋
                            </h2>
                            
                            <p style="color: #333333; font-size: 16px; line-height: 1.6; margin: 0 0 20px 0;">
                                Seja muito bem-vindo(a) ao <strong>Hello Café</strong>! Estamos muito felizes em tê-lo(a) conosco.
                            </p>
                            
                            <p style="color: #333333; font-size: 16px; line-height: 1.6; margin: 0 0 20px 0;">
                                Você acaba de entrar para uma comunidade apaixonada por café de qualidade. Aqui você encontrará:
                            </p>
                            
                            <table width="100%" cellpadding="0" cellspacing="0" style="margin: 20px 0;">
                                <tr>
                                    <td style="padding: 15px; background-color: #FFF8E7; border-left: 4px solid #6B4423; margin-bottom: 10px;">
                                        <p style="margin: 0; color: #333333; font-size: 15px;">
                                            ☕ <strong>Cafés especiais</strong> selecionados com cuidado
                                        </p>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="padding: 15px; background-color: #FFF8E7; border-left: 4px solid #6B4423; margin-bottom: 10px;">
                                        <p style="margin: 0; color: #333333; font-size: 15px;">
                                            🎁 <strong>Ofertas exclusivas</strong> para membros
                                        </p>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="padding: 15px; background-color: #FFF8E7; border-left: 4px solid #6B4423;">
                                        <p style="margin: 0; color: #333333; font-size: 15px;">
                                            📦 <strong>Entrega rápida</strong> e segura
                                        </p>
                                    </td>
                                </tr>
                            </table>
                            
                            <p style="color: #333333; font-size: 16px; line-height: 1.6; margin: 30px 0 20px 0;">
                                Sua conta está pronta para uso. Comece a explorar nossos produtos e aproveite a melhor experiência em café!
                            </p>

                        </td>
                    </tr>
                    
                    <!-- Dica ou informação extra -->
                    <tr>
                        <td style="padding: 20px 30px; background-color: #FFF8E7;">
                            <p style="margin: 0; color: #6B4423; font-size: 14px; line-height: 1.6;">
                                <strong>💡 Dica:</strong> Não esqueça de conferir nossas promoções semanais e adicionar seus cafés favoritos à lista de desejos!
                            </p>
                        </td>
                    </tr>
                    
                    <!-- Footer -->
                    <tr>
                        <td style="padding: 30px; text-align: center; background-color: #2C1810; color: #ffffff;">
                            <p style="margin: 0 0 10px 0; font-size: 14px;">
                                Tem alguma dúvida? Estamos aqui para ajudar!
                            </p>
                            <p style="margin: 0 0 20px 0; font-size: 14px;">
                                📧 <a href="mailto:hcch@gmail.com" style="color: #f0e6d2; text-decoration: none;">contato@hellocafe.com.br</a>
                            </p>
                            <p style="margin: 0; font-size: 12px; color: #b8a88a;">
                                © ' . date('Y') . ' Hello Café. Todos os direitos reservados.
                            </p>
                        </td>
                    </tr>
                    
                </table>
            </td>
        </tr>
    </table>
</body>
</html>';
    }
}

// Exemplo de uso no seu código:
// $htmlEmail = EmailTemplates::boasVindas($nomeDoUsuario);
// Mailer::enviar($emailDestino, 'Bem-vindo ao Hello Café!', $htmlEmail);