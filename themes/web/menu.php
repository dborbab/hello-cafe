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
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #f3e9c9 0%, #f7f1d8 50%, #f3e9c9 100%);
            min-height: 100vh;
            line-height: 1.6;
        }


        .cart-icon {
            position: relative;
            background: #045c5c;
            color: white;
            padding: 12px;
            border-radius: 50%;
            cursor: pointer;
            transition: all 0.3s ease;
            border: none;
            font-size: 18px;
        }

        .cart-icon:hover {
            background: #067676;
            transform: scale(1.1);
        }

        .cart-count {
            position: absolute;
            top: -8px;
            right: -8px;
            background: #d4af37;
            color: #003b3b;
            border-radius: 50%;
            width: 24px;
            height: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            font-weight: bold;
        }

        .hero-section {
            text-align: center;
            padding: 40px 20px;
            background: linear-gradient(135deg, rgba(4, 92, 92, 0.8), rgba(212, 175, 55, 0.8));
            color: white;
            margin-bottom: 30px;
        }

        .hero-section h1 {
            font-size: 3em;
            margin-bottom: 10px;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
        }

        .hero-section p {
            font-size: 1.2em;
            opacity: 0.9;
        }

        .category-filters {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin: 30px 0;
            flex-wrap: wrap;
            padding: 0 20px;
        }

        .filter-btn {
            background: white;
            color: #045c5c;
            border: 2px solid #045c5c;
            padding: 12px 24px;
            border-radius: 25px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .filter-btn:hover, .filter-btn.active {
            background: #045c5c;
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(4, 92, 92, 0.3);
        }

        .menu-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 25px;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px 40px;
        }

        .menu-item {
            background: linear-gradient(135deg, #fffdf5 0%, #fefcf0 100%);
            border-radius: 15px;
            display: flex;
            align-items: center;
            padding: 20px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
            border: 2px solid transparent;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
            opacity: 0;
            transform: translateY(30px);
            animation: fadeInUp 0.6s ease forwards;
        }

        .menu-item:nth-child(1) { animation-delay: 0.1s; }
        .menu-item:nth-child(2) { animation-delay: 0.2s; }
        .menu-item:nth-child(3) { animation-delay: 0.3s; }
        .menu-item:nth-child(4) { animation-delay: 0.4s; }
        .menu-item:nth-child(5) { animation-delay: 0.5s; }
        .menu-item:nth-child(6) { animation-delay: 0.6s; }

        @keyframes fadeInUp {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .menu-item::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: linear-gradient(90deg, #d4af37, #045c5c);
            transform: scaleX(0);
            transition: transform 0.3s ease;
        }

        .menu-item:hover::before {
            transform: scaleX(1);
        }

        .menu-item:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.15);
            border-color: #d4af37;
        }

        .item-image {
            width: 100px;
            height: 100px;
            border-radius: 12px;
            object-fit: cover;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
            transition: transform 0.3s ease;
        }

        .menu-item:hover .item-image {
            transform: scale(1.05);
        }

        .item-info {
            flex: 1;
            margin: 0 20px;
        }

        .item-name {
            font-size: 18px;
            font-weight: 600;
            color: #003b3b;
            margin-bottom: 5px;
        }

        .item-description {
            color: #666;
            font-size: 14px;
            margin-bottom: 10px;
            line-height: 1.4;
        }

        .item-price {
            font-weight: bold;
            font-size: 20px;
            color: #d4af37;
            margin-bottom: 10px;
        }

        .add-to-cart {
            background: linear-gradient(135deg, #045c5c 0%, #067676 100%);
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 25px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .add-to-cart:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(4, 92, 92, 0.4);
            background: linear-gradient(135deg, #067676 0%, #089a9a 100%);
        }

        .cart-sidebar {
            position: fixed;
            right: -400px;
            top: 0;
            width: 400px;
            height: 100vh;
            background: white;
            box-shadow: -5px 0 15px rgba(0, 0, 0, 0.1);
            transition: right 0.3s ease;
            z-index: 1000;
            overflow-y: auto;
        }

        .cart-sidebar.open {
            right: 0;
        }

        .cart-header {
            background: #045c5c;
            color: white;
            padding: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .close-cart {
            background: none;
            border: none;
            color: white;
            font-size: 24px;
            cursor: pointer;
        }

        .cart-items {
            padding: 20px;
        }

        .cart-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 0;
            border-bottom: 1px solid #eee;
        }

        .cart-item-info h4 {
            margin: 0;
            color: #003b3b;
        }

        .cart-item-info p {
            margin: 5px 0 0 0;
            color: #666;
            font-size: 14px;
        }

        .quantity-controls {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-top: 10px;
        }

        .quantity-btn {
            background: #045c5c;
            color: white;
            border: none;
            width: 30px;
            height: 30px;
            border-radius: 50%;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .cart-total {
            background: #f8f8f8;
            padding: 20px;
            border-top: 2px solid #d4af37;
            position: sticky;
            bottom: 0;
        }

        .checkout-btn {
            width: 100%;
            background: linear-gradient(135deg, #d4af37 0%, #f4d03f 100%);
            color: #003b3b;
            border: none;
            padding: 15px;
            border-radius: 10px;
            font-size: 18px;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .checkout-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(212, 175, 55, 0.4);
        }

        .overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
            z-index: 999;
        }

        .overlay.show {
            opacity: 1;
            visibility: visible;
        }

        .hidden {
            display: none !important;
        }

        @media (max-width: 768px) {
            header {
                padding: 15px 20px;
            }

            .logo {
                font-size: 24px;
            }

            .hero-section h1 {
                font-size: 2.5em;
            }

            .menu-grid {
                grid-template-columns: 1fr;
                padding: 0 15px 30px;
            }

            .menu-item {
                flex-direction: column;
                text-align: center;
                padding: 20px;
            }

            .item-image {
                width: 120px;
                height: 120px;
                margin-bottom: 15px;
            }

            .item-info {
                margin: 0 0 15px 0;
            }

            .cart-sidebar {
                width: 100%;
                right: -100%;
            }

            .category-filters {
                gap: 10px;
            }

            .filter-btn {
                padding: 10px 20px;
                font-size: 14px;
            }
        }
    </style>
</head>
<body>



    <div class="category-filters">
        <button class="filter-btn active" data-category="all">Todos</button>
        <button class="filter-btn" data-category="bebidas">Bebidas</button>
        <button class="filter-btn" data-category="doces">Doces</button>
        <button class="filter-btn" data-category="salgados">Salgados</button>
        <button class="filter-btn" data-category="especiais">Especiais</button>
    </div>

    <div class="menu-grid" id="menuGrid">
        <!-- Os itens do menu serão inseridos aqui pelo JavaScript -->
    </div>

    <div class="overlay" id="overlay" onclick="toggleCart()"></div>
    
    <div class="cart-sidebar" id="cartSidebar">
        <div class="cart-header">
            <h3>Meu Pedido</h3>
            <button class="close-cart" onclick="toggleCart()">×</button>
        </div>
        <div class="cart-items" id="cartItems">
            <p>Seu carrinho está vazio</p>
        </div>
        <div class="cart-total">
            <div style="display: flex; justify-content: space-between; margin-bottom: 15px;">
                <strong>Total: R$ <span id="cartTotal">0,00</span></strong>
    </div>

    <script>
        // Dados do menu
        const menuItems = [
            {
                id: 1,
                name: "Espresso Tradicional",
                description: "Café espresso encorpado e aromático, servido na temperatura ideal",
                price: 4.50,
                category: "bebidas",
                image: "https://images.unsplash.com/photo-1510707577719-ae7c14805e3a?w=150&h=150&fit=crop"
            },
            {
                id: 2,
                name: "Cappuccino Cremoso",
                description: "Espresso com leite vaporizado e espuma cremosa, polvilhado com canela",
                price: 6.90,
                category: "bebidas",
                image: "https://images.unsplash.com/photo-1534778101976-62847782c213?w=150&h=150&fit=crop"
            },
            {
                id: 3,
                name: "Croissant de Chocolate",
                description: "Massa folhada crocante recheada com chocolate belga derretido",
                price: 8.50,
                category: "doces",
                image: "https://images.unsplash.com/photo-1555507036-4bee9715e7f4?w=150&h=150&fit=crop"
            },
            {
                id: 4,
                name: "Sanduíche de Peito de Peru",
                description: "Pão artesanal com peito de peru, queijo, alface e tomate fresco",
                price: 12.90,
                category: "salgados",
                image: "https://images.unsplash.com/photo-1568901346375-23c9450c58cd?w=150&h=150&fit=crop"
            },
            {
                id: 5,
                name: "Cheesecake de Frutas Vermelhas",
                description: "Cremoso cheesecake com cobertura de frutas vermelhas frescas",
                price: 9.90,
                category: "doces",
                image: "https://images.unsplash.com/photo-1533134242443-d4fd215305ad?w=150&h=150&fit=crop"
            },
            {
                id: 6,
                name: "Latte Especial da Casa",
                description: "Café especial com leite vaporizado, xarope de baunilha e arte latte",
                price: 8.90,
                category: "especiais",
                image: "https://images.unsplash.com/photo-1461023058943-07fcbe16d735?w=150&h=150&fit=crop"
            },
            {
                id: 7,
                name: "Açaí na Tigela",
                description: "Açaí puro com granola, banana, morango e mel",
                price: 11.50,
                category: "especiais",
                image: "https://images.unsplash.com/photo-1590736969955-71cc94901144?w=150&h=150&fit=crop"
            },
            {
                id: 8,
                name: "Pão de Açúcar",
                description: "Pãozinho doce tradicional com cobertura crocante de açúcar",
                price: 5.50,
                category: "doces",
                image: "https://images.unsplash.com/photo-1509440159596-0249088772ff?w=150&h=150&fit=crop"
            },
            {
                id: 9,
                name: "Suco Verde Detox",
                description: "Couve, maçã, limão, gengibre e hortelã - energia natural",
                price: 7.90,
                category: "bebidas",
                image: "https://images.unsplash.com/photo-1622597467836-f3285f2131b8?w=150&h=150&fit=crop"
            }
        ];

        let cart = [];
        let currentCategory = 'all';

        // Renderizar menu
        function renderMenu() {
            const menuGrid = document.getElementById('menuGrid');
            const filteredItems = currentCategory === 'all' 
                ? menuItems 
                : menuItems.filter(item => item.category === currentCategory);

            menuGrid.innerHTML = filteredItems.map(item => `
                <div class="menu-item" data-category="${item.category}">
                    <img src="${item.image}" alt="${item.name}" class="item-image">
                    <div class="item-info">
                        <div class="item-name">${item.name}</div>
                        <div class="item-description">${item.description}</div>
                        <div class="item-price">R$ ${item.price.toFixed(2).replace('.', ',')}</div>
                    </div>
                </div>
            `).join('');
        }

        // Filtros por categoria
        document.querySelectorAll('.filter-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
                btn.classList.add('active');
                currentCategory = btn.dataset.category;
                renderMenu();
            });
        });

        // Adicionar ao carrinho
        function addToCart(itemId) {
            const item = menuItems.find(i => i.id === itemId);
            const existingItem = cart.find(i => i.id === itemId);

            if (existingItem) {
                existingItem.quantity += 1;
            } else {
                cart.push({ ...item, quantity: 1 });
            }

            updateCartUI();
        }

        // Atualizar interface do carrinho
        function updateCartUI() {
            const cartCount = document.getElementById('cartCount');
            const cartItems = document.getElementById('cartItems');
            const cartTotal = document.getElementById('cartTotal');

            // Atualizar contador
            const totalItems = cart.reduce((sum, item) => sum + item.quantity, 0);
            cartCount.textContent = totalItems;

            // Atualizar itens do carrinho
            if (cart.length === 0) {
                cartItems.innerHTML = '<p>Seu carrinho está vazio</p>';
            } else {
                cartItems.innerHTML = cart.map(item => `
                    <div class="cart-item">
                        <div class="cart-item-info">
                            <h4>${item.name}</h4>
                            <p>R$ ${item.price.toFixed(2).replace('.', ',')}</p>
                            <div class="quantity-controls">
                                <button class="quantity-btn" onclick="updateQuantity(${item.id}, -1)">-</button>
                                <span>${item.quantity}</span>
                                <button class="quantity-btn" onclick="updateQuantity(${item.id}, 1)">+</button>
                            </div>
                        </div>
                    </div>
                `).join('');
            }

            // Atualizar total
            const total = cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
            cartTotal.textContent = total.toFixed(2).replace('.', ',');
        }

        // Atualizar quantidade
        function updateQuantity(itemId, change) {
            const item = cart.find(i => i.id === itemId);
            if (item) {
                item.quantity += change;
                if (item.quantity <= 0) {
                    cart = cart.filter(i => i.id !== itemId);
                }
                updateCartUI();
            }
        }

        // Toggle carrinho
        function toggleCart() {
            const sidebar = document.getElementById('cartSidebar');
            const overlay = document.getElementById('overlay');
            
            sidebar.classList.toggle('open');
            overlay.classList.toggle('show');
        }

        // Finalizar pedido
        function checkout() {
            if (cart.length === 0) {
                alert('Seu carrinho está vazio!');
                return;
            }

            const total = cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
            alert(`Pedido realizado com sucesso!\nTotal: R$ ${total.toFixed(2).replace('.', ',')}\n\nObrigado por escolher o Hello Café!`);
            
            cart = [];
            updateCartUI();
            toggleCart();
        }

        // Inicializar
        document.addEventListener('DOMContentLoaded', () => {
            renderMenu();
            updateCartUI();
        });
    </script>
</body>