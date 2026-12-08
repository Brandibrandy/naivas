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

function renderCartItems(items) {
    const container = document.getElementById('cartItemsContainer');
    if (!container) {
        return;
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
        row.append(details, controls, remove);
        container.appendChild(row);
    });
}

function updateCartView(data) {
    setCartCount(data.count);
    currentCartSubtotal = Number(data.subtotal) || 0;
    renderCartItems(data.items);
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
        showNotification('Item added to your cart.', 'success');
        const drawer = document.getElementById('cartDrawer');
        if (drawer && drawer.classList.contains('open')) {
            return refreshCart(true);
        }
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
    refreshCart(true).catch(() => {});
});
