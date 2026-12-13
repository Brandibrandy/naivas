<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../includes/db_connect.php';
require_once __DIR__ . '/../includes/notifications.php';

$error = '';
$email = '';

if (!empty($_SESSION['user_id'])) {
    header('Location: /supermarket_project/pages/account.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || $password === '') {
        $error = 'Please enter a valid email and password.';
    } else {
        $stmt = $pdo->prepare('SELECT id, full_name, email, password_hash FROM users WHERE email = ?');
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = (int) $user['id'];
            $_SESSION['user_name'] = $user['full_name'];
            $_SESSION['user_email'] = $user['email'];
            set_flash_notification('success', 'You are now signed in. Welcome back!');
            header('Location: /supermarket_project/pages/account.php');
            exit;
        }

        $error = 'Incorrect email or password.';
    }
}
if ($error !== '') {
    set_flash_notification('error', $error);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Naivas Online</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="/supermarket_project/assets/css/style.css">
    <script defer src="/supermarket_project/assets/js/notifications.js"></script>
</head>
<body class="auth-body">
<?php render_flash_notification(); ?>
<main class="auth-layout">
    <section class="auth-art" aria-hidden="true">
        <div class="auth-pattern"></div>
        <div class="grocery-bag bag-left"><span>naivas</span></div>
        <div class="grocery-bag bag-right"><span>naivas</span></div>
    </section>

    <section class="auth-panel">
        <div class="auth-card">
            <a href="/supermarket_project/index.php" class="auth-logo">
                <img src="/supermarket_project/assets/img/Naivas Saves You Money Logo.png" alt="Naivas">
            </a>
            <h1>Shop Smarter. <span>Save More.</span></h1>
            <p class="auth-subtitle">Sign in or create an account.</p>

            <form method="post" action="" class="auth-form" autocomplete="on">
                <label for="email">Email Address</label>
                <input id="email" name="email" type="email" value="<?= htmlspecialchars($email) ?>" placeholder="Enter your email" required autocomplete="email">

                <label for="password">Password</label>
                <div class="password-field">
                    <input id="password" name="password" type="password" placeholder="Enter your password" required autocomplete="current-password">
                    <button type="button" class="password-toggle" aria-label="Show password" onclick="togglePassword(this, 'password')">
                        <i class="fa-regular fa-eye"></i>
                    </button>
                </div>

                <button class="auth-primary" type="submit">Log in</button>
            </form>

            <div class="auth-divider"><span>or</span></div>
            <button class="google-login" type="button" aria-label="Continue with Google">
                <span class="google-g">G</span>
            </button>

            <p class="auth-switch">Don't have an account? <a href="/supermarket_project/pages/register.php">Sign Up</a></p>
            <p class="auth-terms">By continuing, you agree to Naivas' <a href="#">Terms and Conditions</a><br>and <a href="#">Privacy Policy</a>.</p>
        </div>

        <footer class="auth-footer">
            <span>&copy; <?= date('Y') ?> Naivas</span>
            <div><a href="#">Privacy Policy</a><a href="#">Support</a></div>
        </footer>
    </section>
</main>
<script>
function togglePassword(button, inputId) {
    const input = document.getElementById(inputId);
    const icon = button.querySelector('i');
    const show = input.type === 'password';
    input.type = show ? 'text' : 'password';
    button.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
    icon.className = show ? 'fa-regular fa-eye-slash' : 'fa-regular fa-eye';
}
</script>
<?php include __DIR__ . '/../includes/back_to_top.php'; ?>
</body>
</html>
