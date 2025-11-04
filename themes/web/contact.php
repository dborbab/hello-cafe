<?php
    echo $this->layout("_theme");
?>
<link rel="stylesheet" href="/mvc-project-tarde/themes/web/assets/css/contact.css">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;;
            line-height: 1.6;
            color: #2c1810;
            background: linear-gradient(135deg, #f3e9c9 0%, #f7f1d8 50%, #f3e9c9 100%);
            min-height: 100vh;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }

        header {
            text-align: center;
            margin-bottom: 50px;
            padding: 40px 0;
        }

        .logo {
            font-size: 3rem;
            font-weight: bold;
            color: #8b4513;
            margin-bottom: 10px;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.1);
        }

        .subtitle {
            font-size: 1.2rem;
            color: #6b4226;
            font-style: italic;
        }

        .contact-section {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 50px;
            margin-bottom: 50px;
        }

        .contact-form {
            background: white;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(139, 69, 19, 0.1);
            border: 1px solid #e0d4c7;
        }

        .contact-info {
            display: flex;
            flex-direction: column;
            gap: 30px;
        }

        .info-card {
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(139, 69, 19, 0.1);
            border-left: 5px solid #8b4513;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .info-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(139, 69, 19, 0.15);
        }

        .info-card i {
            font-size: 2rem;
            color: #8b4513;
            margin-bottom: 15px;
        }

        .info-card h3 {
            color: #2c1810;
            margin-bottom: 10px;
            font-size: 1.3rem;
        }

        .info-card p {
            color: #6b4226;
            line-height: 1.8;
        }

        .form-group {
            margin-bottom: 25px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            color: #2c1810;
        }

        .form-group input,
        .form-group textarea,
        .form-group select {
            width: 100%;
            padding: 15px;
            border: 2px solid #e0d4c7;
            border-radius: 10px;
            font-size: 1rem;
            transition: border-color 0.3s ease, box-shadow 0.3s ease;
            background: #fafafa;
        }

        .form-group input:focus,
        .form-group textarea:focus,
        .form-group select:focus {
            outline: none;
            border-color: #8b4513;
            box-shadow: 0 0 0 3px rgba(139, 69, 19, 0.1);
            background: white;
        }

        .form-group textarea {
            height: 120px;
            resize: vertical;
        }

        .submit-btn {
            width: 100%;
            padding: 18px;
            background: linear-gradient(135deg, #8b4513 0%, #a0522d 100%);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 1.1rem;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .submit-btn:hover {
            background: linear-gradient(135deg, #a0522d 0%, #8b4513 100%);
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(139, 69, 19, 0.3);
        }

        .submit-btn:active {
            transform: translateY(0);
        }

        .hours-table {
            width: 100%;
            margin-top: 15px;
        }

        .hours-table tr {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
            border-bottom: 1px solid #e0d4c7;
        }

        .hours-table tr:last-child {
            border-bottom: none;
        }

        .success-message {
            display: none;
            background: #d4edda;
            color: #155724;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
            border: 1px solid #c3e6cb;
        }

        .map-section {
            background: white;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(139, 69, 19, 0.1);
            text-align: center;
        }

        .map-placeholder {
            background: #f8f9fa;
            height: 300px;
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 2px dashed #8b4513;
            margin-top: 20px;
        }

        .map-placeholder i {
            font-size: 3rem;
            color: #8b4513;
            margin-bottom: 10px;
        }

        @media (max-width: 768px) {
            .contact-section {
                grid-template-columns: 1fr;
                gap: 30px;
            }
            
            .contact-form,
            .info-card {
                padding: 25px;
            }
            
            .logo {
                font-size: 2.5rem;
            }
            
            header {
                padding: 20px 0;
                margin-bottom: 30px;
            }
        }

        .floating-coffee {
            position: fixed;
            font-size: 2rem;
            color: #8b4513;
            opacity: 0.7;
            animation: float 6s ease-in-out infinite;
            pointer-events: none;
        }

        .floating-coffee:nth-child(1) {
            top: 20%;
            left: 10%;
            animation-delay: 0s;
        }

        .floating-coffee:nth-child(2) {
            top: 60%;
            right: 15%;
            animation-delay: 2s;
        }

        .floating-coffee:nth-child(3) {
            bottom: 20%;
            left: 20%;
            animation-delay: 4s;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-20px) rotate(10deg); }
        }
    </style>
