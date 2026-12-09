// assets/js/cart.js
let currentCartSubtotal = 0;

function setCartCount(count) {
    const itemCount = Math.max(0, Number(count) || 0);
    const badges = [
        document.getElementById('headerCartCount'),
        document.getElementById('mobileCartCount')
    ];

    badges.forEach(badge => {
        if (!badge) {
            return;
        }

        badge.textContent = itemCount > 99 ? '99+' : String(itemCount);
        badge.hidden = itemCount === 0;
        badge.setAttribute('aria-label', `${itemCount} ${itemCount === 1 ? 'item' : 'items'} in cart`);
    });
}

function requestCartData() {
    return fetch('/supermarket_project/api/get_cart_data.php', {
        headers: { 'Accept': 'application/json' }
    }).then(response => {
        if (!response.ok) {
            throw new Error('Could not load your cart.');
        }
        return response.json();
    }).then(data => {
        if (!data.success) {
            throw new Error('Could not load your cart.');
        }
        return data;
    });
}

function createCartControl(label, text, action, productId) {
    const button = document.createElement('button');
    button.type = 'button';
    button.className = 'cart-item-control';
    button.setAttribute('aria-label', label);
    button.textContent = text;
    button.addEventListener('click', () => updateCartItem(productId, action));
    return button;
}

function getCartImageUrl(imagePath) {
    const path = String(imagePath || '').trim().replace(/\\/g, '/');
    if (path.startsWith('assets/') && !path.includes('..')) {
        return `/supermarket_project/${path}`;
    }

    try {
        const url = new URL(path, window.location.origin);
        if (
            url.protocol === 'https:'
            && url.hostname === 'images.unsplash.com'
            && !url.username
            && !url.password
        ) {
            return url.href;
        }
    } catch (error) {
        return '';
    }

    return '';
}

function createCartImage(item) {
    const imageContainer = document.createElement('div');
    imageContainer.className = 'cart-item-image';

    const imageUrl = getCartImageUrl(item.image_url);
    if (imageUrl) {
        const image = document.createElement('img');
        image.src = imageUrl;
        image.alt = item.name;
        image.loading = 'lazy';
        image.addEventListener('error', () => {
            image.remove();
            imageContainer.appendChild(createCartImagePlaceholder());
        }, { once: true });
        imageContainer.appendChild(image);
    } else {
        imageContainer.appendChild(createCartImagePlaceholder());
    }

    return imageContainer;
}

function createCartImagePlaceholder() {
    const placeholder = document.createElement('span');
    placeholder.className = 'cart-item-image-placeholder';
    placeholder.setAttribute('aria-hidden', 'true');
    const icon = document.createElement('i');
    icon.className = 'fas fa-basket-shopping';
    placeholder.appendChild(icon);
    return placeholder;
}

function renderCartItems(items) {
    const container = document.getElementById('cartItemsContainer');
    if (!container) {
        return;
    }

    const clearButton = document.getElementById('clearCartButton');
    if (clearButton) {
        clearButton.hidden = items.length === 0;
    }

    container.replaceChildren();
    if (!items.length) {
        const emptyMessage = document.createElement('p');
        emptyMessage.className = 'cart-empty-message';
        emptyMessage.textContent = 'Your cart is empty.';
        container.appendChild(emptyMessage);
        return;
    }

    items.forEach(item => {
        const row = document.createElement('article');
        row.className = 'cart-item';

        const main = document.createElement('div');
        main.className = 'cart-item-main';
        main.appendChild(createCartImage(item));

        const details = document.createElement('div');
        details.className = 'cart-item-details';

        const name = document.createElement('h4');
        name.textContent = item.name;
        const unitPrice = document.createElement('small');
        unitPrice.textContent = `Ksh ${Number(item.price).toFixed(2)} each`;
        const lineTotal = document.createElement('strong');
        lineTotal.textContent = `Ksh ${Number(item.line_total).toFixed(2)}`;
        details.append(name, unitPrice, lineTotal);

        const controls = document.createElement('div');
        controls.className = 'cart-item-controls';
        controls.appendChild(createCartControl('Decrease quantity', '−', 'decrease', item.id));
        const quantity = document.createElement('span');
        quantity.className = 'cart-item-quantity';
        quantity.textContent = String(item.quantity);
        controls.append(quantity, createCartControl('Increase quantity', '+', 'increase', item.id));

        const remove = createCartControl(`Remove ${item.name}`, 'Remove', 'remove', item.id);
        remove.classList.add('cart-remove-item');
        main.append(details, controls);
        row.append(main, remove);
        container.appendChild(row);
    });
}

