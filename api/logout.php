<?php
session_start();
$_SESSION = [];
session_regenerate_id(true);
require_once __DIR__ . '/../includes/notifications.php';
set_flash_notification('success', 'You have been signed out safely.');
header('Location: /supermarket_project/pages/login.php');
exit;
