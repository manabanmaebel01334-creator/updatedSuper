<?php
// Note: clients.php
// This file has been updated to use the new profile dropdown logic,
// merging "Profile" and "Settings" into one modal link.
?>
<!DOCTYPE html>
<html lang="en" class="dark">
<head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Staff Clients Dashboard</title>
<link href="../../assets/css/global.css" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;500;700&display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet"/>
<script src="https://cdn.tailwindcss.com?plugins=forms,typography"></script>
<script>
    // Minimal Tailwind config to ensure custom glow shadows are available
    tailwind.config = {
        darkMode: "class",
        theme: {
            extend: {
                colors: {
                    'primary': '#00e5ff',
                    'success': '#10b981', // green-500
                    'warning': '#f59e0b', // amber-500
                    'danger': '#ef4444',  // red-500
                },
                fontFamily: {
                    display: ['Orbitron', 'sans-serif'],
                    body: ['Roboto', 'sans-serif'],
                },
                boxShadow: {
                    // Defined here but styled in CSS using a variable for consistency
                    'glow-primary': '0 0 10px 2px rgba(0, 229, 255, 0.5)',
                    'glow-primary-hover': '0 0 15px 5px rgba(0, 229, 255, 0.7)',
                },
                borderColor: theme => ({
                    ...theme('colors'),
                    'border-color': 'rgba(0, 229, 255, 0.3)', // A subtle border color for dark mode
                }),
                backgroundColor: theme => ({
                    ...theme('colors'),
                    'bg-main': '#0a192f', // Dark blue background
                    'bg-card': '#1a2a44', // Slightly lighter blue for cards
                    'bg-light': '#2a3a54', // Lightest blue for hover/active states
                }),
                textColor: theme => ({
                    ...theme('colors'),
                    'text-main': '#c9d1d9', // Light gray/blue text
                    'primary': '#00e5ff', // Neon primary
                    'secondary': '#8899a8', // Secondary text
                })
            },
        },
        // Apply custom utility classes
        plugins: [
            function({ addComponents, theme }) {
                addComponents({
                    '.card': {
                        backgroundColor: theme('backgroundColor.bg-card'),
                        borderRadius: theme('borderRadius.xl'),
                        boxShadow: '0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -2px rgba(0, 0, 0, 0.1), 0 0 15px rgba(0, 229, 255, 0.1)',
                        border: `1px solid ${theme('borderColor.border-color')}`,
                        transition: 'all 0.3s ease-in-out',
                        '&:hover': {
                            boxShadow: theme('boxShadow.glow-primary-hover'),
                        },
                    },
                    '.sidebar-link': {
                        color: theme('textColor.text-main'),
                        '&:hover': {
                            color: theme('textColor.primary'),
                            backgroundColor: theme('backgroundColor.bg-light'),
                            borderRadius: theme('borderRadius.lg'),
                        },
                        '&.active': {
                            color: theme('textColor.primary'),
                            backgroundColor: theme('backgroundColor.bg-light'),
                            boxShadow: theme('boxShadow.glow-primary'),
                            fontWeight: theme('fontWeight.bold'),
                            borderRadius: theme('borderRadius.lg'),
                        },
                    },
                    '.primary-button': {
                        backgroundColor: theme('colors.primary'),
                        color: theme('colors.gray.900'),
                        fontWeight: theme('fontWeight.bold'),
                        padding: '0.75rem 1.5rem',
                        borderRadius: theme('borderRadius.full'),
                        transition: 'all 0.3s ease-in-out',
                        boxShadow: theme('boxShadow.glow-primary'),
                        '&:hover': {
                            boxShadow: theme('boxShadow.glow-primary-hover'),
                            backgroundColor: theme('colors.primary'),
                            transform: 'translateY(-2px)',
                        },
                        '&:active': {
                            transform: 'translateY(0)',
                        }
                    },
                    '.secondary-button': {
                        backgroundColor: 'transparent',
                        color: theme('textColor.primary'),
                        border: `1px solid ${theme('borderColor.border-color')}`,
                        padding: '0.75rem 1.5rem',
                        borderRadius: theme('borderRadius.full'),
                        transition: 'all 0.3s ease-in-out',
                        '&:hover': {
                            backgroundColor: theme('backgroundColor.bg-light'),
                            boxShadow: theme('boxShadow.glow-primary'),
                        }
                    },
                    '.table-header': {
                        padding: theme('spacing.4'),
                        fontWeight: theme('fontWeight.bold'),
                        textTransform: 'uppercase',
                        letterSpacing: theme('letterSpacing.wider'),
                        color: theme('textColor.primary'),
                        borderBottom: `2px solid ${theme('borderColor.border-color')}`,
                    }
                });
            }
        ],
    };

    /**
     * Helper to close the profile dropdown. 
     * Defined globally so notification.js can call it for mutual exclusivity.
     */
    function closeProfileDropdown() {
        const dropdown = document.getElementById('profile-dropdown');
        const arrow = document.getElementById('profile-arrow');
        if (dropdown && dropdown.classList.contains('opacity-100')) {
            dropdown.classList.remove('opacity-100', 'scale-100', 'pointer-events-auto');
            dropdown.classList.add('opacity-0', 'scale-95', 'pointer-events-none');
            if (arrow) arrow.classList.remove('rotate-180');
        }
    }

    /**
     * Toggles the visibility of the profile dropdown.
     */
    function toggleProfileDropdown(event) {
        event.stopPropagation();
        const dropdown = document.getElementById('profile-dropdown');
        const arrow = document.getElementById('profile-arrow');
        
        const isVisible = dropdown.classList.contains('opacity-100');
        
        if (isVisible) {
            // Hide
            closeProfileDropdown();
        } else {
            // Show: first close notification dropdown if it's open
            if (typeof closeNotificationDropdown === 'function') {
                closeNotificationDropdown(); 
            }
            dropdown.classList.remove('opacity-0', 'scale-95', 'pointer-events-none');
            dropdown.classList.add('opacity-100', 'scale-100', 'pointer-events-auto');
            if (arrow) arrow.classList.add('rotate-180');
        }
    }
    
    document.addEventListener('click', function(event) {
        const dropdown = document.getElementById('profile-dropdown');
        const button = document.getElementById('profile-icon-button');

        // Close profile dropdown if clicked outside its area
        if (dropdown && button && !dropdown.contains(event.target) && !button.contains(event.target)) {
            closeProfileDropdown();
        }
    });

    // Function to set the active link in the sidebar
    function setActiveLink() {
        const currentPath = window.location.pathname.split('/').pop();
        const links = document.querySelectorAll('.sidebar-link');
        const clientSubMenu = document.getElementById('client-sub-menu');
        const clientParentLink = document.getElementById('clients-parent-link');
        const clientToggleIcon = document.getElementById('client-toggle-icon');
        
        const clientGroupPages = ['clients.php', 'history.php'];
        const isActiveClientGroup = clientGroupPages.includes(currentPath);

        // 1. Manage active class for specific link
        links.forEach(link => {
            const href = link.getAttribute('href').split('/').pop();
            if (href === currentPath) {
                link.classList.add('active');
            } else {
                link.classList.remove('active');
            }
        });
        
        // 2. Manage collapse state for Clients Group
        if (clientSubMenu && clientParentLink && clientToggleIcon) {
            if (isActiveClientGroup) {
                // Ensure sub-menu is open
                clientSubMenu.classList.remove('hidden');
                clientToggleIcon.textContent = 'keyboard_arrow_down';
                // Remove active styling from the parent link itself to prioritize the child link's active style
                clientParentLink.classList.remove('active');
                clientParentLink.classList.add('bg-bg-light'); // Keep the background for the open state
            } else {
                // Ensure sub-menu is hidden if not on a client group page
                clientSubMenu.classList.add('hidden');
                clientToggleIcon.textContent = 'keyboard_arrow_right';
                clientParentLink.classList.remove('bg-bg-light');
            }
        }
    }

    // Function to toggle the client sub-menu
    function toggleClientSubMenu(event) {
        event.preventDefault(); // Stop navigation for the parent link
        const subMenu = document.getElementById('client-sub-menu');
        const clientLink = document.getElementById('clients-parent-link');
        const toggleIcon = document.getElementById('client-toggle-icon');

        subMenu.classList.toggle('hidden');
        
        // Toggle the visual state on the parent link
        clientLink.classList.toggle('bg-bg-light');
        clientLink.classList.toggle('rounded-lg');

        // Toggle the arrow icon
        if (subMenu.classList.contains('hidden')) {
            toggleIcon.textContent = 'keyboard_arrow_right';
        } else {
            toggleIcon.textContent = 'keyboard_arrow_down';
        }
    }

    window.onload = setActiveLink;

    // Client Details Modal Logic is now fully defined in clients.js, 
    // but the old simple definitions are kept here just in case clients.js fails to load.
    // The full implementation of openDetailsModal and closeDetailsModal from clients.js will override these.
    
    function openDetailsModal(clientId) {
        // This is the fallback/deprecated logic. The real one is in clients.js
        const clientData = (typeof PHP_CLIENT_DATA !== 'undefined' && PHP_CLIENT_DATA[clientId]) 
            ? PHP_CLIENT_DATA[clientId]
            : { name: 'Unknown', email: 'N/A', phone: 'N/A', lastBooking: 'N/A' };


        document.getElementById('modalTitle').textContent = `${clientData.name} Details`;
        document.getElementById('modalContent').innerHTML = `
            <p class="text-sm"><strong class="text-primary">Email:</strong> ${clientData.email}</p>
            <p class="text-sm"><strong class="text-primary">Phone:</strong> ${clientData.phone}</p>
            <p class="text-sm"><strong class="text-primary">Client ID:</strong> ${clientId}</p>
            <p class="text-sm"><strong class="text-primary">Last Booking:</strong> ${clientData.lastBooking || 'N/A'}</p>
            <hr class="border-border-color/50 mt-4 mb-4" />
            <h4 class="font-semibold text-text-main mb-2">Notes</h4>
            <textarea class="w-full h-24 p-2 bg-bg-light border border-border-color rounded-lg text-sm text-text-main" placeholder="Add notes here..."></textarea>
            <button class="primary-button text-sm mt-2 w-full">Save Notes</button>
        `;

        const modal = document.getElementById('clientDetailsModal');
        modal.classList.remove('hidden', 'opacity-0');
        modal.classList.add('flex');
        setTimeout(() => modal.classList.remove('opacity-0'), 10);
    }

    function closeDetailsModal(event, isBackdrop = false) {
        if (isBackdrop && event.target.id !== 'clientDetailsModal') return;
        
        const modal = document.getElementById('clientDetailsModal');
        modal.classList.add('opacity-0');
        setTimeout(() => modal.classList.remove('flex', 'opacity-0'), 300);
    }
    
    // --- PHP DATA INJECTION FOR JAVASCRIPT ---
    <?php
    $clients = [
        'C-001' => [
            'name' => 'Alice Johnson',
            'email' => 'alice@example.com',
            'phone' => '555-0101',
            'totalBookings' => 15,
            'plan' => 'Premium Cyber Defense',
            'carName' => 'Tesla Model 3',
            'carNumber' => 'CYBER-001',
            'status' => 'On Process',
            'notes' => 'Requested rush service for immediate firewall implementation.'
        ],
        'C-002' => [
            'name' => 'Robert Smith',
            'email' => 'robert@example.com',
            'phone' => '555-0202',
            'totalBookings' => 8,
            'plan' => 'Standard Threat Monitoring',
            'carName' => 'Ford F-150',
            'carNumber' => 'CYBER-002',
            'status' => 'Complete',
            'notes' => 'Awaiting client approval on Phase 2 security audit.'
        ],
        'C-003' => [
            'name' => 'Emily Brown',
            'email' => 'emily@example.com',
            'phone' => '555-0303',
            'totalBookings' => 22,
            'plan' => 'Basic Consulting Package',
            'carName' => 'BMW X5',
            'carNumber' => 'CYBER-003',
            'status' => 'Newly Booked',
            'notes' => 'Currently undergoing vulnerability assessment.'
        ],
        'C-004' => [
            'name' => 'Client Delta',
            'email' => 'delta@example.com',
            'phone' => '456-789-0123',
            'totalBookings' => 5,
            'plan' => 'Enterprise Security Suite',
            'carName' => 'Honda Civic',
            'carNumber' => 'CYBER-004',
            'status' => 'Complete',
            'notes' => 'Project closed. Final report sent on 2025-10-20.'
        ],
    ];
    ?>
    /**
     * PHP-injected client data (The source of truth for clients.js)
     */
    const PHP_CLIENT_DATA = <?php echo json_encode($clients, JSON_PRETTY_PRINT); ?>;
    // --- END PHP DATA INJECTION ---
