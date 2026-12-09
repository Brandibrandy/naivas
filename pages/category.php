<?php
require_once __DIR__ . '/../includes/db_connect.php';

$categorySlug = isset($_GET['category']) && is_string($_GET['category']) ? trim($_GET['category']) : '';
$subcategory = isset($_GET['subcategory']) && is_string($_GET['subcategory']) ? trim($_GET['subcategory']) : '';
$promoOnly = isset($_GET['promo']) && $_GET['promo'] === '1';
$category = null;
$isMoreCategories = $categorySlug === 'more-categories';
$isInvalidCategory = false;
$queryError = '';
$products = [];

if ($categorySlug !== '' && !preg_match('/^[a-z0-9-]+$/', $categorySlug)) {
    $isInvalidCategory = true;
} elseif ($categorySlug !== '' && !$isMoreCategories) {
    $categoryQuery = $pdo->prepare('SELECT id, name, slug FROM categories WHERE slug = ?');
    $categoryQuery->execute([$categorySlug]);
    $category = $categoryQuery->fetch();
    $isInvalidCategory = !$category;
}

if (strlen($subcategory) > 100) {
    $queryError = 'That subcategory name is too long. Please choose a category from the menu.';
    http_response_code(400);
}

$showDirectory = $categorySlug === '' || ($isMoreCategories && $subcategory === '' && !$promoOnly);
if ($isInvalidCategory) {
    http_response_code(404);
} elseif (!$showDirectory && $queryError === '') {
    $conditions = [];
    $parameters = [];

    if ($isMoreCategories) {
        // Additional departments are not represented in the current products schema.
    } elseif ($category['slug'] === 'promos') {
        $conditions[] = 'p.is_promo = 1';
    } else {
        $conditions[] = 'p.category_id = ?';
        $parameters[] = (int) $category['id'];
    }

    if ($promoOnly && (!$category || $category['slug'] !== 'promos')) {
        $conditions[] = 'p.is_promo = 1';
    }
    if ($subcategory !== '') {
        $searchTerm = '%' . addcslashes($subcategory, "\\%_") . '%';
        $conditions[] = '(p.name LIKE ? OR p.description LIKE ?)';
        $parameters[] = $searchTerm;
        $parameters[] = $searchTerm;
    }

    $productSql = 'SELECT p.*, c.name AS category_name
        FROM products p
        LEFT JOIN categories c ON c.id = p.category_id';
    if ($conditions) {
        $productSql .= ' WHERE ' . implode(' AND ', $conditions);
    }
    $productSql .= ' ORDER BY p.name';

    $productQuery = $pdo->prepare($productSql);
    $productQuery->execute($parameters);
    $products = $productQuery->fetchAll();
}

$directoryCategories = [];
if ($showDirectory) {
    $directoryCategories = $pdo->query(
        'SELECT c.id, c.name, c.slug, COUNT(p.id) AS product_count
        FROM categories c
        LEFT JOIN products p ON p.category_id = c.id
        GROUP BY c.id, c.name, c.slug
        ORDER BY c.id'
    )->fetchAll();
}

$categoryTitle = $category ? $category['name'] : ($isMoreCategories ? 'More Categories' : 'Shop by Category');
$pageTitle = $isInvalidCategory
    ? 'Category not found'
    : ($subcategory !== '' ? $subcategory : $categoryTitle);
include __DIR__ . '/../includes/header.php';
?>

