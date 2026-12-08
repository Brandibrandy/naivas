<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
require_once __DIR__ . '/db_connect.php';
$current_location_name = $_SESSION['location_name'] ?? 'Select Location';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Naivas Online</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="/supermarket_project/assets/css/style.css">
    <script defer src="/supermarket_project/assets/js/notifications.js"></script>
</head>
<body>
<header class="sticky-header">
    <div class="header-container">
        <a href="/supermarket_project/index.php" class="logo">
            <img src="/supermarket_project/assets/img/Naivas Saves You Money Logo.png" alt="Naivas - Saves You Money">
        </a>
        <div class="categories-dropdown">
            <button class="cat-btn">All Categories <i class="fas fa-chevron-down"></i></button>
            <div class="cat-content">
                <?php
                $stmt = $pdo->query("SELECT * FROM categories");
                while($row = $stmt->fetch()) {
                    echo "<a href='#'>{$row['name']} <i class='fas fa-chevron-right' style='font-size:10px;'></i></a>";
                }
                ?>
            </div>
        </div>
        <div class="search-wrapper" id="searchWrapper">
            <input type="text" placeholder="Search products..." class="search-input" id="searchInput">
            <button class="search-btn" onclick="toggleSearch()"><i class="fas fa-search"></i></button>
        </div>
        <div class="location-picker" onclick="openModal('locationModal')">
            <i class="fas fa-map-marker-alt"></i>
            <div class="loc-text">
                <small>Pickup / Delivery</small>
                <span id="headerLocationName"><?= htmlspecialchars($current_location_name) ?></span>
            </div>
        </div>
        <div class="user-actions">
            <?php if (!empty($_SESSION['user_id'])): ?>
                <a href="/supermarket_project/pages/account.php" class="btn-signin desktop-only">
                    <?= htmlspecialchars($_SESSION['user_name'] ?: 'My Account') ?>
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
