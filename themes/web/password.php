<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recuperar Senha - Hello Café</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #4A3428 0%, #8B6F47 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .container {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            max-width: 450px;
            width: 100%;
            overflow: hidden;
        }

        .header {
            background: linear-gradient(135deg, #4A3428 0%, #6B4E3D 100%);
            color: white;
            padding: 40px 30px;
            text-align: center;
        }

        .coffee-icon {
            font-size: 48px;
            margin-bottom: 10px;
        }

        .header h1 {
            font-size: 28px;
            margin-bottom: 8px;
        }

        .header p {
            font-size: 14px;
            opacity: 0.9;
        }

        .content {
            padding: 40px 30px;
        }

        .info-box {
            background: #f8f9fa;
            border-left: 4px solid #D4A574;
            padding: 15px;
            margin-bottom: 25px;
            border-radius: 4px;
            font-size: 14px;
            color: #555;
        }

        .form-group {
            margin-bottom: 25px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            color: #333;
            font-weight: 600;
            font-size: 14px;
        }

        input[type="email"] {
            width: 100%;
            padding: 14px 16px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 15px;
            transition: all 0.3s;
        }

        input[type="email"]:focus {
            outline: none;
            border-color: #D4A574;
            box-shadow: 0 0 0 3px rgba(212, 165, 116, 0.1);
        }

        .btn {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, #D4A574 0%, #B8935F 100%);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .btn:hover:not(:disabled) {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(212, 165, 116, 0.4);
        }

        .btn:disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }

        .spinner {
            width: 16px;
            height: 16px;
            border: 2px solid rgba(255,255,255,0.3);
            border-top-color: white;
            border-radius: 50%;
            animation: spin 0.6s linear infinite;
            display: none;
        }

        .btn:disabled .spinner {
            display: block;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        .back-link {
            text-align: center;
            margin-top: 20px;
        }

        .back-link a {
            color: #D4A574;
            text-decoration: none;
            font-size: 14px;
            transition: color 0.3s;
        }

        .back-link a:hover {
            color: #B8935F;
            text-decoration: underline;
        }

        .alert {
            padding: 14px 16px;
            border-radius: 8px;
            margin-bottom: 20px;
            display: none;
            animation: slideDown 0.3s ease;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .alert-success {
            background: #d4edda;
            border: 1px solid #c3e6cb;
            color: #155724;
        }

        .alert-error {
            background: #f8d7da;
            border: 1px solid #f5c6cb;
            color: #721c24;
        }

        .alert-icon {
            margin-right: 8px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="coffee-icon">☕</div>
            <h1>Recuperar Senha</h1>
            <p>Hello Café</p>
        </div>

        <div class="content">
            <div class="info-box">
                ℹ️ Digite seu e-mail cadastrado. Você receberá um link para redefinir sua senha.
            </div>

            <div id="alert" class="alert"></div>

            <form id="recoveryForm">
                <div class="form-group">
                    <label for="email">E-mail</label>
                    <input 
                        type="email" 
                        id="email" 
                        name="email" 
                        placeholder="seu@email.com"
                        required
                        autocomplete="email"
                    >
                </div>

                <button type="submit" class="btn" id="submitBtn">
                    <span class="btn-text">Enviar Link de Recuperação</span>
                    <div class="spinner"></div>
                </button>
            </form>

            <div class="back-link">
                <a href="<?= url("web/login"); ?>">← Voltar para o login</a>
            </div>
        </div>
    </div>

    <script>
        const form = document.getElementById('recoveryForm');
        const submitBtn = document.getElementById('submitBtn');
        const btnText = submitBtn.querySelector('.btn-text');
        const alert = document.getElementById('alert');
        const emailInput = document.getElementById('email');

        function showAlert(message, type) {
            alert.textContent = message;
            alert.className = `alert alert-${type}`;
            alert.style.display = 'block';
            
            if (type === 'success') {
                alert.innerHTML = '<span class="alert-icon">✅</span>' + message;
            } else {
                alert.innerHTML = '<span class="alert-icon">❌</span>' + message;
            }
        }

        function hideAlert() {
            alert.style.display = 'none';
        }

        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            hideAlert();

            const email = emailInput.value.trim();

            if (!email) {
                showAlert('Por favor, digite seu e-mail.', 'error');
                return;
            }

            // Desabilita botão e mostra loading
            submitBtn.disabled = true;
            btnText.textContent = 'Enviando...';

            try {
                  const response = await fetch('http://localhost/mvc-project-tarde/api/password/recuperar', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ email })
                });
                                console.log('Status:', response.status);
                console.log('Headers:', response.headers);
                
                const text = await response.text(); // Primeiro pega como texto
                console.log('Response text:', text);
                
                const data = JSON.parse(text); // Depois converte para JSON
                console.log('Data:', data);

                if (data.success) {
                    showAlert(data.success, 'success');
                    emailInput.value = '';
                    
                    // Redireciona após 3 segundos
                    setTimeout(() => {
                        window.location.href =  getBackendUrl("web/login");
                    }, 3000);
                } else if (data.error) {
                    showAlert(data.error, 'error');
                }
            } catch (error) {
                console.error(error);
                showAlert('Erro ao processar solicitação. Tente novamente.', 'error');
            } finally {
                submitBtn.disabled = false;
                btnText.textContent = 'Enviar Link de Recuperação';
            }
        });

        // Remove alert ao digitar
        emailInput.addEventListener('input', hideAlert);
    </script>
</body>
</html>