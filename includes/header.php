<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
require_once __DIR__ . '/db_connect.php';
$current_location_name = $_SESSION['location_name'] ?? 'Select Location';
$headerCategories = $pdo->query('SELECT id, name, slug FROM categories ORDER BY id')->fetchAll();
$headerSubcategories = $pdo->query('SELECT category_id, name FROM subcategories ORDER BY id')->fetchAll();
$categoryMenuDefinitions = require __DIR__ . '/category_menu_data.php';
$categoryMenuColumnSizes = [
    'promos' => [1, 1, 1, 1],
    'food-cupboard' => [2, 2, 2, 2],
    'fresh-food' => [2, 4, 6, 6],
    'baby-kids' => [2, 2, 2, 1],
    'beverage' => [1, 1, 2, 4],
    'electronics' => [4, 4, 4, 3],
    'homecare' => [3, 3, 3, 3],
    'health-beauty' => [1, 3, 3, 3],
    'naivas-liquor' => [1, 1, 1, 1],
    'more-categories' => [2, 2, 2, 2],
];
$headerMenuCategories = [];

foreach ($headerCategories as $headerCategory) {
    $groups = $categoryMenuDefinitions[$headerCategory['slug']] ?? [];
    $knownLabels = [];
    foreach ($groups as $group) {
        if (!empty($group['title'])) {
            $knownLabels[strtolower(trim($group['title']))] = true;
        }
        foreach ($group['items'] as $item) {
            $label = is_array($item) ? ($item['label'] ?? '') : $item;
            if ($label !== '') {
                $knownLabels[strtolower(trim($label))] = true;
            }
        }
    }

    $databaseSubcategories = [];
    foreach ($headerSubcategories as $headerSubcategory) {
        if ((int) $headerSubcategory['category_id'] !== (int) $headerCategory['id']) {
            continue;
        }
        $key = strtolower(trim($headerSubcategory['name']));
        if (!isset($knownLabels[$key])) {
            $databaseSubcategories[] = $headerSubcategory['name'];
            $knownLabels[$key] = true;
        }
    }
    if ($databaseSubcategories) {
        $groups[] = ['title' => 'More subcategories', 'items' => $databaseSubcategories];
    }

    $columns = [];
    $offset = 0;
    foreach ($categoryMenuColumnSizes[$headerCategory['slug']] ?? [count($groups)] as $columnSize) {
        $columns[] = array_slice($groups, $offset, $columnSize);
        $offset += $columnSize;
    }
    if ($offset < count($groups)) {
        if (!$columns) {
            $columns[] = [];
        }
        $lastColumn = count($columns) - 1;
        $columns[$lastColumn] = array_merge($columns[$lastColumn], array_slice($groups, $offset));
    }

    $headerCategory['columns'] = $columns;
    $headerMenuCategories[] = $headerCategory;
}

$moreCategoryGroups = $categoryMenuDefinitions['more-categories'];
$moreCategoryColumns = [];
$offset = 0;
foreach ($categoryMenuColumnSizes['more-categories'] as $columnSize) {
    $moreCategoryColumns[] = array_slice($moreCategoryGroups, $offset, $columnSize);
    $offset += $columnSize;
}
$headerMenuCategories[] = [
    'id' => null,
    'name' => 'More Categories>>>',
    'slug' => 'more-categories',
    'columns' => $moreCategoryColumns,
];

$categoryMenuUrl = static function ($slug, $subcategory = null, $promo = false) {
    $params = ['category' => $slug];
    if (is_string($subcategory) && $subcategory !== '') {
        $params['subcategory'] = $subcategory;
    }
    if ($promo) {
        $params['promo'] = '1';
    }
    return '/supermarket_project/pages/category.php?' . http_build_query($params, '', '&', PHP_QUERY_RFC3986);
};
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($pageTitle) && $pageTitle !== 'Naivas Online' ? htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') . ' | Naivas Online' : 'Naivas Online' ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@500;600;700;800;900&display=swap">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="/supermarket_project/assets/css/style.css?v=<?= filemtime(__DIR__ . '/../assets/css/style.css') ?>">
    <script defer src="/supermarket_project/assets/js/notifications.js?v=<?= filemtime(__DIR__ . '/../assets/js/notifications.js') ?>"></script>
    <script defer src="/supermarket_project/assets/js/category-menu.js?v=<?= filemtime(__DIR__ . '/../assets/js/category-menu.js') ?>"></script>
    <script defer src="/supermarket_project/assets/js/header-banner.js?v=<?= filemtime(__DIR__ . '/../assets/js/header-banner.js') ?>"></script>
