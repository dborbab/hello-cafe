<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>..:: Área Privada ::..</title>
    <link rel="stylesheet" href="<?= url("assets/css/app/styles.css"); ?>"> 
    <?php if ($this->section("specific-script")): ?>
        <?= $this->section("specific-script"); ?>
    <?php endif; ?>
    <script  src="<?= url("assets/js/themes/themesapp.js"); ?>"></script>
</head>

<body class="private-area">
    <nav id="private-navbar">
        <a href="#" class="navbar-brand">✨ Hello Café</a>
        
        <div id="user-greeting">
            <span class="user-name">Bem vindo! </span>
        </div>
        
        <div class="navbar-nav">
    <a href="<?= url("/app/profile"); ?>" class ="nav-link">Perfil</a>
    <a href="<?= url("/app/orders"); ?>" class ="nav-link">Meus pedidos</a>
    <a href="<?= url("/app/messages");?>" class ="nav-link">Mensagens</a>
    <a href="<?= url("/app/cart"); ?>" class ="nav-link">Carrinho</a>
    <a href="<?= url("/web/home");?>" class ="nav-link logout">Sair</a>
        </div>
    </nav>
    
    <main>
        <?= $this->section('content') ?>
    </main>


    <script>
        // Animações e interatividade
        document.addEventListener('DOMContentLoaded', function() {
            // Efeito de hover nos cards
            const featureItems = document.querySelectorAll('.feature-item');
            featureItems.forEach(item => {
                item.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-5px) scale(1.02)';
                });
                
                item.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(0) scale(1)';
                });
            });

            // Exemplo de toast notification
            function showToast(message, type = 'info') {
                const toast = document.createElement('div');
                toast.className = `toast toast-${type}`;
                toast.innerHTML = `
                    <div style="display: flex; align-items: center; gap: 10px;">
                        <span style="font-size: 1.2rem;">${type === 'success' ? '✅' : type === 'error' ? '❌' : 'ℹ️'}</span>
                        <span>${message}</span>
                    </div>
                `;
                
                document.getElementById('toast-container').appendChild(toast);
                
                setTimeout(() => {
                    toast.style.animation = 'slideOutRight 0.3s ease-in';
                    setTimeout(() => toast.remove(), 300);
                }, 3000);
            }

            // Mostrar toast de boas-vindas após 1 segundo
            setTimeout(() => {
                showToast('Bem-vindo de volta! 🎉', 'success');
            }, 1000);

            // Adicionar efeito de ripple nos botões
            const navLinks = document.querySelectorAll('.nav-link');
            navLinks.forEach(link => {
                link.addEventListener('click', function(e) {
                    const ripple = document.createElement('span');
                    const rect = this.getBoundingClientRect();
                    const size = Math.max(rect.width, rect.height);
                    const x = e.clientX - rect.left - size / 2;
                    const y = e.clientY - rect.top - size / 2;
                    
                    ripple.style.cssText = `
                        width: ${size}px;
                        height: ${size}px;
                        left: ${x}px;
                        top: ${y}px;
                        position: absolute;
                        border-radius: 50%;
                        background: rgba(255, 255, 255, 0.3);
                        transform: scale(0);
                        animation: ripple 0.6s linear;
                        pointer-events: none;
                    `;
                    
                    this.appendChild(ripple);
                    
                    setTimeout(() => ripple.remove(), 600);
                });
            });

            // CSS para animação ripple
            const style = document.createElement('style');
            style.textContent = `
                @keyframes ripple {
                    to {
                        transform: scale(4);
                        opacity: 0;
                    }
                }
                
                @keyframes slideOutRight {
                    to {
                        transform: translateX(100%);
                        opacity: 0;
                    }
                }
            `;
            document.head.appendChild(style);
        });
    </script>
</body>
</html>