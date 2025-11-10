// --- Data Source ---
// The data source is expected to be a global variable (PHP_CLIENT_DATA) injected from clients.php.

/**
 * Renders the client table rows based on the provided list of clients.
 * @param {Object} clients An object of client objects, keyed by client ID.
 */
function renderClients(clients) {
    const tableBody = document.getElementById('client-table-body');
    if (!tableBody) return;

    let html = '';
    const clientIds = Object.keys(clients);

    if (clientIds.length === 0) {
        // Correct colspan for 6 columns
        html = `<tr><td colspan="6" class="p-4 text-center text-secondary">No clients found matching your search.</td></tr>`;
    } else {
        clientIds.forEach((clientId, index) => {
            const client = clients[clientId];
            const isLastRow = index === clientIds.length - 1;
            const borderClass = isLastRow ? '' : 'border-b border-border-color/30';

            html += `
                <tr class="${borderClass} hover:bg-bg-light/50">
                    <td class="p-4">${clientId}</td>
                    <td class="p-4">${client.name}</td>
                    <td class="p-4">${client.email}</td>
                    <td class="p-4">${client.phone}</td>
                    <td class="p-4">${client.totalBookings}</td>
                    <td class="p-4">
                        <button 
                            class="secondary-button !py-1 !px-3 !rounded-lg text-xs font-semibold" 
                            onclick="openDetailsModal('${clientId}')"
                        >
                            See More
                        </button>
                    </td>
                </tr>
            `;
        });
    }
    tableBody.innerHTML = html;
}

/**
 * Handles real-time filtering of the client list based on search input.
 */
function filterClients() {
    // Ensure PHP_CLIENT_DATA is available
    if (typeof PHP_CLIENT_DATA === 'undefined') {
        console.error("PHP_CLIENT_DATA is missing for filtering.");
        renderClients({}); // Clear table if data is missing
        return;
    }

    const searchTerm = document.getElementById('client-search-input').value.toLowerCase();
    const filteredClients = {};

    // Use the PHP-injected global data source
    for (const id in PHP_CLIENT_DATA) {
        const client = PHP_CLIENT_DATA[id];
        // Search by name, email, or client ID
        if (client.name.toLowerCase().includes(searchTerm) || 
            client.email.toLowerCase().includes(searchTerm) ||
            id.toLowerCase().includes(searchTerm)) 
        {
            filteredClients[id] = client;
        }
    }

    renderClients(filteredClients);
}

// Attach the filter function to the search input and perform initial render
document.addEventListener('DOMContentLoaded', () => {
    const searchInput = document.getElementById('client-search-input');
    if (searchInput) {
        // *** FIX: Changed 'keyup' to 'input' for reliable real-time searching ***
        searchInput.addEventListener('input', filterClients);
    }
    
    // Initial render of the full client list using PHP-injected data
    if (typeof PHP_CLIENT_DATA !== 'undefined') {
        renderClients(PHP_CLIENT_DATA);
    } else {
        console.error("PHP_CLIENT_DATA is not defined. Initial render failed.");
    }
});


/**
 * Opens the client details modal and populates it with data for the given client ID.
 * @param {string} clientId The ID of the client to display.
 */
