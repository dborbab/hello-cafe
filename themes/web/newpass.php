<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nova Senha - Hello Café</title>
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

        .loading-state {
            text-align: center;
            padding: 40px 20px;
        }

        .loading-spinner {
            width: 40px;
            height: 40px;
            border: 4px solid #f3f3f3;
            border-top: 4px solid #D4A574;
            border-radius: 50%;
            animation: spin 1s linear infinite;
            margin: 0 auto 20px;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        .form-group {
            margin-bottom: 25px;
            position: relative;
        }

        label {
            display: block;
            margin-bottom: 8px;
            color: #333;
            font-weight: 600;
            font-size: 14px;
        }

        .input-wrapper {
            position: relative;
        }

        input[type="password"] {
            width: 100%;
            padding: 14px 45px 14px 16px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 15px;
            transition: all 0.3s;
        }

        input[type="password"]:focus {
            outline: none;
            border-color: #D4A574;
            box-shadow: 0 0 0 3px rgba(212, 165, 116, 0.1);
        }

        .toggle-password {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            cursor: pointer;
            font-size: 20px;
            color: #666;
            padding: 5px;
            transition: color 0.3s;
        }

        .toggle-password:hover {
            color: #D4A574;
        }

        .password-strength {
            margin-top: 8px;
            height: 4px;
            background: #e0e0e0;
            border-radius: 2px;
            overflow: hidden;
            display: none;
        }

        .password-strength-bar {
            height: 100%;
            transition: all 0.3s;
            border-radius: 2px;
        }

        .strength-text {
            font-size: 12px;
            margin-top: 5px;
            display: none;
        }

        .password-requirements {
            font-size: 12px;
            color: #666;
            margin-top: 8px;
        }

        .requirement {
            display: flex;
            align-items: center;
            gap: 6px;
            margin-top: 4px;
        }

        .requirement.met {
            color: #28a745;
        }

        .requirement.not-met {
            color: #999;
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

        .success-message {
            text-align: center;
            padding: 20px;
            display: none;
        }

        .success-icon {
            font-size: 64px;
            margin-bottom: 20px;
        }

        .success-message h2 {
            color: #28a745;
            margin-bottom: 10px;
        }

        .success-message p {
            color: #666;
            margin-bottom: 20px;
        }

        .redirect-text {
            font-size: 13px;
            color: #999;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="coffee-icon">☕</div>
            <h1>Nova Senha</h1>
            <p>Hello Café</p>
        </div>

        <div class="content">
            <div id="loadingState" class="loading-state">
                <div class="loading-spinner"></div>
                <p>Validando token...</p>
            </div>

            <div id="formContainer" style="display: none;">
                <div id="alert" class="alert"></div>

                <form id="resetForm">
                    <div class="form-group">
                        <label for="senha">Nova Senha</label>
                        <div class="input-wrapper">
                            <input 
                                type="password" 
                                id="senha" 
                                name="senha" 
                                placeholder="Digite sua nova senha"
                                required
                                autocomplete="new-password"
                            >
                            <button type="button" class="toggle-password" data-target="senha">
                                👁️
                            </button>
                        </div>
                        <div class="password-strength">
                            <div class="password-strength-bar"></div>
                        </div>
                        <div class="strength-text"></div>
                        <div class="password-requirements">
                            <div class="requirement not-met" data-req="length">
                                <span>○</span> Mínimo de 6 caracteres
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="confirmaSenha">Confirmar Senha</label>
                        <div class="input-wrapper">
                            <input 
                                type="password" 
                                id="confirmaSenha" 
                                name="confirma_senha" 
                                placeholder="Digite novamente sua senha"
                                required
                                autocomplete="new-password"
                            >
                            <button type="button" class="toggle-password" data-target="confirmaSenha">
                                👁️
                            </button>
                        </div>
                    </div>

                    <button type="submit" class="btn" id="submitBtn">
                        <span class="btn-text">Redefinir Senha</span>
                        <div class="spinner"></div>
                    </button>
                </form>
            </div>

            <div id="successMessage" class="success-message">
                <div class="success-icon">✅</div>
                <h2>Senha Alterada!</h2>
                <p>Sua senha foi redefinida com sucesso.</p>
                <a href= "<?= url("web/login"); ?>" class="btn">Fazer Login</a>
                <p class="redirect-text">Redirecionando em <span id="countdown">5</span> segundos...</p>
            </div>
        </div>
    </div>

    <script>
        const urlParams = new URLSearchParams(window.location.search);
        const token = urlParams.get('token');
        const loadingState = document.getElementById('loadingState');
        const formContainer = document.getElementById('formContainer');
        const successMessage = document.getElementById('successMessage');
        const form = document.getElementById('resetForm');
        const submitBtn = document.getElementById('submitBtn');
        const btnText = submitBtn.querySelector('.btn-text');
        const alert = document.getElementById('alert');
        const senhaInput = document.getElementById('senha');
        const confirmaSenhaInput = document.getElementById('confirmaSenha');
        const strengthBar = document.querySelector('.password-strength-bar');
        const strengthText = document.querySelector('.strength-text');
        const strengthContainer = document.querySelector('.password-strength');

        // Valida token ao carregar a página
        async function validateToken() {
            if (!token) {
                showError('Token não encontrado. Solicite uma nova recuperação de senha.');
                return;
            }

            try {
                const response = await fetch('http://localhost/mvc-project-tarde/api/password/validar-token', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ token })
                });

                const data = await response.json();

                if (data.success) {
                    loadingState.style.display = 'none';
                    formContainer.style.display = 'block';
                } else {
                    showError(data.error || 'Token inválido ou expirado.');
                }
            } catch (error) {
                showError('Erro ao validar token. Tente novamente.');
            }
        }

        function showError(message) {
            loadingState.innerHTML = `
                <div style="color: #721c24; font-size: 48px; margin-bottom: 15px;">⚠️</div>
                <h3 style="color: #721c24; margin-bottom: 10px;">Ops!</h3>
                <p style="color: #666; margin-bottom: 20px;">${message}</p>
                <a href="<?= url("web/rp"); ?>" class="btn" style="display: inline-block; text-decoration: none;">
                    Solicitar Novo Link
                </a>
            `;
        }

        function showAlert(message, type) {
            alert.innerHTML = `<span class="alert-icon">${type === 'success' ? '✅' : '❌'}</span>${message}`;
            alert.className = `alert alert-${type}`;
            alert.style.display = 'block';
        }

        function hideAlert() {
            alert.style.display = 'none';
        }

        // Toggle visualização de senha
        document.querySelectorAll('.toggle-password').forEach(btn => {
            btn.addEventListener('click', () => {
                const targetId = btn.dataset.target;
                const input = document.getElementById(targetId);
                
                if (input.type === 'password') {
                    input.type = 'text';
                    btn.textContent = '🙈';
                } else {
                    input.type = 'password';
                    btn.textContent = '👁️';
                }
            });
        });

        // Força de senha
        function checkPasswordStrength(password) {
            let strength = 0;
            
            if (password.length >= 6) strength += 25;
            if (password.length >= 8) strength += 25;
            if (/[a-z]/.test(password) && /[A-Z]/.test(password)) strength += 25;
            if (/\d/.test(password)) strength += 15;
            if (/[^a-zA-Z\d]/.test(password)) strength += 10;

            return Math.min(strength, 100);
        }

        senhaInput.addEventListener('input', () => {
            const password = senhaInput.value;
            
            if (password.length > 0) {
                strengthContainer.style.display = 'block';
                strengthText.style.display = 'block';

                const strength = checkPasswordStrength(password);
                strengthBar.style.width = strength + '%';

                if (strength < 40) {
                    strengthBar.style.background = '#dc3545';
                    strengthText.textContent = 'Fraca';
                    strengthText.style.color = '#dc3545';
                } else if (strength < 70) {
                    strengthBar.style.background = '#ffc107';
                    strengthText.textContent = 'Média';
                    strengthText.style.color = '#ffc107';
                } else {
                    strengthBar.style.background = '#28a745';
                    strengthText.textContent = 'Forte';
                    strengthText.style.color = '#28a745';
                }
            } else {
                strengthContainer.style.display = 'none';
                strengthText.style.display = 'none';
            }

            // Atualiza requisitos
            const lengthReq = document.querySelector('[data-req="length"]');
            if (password.length >= 6) {
                lengthReq.classList.remove('not-met');
                lengthReq.classList.add('met');
                lengthReq.querySelector('span').textContent = '✓';
            } else {
                lengthReq.classList.remove('met');
                lengthReq.classList.add('not-met');
                lengthReq.querySelector('span').textContent = '○';
            }

            hideAlert();
        });

        confirmaSenhaInput.addEventListener('input', hideAlert);

        // Submit do formulário
        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            hideAlert();

            const senha = senhaInput.value;
            const confirmaSenha = confirmaSenhaInput.value;

            if (senha.length < 6) {
                showAlert('A senha deve ter pelo menos 6 caracteres.', 'error');
                return;
            }

            if (senha !== confirmaSenha) {
                showAlert('As senhas não coincidem.', 'error');
                return;
            }

            submitBtn.disabled = true;
            btnText.textContent = 'Redefinindo...';

            try {
                const response = await fetch('http://localhost/mvc-project-tarde/api/password/redefinir', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ 
                        token, 
                        senha,
                        confirma_senha: confirmaSenha
                    })
                });

                const data = await response.json();

                if (data.success) {
                    formContainer.style.display = 'none';
                    successMessage.style.display = 'block';
                    
                    // Countdown e redirect
                    let seconds = 5;
                    const countdownEl = document.getElementById('countdown');
                    const interval = setInterval(() => {
                        seconds--;
                        countdownEl.textContent = seconds;
                        if (seconds <= 0) {
                            clearInterval(interval);
                            window.location.href =  getBackendUrl("web/login");
                        }
                    }, 1000);
                } else {
                    showAlert(data.error || 'Erro ao redefinir senha.', 'error');
                }
            } catch (error) {
                showAlert('Erro ao processar solicitação. Tente novamente.', 'error');
            } finally {
                submitBtn.disabled = false;
                btnText.textContent = 'Redefinir Senha';
            }
        });

        // Inicia validação ao carregar
        validateToken();
    </script>
</body>
</html>