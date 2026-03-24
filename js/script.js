// Campus Bridge - Main JavaScript

// Initialize tooltips and popovers if needed
document.addEventListener('DOMContentLoaded', function() {
    // Auto-hide alerts after 5 seconds
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
        setTimeout(() => {
            const bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        }, 5000);
    });
});

// Confirm before deleting records
function confirmDelete(itemName) {
    return confirm('Are you sure you want to delete ' + itemName + '?');
}