function openDetailsModal(clientId) {
    // Use the PHP-injected global data source
    if (typeof PHP_CLIENT_DATA === 'undefined') {
        console.error("PHP_CLIENT_DATA is missing for modal details.");
        return;
    }

    const client = PHP_CLIENT_DATA[clientId];
    const modal = document.getElementById('clientDetailsModal');
    const modalContent = document.getElementById('modalContent');
    const modalTitle = document.getElementById('modalTitle');

    if (!client) {
        modalContent.innerHTML = '<p class="text-red-400">Client data not found.</p>';
        modalTitle.textContent = 'Error';
    } else {
        modalTitle.textContent = `${client.name}'s Details`;
        
        // Determine status text color based on client status
        let statusColor = 'text-white';
        if (client.status === 'Newly Booked') {
            statusColor = 'text-warning'; // yellow-400 from tailwind.config
        } else if (client.status === 'On Process') {
            statusColor = 'text-primary'; // Using primary for a blueish glow
        } else if (client.status === 'Complete') {
            statusColor = 'text-success'; // green-400 from tailwind.config
        }
        
        // Populate modal content with client details
        modalContent.innerHTML = `
            <div class="grid grid-cols-2 gap-y-3 gap-x-4 text-sm">
                <div class="col-span-2 md:col-span-1"><strong class="text-secondary">Name:</strong> <span class="text-text-main">${client.name}</span></div>
                <div class="col-span-2 md:col-span-1"><strong class="text-secondary">Status:</strong> <span class="${statusColor}">${client.status}</span></div>
                <div class="col-span-2 md:col-span-1"><strong class="text-secondary">Email:</strong> <span class="text-primary break-all">${client.email}</span></div>
                <div class="col-span-2 md:col-span-1"><strong class="text-secondary">Phone:</strong> <span class="text-text-main">${client.phone}</span></div>
                <div class="col-span-2 md:col-span-1"><strong class="text-secondary">Car Name:</strong> <span class="text-text-main">${client.carName}</span></div>
                <div class="col-span-2 md:col-span-1"><strong class="text-secondary">Car Number:</strong> <span class="text-text-main">${client.carNumber}</span></div>
                <div class="col-span-2"><strong class="text-secondary">Service Plan:</strong> <span class="text-text-main">${client.plan}</span></div>
            </div>
            <div class="pt-4 border-t border-border-color mt-4">
                <strong class="text-secondary block mb-1">Internal Notes:</strong>
                <p class="text-text-main bg-bg-main p-3 rounded-md">${client.notes}</p>
            </div>
        `;
    }

    // Show modal with animation
    modal.classList.remove('hidden');
    modal.style.display = 'flex'; // Ensure flex layout for centering
    setTimeout(() => {
        modal.classList.remove('opacity-0');
        modal.querySelector('.card').classList.remove('scale-90');
    }, 10);
}

/**
 * Closes the client details modal with an animation.
 * @param {Event} event The click event.
 * @param {boolean} isBackgroundClick Optional: Flag to check if the click was on the modal background.
 */
function closeDetailsModal(event, isBackgroundClick = false) {
    const modal = document.getElementById('clientDetailsModal');
    
    // Check if the click occurred directly on the modal background for the onclick handler
    if (isBackgroundClick && event.target.id !== 'clientDetailsModal') {
        return;
    }

    // Check if the modal is currently visible before attempting to hide
    if (!modal.classList.contains('hidden')) {
        modal.classList.add('opacity-0');
        modal.querySelector('.card').classList.add('scale-90');
        
        // Hide completely after transition
        setTimeout(() => {
            modal.classList.add('hidden');
            modal.style.display = 'none'; // Hide element completely
        }, 300);
    }
}

/**
 * Toggles the visibility of the profile dropdown menu.
 * @param {Event} event The click event used to stop propagation.
 */
function toggleProfileDropdown(event) {
    event.stopPropagation();
    const dropdown = document.getElementById('profile-dropdown');
    const arrow = document.getElementById('profile-arrow');
    
    const isVisible = dropdown.classList.contains('opacity-100');
    
    if (isVisible) {
        // Hide dropdown
        dropdown.classList.remove('opacity-100', 'scale-100', 'pointer-events-auto');
        dropdown.classList.add('opacity-0', 'scale-95', 'pointer-events-none');
        arrow.classList.remove('rotate-180');
    } else {
        // Show dropdown
        dropdown.classList.remove('opacity-0', 'scale-95', 'pointer-events-none');
        dropdown.classList.add('opacity-100', 'scale-100', 'pointer-events-auto');
        arrow.classList.add('rotate-180');
    }
}

// Global event listener to close the profile dropdown when clicking outside of it
document.addEventListener('click', function(event) {
    const dropdown = document.getElementById('profile-dropdown');
    const arrow = document.getElementById('profile-arrow');
    const button = document.getElementById('profile-icon-button');

    if (dropdown && button && !dropdown.contains(event.target) && !button.contains(event.target)) {
        // Ensure dropdown is visible before attempting to hide it
        if (dropdown.classList.contains('opacity-100')) {
            dropdown.classList.remove('opacity-100', 'scale-100', 'pointer-events-auto');
            dropdown.classList.add('opacity-0', 'scale-95', 'pointer-events-none');
            arrow.classList.remove('rotate-180');
        }
    }
});