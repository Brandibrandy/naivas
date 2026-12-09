<?php
$pageTitle = 'Naivas Online';
include __DIR__ . '/includes/header.php';

$homeCategories = $pdo->query('SELECT id, name, slug FROM categories ORDER BY id')->fetchAll();
$allProducts = $pdo->query(
    'SELECT p.*, c.name AS category_name, c.slug AS category_slug
    FROM products p
    LEFT JOIN categories c ON c.id = p.category_id
    ORDER BY p.created_at DESC, p.id DESC'
)->fetchAll();

$promoProducts = [];
$productsByCategory = [];
$uncategorizedProducts = [];
foreach ($allProducts as $product) {
    if (!empty($product['is_promo'])) {
        $promoProducts[] = $product;
    }

    if (!empty($product['category_slug']) && $product['category_slug'] !== 'promos') {
        $productsByCategory[$product['category_slug']][] = $product;
    } elseif (empty($product['category_slug'])) {
        $uncategorizedProducts[] = $product;
    }
}

$categoriesBySlug = [];
foreach ($homeCategories as $homeCategory) {
    $categoriesBySlug[$homeCategory['slug']] = $homeCategory;
}

$shelfOrder = ['fresh-food', 'food-cupboard', 'baby-kids', 'beverage', 'electronics', 'homecare', 'health-beauty', 'naivas-liquor'];
$shelfCategories = [];
foreach ($shelfOrder as $slug) {
    if (isset($categoriesBySlug[$slug])) {
        $shelfCategories[] = $categoriesBySlug[$slug];
        unset($categoriesBySlug[$slug]);
    }
}
foreach ($categoriesBySlug as $homeCategory) {
    if ($homeCategory['slug'] !== 'promos') {
        $shelfCategories[] = $homeCategory;
    }
}

$heroProducts = [];
$heroShowcaseSlugs = ['fresh-food', 'food-cupboard', 'beverage', 'baby-kids', 'electronics', 'health-beauty'];
foreach ($heroShowcaseSlugs as $slug) {
    $featuredProduct = null;
    foreach ($productsByCategory[$slug] ?? [] as $categoryProduct) {
        if (trim((string) ($categoryProduct['image_url'] ?? '')) === '') {
            continue;
        }
        if ($featuredProduct === null || !empty($categoryProduct['is_promo'])) {
            $featuredProduct = $categoryProduct;
        }
        if (!empty($categoryProduct['is_promo'])) {
            break;
        }
    }

    if ($featuredProduct === null) {
        continue;
    }

    $featuredImagePath = str_replace('\\', '/', trim((string) $featuredProduct['image_url']));
    $featuredImageUrl = '';
    if (
        strpos($featuredImagePath, 'assets/') === 0
        && strpos($featuredImagePath, '..') === false
        && is_file(__DIR__ . '/' . $featuredImagePath)
    ) {
        $featuredImageUrl = '/supermarket_project/' . $featuredImagePath;
    } else {
        $parsedFeaturedImageUrl = parse_url($featuredImagePath);
        if (
            is_array($parsedFeaturedImageUrl)
            && strtolower($parsedFeaturedImageUrl['scheme'] ?? '') === 'https'
            && strtolower($parsedFeaturedImageUrl['host'] ?? '') === 'images.unsplash.com'
        ) {
            $featuredImageUrl = $featuredImagePath;
        }
    }

    if ($featuredImageUrl !== '') {
        $featuredProduct['hero_image_url'] = $featuredImageUrl;
        $heroProducts[] = $featuredProduct;
    }
}

$categoryIcons = [
    'promos' => 'fa-tags',
    'food-cupboard' => 'fa-basket-shopping',
    'fresh-food' => 'fa-carrot',
    'baby-kids' => 'fa-baby',
    'beverage' => 'fa-mug-hot',
    'electronics' => 'fa-tv',
    'homecare' => 'fa-house-chimney',
    'health-beauty' => 'fa-heart',
    'naivas-liquor' => 'fa-wine-bottle',
];
$shelfTitles = [
    'fresh-food' => 'Fresh From Farm',
    'food-cupboard' => 'Food Cupboard',
];
?>

