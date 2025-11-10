/**
 * Global JavaScript logic for handling the reusable Settings Modal.
 * This script controls the display state of the modal element with id 'settingsModal'.
 */

// --- MOCK USER STATE ---
// This acts as a simple in-memory store for settings applied via the modal.
const mockModalUserProfile = {
    fullName: 'Staff User',
    email: 'staff@portal.com',
    phone: '555-123-4567',
    // Mock URL for the avatar, uses a placeholder service
    profilePictureUrl: 'https://placehold.co/100x100/1e293b/a8a29e?text=ST',
    // Check the current global state of the theme
    isDarkMode: document.documentElement.classList.contains('dark')
};

/**
 * Loads the current mock user data into the modal form fields.
 */
function loadModalData() {
    // Profile Picture
    const preview = document.getElementById('profile-image-preview');
    if (preview) {
        preview.src = mockModalUserProfile.profilePictureUrl;
    }
    
    // Profile Information
    document.getElementById('full_name').value = mockModalUserProfile.fullName;
    document.getElementById('email').value = mockModalUserProfile.email; // Disabled/Readonly
    document.getElementById('phone').value = mockModalUserProfile.phone;
    
    // Theme Toggle
    const themeToggle = document.getElementById('theme-toggle-modal');
    if (themeToggle) {
        themeToggle.checked = mockModalUserProfile.isDarkMode;
    }
}

/**
 * Toggles the theme inside the modal and applies it globally.
 */
function toggleModalTheme() {
    const isChecked = document.getElementById('theme-toggle-modal').checked;
    const root = document.documentElement;

    if (isChecked) {
        root.classList.add('dark');
        mockModalUserProfile.isDarkMode = true;
    } else {
        root.classList.remove('dark');
        mockModalUserProfile.isDarkMode = false;
    }
}

/**
 * Opens the settings modal with transition effects.
 */
function openSettingsModal() {
    const modal = document.getElementById('settingsModal');
    const card = modal.querySelector('.card');

    loadModalData();
    
    // FIX: This section is correct for enabling interactivity.
    // Ensure pointer-events-none is removed and pointer-events-auto is added immediately.
    modal.classList.remove('pointer-events-none', 'opacity-0'); 
    modal.classList.add('pointer-events-auto', 'opacity-100');
    
    // Apply scale transition to the card
    card.classList.remove('scale-90');
    card.classList.add('scale-100');
    
    // Prevent background scrolling
    document.body.classList.add('overflow-hidden');
}

/**
 * Closes the settings modal with transition effects.
 * @param {Event} event - The click event.
 * @param {boolean} isBackdropClick - True if the click was on the backdrop.
 */
function closeSettingsModal(event, isBackdropClick = false) {
    // Only close if it's a backdrop click or a close button click
    if (event.currentTarget.id === 'settingsModal' || !isBackdropClick) {
        const modal = document.getElementById('settingsModal');
        const card = modal.querySelector('.card');
        
        // Start transition by reversing classes
        modal.classList.remove('opacity-100');
        modal.classList.add('opacity-0');
        card.classList.remove('scale-100');
        card.classList.add('scale-90');

        // Re-enable background scrolling immediately
        document.body.classList.remove('overflow-hidden');
        
        // Wait for transition to finish (300ms) before making it non-interactive
        setTimeout(() => {
            modal.classList.remove('pointer-events-auto');
            modal.classList.add('pointer-events-none');
        }, 300); 
    }
}

/**
 * Utility function to update the image preview on file selection.
 */
function updateImagePreview(event) {
    const file = event.target.files[0];
    const preview = document.getElementById('profile-image-preview');
    
    if (file && preview) {
        const reader = new FileReader();
        reader.onload = function(e) {
            preview.src = e.target.result;
            // Update mock user profile URL to the new base64 image (for demo persistence)
            mockModalUserProfile.profilePictureUrl = e.target.result;
        }
        reader.readAsDataURL(file);
    }
}

/**
 * Mock function for handling form submissions (Update Profile)
 * RENAMED TO AVOID CONFLICT WITH profile.js
 */
function handleModalProfileUpdate(event) {
    event.preventDefault();
    console.log("Profile update initiated.");

    // Update mock profile state
    mockModalUserProfile.fullName = document.getElementById('full_name').value;
    mockModalUserProfile.phone = document.getElementById('phone').value;

    // Simulate API call delay
    setTimeout(() => {
        const statusMessage = document.getElementById('profile-status-message');
        statusMessage.textContent = 'Profile updated successfully!';
        statusMessage.classList.remove('text-danger', 'hidden');
        statusMessage.classList.add('text-success');

        // Reset message after a few seconds
        setTimeout(() => {
            statusMessage.textContent = '';
            statusMessage.classList.add('hidden');
        }, 3000);
    }, 1500);
}

/**
 * Mock function for handling form submissions (Change Password)
 */
function handleChangePassword(event) {
    event.preventDefault();
    console.log("Password change initiated.");
    // In a real app, you would validate fields here (e.g., matching new passwords)

    // Simulate API call delay
    setTimeout(() => {
        const statusMessage = document.getElementById('password-status-message');
        statusMessage.textContent = 'Password changed successfully!';
        statusMessage.classList.remove('text-danger', 'hidden');
        statusMessage.classList.add('text-success');
        
        // Clear fields (in a real app, you'd check success/fail first)
        document.getElementById('current_password').value = '';
        document.getElementById('new_password').value = '';
        document.getElementById('confirm_password').value = '';

        // Reset message after a few seconds
        setTimeout(() => {
            statusMessage.textContent = '';
            statusMessage.classList.add('hidden');
        }, 3000);
    }, 1000);
}

// Expose functions globally for the HTML to access
window.openSettingsModal = openSettingsModal;
window.closeSettingsModal = closeSettingsModal;
window.handleModalProfileUpdate = handleModalProfileUpdate; // EXPOSED RENAMED FUNCTION
window.handleChangePassword = handleChangePassword;
window.updateImagePreview = updateImagePreview;
window.toggleModalTheme = toggleModalTheme; // Expose the theme toggle for the modal