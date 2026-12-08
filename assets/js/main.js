// assets/js/main.js
function toggleSearch() {
    document.getElementById('searchWrapper').classList.toggle('active');
    if(document.getElementById('searchWrapper').classList.contains('active')) {
        document.getElementById('searchInput').focus();
    }
}

function openModal(id) {
    if(id === 'cartDrawer') {
        document.getElementById(id).classList.add('open');
        if (typeof refreshCart === 'function') {
            refreshCart(true).catch(() => {});
        }
    } else {
        document.getElementById(id).style.display = 'block';
    }
}

function closeModal(id) {
    if(id === 'cartDrawer') {
        document.getElementById(id).classList.remove('open');
    } else {
        document.getElementById(id).style.display = 'none';
    }
}

function selectLocation(id, name) {
    const headerLocationName = document.getElementById('headerLocationName');
    const pickupLocationName = document.getElementById('pickupLocationName');

    fetch('/supermarket_project/api/set_location.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: `location_id=${id}`
    })
        .then(response => {
            if (!response.ok) {
                throw new Error('The location could not be saved.');
            }
            return response.json();
        })
        .then(data => {
            if (!data.success) {
                throw new Error('Please select an active supermarket location.');
            }
            if (headerLocationName) {
                headerLocationName.innerText = data.name;
            }
            if (pickupLocationName) {
                pickupLocationName.innerText = data.name;
            }
            closeModal('locationModal');
            showNotification(`${data.name} selected for pickup and delivery.`, 'success');
        })
        .catch(error => {
            showNotification(error.message || 'The location could not be saved. Please try again.', 'error');
        });
}
