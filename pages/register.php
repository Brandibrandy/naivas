<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../includes/db_connect.php';
require_once __DIR__ . '/../includes/notifications.php';

$error = '';
$first_name = '';
$last_name = '';
$phone = '';
$email = '';

if (!empty($_SESSION['user_id'])) {
    header('Location: /supermarket_project/pages/account.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $first_name = trim($_POST['first_name'] ?? '');
    $last_name = trim($_POST['last_name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    if ($first_name === '' || $last_name === '' || $email === '' || $password === '') {
        $error = 'Please complete all required fields.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } elseif (strlen($password) < 8) {
        $error = 'Password must be at least 8 characters.';
    } elseif ($password !== $confirm_password) {
        $error = 'Passwords do not match.';
    } else {
        $check = $pdo->prepare('SELECT id FROM users WHERE email = ?');
        $check->execute([$email]);

        if ($check->fetch()) {
            $error = 'An account with this email already exists.';
        } else {
            $full_name = $first_name . ' ' . $last_name;
            $password_hash = password_hash($password, PASSWORD_DEFAULT);
            $insert = $pdo->prepare(
                'INSERT INTO users (full_name, email, password_hash, phone) VALUES (?, ?, ?, ?)'
            );
            try {
                $insert->execute([$full_name, $email, $password_hash, $phone ?: null]);
            } catch (PDOException $e) {
                if ($e->getCode() !== '23000') {
                    throw $e;
                }
                $error = 'An account with this email already exists.';
            }

            if ($error === '') {
                session_regenerate_id(true);
                $_SESSION['user_id'] = (int) $pdo->lastInsertId();
                $_SESSION['user_name'] = $full_name;
                $_SESSION['user_email'] = $email;
                set_flash_notification('success', 'Your account has been created successfully. Welcome to Naivas!');
                header('Location: /supermarket_project/pages/account.php');
                exit;
            }
        }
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
    <title>Create Account | Naivas Online</title>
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

    <section class="auth-panel register-panel">
        <div class="auth-card register-card">
            <a href="/supermarket_project/index.php" class="auth-logo">
                <img src="/supermarket_project/assets/img/Naivas Saves You Money Logo.png" alt="Naivas">
            </a>
            <h1>Create Account</h1>
            <p class="auth-subtitle">Create your account to start shopping with Naivas.</p>

            <form method="post" action="" class="auth-form register-form" autocomplete="on">
                <div class="name-row">
                    <div>
                        <label for="first_name">First Name</label>
                        <input id="first_name" name="first_name" type="text" value="<?= htmlspecialchars($first_name) ?>" placeholder="First Name" required autocomplete="given-name">
                    </div>
                    <div>
                        <label for="last_name">Last Name</label>
                        <input id="last_name" name="last_name" type="text" value="<?= htmlspecialchars($last_name) ?>" placeholder="Last Name" required autocomplete="family-name">
                    </div>
                </div>

                <label for="phone">Phone Number</label>
                <div class="phone-field">
                    <span>+254</span>
                    <input id="phone" name="phone" type="tel" value="<?= htmlspecialchars($phone) ?>" placeholder="e.g. 712345678" autocomplete="tel">
                </div>

                <label for="email">Email</label>
                <input id="email" name="email" type="email" value="<?= htmlspecialchars($email) ?>" placeholder="Email" required autocomplete="email">

                <label for="password">Password</label>
                <div class="password-field">
                    <input id="password" name="password" type="password" placeholder="Your password" required minlength="8" autocomplete="new-password">
                    <button type="button" class="password-toggle" aria-label="Show password" onclick="togglePassword(this, 'password')"><i class="fa-regular fa-eye"></i></button>
                </div>

                <label for="confirm_password">Confirm Password</label>
                <div class="password-field">
                    <input id="confirm_password" name="confirm_password" type="password" placeholder="Confirm your password" required minlength="8" autocomplete="new-password">
                    <button type="button" class="password-toggle" aria-label="Show password" onclick="togglePassword(this, 'confirm_password')"><i class="fa-regular fa-eye"></i></button>
                </div>

                <label class="auth-checkbox">
                    <input type="checkbox" required>
                    <span>I agree to receive updates, offers, and promotional messages</span>
                </label>
                <p class="register-consent">By registering, I agree to the <a href="#">Terms and Conditions</a></p>

                <button class="auth-primary" type="submit">Continue</button>
            </form>
            <a class="auth-back" href="/supermarket_project/pages/login.php">Back to login</a>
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