<?php   echo $this->layout("_theme");?>

    <link rel="stylesheet" href="/mvc-project-tarde/themes/adm/assets/css/dash.css">

<body>
    <div class="container">
        <div class="header">
            <h1>Hello Café</h1>
            <p class="subtitle">Dashboard de Vendas e Performance</p>
        </div>

        <div class="time-filter">
            <div class="filter-buttons">
                <button class="filter-btn active" onclick="changeTimeFilter('hoje')">Hoje</button>
                <button class="filter-btn" onclick="changeTimeFilter('semana')">Esta Semana</button>
                <button class="filter-btn" onclick="changeTimeFilter('mes')">Este Mês</button>
                <button class="filter-btn" onclick="changeTimeFilter('ano')">Este Ano</button>
            </div>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-value" id="totalVendas">R$ 2.847</div>
                <div class="stat-label">Vendas Hoje</div>
            </div>
            <div class="stat-card">
                <div class="stat-value" id="totalPedidos">87</div>
                <div class="stat-label">Pedidos</div>
            </div>
            <div class="stat-card">
                <div class="stat-value" id="ticketMedio">R$ 32,75</div>
                <div class="stat-label">Ticket Médio</div>
            </div>
            <div class="stat-card">
                <div class="stat-value" id="crescimento">+12%</div>
                <div class="stat-label">Crescimento</div>
            </div>
        </div>

        <div class="charts-grid">
            <div class="chart-container">
                <h3 class="chart-title">Vendas por Hora</h3>
                <div class="chart-wrapper">
                    <canvas id="vendasHoraChart"></canvas>
                </div>
            </div>
            <div class="chart-container">
                <h3 class="chart-title">Produtos Mais Vendidos</h3>
                <div class="chart-wrapper">
                    <canvas id="produtosChart"></canvas>
                </div>
            </div>
        </div>

        <div class="products-grid">
            <div class="products-section">
                <h3 class="section-title">Top Produtos</h3>
                <div id="topProdutos">
                    <div class="product-item">
                        <span class="product-name">Cappuccino</span>
                        <span class="product-value">R$ 487</span>
                    </div>
                    <div class="product-item">
                        <span class="product-name">Café Expresso</span>
                        <span class="product-value">R$ 392</span>
                    </div>
                    <div class="product-item">
                        <span class="product-name">Croissant</span>
                        <span class="product-value">R$ 285</span>
                    </div>
                    <div class="product-item">
                        <span class="product-name">Latte</span>
                        <span class="product-value">R$ 234</span>
                    </div>
                    <div class="product-item">
                        <span class="product-name">Pão de Açúcar</span>
                        <span class="product-value">R$ 178</span>
                    </div>
                </div>
            </div>

            <div class="products-section">
                <h3 class="section-title">Métodos de Pagamento</h3>
                <div id="metodosPagamento">
                    <div class="product-item">
                        <span class="product-name">Cartão de Crédito</span>
                        <span class="product-value">45%</span>
                    </div>
                    <div class="product-item">
                        <span class="product-name">PIX</span>
                        <span class="product-value">32%</span>
                    </div>
                    <div class="product-item">
                        <span class="product-name">Dinheiro</span>
                        <span class="product-value">18%</span>
                    </div>
                    <div class="product-item">
                        <span class="product-name">Cartão de Débito</span>
                        <span class="product-value">5%</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

<script src="/mvc-project-tarde/themes/adm/assets/js/dash.js"></script>

