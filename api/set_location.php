<?php
session_start();
if(isset($_POST['location_id'])) {
    require_once __DIR__ . '/../includes/db_connect.php';

    $location_id = filter_var($_POST['location_id'], FILTER_VALIDATE_INT);
    if ($location_id) {
        $stmt = $pdo->prepare("SELECT name FROM locations WHERE id = ? AND is_active = 1");
        $stmt->execute([$location_id]);
        $location = $stmt->fetch();

        if ($location) {
            $_SESSION['location_id'] = $location_id;
            $_SESSION['location_name'] = $location['name'];
            header('Content-Type: application/json');
            echo json_encode(['success' => true, 'name' => $location['name']]);
            exit;
        }
    }
}
header('Content-Type: application/json');
echo json_encode(['success' => false]);
?>
