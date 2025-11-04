  // Toggle do menu mobile
        const menuToggle = document.getElementById('menuToggle');
        const sideNav = document.getElementById('sideNav');
        const navOverlay = document.getElementById('navOverlay');

        menuToggle.addEventListener('click', () => {
            sideNav.classList.toggle('active');
            navOverlay.classList.toggle('active');
        });

        navOverlay.addEventListener('click', () => {
            sideNav.classList.remove('active');
            navOverlay.classList.remove('active');
        });

        // Atualizar item ativo do menu
        const navLinks = document.querySelectorAll('nav a');
        navLinks.forEach(link => {
            link.addEventListener('click', (e) => {
                // Remove active de todos
                navLinks.forEach(l => l.classList.remove('active'));
                // Adiciona active ao clicado
                e.target.classList.add('active');
                
                // Fecha menu no mobile
                if (window.innerWidth <= 768) {
                    sideNav.classList.remove('active');
                    navOverlay.classList.remove('active');
                }
            });
        });

        // Efeito de scroll no header
        let lastScrollTop = 0;
        window.addEventListener('scroll', () => {
            let scrollTop = window.pageYOffset || document.documentElement.scrollTop;
            const header = document.querySelector('header');
            
            if (scrollTop > lastScrollTop && scrollTop > 100) {
                header.style.transform = 'translateY(-100%)';
            } else {
                header.style.transform = 'translateY(0)';
            }
            lastScrollTop = scrollTop;
        });

        // Responsividade automática
        window.addEventListener('resize', () => {
            if (window.innerWidth > 768) {
                sideNav.classList.remove('active');
                navOverlay.classList.remove('active');
            }
        });