</head>
<body>
<aside class="delivery-announcement" id="deliveryAnnouncement" aria-label="Delivery announcement">
    <a class="announcement-brand" href="/supermarket_project/index.php">
        <span class="announcement-brand-mark"><i class="fas fa-basket-shopping" aria-hidden="true"></i></span>
        <span>Naivas <strong>Online</strong></span>
    </a>
    <p class="announcement-message">
        <i class="fas fa-bolt" aria-hidden="true"></i>
        <span>Need it now, soon, or later? Choose <strong>60 or 90-minute</strong> delivery, or schedule a time that suits you.</span>
    </p>
    <button class="announcement-close" id="closeDeliveryAnnouncement" type="button" aria-label="Dismiss delivery announcement" title="Dismiss announcement">
        <i class="fas fa-xmark" aria-hidden="true"></i>
    </button>
</aside>
<header class="sticky-header">
    <div class="header-container">
        <a href="/supermarket_project/index.php" class="logo">
            <img src="/supermarket_project/assets/img/Naivas Saves You Money Logo.png" alt="Naivas - Saves You Money">
        </a>
        <div class="categories-dropdown">
            <button class="cat-btn" id="allCategoriesButton" type="button" aria-expanded="false" aria-controls="allCategoriesMenu">
                All Categories <i class="fas fa-chevron-down" aria-hidden="true"></i>
            </button>
            <div class="cat-content" id="allCategoriesMenu" aria-label="All product categories">
                <nav class="cat-category-list" aria-label="Main categories">
                    <?php foreach ($headerMenuCategories as $index => $menuCategory):
                        $panelId = 'category-panel-' . preg_replace('/[^a-z0-9-]/', '', strtolower($menuCategory['slug']));
                    ?>
                        <button
                            class="cat-category-trigger<?= $index === 0 ? ' is-active' : '' ?>"
                            type="button"
                            data-category-panel="<?= htmlspecialchars($panelId, ENT_QUOTES, 'UTF-8') ?>"
                            aria-controls="<?= htmlspecialchars($panelId, ENT_QUOTES, 'UTF-8') ?>"
                            aria-expanded="<?= $index === 0 ? 'true' : 'false' ?>"
                        >
                            <span><?= htmlspecialchars($menuCategory['name'], ENT_QUOTES, 'UTF-8') ?></span>
                            <i class="fas fa-chevron-right" aria-hidden="true"></i>
                        </button>
                    <?php endforeach; ?>
                </nav>
                <div class="cat-panels">
                    <?php foreach ($headerMenuCategories as $index => $menuCategory):
                        $panelId = 'category-panel-' . preg_replace('/[^a-z0-9-]/', '', strtolower($menuCategory['slug']));
                        $isMoreCategories = $menuCategory['slug'] === 'more-categories';
                        $browseUrl = $isMoreCategories
                            ? '/supermarket_project/pages/category.php'
                            : $categoryMenuUrl($menuCategory['slug']);
                    ?>
                        <section
                            class="cat-panel"
                            id="<?= htmlspecialchars($panelId, ENT_QUOTES, 'UTF-8') ?>"
                            aria-label="<?= htmlspecialchars($menuCategory['name'], ENT_QUOTES, 'UTF-8') ?>"
                            <?= $index === 0 ? '' : 'hidden' ?>
                        >
                            <?php foreach ($menuCategory['columns'] as $column): ?>
                                <div class="cat-menu-column">
                                    <?php foreach ($column as $group):
                                        $groupTitle = $group['title'] ?? null;
                                        $groupUrl = $groupTitle
                                            ? $categoryMenuUrl($menuCategory['slug'], $groupTitle)
                                            : null;
                                    ?>
                                        <div class="cat-menu-group">
                                            <?php if ($groupTitle): ?>
                                                <a class="cat-menu-group-title" href="<?= htmlspecialchars($groupUrl, ENT_QUOTES, 'UTF-8') ?>">
                                                    <?= htmlspecialchars($groupTitle, ENT_QUOTES, 'UTF-8') ?>
                                                </a>
                                            <?php endif; ?>
                                            <?php foreach ($group['items'] as $menuItem):
                                                $isCustomItem = is_array($menuItem);
                                                $itemLabel = $isCustomItem ? ($menuItem['label'] ?? '') : $menuItem;
                                                $itemSlug = $isCustomItem ? ($menuItem['category'] ?? $menuCategory['slug']) : $menuCategory['slug'];
                                                $itemSubcategory = $isCustomItem
                                                    ? ($menuItem['subcategory'] ?? null)
                                                    : $itemLabel;
                                                $itemPromo = $isCustomItem && !empty($menuItem['promo']);
                                                $itemUrl = $categoryMenuUrl($itemSlug, $itemSubcategory, $itemPromo);
                                            ?>
                                                <a class="cat-menu-link" href="<?= htmlspecialchars($itemUrl, ENT_QUOTES, 'UTF-8') ?>">
                                                    <?= htmlspecialchars($itemLabel, ENT_QUOTES, 'UTF-8') ?>
                                                </a>
                                            <?php endforeach; ?>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php endforeach; ?>
                            <a class="cat-view-all" href="<?= htmlspecialchars($browseUrl, ENT_QUOTES, 'UTF-8') ?>">
                                <?= $isMoreCategories ? 'Explore all departments' : 'Shop all ' . htmlspecialchars($menuCategory['name'], ENT_QUOTES, 'UTF-8') ?>
                                <i class="fas fa-arrow-right" aria-hidden="true"></i>
                            </a>
                        </section>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
        <div class="search-wrapper" id="searchWrapper">
            <input type="text" placeholder="Search products..." class="search-input" id="searchInput">
            <button class="search-btn" onclick="toggleSearch()"><i class="fas fa-search"></i></button>
        </div>
        <button type="button" class="location-picker" onclick="openModal('locationModal')" aria-label="Change pickup or delivery location" aria-haspopup="dialog" aria-controls="locationModal">
            <span class="location-icon"><i class="fas fa-map-marker-alt" aria-hidden="true"></i></span>
            <div class="loc-text">
                <small>You are shopping at</small>
                <span id="headerLocationName"><?= htmlspecialchars($current_location_name) ?></span>
            </div>
            <span class="location-bell" aria-hidden="true"><i class="fas fa-bell"></i></span>
            <i class="fas fa-chevron-down location-chevron" aria-hidden="true"></i>
        </button>
        <div class="user-actions">
            <?php if (!empty($_SESSION['user_id'])): ?>
                <a href="/supermarket_project/pages/account.php" class="account-icon-button desktop-only" aria-label="My account" title="My account">
                    <i class="fas fa-user" aria-hidden="true"></i>
                </a>
            <?php else: ?>
                <a href="/supermarket_project/pages/login.php" class="btn-signin desktop-only">Sign In</a>
            <?php endif; ?>
            <div class="cart-icon-wrapper" onclick="openModal('cartDrawer')">
                <i class="fas fa-shopping-cart"></i>
                <span class="cart-count" id="headerCartCount" aria-label="0 items in cart" hidden>0</span>
            </div>
        </div>
    </div>
</header>
<?php
require_once __DIR__ . '/notifications.php';
render_flash_notification();
?>
<?php
include __DIR__ . '/location_modal.php';
include __DIR__ . '/cart_drawer.php';
include __DIR__ . '/mobile_bottom_nav.php';
?>
