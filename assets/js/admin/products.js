import { showToast, getBackendUrlApi } from "./../_shared/functions.js";

const userAuth = JSON.parse(localStorage.getItem("enterpriseAuth"));

document.addEventListener("DOMContentLoaded", () => {
    const form = document.getElementById('form-produto');
    const listaProdutos = document.getElementById('lista-produtos');
    const totalProductsEl = document.getElementById('total-products');
    const totalValueEl = document.getElementById('total-value');
    const totalQuantityEl = document.getElementById('total-quantity');

    let products = [];

    function updateStats() {
        const totalProducts = products.length;
        const totalValue = products.reduce((sum, p) => sum + (p.price * p.stock), 0);
        const totalQuantity = products.reduce((sum, p) => sum + p.stock, 0);

        totalProductsEl.textContent = totalProducts;
        totalValueEl.textContent = `R$ ${totalValue.toLocaleString('pt-BR', { minimumFractionDigits: 2 })}`;
        totalQuantityEl.textContent = totalQuantity;
    }

    function renderProducts() {
        if (products.length === 0) {
            listaProdutos.innerHTML = `
                <div class="empty-state">
                    <div class="empty-state-icon">🛍️</div>
                    <p>Nenhum produto cadastrado ainda.<br>Use o formulário ao lado para adicionar produtos!</p>
                </div>
            `;
            updateStats();
            return;
        }

        listaProdutos.innerHTML = products.map((p, i) => `
            <div class="produto-item" data-index="${i}">
                <div class="produto-img">
                    ${p.images && p.images.length > 0 
                        ? `<div class="galeria">${p.images.map(img => `<img src="${img}" alt="${p.name}" />`).join('')}</div>` 
                        : `<div class="no-img">Sem imagem</div>`}
                </div>
                <div class="produto-info">
                    <strong>${p.name}</strong>
                    <p>${p.description}</p>
                    <p>💰 R$ ${p.price.toLocaleString('pt-BR', { minimumFractionDigits: 2 })} | 📦 ${p.stock} unidades | 🏷️ Categoria: ${p.category_id}</p>
                </div>
                <button class="btn-excluir" data-index="${i}">🗑️ Excluir</button>
            </div>
        `).join('');

        document.querySelectorAll('.btn-excluir').forEach(btn => {
            btn.addEventListener('click', e => removeProduct(e.target.dataset.index));
        });

        updateStats();
    }

    function removeProduct(index) {
        const product = products[index];

        fetch(getBackendUrlApi(`products/${product.id}`), {
            method: "DELETE",
            headers: {
                "Content-Type": "application/json",
                "token": userAuth.token
            }
        })
        .then(res => res.json())
        .then(res => {
            if (res.type === "success") {
                products.splice(index, 1);
                renderProducts();
                showToast(`🗑️ ${product.name} foi deletado com sucesso!`);
            } else {
                showToast("Erro: " + res.message);
            }
        })
        .catch(err => {
            console.error("Erro ao deletar produto:", err);
            showToast("Erro na conexão com o servidor.");
        });
    }

    function loadProducts() {
        fetch(getBackendUrlApi("products"), {
            method: "GET",
            headers: {
                "Content-Type": "application/json",
                "token": userAuth.token
            }
        })
        .then(res => res.json())
        .then(res => {
            console.log("Resposta do backend:", res); // debug
            if (res.type === "success") {
                products = res.products.map(p => ({
                    ...p,
                    images: p.images || [] // garante array mesmo que vazio
                }));
                renderProducts();
            } else {
                showToast("Erro: " + res.message);
            }
        })
        .catch(err => {
            console.error("Erro ao carregar produtos:", err);
            showToast("Erro na conexão com o servidor.");
        });
    }

    form.addEventListener('submit', e => {
        e.preventDefault();
        form.parentElement.classList.add('loading');

        const formData = new FormData(form); // já lida com múltiplos arquivos

        fetch(getBackendUrlApi("products"), { // endpoint POST atualizado
            method: "POST",
            headers: { "token": userAuth.token },
            body: formData
        })
        .then(res => res.json())
        .then(res => {
            if (res.success) { // adaptado para backend do exemplo
                showToast(`✨ ${form.name.value} foi cadastrado com sucesso!`);
                loadProducts();
                form.reset();
                form.name.focus();
            } else {
                showToast("Erro: " + (res.message || "Não foi possível cadastrar o produto."));
            }
        })
        .catch(err => {
            console.error("Erro ao cadastrar produto:", err);
            showToast("Erro na conexão com o servidor.");
        })
        .finally(() => form.parentElement.classList.remove('loading'));
    });

    form.name.focus();
    loadProducts();
});