function updateProductCardQuantities(items) {
    const cartItemsById = new Map(items.map(item => [String(item.id), item]));

    document.querySelectorAll('.catalog-product-card[data-product-id]').forEach(card => {
        const product = cartItemsById.get(card.dataset.productId);
        const addButton = card.querySelector('[data-add-product]');
        const quantityControls = card.querySelector('[data-quantity-controls]');
        if (!addButton || !quantityControls) {
            return;
        }

        const inCart = Boolean(product);
        addButton.hidden = inCart;
        quantityControls.hidden = !inCart;
        if (!inCart) {
            return;
        }

        const quantity = Number(product.quantity) || 0;
        const quantityLabel = quantityControls.querySelector('[data-product-quantity]');
        const decreaseButton = quantityControls.querySelector('[data-product-action="decrease"]');
        const increaseButton = quantityControls.querySelector('[data-product-action="increase"]');
        if (quantityLabel) {
            quantityLabel.textContent = String(quantity);
        }
        if (decreaseButton) {
            decreaseButton.setAttribute('aria-label', `Remove one ${product.name}`);
        }
        if (increaseButton) {
            increaseButton.setAttribute('aria-label', `Add one ${product.name}`);
            const hasStockLimit = product.stock_quantity !== null && product.stock_quantity !== '';
            increaseButton.disabled = hasStockLimit && quantity >= Number(product.stock_quantity);
        }
    });
}

function updateCartView(data) {
    setCartCount(data.count);
    currentCartSubtotal = Number(data.subtotal) || 0;
    renderCartItems(data.items);
    updateProductCardQuantities(data.items);
    const subtotal = document.getElementById('cartSubtotal');
    if (subtotal) {
        subtotal.textContent = currentCartSubtotal.toFixed(2);
    }

    const fulfillment = document.querySelector('input[name="fulfillment"]:checked');
    updateTotals(fulfillment && fulfillment.value === 'delivery' ? 200 : 0);
}

function refreshCart(showError) {
    return requestCartData().then(data => {
        updateCartView(data);
        return data;
    }).catch(error => {
        if (showError && typeof showNotification === 'function') {
            showNotification(error.message || 'Could not load your cart.', 'error');
        }
        throw error;
    });
}

function addToCart(productId) {
    fetch('/supermarket_project/api/add_to_cart.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded', 'Accept': 'application/json' },
        body: `product_id=${encodeURIComponent(productId)}`
    })
    .then(response => response.json().then(data => {
        if (!response.ok || !data.success) {
            throw new Error(data.message || 'The item could not be added to your cart.');
        }
        return data;
    }))
    .then(data => {
        setCartCount(data.count);
        return refreshCart(true);
    })
    .then(() => {
        showNotification('Item added to your cart.', 'success');
    })
    .catch(error => {
        showNotification(error.message || 'Unable to add this item. Please try again.', 'error');
    });
}

function updateCartItem(productId, action) {
    fetch('/supermarket_project/api/update_cart.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded', 'Accept': 'application/json' },
        body: `product_id=${encodeURIComponent(productId)}&action=${encodeURIComponent(action)}`
    })
    .then(response => response.json().then(data => {
        if (!response.ok || !data.success) {
            throw new Error(data.message || 'The cart could not be updated.');
        }
        return data;
    }))
    .then(data => {
        setCartCount(data.count);
        return refreshCart(true);
    })
    .catch(error => {
        showNotification(error.message || 'The cart could not be updated.', 'error');
    });
}

function clearCart() {
    fetch('/supermarket_project/api/clear_cart.php', {
        method: 'POST',
        headers: { 'Accept': 'application/json' }
    })
    .then(response => response.json().then(data => {
        if (!response.ok || !data.success) {
            throw new Error(data.message || 'Your cart could not be cleared.');
        }
        return data;
    }))
    .then(data => {
        setCartCount(data.count);
        return refreshCart(true);
    })
    .then(() => {
        showNotification('Your cart has been cleared.', 'success');
    })
    .catch(error => {
        showNotification(error.message || 'Your cart could not be cleared.', 'error');
    });
}

function updateTotals(deliveryFee) {
    const total = currentCartSubtotal + Number(deliveryFee || 0);
    const totalElement = document.getElementById('cartTotal');
    const deliveryRow = document.getElementById('deliveryRow');

    if (totalElement) {
        totalElement.textContent = total.toFixed(2);
    }
    if (deliveryRow) {
        deliveryRow.style.display = deliveryFee > 0 ? 'flex' : 'none';
    }
}

document.addEventListener('DOMContentLoaded', function () {
    document.addEventListener('click', event => {
        const target = event.target;
        if (!target || typeof target.closest !== 'function') {
            return;
        }
        const button = target.closest('[data-product-action][data-product-id]');
        if (button) {
            updateCartItem(button.dataset.productId, button.dataset.productAction);
        }
    });
    refreshCart(true).catch(() => {});
});