<main class="catalog-page">
    <nav class="catalog-breadcrumb" aria-label="Breadcrumb">
        <a href="/supermarket_project/index.php">Home</a>
        <span aria-hidden="true">/</span>
        <?php if ($showDirectory): ?>
            <span><?= htmlspecialchars($categoryTitle, ENT_QUOTES, 'UTF-8') ?></span>
        <?php else: ?>
            <a href="/supermarket_project/pages/category.php"><?= htmlspecialchars($categoryTitle, ENT_QUOTES, 'UTF-8') ?></a>
            <?php if ($subcategory !== ''): ?>
                <span aria-hidden="true">/</span>
                <span><?= htmlspecialchars($subcategory, ENT_QUOTES, 'UTF-8') ?></span>
            <?php endif; ?>
        <?php endif; ?>
    </nav>

    <?php if ($isInvalidCategory): ?>
        <section class="catalog-message">
            <span class="catalog-message-icon"><i class="fas fa-search" aria-hidden="true"></i></span>
            <h1>Category not found</h1>
            <p>That category is not available. Browse our departments to find what you need.</p>
            <a class="catalog-action" href="/supermarket_project/pages/category.php">Browse categories</a>
        </section>
    <?php elseif ($queryError !== ''): ?>
        <section class="catalog-message">
            <span class="catalog-message-icon"><i class="fas fa-exclamation-circle" aria-hidden="true"></i></span>
            <h1>Unable to filter products</h1>
            <p><?= htmlspecialchars($queryError, ENT_QUOTES, 'UTF-8') ?></p>
            <a class="catalog-action" href="/supermarket_project/pages/category.php">Browse categories</a>
        </section>
    <?php elseif ($showDirectory): ?>
        <section class="catalog-heading">
            <p class="catalog-eyebrow">Shop Naivas</p>
            <h1><?= htmlspecialchars($categoryTitle, ENT_QUOTES, 'UTF-8') ?></h1>
            <p>Choose a department to see products available in that category.</p>
        </section>
        <div class="catalog-category-grid">
            <?php foreach ($directoryCategories as $directoryCategory): ?>
                <a class="catalog-category-card" href="/supermarket_project/pages/category.php?category=<?= rawurlencode($directoryCategory['slug']) ?>">
                    <span class="catalog-category-icon"><i class="fas fa-basket-shopping" aria-hidden="true"></i></span>
                    <span class="catalog-category-copy">
                        <strong><?= htmlspecialchars($directoryCategory['name'], ENT_QUOTES, 'UTF-8') ?></strong>
                        <small><?= (int) $directoryCategory['product_count'] ?> <?= (int) $directoryCategory['product_count'] === 1 ? 'product' : 'products' ?></small>
                    </span>
                    <i class="fas fa-arrow-right catalog-category-arrow" aria-hidden="true"></i>
                </a>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <section class="catalog-heading">
            <p class="catalog-eyebrow">
                <?= $promoOnly || ($category && $category['slug'] === 'promos') ? 'Deals and offers' : 'Shop by category' ?>
            </p>
            <h1><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?></h1>
            <p>
                <?php if ($subcategory !== ''): ?>
                    Products matching <?= htmlspecialchars($subcategory, ENT_QUOTES, 'UTF-8') ?>
                    <?= $category ? ' in ' . htmlspecialchars($category['name'], ENT_QUOTES, 'UTF-8') : '' ?>.
                <?php elseif ($category && $category['slug'] === 'promos'): ?>
                    Current promotional products from across Naivas.
                <?php elseif ($category): ?>
                    Products available in <?= htmlspecialchars($category['name'], ENT_QUOTES, 'UTF-8') ?>.
                <?php else: ?>
                    Products matching this additional department.
                <?php endif; ?>
            </p>
        </section>

        <?php if ($products): ?>
            <p class="catalog-result-count">
                <?= count($products) ?> <?= count($products) === 1 ? 'product' : 'products' ?> found
            </p>
            <div class="catalog-product-grid">
                <?php foreach ($products as $product): ?>
                    <?php include __DIR__ . '/../includes/product_card.php'; ?>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <section class="catalog-message">
                <span class="catalog-message-icon"><i class="fas fa-basket-shopping" aria-hidden="true"></i></span>
                <h2>No matching products yet</h2>
                <p>
                    <?php if ($subcategory !== ''): ?>
                        We could not find products matching this subcategory. Try another department or browse all products in <?= htmlspecialchars($category ? $category['name'] : 'Naivas', ENT_QUOTES, 'UTF-8') ?>.
                    <?php else: ?>
                        There are no products in this category right now. Please check back soon.
                    <?php endif; ?>
                </p>
                <?php if ($category && $category['slug'] !== 'promos'): ?>
                    <a class="catalog-action" href="/supermarket_project/pages/category.php?category=<?= rawurlencode($category['slug']) ?>">View all <?= htmlspecialchars($category['name'], ENT_QUOTES, 'UTF-8') ?></a>
                <?php else: ?>
                    <a class="catalog-action" href="/supermarket_project/pages/category.php">Browse categories</a>
                <?php endif; ?>
            </section>
        <?php endif; ?>
    <?php endif; ?>
</main>

<?php include __DIR__ . '/../includes/footer.php'; ?>
<script src="/supermarket_project/assets/js/main.js"></script>
<script src="/supermarket_project/assets/js/cart.js?v=<?= filemtime(__DIR__ . '/../assets/js/cart.js') ?>"></script>
</body>
</html>
