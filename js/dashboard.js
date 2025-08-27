// Function to handle training registration
document.querySelectorAll('.register-btn').forEach(button => {
    button.addEventListener('click', () => {
        alert('Training registration functionality will be implemented here.');
    });
});

// Function to load notifications dynamically
function loadNotifications() {
    const notificationList = document.querySelector('.notification-list');
    // Simulated notifications (replace with actual data from the server)
    const notifications = [
        "New job posting: Software Developer at Tech Innovators Inc.",
        "Interview scheduled for Application ID: 300 on 2025-07-01.",
        "Training session 'Machine Learning for Beginners' starts on 2025-01-05."
    ];

    notifications.forEach(notification => {
        const notificationItem = document.createElement('p');
        notificationItem.textContent = notification;
        notificationList.appendChild(notificationItem);
    });
}

// Load notifications when the page loads
window.onload = loadNotifications;