<?php
    // Note: history.php
    // This file has been updated to use the new profile dropdown logic,
    // merging "Profile" and "Settings" into one modal link.
    ?>
    <!DOCTYPE html>
    <html lang="en" class="dark">
    <head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>Staff | Customer History</title>
    <link href="../../assets/css/global.css" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;500;700&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet"/>
    <script src="https://cdn.tailwindcss.com?plugins=forms,typography"></script>
    <script>
        // Minimal Tailwind config copied from dashboard.php
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        'primary': '#00e5ff',
                    },
                    fontFamily: {
                        display: ['Orbitron', 'sans-serif'],
                        body: ['Roboto', 'sans-serif'],
                    },
                    boxShadow: {
                        'glow-primary': '0 0 10px 2px rgba(0, 229, 255, 0.5)',
                        'glow-primary-hover': '0 0 15px 5px rgba(0, 229, 255, 0.7)',
                    },
                    borderColor: theme => ({
                        ...theme('colors'),
                        'border-color': 'rgba(0, 229, 255, 0.3)',
                    }),
                    backgroundColor: theme => ({
                        ...theme('colors'),
                        'bg-main': '#0a192f',
                        'bg-card': '#1a2a44',
                        'bg-light': '#2a3a54',
                    }),
                    textColor: theme => ({
                        ...theme('colors'),
                        'text-main': '#c9d1d9',
                        'primary': '#00e5ff',
                        'secondary': '#8899a8',
                    })
                },
            },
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
                        '.table-header': {
                            padding: theme('spacing.4'),
                            fontWeight: theme('fontWeight.bold'),
                            textTransform: 'uppercase',
                            letterSpacing: theme('letterSpacing.wider'),
                            color: theme('textColor.primary'),
                            borderBottom: `2px solid ${theme('borderColor.border-color')}`,
                        },
                        // New custom class for the tab navigation
                        '.history-tab': {
                            // Inactive state styles
                            color: theme('textColor.text-main'),
                            '&:hover': {
                                backgroundColor: theme('backgroundColor.bg-light'),
                            },
                            // Active state styles are managed by JS/Tailwind classes
                            '&.active-tab': {
                                backgroundColor: theme('colors.primary'),
                                color: theme('colors.gray.900'),
                                boxShadow: theme('boxShadow.glow-primary'),
                            }
                        },
                    });
                }
            ],
        };

        // --- Profile Dropdown Functions (Copied for consistency) ---
        function closeProfileDropdown() {
            const dropdown = document.getElementById('profile-dropdown');
            const arrow = document.getElementById('profile-arrow');
            if (dropdown && dropdown.classList.contains('opacity-100')) {
                dropdown.classList.remove('opacity-100', 'scale-100', 'pointer-events-auto');
                dropdown.classList.add('opacity-0', 'scale-95', 'pointer-events-none');
                if (arrow) arrow.classList.remove('rotate-180');
            }
        }
        
        function toggleProfileDropdown(event) {
            event.stopPropagation();
            const dropdown = document.getElementById('profile-dropdown');
            const arrow = document.getElementById('profile-arrow');
            
            const isVisible = dropdown.classList.contains('opacity-100');
            
            if (isVisible) {
                closeProfileDropdown();
            } else {
                // Assume closeNotificationDropdown is available or defined in notification.js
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

        // New function to toggle the client sub-menu
        function toggleClientSubMenu(event) {
            event.preventDefault(); // Stop navigation for the parent link
            const subMenu = document.getElementById('client-sub-menu');
            const clientLink = document.getElementById('clients-parent-link');
            const toggleIcon = document.getElementById('client-toggle-icon');

            subMenu.classList.toggle('hidden');
            clientLink.classList.toggle('bg-bg-light');
            clientLink.classList.toggle('rounded-lg');

            // Toggle the arrow icon
            if (subMenu.classList.contains('hidden')) {
                toggleIcon.textContent = 'keyboard_arrow_right';
            } else {
                toggleIcon.textContent = 'keyboard_arrow_down';
            }
        }

        // Run layout function on DOM ready
        document.addEventListener('DOMContentLoaded', setActiveLink);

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
        .dashboard-container {
            height: 100vh;
            overflow-y: auto;
        }
        .table-container {
            max-height: 500px; /* Limit height for scrollable table */
            overflow-y: auto;
            /* ADDED: Hide scrollbar for Firefox and IE/Edge */
            scrollbar-width: none;  /* Firefox */
            -ms-overflow-style: none;  /* IE and Edge */
        }
        /* ADDED: Hide scrollbar for Webkit browsers (Chrome, Safari) */
        .table-container::-webkit-scrollbar {
            display: none;
        }
        .client-history-item {
            transition: all 0.2s ease-in-out;
            border-left: 4px solid transparent;
        }
        .client-history-item:hover {
            border-left-color: var(--primary);
        }
        /* Sub-menu styling for smooth collapse */
        .collapse-transition {
            transition: height 300ms ease-in-out, opacity 300ms ease-in-out;
            overflow: hidden;
        }
        /* Active Row Styling in History */
        .client-row.border-primary {
            border-color: var(--primary);
            box-shadow: 0 0 5px rgba(0, 229, 255, 0.2);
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
                
                <!-- Clients Parent Link -->
                <div>
                    <a href="#" id="clients-parent-link" onclick="toggleClientSubMenu(event)" class="flex items-center p-3 sidebar-link text-text-main hover:text-primary hover:bg-bg-light hover:rounded-lg">
                        <span class="material-icons mr-3 text-lg">people</span>
                        Clients
                        <span id="client-toggle-icon" class="material-icons ml-auto text-sm transition-transform duration-300">
                            <!-- Initial state is handled by setActiveLink -->
                        </span>
                    </a>
                    
                    <!-- Clients Sub-Menu -->
                    <div id="client-sub-menu" class="space-y-1 pt-1 transition-all duration-300 ease-in-out collapse-transition hidden">
                        <!-- Current Clients -->
                        <a href="clients.php" class="flex items-center sidebar-link p-3 text-sm rounded-lg pl-8">
                            <span class="material-icons mr-3 text-base">person_search</span>
                            Current Clients
                        </a>
                        <!-- Customer History -->
                        <a href="history.php" class="flex items-center sidebar-link p-3 text-sm rounded-lg pl-8">
                            <span class="material-icons mr-3 text-base">history</span>
                            Customer History
                        </a>
                    </div>
                </div>
                <!-- End Clients Group -->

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
                <h1 class="text-3xl font-display text-primary">Customer History Log</h1>
                
                <div class="flex items-center space-x-4">
                    
                    <div class="relative">
                        <button id="notification-icon-button" onclick="toggleNotificationDropdown(event)" class="relative p-2 rounded-full bg-bg-light hover:bg-bg-light/75 transition duration-150 text-text-main hover:text-primary">
                            <span class="material-icons">notifications</span>
                            <span id="notification-count" class="absolute top-0 right-0 inline-flex items-center justify-center w-5 h-5 text-xs font-bold leading-none text-gray-900 transform translate-x-1/2 -translate-y-1/2 bg-primary rounded-full ring-2 ring-bg-main">3</span>
                        </button>

                        <div id="notification-dropdown" class="absolute right-0 mt-2 w-72 bg-bg-main border border-border-color rounded-lg shadow-xl py-2 z-50 transform origin-top-right transition-all duration-200 opacity-0 scale-95 pointer-events-none">
                            <div class="px-4 py-2 text-sm font-semibold text-primary border-b border-border-color/50">Notifications (3 Unread)</div>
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

            <main class="grid grid-cols-1 lg:grid-cols-3 gap-6">

                <div class="lg:col-span-1">
                    <h2 class="text-xl font-display text-text-main mb-4 border-b border-border-color/50 pb-2">Client Vehicle List</h2>
                    <div class="card table-container">
                        
                        <!-- ADDED: Search Bar for Vehicle List -->
                        <div class="p-4 border-b border-border-color/20 sticky top-0 bg-bg-card z-10">
                            <div class="relative">
                                <span class="material-icons absolute left-3 top-1/2 transform -translate-y-1/2 text-secondary text-lg">search</span>
                                <input type="text" id="vehicle-search" placeholder="Search vehicle or client..." 
                                    class="w-full pl-10 pr-4 py-2 bg-bg-light border border-border-color rounded-lg focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary text-text-main placeholder-secondary transition duration-150">
                            </div>
                        </div>
                        <!-- END ADDED: Search Bar -->

                        <?php
                            // Dummy Client Vehicle Data for a Car Repair Shop
                            $clients = [
                                ['id' => 1, 'name' => 'John Doe', 'car_name' => 'Honda Civic', 'car_number' => 'ABC 123', 'total_bookings' => 5],
                                ['id' => 2, 'name' => 'Jane Smith', 'car_name' => 'Toyota Tacoma', 'car_number' => 'DEF 456', 'total_bookings' => 8],
                                ['id' => 3, 'name' => 'Robert Paulson', 'car_name' => 'Ford F-150', 'car_number' => 'GHI 789', 'total_bookings' => 3],
                                ['id' => 4, 'name' => 'Alice Johnson', 'car_name' => 'BMW X5', 'car_number' => 'JKL 012', 'total_bookings' => 12],
                                ['id' => 5, 'name' => 'David Lee', 'car_name' => 'Tesla Model 3', 'car_number' => 'MNO 345', 'total_bookings' => 2],
                                // Add more dummy data as needed
                            ];
                        ?>
                        <table class="w-full text-left">
                            <thead>
                                <tr>
                                    <th class="table-header sticky top-[57px] bg-bg-card z-10">Vehicle / Client</th>
                                    <th class="table-header w-20 text-center sticky top-[57px] bg-bg-card z-10">History</th>
                                </tr>
                            </thead>
                            <tbody id="client-vehicle-list"> <!-- ID ADDED for JavaScript filtering -->
                                <?php if (empty($clients)): ?>
                                    <tr id="no-results-row" class="hidden">
                                        <td class="p-4 text-center text-secondary" colspan="2">No matching vehicles found.</td>
                                    </tr>
                                    <tr>
                                        <td class="p-4 text-center text-secondary" colspan="2">No client vehicles registered.</td>
                                    </tr>
                                <?php else: ?>
                                    <tr id="no-results-row" class="hidden"> <!-- Placeholder for no search results -->
                                        <td class="p-4 text-center text-secondary" colspan="2">No matching vehicles found.</td>
                                    </tr>
                                    <?php foreach ($clients as $client): ?>
                                        <tr data-client-id="<?= $client['id'] ?>" data-client-name="<?= htmlspecialchars($client['name']) ?>"
                                            class="client-row border-b border-border-color/20 last:border-b-0 hover:bg-bg-light transition duration-100 cursor-pointer">
                                            <td class="p-4 text-text-main">
                                                <span class="font-bold text-primary"><?= htmlspecialchars($client['car_number']) ?></span>
                                                <span class="text-secondary block text-sm"><?= htmlspecialchars($client['car_name']) ?></span>
                                                <span class="text-xs text-secondary italic">Client: <?= htmlspecialchars($client['name']) ?></span>
                                            </td>
                                            <td class="p-4 text-secondary text-center font-bold text-lg"><?= $client['total_bookings'] ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="lg:col-span-2">
                    
                    <!-- NEW TABBED NAVIGATION (Sidebar at the top, beside the title) -->
                    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-6 border-b border-border-color/50 pb-4">
                        <h2 class="text-3xl font-display text-text-main mb-3 sm:mb-0">
                            History for: <span id="client-history-name" class="text-primary">Select a Vehicle</span>
                        </h2>
                        
                        <div class="flex space-x-2 p-1 bg-bg-light/50 rounded-xl border border-border-color">
                            <!-- Service Log Tab (Default Active) -->
                            <button id="tab-service" data-view="service" onclick="showHistoryView('service')" 
                                    class="history-tab px-4 py-2 text-sm font-semibold rounded-lg transition duration-200">
                                Service Log
                            </button>
                            <!-- Payment Details Tab (New Function) -->
                            <button id="tab-payment" data-view="payment" onclick="showHistoryView('payment')" 
                                    class="history-tab px-4 py-2 text-sm font-semibold rounded-lg transition duration-200">
                                Payment Details
                            </button>
                        </div>
                    </div>
                    <!-- END NEW TABBED NAVIGATION -->

                    <!-- Content Views Container -->
                    <div id="history-views-container" class="card p-6 table-container min-h-[400px]">
                        
                        <!-- Service History View -->
                        <div id="view-service">
                            <p id="no-client-selected-message-service" class="text-secondary text-center py-10">
                                Please select a vehicle from the list to view its service history.
                            </p>
                            <div id="history-content-service" class="hidden space-y-4">
                                <!-- Service history content will be loaded here by history.js -->
                            </div>
                        </div>

                        <!-- Payment History View -->
                        <div id="view-payment" class="hidden">
                            <p id="no-client-selected-message-payment" class="text-secondary text-center py-10">
                                Please select a vehicle to view its payment details.
                            </p>
                            <div id="history-content-payment" class="hidden space-y-4">
                                <!-- Payment history content will be loaded here by history.js -->
                            </div>
                        </div>
                    </div>
                </div>

            </main>
        </div>
    </div>
    <?php include '../settings.php'; ?>

    <script src="../../assets/js/settings-modal.js"></script>
    <script src="../../assets/js/notification.js"></script>
    <script src="../../assets/js/staff/history.js"></script>
    </body>
    </html>