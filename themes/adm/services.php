<?php   echo $this->layout("_theme");?>

<link rel="stylesheet" href="/mvc-project-tarde/themes/adm/assets/css/services.css">
<script src="/mvc-project-tarde/themes/adm/assets/js/services.js"></script>

</head>
<body>
    <div class="container">
        <div class="header">
            <h1>☕ Hello Café</h1>
            <p>Painel de Administração - Gestão Completa da Cafeteria</p>
        </div>

        <div class="services-grid">
            <!-- Gestão de Produtos -->
            <div class="service-card">
                <div class="service-icon">🛍️</div>
                <h3 class="service-title">Gestão de Produtos</h3>
                <p class="service-description">Controle completo do cardápio, preços, ingredientes e disponibilidade dos produtos.</p>
                <div class="service-actions">
                    <button class="btn btn-primary" onclick="openModal('Gestão de Produtos', 'Cadastrar novos produtos, editar preços, gerenciar estoque de ingredientes.')">Gerenciar</button>
                    <button class="btn btn-secondary" onclick="showNotification('Produtos atualizados!')">Atualizar</button>
                </div>
            </div>

            <!-- Controle de Estoque -->
            <div class="service-card">
                <div class="service-icon">📦</div>
                <h3 class="service-title">Controle de Estoque</h3>
                <p class="service-description">Monitore níveis de estoque, receba alertas de produtos em falta e gerencie fornecedores.</p>
                <div class="service-actions">
                    <button class="btn btn-primary" onclick="openModal('Controle de Estoque', 'Visualizar estoque atual, histórico de movimentações e alertas.')">Acessar</button>
                    <button class="btn btn-secondary" onclick="showNotification('Estoque verificado!')">Verificar</button>
                </div>
            </div>

            <!-- Relatórios Financeiros -->
            <div class="service-card">
                <div class="service-icon">💰</div>
                <h3 class="service-title">Relatórios Financeiros</h3>
                <p class="service-description">Acompanhe vendas, lucros, custos operacionais e fluxo de caixa em tempo real.</p>
                <div class="service-actions">
                    <button class="btn btn-primary" onclick="openModal('Relatórios Financeiros', 'Gráficos de vendas, análise de lucro e relatórios mensais.')">Visualizar</button>
                    <button class="btn btn-secondary" onclick="showNotification('Relatório gerado!')">Gerar</button>
                </div>
            </div>

            <!-- Gestão de Funcionários -->
            <div class="service-card">
                <div class="service-icon">👥</div>
                <h3 class="service-title">Gestão de Funcionários</h3>
                <p class="service-description">Controle escalas, folhas de pagamento, desempenho e treinamentos da equipe.</p>
                <div class="service-actions">
                    <button class="btn btn-primary" onclick="openModal('Gestão de Funcionários', 'Cadastro de funcionários, escalas e avaliações de desempenho.')">Gerenciar</button>
                    <button class="btn btn-secondary" onclick="showNotification('Equipe atualizada!')">Atualizar</button>
                </div>
            </div>

            <!-- Atendimento ao Cliente -->
            <div class="service-card">
                <div class="service-icon">🎧</div>
                <h3 class="service-title">Atendimento ao Cliente</h3>
                <p class="service-description">Gerencie feedbacks, reclamações, programa de fidelidade e pesquisas de satisfação.</p>
                <div class="service-actions">
                    <button class="btn btn-primary" onclick="openModal('Atendimento ao Cliente', 'Central de feedbacks, chat de suporte e programa de pontos.')">Acessar</button>
                    <button class="btn btn-secondary" onclick="showNotification('Feedback processado!')">Processar</button>
                </div>
            </div>

            <!-- Marketing e Promoções -->
            <div class="service-card">
                <div class="service-icon">📢</div>
                <h3 class="service-title">Marketing e Promoções</h3>
                <p class="service-description">Crie campanhas, gerencie redes sociais, cupons de desconto e eventos especiais.</p>
                <div class="service-actions">
                    <button class="btn btn-primary" onclick="openModal('Marketing', 'Campanhas ativas, métricas de engajamento e criação de promoções.')">Campanhas</button>
                    <button class="btn btn-secondary" onclick="showNotification('Promoção criada!')">Nova Promoção</button>
                </div>
            </div>

            <!-- Sistema de Pedidos -->
            <div class="service-card">
                <div class="service-icon">📱</div>
                <h3 class="service-title">Sistema de Pedidos</h3>
                <p class="service-description">Monitore pedidos online, delivery, balcão e integração com aplicativos de entrega.</p>
                <div class="service-actions">
                    <button class="btn btn-primary" onclick="openModal('Sistema de Pedidos', 'Pedidos em tempo real, status de entrega e integrações.')">Monitorar</button>
                    <button class="btn btn-secondary" onclick="showNotification('Pedidos atualizados!')">Atualizar</button>
                </div>
            </div>

            <!-- Manutenção e Equipamentos -->
            <div class="service-card">
                <div class="service-icon">🔧</div>
                <h3 class="service-title">Manutenção e Equipamentos</h3>
                <p class="service-description">Controle preventivo de máquinas, agenda de manutenção e gestão de fornecedores técnicos.</p>
                <div class="service-actions">
                    <button class="btn btn-primary" onclick="openModal('Manutenção', 'Cronograma de manutenção, histórico de reparos e contatos técnicos.')">Agendar</button>
                    <button class="btn btn-secondary" onclick="showNotification('Manutenção agendada!')">Verificar</button>
                </div>
            </div>

            <!-- Analytics e KPIs -->
            <div class="service-card">
                <div class="service-icon">📊</div>
                <h3 class="service-title">Analytics e KPIs</h3>
                <p class="service-description">Dashboards inteligentes com métricas de performance, tendências e insights estratégicos.</p>
                <div class="service-actions">
                    <button class="btn btn-primary" onclick="openModal('Analytics', 'Métricas de vendas, análise de horários de pico e relatórios personalizados.')">Dashboard</button>
                    <button class="btn btn-secondary" onclick="showNotification('Dados atualizados!')">Atualizar</button>
                </div>
            </div>
        </div>

        <div class="stats-bar">
            <div class="stat-item">
                <span class="stat-number">152</span>
                <div class="stat-label">Pedidos Hoje</div>
            </div>
            <div class="stat-item">
                <span class="stat-number">R$ 3.247</span>
                <div class="stat-label">Faturamento Hoje</div>
            </div>
            <div class="stat-item">
                <span class="stat-number">28</span>
                <div class="stat-label">Produtos Ativos</div>
            </div>
            <div class="stat-item">
                <span class="stat-number">8</span>
                <div class="stat-label">Funcionários</div>
            </div>
        </div>
    </div>

    <!-- Modal -->
    <div id="serviceModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeModal()">&times;</span>
            <h2 id="modalTitle"></h2>
            <p id="modalContent"></p>
            <div style="margin-top: 20px;">
                <button class="btn btn-primary" onclick="closeModal()">Fechar</button>
            </div>
        </div>
    </div>

    <!-- Notification -->
    <div id="notification" class="notification"></div>

