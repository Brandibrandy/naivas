<?php
$cardName = (string) ($product['name'] ?? 'Product');
$cardPrice = (float) ($product['price'] ?? 0);
$cardOriginalPrice = isset($product['original_price']) && is_numeric($product['original_price'])
    ? (float) $product['original_price']
    : null;
$cardImageUrl = '';
$cardImagePath = str_replace('\\', '/', trim((string) ($product['image_url'] ?? '')));
if (
    strpos($cardImagePath, 'assets/') === 0
    && strpos($cardImagePath, '..') === false
    && is_file(__DIR__ . '/../' . $cardImagePath)
) {
    $cardImageUrl = '/supermarket_project/' . $cardImagePath;
} else {
    $parsedCardImageUrl = parse_url($cardImagePath);
    if (
        is_array($parsedCardImageUrl)
        && strtolower($parsedCardImageUrl['scheme'] ?? '') === 'https'
        && strtolower($parsedCardImageUrl['host'] ?? '') === 'images.unsplash.com'
    ) {
        $cardImageUrl = $cardImagePath;
    }
}
$cardIsPromo = !empty($product['is_promo']);
$cardInStock = !isset($product['stock_quantity']) || (int) $product['stock_quantity'] > 0;
?>
<article class="catalog-product-card product-card" data-product-id="<?= (int) ($product['id'] ?? 0) ?>">
    <div class="catalog-product-image">
        <?php if ($cardImageUrl !== ''): ?>
            <img src="<?= htmlspecialchars($cardImageUrl, ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars($cardName, ENT_QUOTES, 'UTF-8') ?>" loading="lazy">
        <?php else: ?>
            <span class="catalog-product-image-placeholder" aria-hidden="true">
                <i class="fas fa-basket-shopping"></i>
            </span>
        <?php endif; ?>
        <?php if ($cardIsPromo): ?>
            <span class="catalog-promo-badge">
                <?php if ($cardOriginalPrice !== null && $cardOriginalPrice > $cardPrice): ?>
                    <?= (int) round((($cardOriginalPrice - $cardPrice) / $cardOriginalPrice) * 100) ?>% OFF
                <?php else: ?>
                    DEAL
                <?php endif; ?>
            </span>
        <?php endif; ?>
    </div>
    <div class="catalog-product-details">
        <h2 title="<?= htmlspecialchars($cardName, ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($cardName, ENT_QUOTES, 'UTF-8') ?></h2>
        <div class="catalog-product-pricing">
            <strong class="catalog-product-price">KSHS <?= number_format($cardPrice, 2) ?></strong>
            <?php if ($cardOriginalPrice !== null && $cardOriginalPrice > $cardPrice): ?>
                <del class="catalog-product-original-price">KSHS <?= number_format($cardOriginalPrice, 2) ?></del>
            <?php endif; ?>
        </div>
        <button
            type="button"
            class="catalog-add-button"
            data-add-product
            onclick="addToCart(<?= (int) ($product['id'] ?? 0) ?>)"
            <?= $cardInStock ? '' : 'disabled' ?>
            aria-label="<?= $cardInStock ? 'Add ' . htmlspecialchars($cardName, ENT_QUOTES, 'UTF-8') . ' to cart' : htmlspecialchars($cardName, ENT_QUOTES, 'UTF-8') . ' is out of stock' ?>"
        >
            <?= $cardInStock ? 'ADD TO CART' : 'OUT OF STOCK' ?>
        </button>
        <div class="catalog-quantity-control" data-quantity-controls hidden>
            <button
                type="button"
                class="catalog-quantity-step"
                data-product-action="decrease"
                data-product-id="<?= (int) ($product['id'] ?? 0) ?>"
                aria-label="Remove one <?= htmlspecialchars($cardName, ENT_QUOTES, 'UTF-8') ?>"
            >
                <i class="fas fa-minus" aria-hidden="true"></i>
            </button>
            <span class="catalog-quantity-value" aria-live="polite">
                <span data-product-quantity>0</span>
                <i class="fas fa-chevron-down" aria-hidden="true"></i>
            </span>
            <button
                type="button"
                class="catalog-quantity-step"
                data-product-action="increase"
                data-product-id="<?= (int) ($product['id'] ?? 0) ?>"
                aria-label="Add one <?= htmlspecialchars($cardName, ENT_QUOTES, 'UTF-8') ?>"
            >
                <i class="fas fa-plus" aria-hidden="true"></i>
            </button>
        </div>
    </div>
</article>
