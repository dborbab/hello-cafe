<?php
echo $this->layout("_theme");
?>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
        }

        .header {
            text-align: center;
            margin-bottom: 40px;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
        }

        h1 {
            color: #2d3748;
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 10px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .subtitle {
            color: #718096;
            font-size: 1.1rem;
        }

        .filters {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-radius: 15px;
            padding: 25px;
            margin-bottom: 30px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            display: flex;
            gap: 20px;
            align-items: center;
            flex-wrap: wrap;
        }

        .filter-group {
            display: flex;
            gap: 10px;
            align-items: center;
        }

        .filter-btn {
            padding: 8px 16px;
            border: 2px solid #e2e8f0;
            background: white;
            border-radius: 25px;
            cursor: pointer;
            transition: all 0.3s;
            font-weight: 500;
            color: #718096;
        }

        .filter-btn.active {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            border-color: transparent;
        }

        .filter-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .search-box {
            flex: 1;
            min-width: 250px;
            position: relative;
        }

        .search-input {
            width: 100%;
            padding: 12px 16px 12px 45px;
            border: 2px solid #e2e8f0;
            border-radius: 25px;
            font-size: 1rem;
            transition: all 0.3s;
            background: white;
        }

        .search-input:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        .search-icon {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #718096;
            font-size: 18px;
        }

        .orders-grid {
            display: grid;
            gap: 25px;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
        }

        .order-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-radius: 20px;
            padding: 25px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.08);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            position: relative;
            overflow: hidden;
        }

        .order-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 25px 45px rgba(0, 0, 0, 0.15);
        }

        .order-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 20px;
        }

        .order-number {
            font-size: 1.2rem;
            font-weight: 700;
            color: #2d3748;
        }

        .order-date {
            color: #718096;
            font-size: 0.9rem;
        }

        .status-badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .status-preparing {
            background: #fef5e7;
            color: #d69e2e;
        }

        .status-ready {
            background: #e6fffa;
            color: #319795;
        }

        .status-delivered {
            background: #f0fff4;
            color: #38a169;
        }

        .status-cancelled {
            background: #fed7d7;
            color: #e53e3e;
        }

        .order-items {
            margin-bottom: 20px;
        }

        .order-item {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 10px 0;
            border-bottom: 1px solid #f7fafc;
        }

        .order-item:last-child {
            border-bottom: none;
        }

        .item-icon {
            width: 35px;
            height: 35px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
        }

        .item-details {
            flex: 1;
        }

        .item-name {
            font-weight: 600;
            color: #2d3748;
            font-size: 0.9rem;
        }

        .item-quantity {
            color: #718096;
            font-size: 0.8rem;
        }

        .item-price {
            color: #667eea;
            font-weight: 600;
            font-size: 0.9rem;
        }

        .order-footer {
            border-top: 2px solid #f7fafc;
            padding-top: 15px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .order-total {
            font-size: 1.2rem;
            font-weight: 700;
            color: #2d3748;
        }

        .order-actions {
            display: flex;
            gap: 10px;
        }

        .action-btn {
            padding: 8px 16px;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            font-size: 0.8rem;
        }

        .btn-primary {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
        }

        .btn-secondary {
            background: #f7fafc;
            color: #718096;
            border: 1px solid #e2e8f0;
        }

        .btn-danger {
            background: #fed7d7;
            color: #e53e3e;
        }

        .action-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }

        .empty-state {
            text-align: center;
            padding: 60px 20px;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.08);
        }

        .empty-icon {
            font-size: 4rem;
            margin-bottom: 20px;
            opacity: 0.5;
        }

        .empty-title {
            font-size: 1.5rem;
            font-weight: 600;
            color: #2d3748;
            margin-bottom: 10px;
        }

        .empty-subtitle {
            color: #718096;
            margin-bottom: 30px;
        }

        .cta-btn {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            border: none;
            padding: 12px 30px;
            border-radius: 25px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-block;
        }

        .cta-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.3);
        }

        .progress-bar {
            position: absolute;
            bottom: 0;
            left: 0;
            height: 4px;
            background: linear-gradient(90deg, #667eea, #764ba2);
            border-radius: 0 0 20px 20px;
            transition: width 0.3s ease;
        }

        .progress-preparing { width: 33%; }
        .progress-ready { width: 66%; }
        .progress-delivered { width: 100%; }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .order-card {
            animation: slideIn 0.5s ease-out;
        }

        @media (max-width: 768px) {
            .filters {
                flex-direction: column;
                align-items: stretch;
            }
            
            .filter-group {
                justify-content: center;
            }
            
            .orders-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Meus Pedidos</h1>
            <p class="subtitle">Acompanhe todos os seus pedidos do Hello Café</p>
        </div>

        <div class="filters">
            <div class="filter-group">
                <button class="filter-btn active" data-status="all" onclick="filterOrders('all')">Todos</button>
                <button class="filter-btn" data-status="preparing" onclick="filterOrders('preparing')">Preparando</button>
                <button class="filter-btn" data-status="ready" onclick="filterOrders('ready')">Pronto</button>
                <button class="filter-btn" data-status="delivered" onclick="filterOrders('delivered')">Entregue</button>
            </div>
            
            <div class="search-box">
                <div class="search-icon">🔍</div>
                <input type="text" class="search-input" placeholder="Buscar pedidos..." onkeyup="searchOrders(this.value)">
            </div>
        </div>

        <div class="orders-grid" id="ordersGrid">
            <!-- Orders will be populated by JavaScript -->
        </div>
    </div>

    <script>
        const orders = [
            {
                id: "HC001",
                date: "2025-01-21T10:30:00",
                status: "preparing",
                items: [
                    { name: "Espresso Tradicional", quantity: 2, price: 4.50, icon: "☕" },
                    { name: "Cappuccino Cremoso", quantity: 1, price: 6.90, icon: "🥛" }
                ],
                total: 15.90,
                estimatedTime: "15-20 min"
            },
            {
                id: "HC002",
                date: "2025-01-21T09:15:00",
                status: "ready",
                items: [
                    { name: "Latte Especial", quantity: 1, price: 7.50, icon: "☕" },
                    { name: "Mocha Delicioso", quantity: 1, price: 8.90, icon: "🍫" }
                ],
                total: 21.40,
                estimatedTime: "Pronto para retirada"
            },
            {
                id: "HC003",
                date: "2025-01-20T16:45:00",
                status: "delivered",
                items: [
                    { name: "Frappé Gelado", quantity: 2, price: 9.50, icon: "🧊" },
                    { name: "Americano", quantity: 1, price: 5.20, icon: "☕" }
                ],
                total: 29.20,
                deliveredAt: "2025-01-20T17:20:00"
            },
            {
                id: "HC004",
                date: "2025-01-20T14:30:00",
                status: "delivered",
                items: [
                    { name: "Cappuccino Cremoso", quantity: 3, price: 6.90, icon: "🥛" }
                ],
                total: 25.70,
                deliveredAt: "2025-01-20T15:10:00"
            },
            {
                id: "HC005",
                date: "2025-01-19T11:20:00",
                status: "cancelled",
                items: [
                    { name: "Espresso Tradicional", quantity: 1, price: 4.50, icon: "☕" },
                    { name: "Latte Especial", quantity: 1, price: 7.50, icon: "☕" }
                ],
                total: 17.00,
                cancelReason: "Cancelado pelo cliente"
            }
        ];

        let filteredOrders = [...orders];
        let currentFilter = 'all';

        function formatDate(dateString) {
            const date = new Date(dateString);
            const now = new Date();
            const today = new Date(now.getFullYear(), now.getMonth(), now.getDate());
            const orderDate = new Date(date.getFullYear(), date.getMonth(), date.getDate());
            
            if (orderDate.getTime() === today.getTime()) {
                return `Hoje, ${date.toLocaleTimeString('pt-BR', { hour: '2-digit', minute: '2-digit' })}`;
            } else if (orderDate.getTime() === today.getTime() - 24 * 60 * 60 * 1000) {
                return `Ontem, ${date.toLocaleTimeString('pt-BR', { hour: '2-digit', minute: '2-digit' })}`;
            } else {
                return date.toLocaleDateString('pt-BR', { 
                    day: '2-digit', 
                    month: '2-digit',
                    hour: '2-digit',
                    minute: '2-digit'
                });
            }
        }

        function getStatusText(status) {
            const statusMap = {
                preparing: 'Preparando',
                ready: 'Pronto',
                delivered: 'Entregue',
                cancelled: 'Cancelado'
            };
            return statusMap[status] || status;
        }

        function getStatusInfo(order) {
            switch (order.status) {
                case 'preparing':
                    return `Tempo estimado: ${order.estimatedTime}`;
                case 'ready':
                    return order.estimatedTime;
                case 'delivered':
                    return `Entregue em ${formatDate(order.deliveredAt)}`;
                case 'cancelled':
                    return order.cancelReason;
                default:
                    return '';
            }
        }

        function getOrderActions(order) {
            switch (order.status) {
                case 'preparing':
                    return `
                        <button class="action-btn btn-secondary" onclick="trackOrder('${order.id}')">Rastrear</button>
                        <button class="action-btn btn-danger" onclick="cancelOrder('${order.id}')">Cancelar</button>
                    `;
                case 'ready':
                    return `
                        <button class="action-btn btn-primary" onclick="confirmPickup('${order.id}')">Retirei</button>
                        <button class="action-btn btn-secondary" onclick="trackOrder('${order.id}')">Rastrear</button>
                    `;
                case 'delivered':
                    return `
                        <button class="action-btn btn-primary" onclick="reorder('${order.id}')">Pedir Novamente</button>
                        <button class="action-btn btn-secondary" onclick="rateOrder('${order.id}')">Avaliar</button>
                    `;
                case 'cancelled':
                    return `
                        <button class="action-btn btn-primary" onclick="reorder('${order.id}')">Pedir Novamente</button>
                    `;
                default:
                    return '';
            }
        }

        function renderOrders() {
            const ordersGrid = document.getElementById('ordersGrid');
            
            if (filteredOrders.length === 0) {
                ordersGrid.innerHTML = `
                    <div class="empty-state">
                        <div class="empty-icon">☕</div>
                        <div class="empty-title">Nenhum pedido encontrado</div>
                        <div class="empty-subtitle">Que tal fazer seu primeiro pedido?</div>
                        <a href="#" class="cta-btn" onclick="goToMenu()">Ver Cardápio</a>
                    </div>
                `;
                return;
            }

            ordersGrid.innerHTML = filteredOrders.map(order => `
                <div class="order-card">
                    <div class="progress-bar progress-${order.status}"></div>
                    <div class="order-header">
                        <div>
                            <div class="order-number">Pedido #${order.id}</div>
                            <div class="order-date">${formatDate(order.date)}</div>
                        </div>
                        <div class="status-badge status-${order.status}">
                            ${getStatusText(order.status)}
                        </div>
                    </div>
                    
                    <div class="order-items">
                        ${order.items.map(item => `
                            <div class="order-item">
                                <div class="item-icon">${item.icon}</div>
                                <div class="item-details">
                                    <div class="item-name">${item.name}</div>
                                    <div class="item-quantity">${item.quantity}x</div>
                                </div>
                                <div class="item-price">R$ ${(item.price * item.quantity).toFixed(2)}</div>
                            </div>
                        `).join('')}
                    </div>
                    
                    <div class="order-footer">
                        <div class="order-total">Total: R$ ${order.total.toFixed(2)}</div>
                        <div class="order-actions">
                            ${getOrderActions(order)}
                        </div>
                    </div>
                    
                    <div style="margin-top: 15px; color: #718096; font-size: 0.9rem; text-align: center;">
                        ${getStatusInfo(order)}
                    </div>
                </div>
            `).join('');
        }

        function filterOrders(status) {
            currentFilter = status;
            
            // Update active filter button
            document.querySelectorAll('.filter-btn').forEach(btn => {
                btn.classList.remove('active');
                if (btn.getAttribute('data-status') === status) {
                    btn.classList.add('active');
                }
            });
            
            // Filter orders
            if (status === 'all') {
                filteredOrders = [...orders];
            } else {
                filteredOrders = orders.filter(order => order.status === status);
            }
            
            renderOrders();
        }

        function searchOrders(query) {
            const searchTerm = query.toLowerCase().trim();
            
            if (!searchTerm) {
                filterOrders(currentFilter);
                return;
            }
            
            filteredOrders = orders.filter(order => {
                const matchesFilter = currentFilter === 'all' || order.status === currentFilter;
                const matchesSearch = 
                    order.id.toLowerCase().includes(searchTerm) ||
                    order.items.some(item => item.name.toLowerCase().includes(searchTerm));
                
                return matchesFilter && matchesSearch;
            });
            
            renderOrders();
        }

        function trackOrder(orderId) {
            const order = orders.find(o => o.id === orderId);
            alert(`Rastreamento do Pedido #${orderId}\n\nStatus: ${getStatusText(order.status)}\n${getStatusInfo(order)}`);
        }

        function cancelOrder(orderId) {
            if (confirm('Tem certeza que deseja cancelar este pedido?')) {
                const orderIndex = orders.findIndex(o => o.id === orderId);
                if (orderIndex !== -1) {
                    orders[orderIndex].status = 'cancelled';
                    orders[orderIndex].cancelReason = 'Cancelado pelo cliente';
                    filterOrders(currentFilter);
                    alert('Pedido cancelado com sucesso!');
                }
            }
        }

        function confirmPickup(orderId) {
            const orderIndex = orders.findIndex(o => o.id === orderId);
            if (orderIndex !== -1) {
                orders[orderIndex].status = 'delivered';
                orders[orderIndex].deliveredAt = new Date().toISOString();
                filterOrders(currentFilter);
                alert('Obrigado por retirar seu pedido! Esperamos que tenha gostado! ☕');
            }
        }

        function reorder(orderId) {
            const order = orders.find(o => o.id === orderId);
            const itemsList = order.items.map(item => `${item.quantity}x ${item.name}`).join('\n');
            alert(`Repetir pedido:\n\n${itemsList}\n\nTotal: R$ ${order.total.toFixed(2)}\n\nRedirecionando para o carrinho...`);
        }

        function rateOrder(orderId) {
            const rating = prompt('Como foi sua experiência? (1-5 estrelas):');
            if (rating && rating >= 1 && rating <= 5) {
                alert(`Obrigado pela avaliação de ${rating} estrelas! Seu feedback é muito importante para nós! 🌟`);
            }
        }

        function goToMenu() {
            alert('Redirecionando para o cardápio...');
        }

        // Initialize the page
        renderOrders();
    </script>
</body>