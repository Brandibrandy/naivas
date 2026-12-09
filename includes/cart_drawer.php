<div id="cartDrawer" class="cart-drawer">
    <div class="cart-header">
        <h3>Your Cart</h3>
        <div class="cart-header-actions">
            <button type="button" class="cart-clear-all" id="clearCartButton" onclick="clearCart()" hidden>Clear all</button>
            <button type="button" class="close" aria-label="Close cart" onclick="closeModal('cartDrawer')">&times;</button>
        </div>
    </div>
    <div class="cart-items" id="cartItemsContainer">
        <p class="cart-empty-message">Your cart is empty.</p>
    </div>
    <div class="cart-fulfillment">
        <h4 style="margin-bottom:10px; font-size:14px;">Fulfillment Method</h4>
        <label class="radio-option">
            <input type="radio" name="fulfillment" value="pickup" checked onclick="updateTotals(0)">
            <div><strong>Store Pickup</strong><br><small id="pickupLocationName" style="color:#777;">Selected Shop</small></div>
        </label>
        <label class="radio-option">
            <input type="radio" name="fulfillment" value="delivery" onclick="updateTotals(200)">
            <div><strong>Home Delivery</strong><br><small style="color:#777;">Ksh 200 fee applies</small></div>
        </label>
    </div>
    <div class="cart-footer">
        <div class="total-row"><span>Subtotal:</span><span>Ksh <span id="cartSubtotal">0</span></span></div>
        <div class="total-row" id="deliveryRow" style="display:none;"><span>Delivery Fee:</span><span>Ksh 200</span></div>
        <div class="total-row grand-total"><span>Total:</span><span>Ksh <span id="cartTotal">0</span></span></div>
        <button class="checkout-btn" onclick="window.location.href='/supermarket_project/pages/checkout.php'">Proceed to Checkout</button>
    </div>
</div>
