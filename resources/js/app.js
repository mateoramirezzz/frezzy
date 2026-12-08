import './bootstrap';
import 'bootstrap/dist/js/bootstrap.bundle.min.js';

const products = [
    {
        id: 1,
        name: 'Hielo en cubos',
        description: 'Ideal para bebidas, eventos y uso diario.',
        price: 15,
        unit: 'bolsa de 3 kg',
        image: '🧊',
    },
    {
        id: 2,
        name: 'Hielo triturado',
        description: 'Perfecto para conservar productos y preparar bebidas.',
        price: 18,
        unit: 'bolsa de 3 kg',
        image: '❄️',
    },
    {
        id: 3,
        name: 'Hielo premium',
        description: 'Cubos cristalinos para restaurantes y celebraciones.',
        price: 25,
        unit: 'bolsa de 5 kg',
        image: '💎',
    },
];

const cartStorageKey = 'freezy-cart';
const productById = new Map(products.map((product) => [product.id, product]));

function escapeHtml(value) {
    return String(value).replace(/[&<>"']/g, (character) => ({
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#039;',
    })[character]);
}

function readCart() {
    const storedCart = localStorage.getItem(cartStorageKey);

    if (!storedCart) {
        return {};
    }

    try {
        const parsedCart = JSON.parse(storedCart);

        return Object.fromEntries(
            Object.entries(parsedCart)
                .filter(([id, quantity]) => productById.has(Number(id))
                    && Number.isInteger(quantity)
                    && quantity > 0
                    && quantity <= 100)
                .map(([id, quantity]) => [Number(id), quantity]),
        );
    } catch (error) {
        console.warn('Se encontró un carrito local inválido; se iniciará uno nuevo.', error);
        localStorage.removeItem(cartStorageKey);
        return {};
    }
}

let cart = readCart();

function saveCart() {
    localStorage.setItem(cartStorageKey, JSON.stringify(cart));
}

function cartEntries() {
    return Object.entries(cart)
        .map(([id, quantity]) => [Number(id), quantity])
        .filter(([id]) => productById.has(id));
}

function cartTotal() {
    return cartEntries().reduce((total, [id, quantity]) => (
        total + productById.get(id).price * quantity
    ), 0);
}

function renderProducts() {
    document.querySelectorAll('[data-product-grid]').forEach((grid) => {
        const limit = Number(grid.dataset.limit) || products.length;
        const visibleProducts = products.slice(0, limit);

        grid.innerHTML = visibleProducts.map((product) => `
            <article class="product-card">
                <div class="product-art" aria-hidden="true">${product.image}</div>
                <div class="product-info">
                    <h3>${escapeHtml(product.name)}</h3>
                    <p>${escapeHtml(product.description)}</p>
                    <div class="product-bottom">
                        <span class="price">Bs ${product.price.toFixed(2)} <small>/ ${escapeHtml(product.unit)}</small></span>
                        <button class="add-btn" type="button" data-add-product="${product.id}">+ Agregar</button>
                    </div>
                </div>
            </article>
        `).join('');
    });
}

function renderCart() {
    const itemsContainer = document.querySelector('[data-cart-items]');
    const entries = cartEntries();

    document.querySelectorAll('[data-cart-count]').forEach((element) => {
        element.textContent = String(entries.reduce((count, [, quantity]) => count + quantity, 0));
    });

    if (itemsContainer) {
        itemsContainer.innerHTML = entries.length
            ? entries.map(([id, quantity]) => {
                const product = productById.get(id);

                return `
                    <div class="cart-row">
                        <span>${escapeHtml(product.name)} × ${quantity}<small class="cart-price">Bs ${(product.price * quantity).toFixed(2)}</small></span>
                        <span class="cart-controls">
                            <button type="button" data-cart-action="decrease" data-product-id="${id}" aria-label="Disminuir ${escapeHtml(product.name)}">−</button>
                            <button type="button" data-cart-action="increase" data-product-id="${id}" aria-label="Aumentar ${escapeHtml(product.name)}">+</button>
                            <button type="button" data-cart-action="remove" data-product-id="${id}" aria-label="Quitar ${escapeHtml(product.name)}">Quitar</button>
                        </span>
                    </div>
                `;
            }).join('')
            : 'Aún no agregaste productos. <a class="text-link" href="/productos">Ver productos →</a>';
    }

    const totalElement = document.querySelector('[data-cart-total]');
    if (totalElement) {
        totalElement.textContent = `Bs ${cartTotal().toFixed(2)}`;
    }
}

document.addEventListener('click', (event) => {
    if (!(event.target instanceof Element)) {
        return;
    }

    const addButton = event.target.closest('[data-add-product]');
    if (addButton) {
        const id = Number(addButton.getAttribute('data-add-product'));
        cart[id] = Math.min(100, (cart[id] || 0) + 1);
        saveCart();
        renderCart();
        return;
    }

    const cartButton = event.target.closest('[data-cart-action]');
    if (!cartButton) {
        return;
    }

    const id = Number(cartButton.getAttribute('data-product-id'));
    const action = cartButton.getAttribute('data-cart-action');

    if (action === 'remove' || (action === 'decrease' && cart[id] <= 1)) {
        delete cart[id];
    } else if (action === 'decrease') {
        cart[id] -= 1;
    } else if (action === 'increase') {
        cart[id] = Math.min(100, cart[id] + 1);
    }

    saveCart();
    renderCart();
});

const orderForm = document.getElementById('orderForm');
if (orderForm) {
    orderForm.addEventListener('submit', (event) => {
        event.preventDefault();

        const message = document.querySelector('[data-order-message]');
        if (cartEntries().length === 0) {
            message.textContent = 'Agrega al menos un producto antes de preparar el pedido.';
            return;
        }

        message.textContent = `Pedido preparado en este dispositivo por Bs ${cartTotal().toFixed(2)}. No se envió al negocio: esta versión no tiene un backend que reciba pedidos.`;
    });
}

renderProducts();
renderCart();
