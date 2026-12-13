<?php
$requestedCode = filter_var($_GET['code'] ?? null, FILTER_VALIDATE_INT);
$errorPages = [
    403 => ['Forbidden', 'You do not have permission to view this page.'],
    404 => ['Page not found', 'The page you are looking for may have moved or no longer exists.'],
    500 => ['Something went wrong', 'We could not complete your request right now. Please try again shortly.'],
    503 => ['Service temporarily unavailable', 'We are having trouble connecting to the store. Please try again in a moment.'],
];
$code = isset($errorPages[$requestedCode]) ? $requestedCode : 500;
[$title, $message] = $errorPages[$code];
http_response_code($code);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($code . ' - ' . $title) ?> | Naivas Online</title>
    <link rel="stylesheet" href="/supermarket_project/assets/css/style.css">
</head>
<body class="error-body">
<main class="error-page">
    <a href="/supermarket_project/" class="error-logo">
        <img src="/supermarket_project/assets/img/Naivas Saves You Money Logo.png" alt="Naivas">
    </a>
    <span class="error-code"><?= htmlspecialchars((string) $code) ?></span>
    <h1><?= htmlspecialchars($title) ?></h1>
    <p><?= htmlspecialchars($message) ?></p>
    <a class="error-home" href="/supermarket_project/">Back to Naivas</a>
</main>
<?php include __DIR__ . '/../includes/back_to_top.php'; ?>
</body>
</html>