</script>
<style>
    /* Custom utility classes based on Tailwind config */
    .dark {
        --bg-main: #0a192f;
        --bg-card: #1a2a44;
        --border-color: rgba(0, 229, 255, 0.3);
        --text-main: #c9d1d9;
        --text-secondary: #8899a8;
        --primary: #00e5ff;
    }
    /* Ensure the main container scrolls when content exceeds viewport height */
    .dashboard-container {
        height: 100vh;
        overflow-y: auto;
    }
    /* Sub-menu styling for smooth collapse */
    .collapse-transition {
        transition: height 300ms ease-in-out, opacity 300ms ease-in-out;
        overflow: hidden;
    }
</style>
</head>
<body class="bg-bg-main font-body text-text-main antialiased dashboard-container">

<div class="flex">
    <aside class="w-64 fixed top-0 left-0 h-full bg-bg-card border-r border-border-color p-4 flex flex-col z-30">
        <div class="text-2xl font-display text-primary mb-8 border-b border-border-color pb-4">
            Staff Portal
        </div>
        <nav class="space-y-2 flex-grow">
            <a href="dashboard.php" class="flex items-center sidebar-link p-3">
                <span class="material-icons mr-3 text-lg">dashboard</span>
                Dashboard
            </a>
            <a href="bookings.php" class="flex items-center sidebar-link p-3">
                <span class="material-icons mr-3 text-lg">schedule</span>
                Bookings
            </a>
            <div>
                <a href="#" id="clients-parent-link" onclick="toggleClientSubMenu(event)" class="flex items-center p-3 sidebar-link text-text-main hover:text-primary hover:bg-bg-light hover:rounded-lg">
                    <span class="material-icons mr-3 text-lg">people</span>
                    Clients
                    <span id="client-toggle-icon" class="material-icons ml-auto text-sm transition-transform duration-300">
                        </span>
                </a>
                
                <div id="client-sub-menu" class="space-y-1 pt-1 transition-all duration-300 ease-in-out collapse-transition hidden">
                    <a href="clients.php" class="flex items-center sidebar-link p-3 text-sm rounded-lg pl-8">
                        <span class="material-icons mr-3 text-base">person_search</span>
                        Current Clients
                    </a>
                    <a href="history.php" class="flex items-center sidebar-link p-3 text-sm rounded-lg pl-8">
                        <span class="material-icons mr-3 text-base">history</span>
                        Customer History
                    </a>
                </div>
            </div>
            <a href="payments.php" class="flex items-center sidebar-link p-3">
                <span class="material-icons mr-3 text-lg">payments</span>
                Payments
            </a>
            <a href="reports.php" class="flex items-center sidebar-link p-3">
                <span class="material-icons mr-3 text-lg">assessment</span>
                Reports
            </a>
        </nav>
        
        <div class="mt-8 text-center border-t border-border-color pt-4">
            <p class="text-sm text-secondary">V 1.2.0</p>
        </div>
    </aside>

    <div class="flex-1 ml-64 p-8">
        <header class="flex justify-between items-center pb-6 border-b border-border-color/50 mb-8">
            <h1 class="text-3xl font-display text-primary">Client Management</h1>
            
            <div class="flex items-center space-x-4">
                
                <div class="relative">
                    <button id="notification-icon-button" onclick="toggleNotificationDropdown(event)" class="relative p-2 rounded-full bg-bg-light hover:bg-bg-light/75 transition duration-150 text-text-main hover:text-primary">
                        <span class="material-icons">notifications</span>
                        <span id="notification-count" class="absolute top-0 right-0 inline-flex items-center justify-center w-5 h-5 text-xs font-bold leading-none text-gray-900 transform translate-x-1/2 -translate-y-1/2 bg-primary rounded-full ring-2 ring-bg-main">3</span>
                    </button>

                    <div id="notification-dropdown" class="absolute right-0 mt-2 w-72 bg-bg-main border border-border-color rounded-lg shadow-xl py-2 z-50 transform origin-top-right transition-all duration-200 opacity-0 scale-95 pointer-events-none">
                        <div class="px-4 py-2 text-sm font-semibold text-primary border-b border-border-color/50">Notifications (3 Unread)</div>
                        <a href="#" class="block px-4 py-3 border-b border-border-color/30 hover:bg-bg-light transition duration-100">
                            <p class="text-sm text-text-main">New booking from **Client X**.</p>
                            <p class="text-xs text-secondary mt-1">5 minutes ago</p>
                        </a>
                        <a href="#" class="block px-4 py-3 border-b border-border-color/30 hover:bg-bg-light transition duration-100">
                            <p class="text-sm text-text-main">Payment of **$120** received.</p>
                            <p class="text-xs text-secondary mt-1">1 hour ago</p>
                        </a>
                        <a href="#" class="block px-4 py-3 hover:bg-bg-light transition duration-100">
                            <p class="text-sm text-text-main">System update scheduled for 2 AM.</p>
                            <p class="text-xs text-secondary mt-1">Yesterday</p>
                        </a>
                        <a href="#" class="block text-center text-xs text-primary py-2 hover:underline">View All Notifications</a>
                    </div>
                </div>
                
                <!-- *** UPDATED Profile Dropdown *** -->
                <div class="relative">
                    <button id="profile-icon-button" onclick="toggleProfileDropdown(event)" class="flex items-center p-2 rounded-full bg-bg-light hover:bg-bg-light/75 transition duration-1G0">
                        <img src="https://placehold.co/32x32/00e5ff/0a192f?text=S" onerror="this.onerror=null; this.src='https://placehold.co/32x32/00e5ff/0a192f?text=S';" alt="Staff Profile" class="w-8 h-8 rounded-full border-2 border-primary">
                        <span id="profile-arrow" class="material-icons text-sm ml-2 text-primary transition-transform duration-200">keyboard_arrow_down</span>
                    </button>
                    <div id="profile-dropdown" class="absolute right-0 mt-2 w-48 bg-bg-main border border-border-color rounded-lg shadow-xl py-1 z-50 transform origin-top-right transition-all duration-200 opacity-0 scale-95 pointer-events-none">
                        
                        <!-- UPDATED: This link now opens the settings/profile modal and closes the dropdown -->
                        <a href="#" onclick="openSettingsModal(event); closeProfileDropdown();" class="flex items-center px-4 py-2 text-sm text-text-main hover:bg-bg-light hover:text-primary">
                            <span class="material-icons mr-2 text-base">account_circle</span>
                            Profile & Settings
                        </a>
                        
                        <!-- Log Out link -->
                        <a href="#" class="block px-4 py-2 text-sm text-text-main hover:bg-bg-light hover:text-primary border-t border-border-color/50 mt-1 pt-2">Log Out</a>
                    </div>
                </div>
                <!-- *** END of UPDATED Profile Dropdown *** -->
                
                </div>
            </header>

        <main>
            <div class="flex justify-end items-center mb-6">
                <div class="relative w-full max-w-sm">
                    <input type="text" id="client-search-input" placeholder="Search clients by name or email..." class="w-full p-2 pl-10 bg-bg-card border border-border-color rounded-lg focus:ring-primary focus:border-primary">
                    <span class="material-icons absolute left-3 top-1/2 transform -translate-y-1/2 text-secondary text-lg">search</span>
                </div>
            </div>

            <div class="card p-6">
                <div class="table-container">
                    <table class="w-full text-left">
                        <thead>
                            <tr>
                                <th class="table-header">Client ID</th>
                                <th class="table-header">Name</th>
                                <th class="table-header">Email</th>
                                <th class="table-header">Phone</th>
                                <th class="table-header">Total Bookings</th>
                                <th class="table-header">Actions</th>
                            </tr>
                        </thead>
                        <tbody id="client-table-body">
                            <tr>
                                <td colspan="6" class="p-4 text-center text-secondary">Loading clients...</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>
