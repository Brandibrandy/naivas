<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (empty($_SESSION['user_id'])) {
    header('Location: /supermarket_project/pages/login.php');
    exit;
}

require_once __DIR__ . '/../includes/db_connect.php';

$stmt = $pdo->prepare('SELECT id, full_name, email, phone, created_at FROM users WHERE id = ?');
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();

if (!$user) {
    $_SESSION = [];
    session_regenerate_id(true);
    require_once __DIR__ . '/../includes/notifications.php';
    set_flash_notification('error', 'Your account could not be found. Please sign in again.');
    header('Location: /supermarket_project/pages/login.php');
    exit;
}

include __DIR__ . '/../includes/header.php';
?>
<main class="account-page">
    <section class="account-card">
        <div>
            <small>Welcome back</small>
            <h1><?= htmlspecialchars($user['full_name'] ?? $_SESSION['user_name']) ?></h1>
        </div>
        <dl>
            <dt>Email</dt>
            <dd><?= htmlspecialchars($user['email'] ?? '') ?></dd>
            <dt>Phone</dt>
            <dd><?= htmlspecialchars($user['phone'] ?: 'Not provided') ?></dd>
            <dt>Member since</dt>
            <dd><?= date('d M Y', strtotime($user['created_at'])) ?></dd>
        </dl>
        <a class="account-logout" href="/supermarket_project/api/logout.php">Log out</a>
    </section>
</main>
<script src="/supermarket_project/assets/js/main.js"></script>
<script src="/supermarket_project/assets/js/cart.js?v=<?= filemtime(__DIR__ . '/../assets/js/cart.js') ?>"></script>
<?php include __DIR__ . '/../includes/footer.php'; ?>
</body>
</html>