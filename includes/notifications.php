<?php
function set_flash_notification($type, $message)
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    $_SESSION['flash_notification'] = [
        'type' => $type === 'success' ? 'success' : 'error',
        'message' => (string) $message,
    ];
}

function render_flash_notification()
{
    if (empty($_SESSION['flash_notification'])) {
        return;
    }

    $notification = $_SESSION['flash_notification'];
    unset($_SESSION['flash_notification']);
    $type = $notification['type'] === 'success' ? 'success' : 'error';
    $message = htmlspecialchars($notification['message'], ENT_QUOTES, 'UTF-8');
    $icon = $type === 'success' ? 'fa-circle-check' : 'fa-circle-exclamation';
    $label = $type === 'success' ? 'Success' : 'Error';
    ?>
    <div class="notification-stack">
        <div class="toast-notification toast-<?= $type ?>" role="<?= $type === 'success' ? 'status' : 'alert' ?>" aria-live="<?= $type === 'success' ? 'polite' : 'assertive' ?>" data-duration="4000">
            <i class="fas <?= $icon ?>" aria-hidden="true"></i>
            <div class="toast-copy">
                <strong><?= $label ?></strong>
                <span><?= $message ?></span>
            </div>
            <button type="button" class="toast-close" aria-label="Close notification">&times;</button>
            <span class="toast-progress" aria-hidden="true"></span>
        </div>
    </div>
    <?php
}
