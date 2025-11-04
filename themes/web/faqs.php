<?php
echo $this->layout("_theme");
?>
<link rel="stylesheet" href="/mvc-project-tarde/themes/web/assets/css/faqs.css">
<body>
    <div class="container">
        <div class="header">

            <p class="subtitle">Perguntas Frequentes</p>
            <input type="text" class="search-box" placeholder="Buscar pergunta..." id="searchInput">
        </div>

        <div class="category-tags">
            <span class="tag active" data-category="all">Todas</span>
            <span class="tag" data-category="horario">Horários</span>
            <span class="tag" data-category="cardapio">Cardápio</span>
            <span class="tag" data-category="pagamento">Pagamento</span>
            <span class="tag" data-category="delivery">Delivery</span>
        </div>

        <div class="faq-container">
            <div class="faq-item" data-category="horario">
                <button class="faq-question">
                    Qual o horário de funcionamento?
                    <span class="faq-icon">+</span>
                </button>
                <div class="faq-answer">
                    <p>Funcionamos de segunda a sexta das 7h às 22h, sábados das 8h às 23h e domingos das 8h às 20h. Nos feriados, verificar horários especiais em nossas redes sociais.</p>
                </div>
            </div>

            <div class="faq-item" data-category="cardapio">
                <button class="faq-question">
                    Vocês têm opções veganas?
                    <span class="faq-icon">+</span>
                </button>
                <div class="faq-answer">
                    <p>Sim! Temos diversas opções veganas incluindo leites vegetais (aveia, amêndoa, coco), bolos, sanduíches e saladas. Nosso cardápio vegano está claramente identificado.</p>
                </div>
            </div>

            <div class="faq-item" data-category="pagamento">
                <button class="faq-question">
                    Quais formas de pagamento aceitam?
                    <span class="faq-icon">+</span>
                </button>
                <div class="faq-answer">
                    <p>Aceitamos dinheiro, cartões de débito e crédito (Visa, Mastercard, Elo), PIX, vale-refeição e vale-alimentação das principais bandeiras.</p>
                </div>
            </div>

            <div class="faq-item" data-category="delivery">
                <button class="faq-question">
                    Fazem delivery?
                    <span class="faq-icon">+</span>
                </button>
                <div class="faq-answer">
                    <p>Sim! Fazemos entregas através dos aplicativos iFood, Uber Eats e delivery próprio. Pedido mínimo de R$ 25,00. Área de entrega: raio de 5km da cafeteria.</p>
                </div>
            </div>

            <div class="faq-item" data-category="cardapio">
                <button class="faq-question">
                    Têm WiFi gratuito?
                    <span class="faq-icon">+</span>
                </button>
                <div class="faq-answer">
                    <p>Sim! Oferecemos WiFi gratuito para todos os clientes. A senha está disponível nas mesas ou você pode pedir para nossos baristas.</p>
                </div>
            </div>

            <div class="faq-item" data-category="cardapio">
                <button class="faq-question">
                    Posso levar meu pet?
                    <span class="faq-icon">+</span>
                </button>
                <div class="faq-answer">
                    <p>Pets são bem-vindos em nossa área externa! Temos algumas mesas pet-friendly no pátio e até oferecemos água fresca para os amiguinhos de quatro patas.</p>
                </div>
            </div>

            <div class="faq-item" data-category="delivery">
                <button class="faq-question">
                    Fazem eventos e reservas?
                    <span class="faq-icon">+</span>
                </button>
                <div class="faq-answer">
                    <p>Sim! Fazemos coffee breaks, eventos corporativos e comemorações. Para grupos acima de 15 pessoas, recomendamos reserva prévia. Entre em contato conosco para mais detalhes.</p>
                </div>
            </div>

            <div class="faq-item" data-category="pagamento">
                <button class="faq-question">
                    Têm programa de fidelidade?
                    <span class="faq-icon">+</span>
                </button>
                <div class="faq-answer">
                    <p>Sim! Com nosso cartão fidelidade, a cada 10 cafés, você ganha 1 grátis. Também temos promoções especiais para clientes cadastrados em nosso app.</p>
                </div>
            </div>
        </div>

        <div class="contact-info">
            <h3>Ainda tem dúvidas?</h3>
            <div class="contact-details">
                <div class="contact-item">
                    <span>📞</span>
                    <span>(51) 3333-4444</span>
                </div>
                <div class="contact-item">
                    <span>📧</span>
                    <span>contato@hellocafe.com.br</span>
                </div>
                <div class="contact-item">
                    <span>📍</span>
                    <span>Rua do Café, 123 - Centro</span>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Funcionalidade do accordion
        document.querySelectorAll('.faq-question').forEach(question => {
            question.addEventListener('click', () => {
                const faqItem = question.parentElement;
                const isActive = faqItem.classList.contains('active');
                
                // Fecha todos os itens
                document.querySelectorAll('.faq-item').forEach(item => {
                    item.classList.remove('active');
                });
                
                // Abre o item clicado se não estava ativo
                if (!isActive) {
                    faqItem.classList.add('active');
                }
            });
        });

        // Funcionalidade de busca
        const searchInput = document.getElementById('searchInput');
        const faqItems = document.querySelectorAll('.faq-item');

        searchInput.addEventListener('input', (e) => {
            const searchTerm = e.target.value.toLowerCase();
            
            faqItems.forEach(item => {
                const question = item.querySelector('.faq-question').textContent.toLowerCase();
                const answer = item.querySelector('.faq-answer').textContent.toLowerCase();
                
                if (question.includes(searchTerm) || answer.includes(searchTerm)) {
                    item.classList.remove('hidden');
                } else {
                    item.classList.add('hidden');
                }
            });

            // Se houver busca, remove filtros de categoria
            if (searchTerm) {
                document.querySelectorAll('.tag').forEach(tag => {
                    tag.classList.remove('active');
                });
            }
        });

        // Funcionalidade de filtro por categoria
        document.querySelectorAll('.tag').forEach(tag => {
            tag.addEventListener('click', () => {
                // Remove active de todas as tags
                document.querySelectorAll('.tag').forEach(t => t.classList.remove('active'));
                // Adiciona active na tag clicada
                tag.classList.add('active');
                
                const category = tag.dataset.category;
                
                // Limpa a busca
                searchInput.value = '';
                
                faqItems.forEach(item => {
                    if (category === 'all' || item.dataset.category === category) {
                        item.classList.remove('hidden');
                    } else {
                        item.classList.add('hidden');
                    }
                });
            });
        });

        // Efeito de digitação no placeholder
        const placeholders = [
            'Buscar pergunta...',
            'Ex: horários de funcionamento',
            'Ex: opções veganas',
            'Ex: formas de pagamento'
        ];
        let currentPlaceholder = 0;

        setInterval(() => {
            currentPlaceholder = (currentPlaceholder + 1) % placeholders.length;
            searchInput.placeholder = placeholders[currentPlaceholder];
        }, 3000);

        // Animação suave ao carregar a página
        window.addEventListener('load', () => {
            document.body.style.opacity = '0';
            document.body.style.transition = 'opacity 0.5s ease';
            setTimeout(() => {
                document.body.style.opacity = '1';
            }, 100);
        });
    </script>
</body>