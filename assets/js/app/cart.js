import {
    showToast,
    getBackendUrlApi,
    getBackendUrl
} from "./../_shared/functions.js";

const userAuth = JSON.parse(localStorage.getItem("userAuth"));

if (!userAuth || !userAuth.token) {
    showToast("Você precisa estar logado para acessar o carrinho", "error");
    setTimeout(() => {
        window.location.href = "/login"; // redireciona se quiser
    }, 2000);
}

let cart = {};
let quantities = {};

/**
 * Carregar produtos do banco de dados
 */
fetch(getBackendUrlApi("products/listProducts"), {
    method: "GET",
    headers: {
        token: userAuth.token
    }
})
.then(async (response) => {
    const text = await response.text();
    console.log("Resposta do servidor (produtos):", text);

    if (!text.trim().startsWith("{") && !text.trim().startsWith("[")) {
        console.error("Resposta não é JSON:", text);
        throw new Error("Servidor retornou dados inválidos");
    }

    return JSON.parse(text);
})
.then((data) => {
    if (data.type === "error" || data.error) {
        const message = data.message || data.error?.message || "Erro ao carregar produtos";
        showToast(message, "error");
        return;
    }

    if (data.products && Array.isArray(data.products)) {
        renderProducts(data.products);
    }
})
.catch(error => {
    console.error("Erro ao carregar produtos:", error);
    showToast("Erro ao carregar produtos", "error");
});

/**
 * Renderizar produtos na tela
 */
function renderProducts(products) {
    const productGrid = document.getElementById("productGrid");

    productGrid.innerHTML = products.map(product => {
        quantities[product.id] = 1;
        return `
            <div class="product-card">
                <div class="product-icon">☕</div>
                <div class="product-name">${product.name}</div>
                <div class="product-description">${product.description || "Sem descrição"}</div>
                <div class="product-price">R$ ${parseFloat(product.price).toFixed(2)}</div>
                <div class="product-controls">
                    <div class="quantity-control">
                        <button class="qty-btn" onclick="changeQuantity(${product.id}, -1)">-</button>
                        <input type="number" class="qty-input" id="qty-${product.id}" value="1" min="1" readonly>
                        <button class="qty-btn" onclick="changeQuantity(${product.id}, 1)">+</button>
                    </div>
                    <button class="add-btn" onclick="addToCart(${product.id}, '${product.name}', ${parseFloat(product.price)})">Adicionar</button>
                </div>
            </div>
        `;
    }).join("");
}

/**
 * Alterar quantidade
 */
window.changeQuantity = function(productId, delta) {
    quantities[productId] = Math.max(1, quantities[productId] + delta);
    document.getElementById(`qty-${productId}`).value = quantities[productId];
};

/**
 * Adicionar ao carrinho
 */
window.addToCart = function(productId, name, price) {
    const quantity = quantities[productId];

    if (cart[productId]) {
        cart[productId].quantity += quantity;
    } else {
        cart[productId] = {
            id: productId,
            name,
            price,
            quantity
        };
    }

    updateCart();
    showToast(`${name} adicionado ao carrinho`, "success");
};

/**
 * Remover item do carrinho
 */
window.removeFromCart = function(productId) {
    delete cart[productId];
    updateCart();
};

/**
 * Atualizar carrinho na tela
 */
function updateCart() {
    const cartItems = document.getElementById("cartItems");
    const cartCount = document.getElementById("cartCount");
    const cartSummary = document.getElementById("cartSummary");

    const items = Object.values(cart);
    const totalItems = items.reduce((sum, item) => sum + item.quantity, 0);

    cartCount.textContent = totalItems;

    if (items.length === 0) {
        cartItems.innerHTML = '<div class="empty-cart">Seu carrinho está vazio</div>';
        cartSummary.style.display = "none";
    } else {
        cartItems.innerHTML = items.map(item => `
            <div class="cart-item">
                <div class="item-icon">☕</div>
                <div class="item-details">
                    <div class="item-name">${item.name}</div>
                    <div class="item-price">R$ ${item.price.toFixed(2)} cada</div>
                </div>
                <div class="item-controls">
                    <div class="item-qty">${item.quantity}</div>
                    <button class="remove-btn" onclick="removeFromCart(${item.id})">×</button>
                </div>
            </div>
        `).join("");

        const subtotal = items.reduce((sum, item) => sum + (item.price * item.quantity), 0);
        const delivery = 5.00;
        const total = subtotal + delivery;

        document.getElementById("subtotal").textContent = `R$ ${subtotal.toFixed(2)}`;
        document.getElementById("total").textContent = `R$ ${total.toFixed(2)}`;

        cartSummary.style.display = "block";
    }
}

/**
 * Finalizar pedido
 */
window.checkout = function() {
    if (Object.keys(cart).length === 0) {
        showToast("Seu carrinho está vazio!", "error");
        return;
    }

    const items = Object.values(cart);
    const total = items.reduce((sum, item) => sum + (item.price * item.quantity), 0) + 5.00;

    // Aqui você pode mandar os dados para o backend salvar no BD
    console.log("Itens do pedido:", items);
    console.log("Total:", total);

    showToast(`Pedido realizado com sucesso! Total: R$ ${total.toFixed(2)}`, "success");

    cart = {};
    updateCart();
};