</div>

<div id="clientDetailsModal" class="fixed inset-0 bg-black/75 z-[100] hidden items-center justify-center transition-opacity duration-300 opacity-0" onclick="closeDetailsModal(event, true)">
    <div class="card w-full max-w-lg mx-4 p-6 transform transition-all duration-300 scale-90" onclick="event.stopPropagation()">
        <div class="flex justify-between items-center border-b border-border-color pb-3 mb-4">
            <h3 class="text-xl font-display text-primary" id="modalTitle">Client Details</h3>
            <button onclick="closeDetailsModal(event)" class="text-text-main hover:text-red-400">
                <span class="material-icons">close</span>
            </button>
        </div>
        
        <div id="modalContent" class="space-y-4">
            <p class="text-center text-secondary">Loading client data...</p>
        </div>

        <div class="mt-6 text-right">
            <button onclick="closeDetailsModal(event)" class="secondary-button">Close</button>
        </div>
    </div>
</div>
<?php include '../settings.php'; ?>

<script src="../../assets/js/settings-modal.js"></script>
<script src="../../assets/js/staff/clients.js"></script>
<script src="../../assets/js/notification.js"></script>
<script>
    // Ensure the toggle function is available on the client's page
    document.addEventListener('DOMContentLoaded', () => {
        setActiveLink(); // Run on load to set initial state
    });
</script>
</body>
</html>