/**
 * profile.js
 * Handles data loading and form submission for the Staff Profile page.
 * NOTE: This currently uses mock data and simulates API calls for updating.
 */

// --- MOCK DATA ---
const mockUserProfile = {
    staffId: 'S-73452',
    fullName: 'Aris Thorne',
    email: 'aris.thorne@cybercorp.com',
    role: 'Senior Security Analyst',
    phoneNumber: '+1 (555) 123-4567',
    joinDate: '2024-03-15',
    bio: 'Specializing in complex threat analysis and penetration testing. Focused on securing high-level corporate infrastructure and mitigating zero-day exploits.',
    isDarkMode: true
};

/**
 * Renders the mock user profile data into the form fields and display elements.
 */
function loadProfileData() {
    // Simulate a network delay
    setTimeout(() => {
        const profile = mockUserProfile;

        // Display fields
        document.getElementById('profile-name').textContent = profile.fullName;
        document.getElementById('profile-role').textContent = profile.role;
        document.getElementById('profile-id').textContent = profile.staffId;
        document.getElementById('profile-join-date').textContent = profile.joinDate;

        // Form fields (editable)
        document.getElementById('full-name').value = profile.fullName;
        document.getElementById('email-address').value = profile.email;
        document.getElementById('phone-number').value = profile.phoneNumber;
        document.getElementById('bio').value = profile.bio;

        // Theme toggle initialization (if element exists)
        const themeToggle = document.getElementById('theme-toggle');
        if (themeToggle) {
            themeToggle.checked = profile.isDarkMode;
            document.documentElement.classList.toggle('dark', profile.isDarkMode);
        }

        console.log('Mock profile data loaded.');
        displayMessage('Profile data successfully loaded.', 'success');

    }, 500);
}

/**
 * Displays a custom message box instead of using alert().
 * @param {string} message - The message content.
 * @param {string} type - 'success', 'error', or 'info'.
 */
function displayMessage(message, type) {
    const container = document.getElementById('message-container');
    if (!container) return;

    // Determine color class based on type
    let colorClass = 'bg-gray-700 text-white'; // Default
    if (type === 'success') colorClass = 'bg-emerald-600 text-white';
    if (type === 'error') colorClass = 'bg-red-600 text-white';
    if (type === 'info') colorClass = 'bg-primary text-gray-900';

    const messageBox = document.createElement('div');
    messageBox.className = `p-3 rounded-md shadow-lg mb-4 ${colorClass} transition-all duration-300 transform translate-y-0 opacity-100`;
    messageBox.innerHTML = `
        <div class="flex items-center">
            <span class="material-icons mr-2 text-xl">${type === 'success' ? 'check_circle' : (type === 'error' ? 'error' : 'info')}</span>
            <span>${message}</span>
        </div>
    `;

    container.appendChild(messageBox);

    // Auto-remove the message after a few seconds
    setTimeout(() => {
        messageBox.classList.add('opacity-0', 'translate-y-2');
        messageBox.addEventListener('transitionend', () => messageBox.remove());
    }, 4000);
}


/**
 * Handles the submission of the profile update form.
 * @param {Event} event - The form submission event.
 */
function handleProfileUpdate(event) {
    event.preventDefault(); // Prevent default form submission

    const updateButton = document.getElementById('update-profile-button');
    const originalText = updateButton.innerHTML;

    // Change button state to loading
    updateButton.disabled = true;
    updateButton.innerHTML = `<span class="material-icons animate-spin mr-2">loop</span> Updating...`;

    // 1. Collect Data
    const formData = new FormData(event.target);
    const updatedData = Object.fromEntries(formData.entries());

    // Get the new theme state
    updatedData.isDarkMode = document.getElementById('theme-toggle').checked;

    console.log('Attempting to update profile with data:', updatedData);

    // 2. Simulate API Call (PUT request)
    setTimeout(() => {
        // Mock successful update
        console.log('Profile update successful!');
        displayMessage('Profile successfully updated. Changes will reflect shortly.', 'success');

        // Restore button state
        updateButton.disabled = false;
        updateButton.innerHTML = originalText;
        updateButton.classList.add('animate-pulse');
        setTimeout(() => updateButton.classList.remove('animate-pulse'), 1000);

        // Optional: Re-render the data to show it's updated (though in a real app,
        // you'd typically refetch or update the local state)
        // For mock purposes, we'll just log
        mockUserProfile.fullName = updatedData['full-name'];
        document.getElementById('profile-name').textContent = updatedData['full-name'];

    }, 1500); // 1.5 second delay to simulate network latency
}

/**
 * Toggles the visibility of the user profile dropdown menu.
 * @param {Event} event - The click event.
 */
function toggleProfileDropdown(event) {
    event.stopPropagation();
    const dropdown = document.getElementById('profile-dropdown');
    const arrow = document.getElementById('profile-arrow');

    const isVisible = dropdown.classList.contains('opacity-100');

    if (isVisible) {
        dropdown.classList.remove('opacity-100', 'scale-100', 'pointer-events-auto');
        dropdown.classList.add('opacity-0', 'scale-95', 'pointer-events-none');
        arrow.classList.remove('rotate-180');
    } else {
        dropdown.classList.remove('opacity-0', 'scale-95', 'pointer-events-none');
        dropdown.classList.add('opacity-100', 'scale-100', 'pointer-events-auto');
        arrow.classList.add('rotate-180');
    }
}

/**
 * Handles toggling between light and dark themes.
 */
function toggleTheme() {
    const isDarkMode = document.getElementById('theme-toggle').checked;
    document.documentElement.classList.toggle('dark', isDarkMode);
    // In a real application, you'd save this preference to localStorage or a database
    console.log('Theme toggled. Dark Mode:', isDarkMode);
}

// --- INITIALIZATION ---

window.onload = function() {
    // Load the mock profile data when the page loads
    loadProfileData();

    // Attach the update handler to the form
    const profileForm = document.getElementById('profile-form');
    if (profileForm) {
        profileForm.addEventListener('submit', handleProfileUpdate);
    }

    // Attach the theme toggle handler
    const themeToggle = document.getElementById('theme-toggle');
    if (themeToggle) {
        themeToggle.addEventListener('change', toggleTheme);
    }

    // Global listener to close the dropdown when clicking outside
    document.addEventListener('click', function(event) {
        const dropdown = document.getElementById('profile-dropdown');
        const arrow = document.getElementById('profile-arrow');
        const button = document.getElementById('profile-icon-button');

        // Check if the dropdown exists and the click target is outside both the dropdown and the button
        if (dropdown && !dropdown.contains(event.target) && !button.contains(event.target)) {
            dropdown.classList.remove('opacity-100', 'scale-100', 'pointer-events-auto');
            dropdown.classList.add('opacity-0', 'scale-95', 'pointer-events-none');
            arrow.classList.remove('rotate-180');
        }
    });

    // Ensure toggleProfileDropdown is globally accessible via HTML attribute
    window.toggleProfileDropdown = toggleProfileDropdown;
};

// Expose functions if they are needed elsewhere (e.g., for direct HTML calls)
window.loadProfileData = loadProfileData;
window.handleProfileUpdate = handleProfileUpdate;
window.displayMessage = displayMessage;
window.toggleTheme = toggleTheme;
