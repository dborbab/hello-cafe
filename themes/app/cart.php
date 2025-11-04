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
            display: grid;
            grid-template-columns: 1fr 400px;
            gap: 30px;
            align-items: start;
        }

        .products-section {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
        }

        .cart-section {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            position: sticky;
            top: 20px;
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
            margin-bottom: 40px;
        }

        .product-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 25px;
        }

        .product-card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
        }

        .product-icon {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            margin-bottom: 15px;
        }

        .product-name {
            font-size: 1.3rem;
            font-weight: 600;
            color: #2d3748;
            margin-bottom: 8px;
        }

        .product-description {
            color: #718096;
            font-size: 0.9rem;
            margin-bottom: 15px;
            line-height: 1.5;
        }

        .product-price {
            font-size: 1.4rem;
            font-weight: 700;
            color: #667eea;
            margin-bottom: 15px;
        }

        .product-controls {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .quantity-control {
            display: flex;
            align-items: center;
            background: #f7fafc;
            border-radius: 8px;
            overflow: hidden;
        }

        .qty-btn {
            background: none;
            border: none;
            padding: 8px 12px;
            cursor: pointer;
            font-size: 16px;
            font-weight: 600;
            color: #667eea;
            transition: all 0.2s;
        }

        .qty-btn:hover {
            background: #667eea;
            color: white;
        }

        .qty-input {
            border: none;
            background: none;
            width: 40px;
            text-align: center;
            font-weight: 600;
            color: #2d3748;
        }

        .add-btn {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            flex: 1;
        }

        .add-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(102, 126, 234, 0.3);
        }

        .cart-header {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 25px;
        }

        .cart-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: #2d3748;
        }

        .cart-count {
            background: #667eea;
            color: white;
            border-radius: 50%;
            width: 25px;
            height: 25px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.8rem;
            font-weight: 600;
        }

        .cart-items {
            max-height: 400px;
            overflow-y: auto;
            margin-bottom: 25px;
        }

        .cart-item {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 15px 0;
            border-bottom: 1px solid #e2e8f0;
            animation: slideIn 0.3s ease-out;
        }

        .cart-item:last-child {
            border-bottom: none;
        }

        .item-icon {
            width: 40px;
            height: 40px;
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
            margin-bottom: 5px;
        }

        .item-price {
            color: #718096;
            font-size: 0.9rem;
        }

        .item-controls {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .item-qty {
            background: #f7fafc;
            border-radius: 6px;
            padding: 5px 10px;
            font-weight: 600;
            color: #2d3748;
        }

        .remove-btn {
            background: #fed7d7;
            color: #e53e3e;
            border: none;
            border-radius: 6px;
            padding: 5px 8px;
            cursor: pointer;
            transition: all 0.2s;
        }

        .remove-btn:hover {
            background: #feb2b2;
        }

        .cart-summary {
            border-top: 2px solid #e2e8f0;
            padding-top: 20px;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
            color: #718096;
        }

        .total-row {
            display: flex;
            justify-content: space-between;
            font-size: 1.2rem;
            font-weight: 700;
            color: #2d3748;
            margin-bottom: 25px;
        }

        .checkout-btn {
            width: 100%;
            background: linear-gradient(135deg, #48bb78, #38a169);
            color: white;
            border: none;
            padding: 15px;
            border-radius: 12px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
        }

        .checkout-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(72, 187, 120, 0.3);
        }

        .empty-cart {
            text-align: center;
            color: #718096;
            font-style: italic;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateX(20px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @media (max-width: 768px) {
            .container {
                grid-template-columns: 1fr;
                gap: 20px;
            }
            
            .cart-section {
                position: static;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="products-section">
            <h1>Hello Café</h1>
            <p class="subtitle">Desperte seus sentidos com nossos cafés especiais</p>
            
            <div class="product-grid" id="productGrid">
                <!-- Products will be populated by JavaScript -->
            </div>
        </div>

        <div class="cart-section">
            <div class="cart-header">
                <h2 class="cart-title">Seu Pedido</h2>
                <div class="cart-count" id="cartCount">0</div>
            </div>
            
            <div class="cart-items" id="cartItems">
                <div class="empty-cart">Seu carrinho está vazio</div>
            </div>
            
            <div class="cart-summary" id="cartSummary" style="display: none;">
                <div class="summary-row">
                    <span>Subtotal:</span>
                    <span id="subtotal">R$ 0,00</span>
                </div>
                <div class="summary-row">
                    <span>Taxa de entrega:</span>
                    <span id="delivery">R$ 5,00</span>
                </div>
                <div class="total-row">
                    <span>Total:</span>
                    <span id="total">R$ 0,00</span>
                </div>
                <button class="checkout-btn" onclick="checkout()">
                    Finalizar Pedido
                </button>
            </div>
        </div>
    </div>

    <script>
        const products = [
            {
                id: 1,
                name: "Espresso Tradicional",
                description: "Café encorpado e intenso, extraído na medida certa",
                price: 4.50,
                icon: "☕"
            },
            {
                id: 2,
                name: "Cappuccino Cremoso",
                description: "Espresso com leite vaporizado e espuma aveludada",
                price: 6.90,
                icon: "🥛"
            },
            {
                id: 3,
                name: "Latte Especial",
                description: "Café suave com muito leite e um toque de baunilha",
                price: 7.50,
                icon: "☕"
            },
            {
                id: 4,
                name: "Americano",
                description: "Espresso diluído em água quente, sabor puro",
                price: 5.20,
                icon: "☕"
            },
            {
                id: 5,
                name: "Mocha Delicioso",
                description: "Combinação perfeita de café, chocolate e chantilly",
                price: 8.90,
                icon: "🍫"
            },
            {
                id: 6,
                name: "Frappé Gelado",
                description: "Café gelado batido com gelo e cobertura especial",
                price: 9.50,
                icon: "🧊"
            }
        ];

        let cart = {};
        let quantities = {};

        function initializeProducts() {
            const productGrid = document.getElementById('productGrid');
            productGrid.innerHTML = products.map(product => {
                quantities[product.id] = 1;
                return `
                    <div class="product-card">
                        <div class="product-icon">${product.icon}</div>
                        <div class="product-name">${product.name}</div>
                        <div class="product-description">${product.description}</div>
                        <div class="product-price">R$ ${product.price.toFixed(2)}</div>
                        <div class="product-controls">
                            <div class="quantity-control">
                                <button class="qty-btn" onclick="changeQuantity(${product.id}, -1)">-</button>
                                <input type="number" class="qty-input" id="qty-${product.id}" value="1" min="1" readonly>
                                <button class="qty-btn" onclick="changeQuantity(${product.id}, 1)">+</button>
                            </div>
                            <button class="add-btn" onclick="addToCart(${product.id})">Adicionar</button>
                        </div>
                    </div>
                `;
            }).join('');
        }

        function changeQuantity(productId, delta) {
            quantities[productId] = Math.max(1, quantities[productId] + delta);
            document.getElementById(`qty-${productId}`).value = quantities[productId];
        }

        function addToCart(productId) {
            const product = products.find(p => p.id === productId);
            const quantity = quantities[productId];
            
            if (cart[productId]) {
                cart[productId].quantity += quantity;
            } else {
                cart[productId] = {
                    ...product,
                    quantity: quantity
                };
            }
            
            updateCart();
        }

        function removeFromCart(productId) {
            delete cart[productId];
            updateCart();
        }

        function updateCart() {
            const cartItems = document.getElementById('cartItems');
            const cartCount = document.getElementById('cartCount');
            const cartSummary = document.getElementById('cartSummary');
            
            const items = Object.values(cart);
            const totalItems = items.reduce((sum, item) => sum + item.quantity, 0);
            
            cartCount.textContent = totalItems;
            
            if (items.length === 0) {
                cartItems.innerHTML = '<div class="empty-cart">Seu carrinho está vazio</div>';
                cartSummary.style.display = 'none';
            } else {
                cartItems.innerHTML = items.map(item => `
                    <div class="cart-item">
                        <div class="item-icon">${item.icon}</div>
                        <div class="item-details">
                            <div class="item-name">${item.name}</div>
                            <div class="item-price">R$ ${item.price.toFixed(2)} cada</div>
                        </div>
                        <div class="item-controls">
                            <div class="item-qty">${item.quantity}</div>
                            <button class="remove-btn" onclick="removeFromCart(${item.id})">×</button>
                        </div>
                    </div>
                `).join('');
                
                const subtotal = items.reduce((sum, item) => sum + (item.price * item.quantity), 0);
                const delivery = 5.00;
                const total = subtotal + delivery;
                
                document.getElementById('subtotal').textContent = `R$ ${subtotal.toFixed(2)}`;
                document.getElementById('total').textContent = `R$ ${total.toFixed(2)}`;
                
                cartSummary.style.display = 'block';
            }
        }

        function checkout() {
            if (Object.keys(cart).length === 0) {
                alert('Seu carrinho está vazio!');
                return;
            }
            
            const items = Object.values(cart);
            const total = items.reduce((sum, item) => sum + (item.price * item.quantity), 0) + 5.00;
            
            alert(`Pedido realizado com sucesso!\nTotal: R$ ${total.toFixed(2)}\n\nObrigado por escolher o Hello Café! ☕`);
            
            cart = {};
            updateCart();
        }

        // Initialize the page
        initializeProducts();
    </script>
</body>
