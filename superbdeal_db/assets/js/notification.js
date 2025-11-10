/**
 * Helper to close the notification dropdown.
 * Defined globally so dashboard.php can call it for mutual exclusivity.
 */
function closeNotificationDropdown() {
    const dropdown = document.getElementById('notification-dropdown');
    const notificationCount = document.getElementById('notification-count');

    if (dropdown && dropdown.classList.contains('opacity-100')) {
        // Hide dropdown
        dropdown.classList.add('opacity-0', 'scale-95', 'pointer-events-none');
        dropdown.classList.remove('opacity-100', 'scale-100', 'pointer-events-auto');
        
        // Re-show the notification count/badge
        if (notificationCount) {
             // In a real application, you would only show the count if unread > 0
             notificationCount.classList.remove('hidden');
        }
    }
}

/**
 * Toggles the visibility of the notification dropdown menu.
 * @param {Event} event The click event object.
 */
function toggleNotificationDropdown(event) {
    event.stopPropagation();
    
    // Attempt to close the profile dropdown first for mutual exclusivity
    // closeProfileDropdown is defined in dashboard.php's inline script.
    if (typeof closeProfileDropdown === 'function') {
        closeProfileDropdown(); 
    }
    
    const dropdown = document.getElementById('notification-dropdown');
    
    // Check if it's currently hidden
    if (dropdown.classList.contains('opacity-0')) {
        // Show dropdown
        dropdown.classList.remove('opacity-0', 'scale-95', 'pointer-events-none');
        dropdown.classList.add('opacity-100', 'scale-100', 'pointer-events-auto');
        
        // Hide the notification count/badge when opening
        const notificationCount = document.getElementById('notification-count');
        if (notificationCount) {
             notificationCount.classList.add('hidden');
        }

    } else {
        // Hide dropdown using the common closing function
        closeNotificationDropdown();
    }
}

/**
 * Closes the notification dropdown when clicking outside of it.
 */
document.addEventListener('click', function(event) {
    const dropdown = document.getElementById('notification-dropdown');
    const button = document.getElementById('notification-icon-button');

    // Check if the click is outside the notification button and dropdown
    if (dropdown && button && !button.contains(event.target) && !dropdown.contains(event.target)) {
        closeNotificationDropdown();
    }
});
