// assets/js/header-banner.js
document.addEventListener('DOMContentLoaded', () => {
    const announcement = document.getElementById('deliveryAnnouncement');
    const closeButton = document.getElementById('closeDeliveryAnnouncement');

    if (!announcement || !closeButton) {
        return;
    }

    closeButton.addEventListener('click', () => {
        announcement.hidden = true;
    });
});