</head>
<body>
    <div class="floating-coffee">☕</div>
    <div class="floating-coffee">☕</div>
    <div class="floating-coffee">☕</div>

    <div class="container">

        <div class="contact-section">
            <div class="contact-form">
                <h2 style="margin-bottom: 30px; color: #8b4513; text-align: center;">Entre em Contato</h2>
                
                <div class="success-message" id="successMessage">
                    <i class="fas fa-check-circle"></i> Mensagem enviada com sucesso! Entraremos em contato em breve.
                </div>

                <form id="contactForm">
                    <div class="form-group">
                        <label for="name">Nome Completo *</label>
                        <input type="text" id="name" name="name" required>
                    </div>

                    <div class="form-group">
                        <label for="email">E-mail *</label>
                        <input type="email" id="email" name="email" required>
                    </div>

                    <div class="form-group">
                        <label for="phone">Telefone</label>
                        <input type="tel" id="phone" name="phone" placeholder="(11) 99999-9999">
                    </div>

                    <div class="form-group">
                        <label for="subject">Assunto *</label>
                        <select id="subject" name="subject" required>
                            <option value="">Selecione um assunto</option>
                            <option value="reserva">Reserva de Mesa</option>
                            <option value="evento">Evento Privado</option>
                            <option value="feedback">Feedback</option>
                            <option value="parceria">Parceria Comercial</option>
                            <option value="cardapio">Informações sobre Cardápio</option>
                            <option value="outro">Outro</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="message">Mensagem *</label>
                        <textarea id="message" name="message" placeholder="Conte-nos como podemos ajudá-lo..." required></textarea>
                    </div>

                    <button type="submit" class="submit-btn">
                        <i class="fas fa-paper-plane"></i> Enviar Mensagem
                    </button>
                </form>
            </div>

            <div class="contact-info">
                <div class="info-card">
                    <i class="fas fa-map-marker-alt"></i>
                    <h3>Localização</h3>
                    <p>Rua dos Cafés, 123<br>
                    Centro - São Paulo, SP<br>
                    CEP: 01234-567</p>
                </div>

                <div class="info-card">
                    <i class="fas fa-phone"></i>
                    <h3>Telefone</h3>
                    <p><strong>Principal:</strong> (11) 3456-7890<br>
                    <strong>WhatsApp:</strong> (11) 99876-5432</p>
                </div>

                <div class="info-card">
                    <i class="fas fa-envelope"></i>
                    <h3>E-mail</h3>
                    <p><strong>Geral:</strong> contato@hellocafe.com.br<br>
                    <strong>Eventos:</strong> eventos@hellocafe.com.br</p>
                </div>

                <div class="info-card">
                    <i class="fas fa-clock"></i>
                    <h3>Horário de Funcionamento</h3>
                    <table class="hours-table">
                        <tr>
                            <td><strong>Segunda a Sexta</strong></td>
                            <td>07:00 - 22:00</td>
                        </tr>
                        <tr>
                            <td><strong>Sábado</strong></td>
                            <td>08:00 - 23:00</td>
                        </tr>
                        <tr>
                            <td><strong>Domingo</strong></td>
                            <td>08:00 - 20:00</td>
                        </tr>
                    </table>
                </div>

                <div class="info-card">
                    <i class="fab fa-instagram"></i>
                    <h3>Redes Sociais</h3>
                    <p><strong>Instagram:</strong> @hellocafe_oficial<br>
                    <strong>Facebook:</strong> Hello Café<br>
                    <strong>TikTok:</strong> @hellocafe</p>
                </div>
            </div>
        </div>

        <div class="map-section">
            <h2 style="margin-bottom: 20px; color: #8b4513;">Como Chegar</h2>
            <p style="color: #6b4226; margin-bottom: 20px;">
                Estamos localizados no coração de São Paulo, próximo ao metrô e com fácil acesso de carro.
            </p>
            <div class="map-placeholder">
                <div>
                    <i class="fas fa-map"></i>
                    <p style="color: #8b4513; font-weight: bold;">Mapa Interativo</p>
                    <p style="color: #6b4226; font-size: 0.9rem;">Rua dos Cafés, 123 - Centro, São Paulo</p>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Formatação automática do telefone
        document.getElementById('phone').addEventListener('input', function(e) {
            let value = e.target.value.replace(/\D/g, '');
            if (value.length <= 11) {
                value = value.replace(/(\d{2})(\d{5})(\d{4})/, '($1) $2-$3');
                if (value.length < 14) {
                    value = value.replace(/(\d{2})(\d{4})(\d{4})/, '($1) $2-$3');
                }
                e.target.value = value;
            }
        });

        // Validação e envio do formulário
        document.getElementById('contactForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Validação básica
            const name = document.getElementById('name').value.trim();
            const email = document.getElementById('email').value.trim();
            const subject = document.getElementById('subject').value;
            const message = document.getElementById('message').value.trim();
            
            if (!name || !email || !subject || !message) {
                alert('Por favor, preencha todos os campos obrigatórios.');
                return;
            }
            
            // Validação de email
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(email)) {
                alert('Por favor, insira um e-mail válido.');
                return;
            }
            
            // Simular envio
            const submitBtn = document.querySelector('.submit-btn');
            const originalText = submitBtn.innerHTML;
            
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Enviando...';
            submitBtn.disabled = true;
            
            setTimeout(() => {
                // Mostrar mensagem de sucesso
                document.getElementById('successMessage').style.display = 'block';
                
                // Limpar formulário
                document.getElementById('contactForm').reset();
                
                // Restaurar botão
                submitBtn.innerHTML = originalText;
                submitBtn.disabled = false;
                
                // Scroll para o topo do formulário
                document.querySelector('.contact-form').scrollIntoView({
                    behavior: 'smooth'
                });
                
                // Esconder mensagem após 5 segundos
                setTimeout(() => {
                    document.getElementById('successMessage').style.display = 'none';
                }, 5000);
                
            }, 2000);
        });

        // Animação suave para os cards de informação
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }
            });
        }, observerOptions);

        // Aplicar animação aos cards
        document.querySelectorAll('.info-card').forEach((card, index) => {
            card.style.opacity = '0';
            card.style.transform = 'translateY(30px)';
            card.style.transition = `opacity 0.6s ease ${index * 0.1}s, transform 0.6s ease ${index * 0.1}s`;
            observer.observe(card);
        });

        // Efeito de digitação no placeholder da textarea
        const textarea = document.getElementById('message');
        const messages = [
            'Conte-nos como podemos ajudá-lo...',
            'Gostaria de fazer uma reserva?',
            'Tem alguma sugestão para nosso cardápio?',
            'Precisa de informações sobre eventos?'
        ];
        
        let currentMessage = 0;
        
        function changePlaceholder() {
            if (!textarea.value) {
                textarea.placeholder = messages[currentMessage];
                currentMessage = (currentMessage + 1) % messages.length;
            }
        }
        
        setInterval(changePlaceholder, 3000);

        // Adicionar efeito de hover aos elementos flutuantes de café
        document.querySelectorAll('.floating-coffee').forEach(coffee => {
            coffee.addEventListener('mouseenter', function() {
                this.style.transform = 'scale(1.2) rotate(15deg)';
                this.style.transition = 'transform 0.3s ease';
            });
            
            coffee.addEventListener('mouseleave', function() {
                this.style.transform = 'scale(1) rotate(0deg)';
            });
        });
    </script>
</body>