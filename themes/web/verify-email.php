<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Verificar E-mail</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background-color: #fafafa;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
    }
    form {
      background: #fff;
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 0 8px rgba(0,0,0,0.1);
      width: 300px;
    }
    h2 {
      text-align: center;
      margin-bottom: 20px;
    }
    input {
      width: 100%;
      padding: 10px;
      margin: 8px 0;
      border: 1px solid #ccc;
      border-radius: 6px;
    }
    button {
      width: 100%;
      padding: 10px;
      background: #007bff;
      color: #fff;
      border: none;
      border-radius: 6px;
      cursor: pointer;
    }
    button:disabled {
      background: #aaa;
    }
    .message {
      text-align: center;
      margin-top: 10px;
      font-size: 0.9em;
    }
  </style>
</head>
<body>
  <form id="verifyForm">
    <h2>Verificar E-mail</h2>
    <input type="email" id="email" placeholder="Digite seu e-mail" required />
    <input type="text" id="code" placeholder="Código de verificação" required maxlength="6" />
    <button id="submitBtn" type="submit">Verificar</button>
    <p class="message" id="message"></p>
  </form>

  <script>
    const form = document.getElementById('verifyForm');
    const message = document.getElementById('message');
    const submitBtn = document.getElementById('submitBtn');

    form.addEventListener('submit', async (e) => {
      e.preventDefault();
      submitBtn.disabled = true;
      message.textContent = 'Verificando...';

      const email = document.getElementById('email').value.trim();
      const code = document.getElementById('code').value.trim();

      try {
        const response = await fetch('http://localhost/HelloCafe/api/verify-email', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({ email, code })
        });

        const data = await response.json();

        if (response.ok) {
          message.style.color = 'green';
          message.textContent = data.message;
          setTimeout(() => {
            window.location.href = '/login.html';
          }, 2000);
        } else {
          message.style.color = 'red';
          message.textContent = data.error || 'Código inválido.';
        }
      } catch (error) {
        message.style.color = 'red';
        message.textContent = 'Erro ao verificar. Tente novamente.';
      } finally {
        submitBtn.disabled = false;
      }
    });
  </script>
</body>
</html>