<main class="home-storefront">
    <section class="home-hero">
        <div class="home-hero-copy">
            <p class="home-hero-eyebrow">Naivas Online · Pickup &amp; Delivery</p>
            <h1>Good choices.<br><span>Better value.</span></h1>
            <p>Everyday essentials, fresh favourites and great finds, all in one basket.</p>
            <div class="home-hero-actions">
                <a class="home-hero-primary" href="/supermarket_project/pages/category.php?category=promos">Shop the deals</a>
                <a class="home-hero-secondary" href="#top-categories">Explore categories</a>
            </div>
        </div>
        <div class="home-hero-art" id="homeHeroShowcase">
            <?php if ($heroProducts): ?>
                <div class="hero-product-stage" role="region" aria-label="Featured products" aria-roledescription="carousel">
                    <?php foreach ($heroProducts as $heroIndex => $heroProduct):
                        $heroCategorySlug = (string) ($heroProduct['category_slug'] ?? '');
                        $heroCategoryName = (string) ($heroProduct['category_name'] ?? 'Shop products');
                        $heroCategoryUrl = $heroCategorySlug !== ''
                            ? '/supermarket_project/pages/category.php?category=' . rawurlencode($heroCategorySlug)
                            : '/supermarket_project/pages/category.php';
                    ?>
                        <div
                            class="hero-product-slide<?= $heroIndex === 0 ? ' is-active' : '' ?>"
                            role="group"
                            aria-roledescription="slide"
                            aria-label="<?= ($heroIndex + 1) . ' of ' . count($heroProducts) ?>"
                            aria-hidden="<?= $heroIndex === 0 ? 'false' : 'true' ?>"
                            <?= $heroIndex === 0 ? '' : 'inert' ?>
                            data-hero-slide
                        >
                            <a class="hero-product-card" href="<?= htmlspecialchars($heroCategoryUrl, ENT_QUOTES, 'UTF-8') ?>" aria-label="<?= htmlspecialchars('Shop ' . $heroProduct['name'] . ', Ksh ' . number_format((float) $heroProduct['price'], 2), ENT_QUOTES, 'UTF-8') ?>">
                                <span class="hero-product-image">
                                    <img src="<?= htmlspecialchars($heroProduct['hero_image_url'], ENT_QUOTES, 'UTF-8') ?>" alt="" loading="eager" decoding="async">
                                    <span class="hero-product-badge"><?= !empty($heroProduct['is_promo']) ? 'Featured deal' : 'Featured pick' ?></span>
                                </span>
                                <span class="hero-product-info">
                                    <span class="hero-product-category"><?= htmlspecialchars($heroCategoryName, ENT_QUOTES, 'UTF-8') ?></span>
                                    <strong><?= htmlspecialchars($heroProduct['name'], ENT_QUOTES, 'UTF-8') ?></strong>
                                    <span class="hero-product-price">Ksh <?= number_format((float) $heroProduct['price'], 2) ?></span>
                                </span>
                            </a>
                        </div>
                    <?php endforeach; ?>
                </div>
                <?php if (count($heroProducts) > 1): ?>
                    <div class="hero-product-controls" aria-label="Featured product controls">
                        <button class="hero-product-arrow" type="button" data-hero-previous aria-label="Previous featured product">
                            <i class="fas fa-chevron-left" aria-hidden="true"></i>
                        </button>
                        <div class="hero-product-dots">
                            <?php foreach ($heroProducts as $heroIndex => $heroProduct): ?>
                                <button
                                    class="hero-product-dot<?= $heroIndex === 0 ? ' is-active' : '' ?>"
                                    type="button"
                                    data-hero-index="<?= $heroIndex ?>"
                                    aria-label="<?= htmlspecialchars('Show ' . $heroProduct['name'], ENT_QUOTES, 'UTF-8') ?>"
                                    aria-current="<?= $heroIndex === 0 ? 'true' : 'false' ?>"
                                ></button>
                            <?php endforeach; ?>
                        </div>
                        <button class="hero-product-arrow" type="button" data-hero-next aria-label="Next featured product">
                            <i class="fas fa-chevron-right" aria-hidden="true"></i>
                        </button>
                        <button class="hero-product-pause" type="button" data-hero-toggle aria-label="Pause product slideshow">
                            <i class="fas fa-pause" aria-hidden="true"></i>
                        </button>
                    </div>
                <?php endif; ?>
            <?php else: ?>
                <span class="hero-basket" aria-hidden="true"><i class="fas fa-basket-shopping"></i></span>
            <?php endif; ?>
        </div>
        <div class="home-hero-note"><i class="fas fa-check-circle" aria-hidden="true"></i> Shop online with confidence</div>
    </section>

    <section class="home-section top-categories-section" id="top-categories">
        <div class="home-section-heading">
            <div>
                <p class="home-section-eyebrow">Find your favourites</p>
                <h2>Top Categories</h2>
            </div>
            <a class="home-see-all" href="/supermarket_project/pages/category.php">View all <i class="fas fa-arrow-right" aria-hidden="true"></i></a>
        </div>
        <div class="top-category-grid">
            <?php foreach ($homeCategories as $homeCategory):
                $icon = $categoryIcons[$homeCategory['slug']] ?? 'fa-basket-shopping';
            ?>
                <a class="top-category-card" href="/supermarket_project/pages/category.php?category=<?= rawurlencode($homeCategory['slug']) ?>">
                    <span class="top-category-icon"><i class="fas <?= htmlspecialchars($icon, ENT_QUOTES, 'UTF-8') ?>" aria-hidden="true"></i></span>
                    <span><?= htmlspecialchars($homeCategory['name'], ENT_QUOTES, 'UTF-8') ?></span>
                </a>
            <?php endforeach; ?>
        </div>
    </section>

    <?php if ($promoProducts): ?>
        <section class="home-section product-shelf-section" id="home-deals">
            <div class="home-section-heading">
                <div>
                    <p class="home-section-eyebrow">Offers worth a look</p>
                    <h2>Exclusive Deals <span class="heading-sparkle" aria-hidden="true">✦</span></h2>
                </div>
                <div class="shelf-heading-actions">
                    <a class="home-see-all" href="/supermarket_project/pages/category.php?category=promos">See all deals</a>
                </div>
            </div>
            <div class="product-shelf-track-wrap">
                <div class="shelf-arrows" aria-label="Exclusive deals carousel controls">
                    <button type="button" data-direction="-1" aria-label="Scroll deals left" aria-controls="shelf-exclusive-deals" onclick="scrollProductShelf('shelf-exclusive-deals', -1)">
                        <i class="fas fa-chevron-left" aria-hidden="true"></i>
                    </button>
                    <button type="button" data-direction="1" aria-label="Scroll deals right" aria-controls="shelf-exclusive-deals" onclick="scrollProductShelf('shelf-exclusive-deals', 1)">
                        <i class="fas fa-chevron-right" aria-hidden="true"></i>
                    </button>
                </div>
                <div class="product-shelf-track" id="shelf-exclusive-deals">
                    <?php foreach ($promoProducts as $product): ?>
                        <?php include __DIR__ . '/includes/product_card.php'; ?>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
    <?php endif; ?>

    <section class="home-promo-banners" aria-label="Shop Naivas">
        <a class="home-promo-banner home-promo-banner-fresh" href="/supermarket_project/pages/category.php?category=fresh-food">
            <span class="promo-banner-icon"><i class="fas fa-leaf" aria-hidden="true"></i></span>
            <span class="promo-banner-copy">
                <small>Fresh picks for every day</small>
                <strong>Bring home something fresh</strong>
                <span>Explore Fresh Food <i class="fas fa-arrow-right" aria-hidden="true"></i></span>
            </span>
            <span class="promo-banner-decoration" aria-hidden="true"><i class="fas fa-carrot"></i></span>
        </a>
        <a class="home-promo-banner home-promo-banner-value" href="/supermarket_project/pages/category.php?category=food-cupboard">
            <span class="promo-banner-icon"><i class="fas fa-basket-shopping" aria-hidden="true"></i></span>
            <span class="promo-banner-copy">
                <small>Stock up, stress less</small>
                <strong>Everyday essentials in one place</strong>
                <span>Shop Food Cupboard <i class="fas fa-arrow-right" aria-hidden="true"></i></span>
            </span>
            <span class="promo-banner-decoration" aria-hidden="true"><i class="fas fa-boxes-stacked"></i></span>
        </a>
    </section>

    <?php foreach ($shelfCategories as $homeCategory):
        $categoryProducts = $productsByCategory[$homeCategory['slug']] ?? [];
        if (!$categoryProducts) {
            continue;
        }
        $shelfId = 'shelf-' . preg_replace('/[^a-z0-9-]/', '', strtolower($homeCategory['slug']));
        $shelfTitle = $shelfTitles[$homeCategory['slug']] ?? $homeCategory['name'];
    ?>
        <section class="home-section product-shelf-section">
            <div class="home-section-heading">
                <div>
                    <p class="home-section-eyebrow">Picked for your basket</p>
                    <h2><?= htmlspecialchars($shelfTitle, ENT_QUOTES, 'UTF-8') ?></h2>
                </div>
                <div class="shelf-heading-actions">
                    <a class="home-see-all" href="/supermarket_project/pages/category.php?category=<?= rawurlencode($homeCategory['slug']) ?>">See more</a>
                </div>
            </div>
            <div class="product-shelf-track-wrap">
                <div class="shelf-arrows" aria-label="<?= htmlspecialchars($shelfTitle, ENT_QUOTES, 'UTF-8') ?> carousel controls">
                    <button type="button" data-direction="-1" aria-label="Scroll <?= htmlspecialchars($shelfTitle, ENT_QUOTES, 'UTF-8') ?> left" aria-controls="<?= htmlspecialchars($shelfId, ENT_QUOTES, 'UTF-8') ?>" onclick="scrollProductShelf('<?= htmlspecialchars($shelfId, ENT_QUOTES, 'UTF-8') ?>', -1)">
                        <i class="fas fa-chevron-left" aria-hidden="true"></i>
                    </button>
                    <button type="button" data-direction="1" aria-label="Scroll <?= htmlspecialchars($shelfTitle, ENT_QUOTES, 'UTF-8') ?> right" aria-controls="<?= htmlspecialchars($shelfId, ENT_QUOTES, 'UTF-8') ?>" onclick="scrollProductShelf('<?= htmlspecialchars($shelfId, ENT_QUOTES, 'UTF-8') ?>', 1)">
                        <i class="fas fa-chevron-right" aria-hidden="true"></i>
                    </button>
                </div>
                <div class="product-shelf-track" id="<?= htmlspecialchars($shelfId, ENT_QUOTES, 'UTF-8') ?>">
                    <?php foreach ($categoryProducts as $product): ?>
                        <?php include __DIR__ . '/includes/product_card.php'; ?>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
    <?php endforeach; ?>

    <?php if ($uncategorizedProducts): ?>
        <section class="home-section product-shelf-section">
            <div class="home-section-heading">
                <div>
                    <p class="home-section-eyebrow">More to discover</p>
                    <h2>More to Explore</h2>
                </div>
            </div>
            <div class="product-shelf-track-wrap">
                <div class="shelf-arrows" aria-label="More products carousel controls">
                    <button type="button" data-direction="-1" aria-label="Scroll more products left" aria-controls="shelf-uncategorized" onclick="scrollProductShelf('shelf-uncategorized', -1)">
                        <i class="fas fa-chevron-left" aria-hidden="true"></i>
                    </button>
                    <button type="button" data-direction="1" aria-label="Scroll more products right" aria-controls="shelf-uncategorized" onclick="scrollProductShelf('shelf-uncategorized', 1)">
                        <i class="fas fa-chevron-right" aria-hidden="true"></i>
                    </button>
                </div>
                <div class="product-shelf-track" id="shelf-uncategorized">
                    <?php foreach ($uncategorizedProducts as $product): ?>
                        <?php include __DIR__ . '/includes/product_card.php'; ?>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
    <?php endif; ?>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
<script src="/supermarket_project/assets/js/main.js?v=<?= filemtime(__DIR__ . '/assets/js/main.js') ?>"></script>
<script src="/supermarket_project/assets/js/cart.js?v=<?= filemtime(__DIR__ . '/assets/js/cart.js') ?>"></script>
</body>
</html>
