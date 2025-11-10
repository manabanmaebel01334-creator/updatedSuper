<!DOCTYPE html>
<html lang="en" class="dark">
<head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Manager Work Orders Dashboard</title>
<link href="../../assets/css/global.css" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;500;700&display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet"/>
<script src="https://cdn.tailwindcss.com?plugins=forms,typography"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
    // Minimal Tailwind config from staff dashboard - MUST BE INCLUDED
    tailwind.config = {
        darkMode: "class",
        theme: {
            extend: {
                colors: {
                    'primary': '#00e5ff',
                    'success': '#10b981',
                    'danger': '#ef4444',
                    'warning': '#f59e0b',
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
                        fontSize: '0.75rem', /* text-xs */
                    }
                });
            }
        ],
    };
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
    .status-badge {
        display: inline-block;
        padding: 0.25rem 0.75rem;
        border-radius: 9999px; /* full */
        font-size: 0.75rem; /* text-xs */
        font-weight: 700; /* font-bold */
        text-transform: uppercase;
        letter-spacing: 0.05em; /* tracking-wider */
    }
    .status-badge.complete {
        background-color: rgba(16, 185, 129, 0.1); /* success/10 */
        color: #10b981; /* success */
        border: 1px solid rgba(16, 185, 129, 0.5);
    }
    .status-badge.pending {
        background-color: rgba(239, 68, 68, 0.1); /* danger/10 */
        color: #ef4444; /* danger */
        border: 1px solid rgba(239, 68, 68, 0.5);
    }
    .status-badge.in-progress {
        background-color: rgba(0, 229, 255, 0.1); /* primary/10 */
        color: #00e5ff; /* primary */
        border: 1px solid rgba(0, 229, 255, 0.5);
    }
    .status-badge.on-hold {
        background-color: rgba(245, 158, 11, 0.1); /* warning/10 */
        color: #f59e0b; /* warning */
        border: 1px solid rgba(245, 158, 11, 0.5);
    }
    /* New style for CANCELLED status */
    .status-badge.cancelled {
        background-color: rgba(140, 140, 140, 0.1); /* Light Gray/10 */
        color: #8899a8; /* secondary text color for subtle finality */
        border: 1px solid rgba(140, 140, 140, 0.5);
    }
</style>
</head>
<body class="bg-bg-main font-body text-text-main antialiased dashboard-container">

<div class="flex">
    <!-- Sidebar -->
    <aside class="w-64 fixed top-0 left-0 h-full bg-bg-card border-r border-border-color p-4 flex flex-col z-30">
        <div class="text-2xl font-display text-primary mb-8 border-b border-border-color pb-4">
            Manager Portal
        </div>
        <nav class="space-y-2 flex-grow">
            <a href="dashboard.php" class="flex items-center sidebar-link p-3">
                <span class="material-icons mr-3 text-lg">dashboard</span>
                Dashboard
            </a>
            <a href="staff.php" class="flex items-center sidebar-link p-3">
                <span class="material-icons mr-3 text-lg">group</span>
                Staff
            </a>
            <a href="orders.php" class="flex items-center sidebar-link active p-3">
                <span class="material-icons mr-3 text-lg">build</span>
                Orders
            </a>
            <a href="reports.php" class="flex items-center sidebar-link p-3">
                <span class="material-icons mr-3 text-lg">analytics</span>
                Reports
            </a>
            <a href="inventory.php" class="flex items-center sidebar-link p-3">
                <span class="material-icons mr-3 text-lg">inventory_2</span>
                Inventory
            </a>
            <a href="payments.php" class="flex items-center sidebar-link p-3">
                <span class="material-icons mr-3 text-lg">payments</span>
                Payments
            </a>
        </nav>
        
        <div class="mt-8 text-center border-t border-border-color pt-4">
            <p class="text-sm text-secondary">V 1.2.0</p>
        </div>
    </aside>

    <!-- Main Content -->
    <div class="flex-1 ml-64 p-8">
        <!-- ================================================================= -->
        <!-- START: HEADER REPLACEMENT                                         -->
        <!-- ================================================================= -->
        <header class="flex justify-between items-center pb-6 border-b border-border-color/50 mb-8">
            <h1 class="text-3xl font-display text-primary">Management Overview</h1>
            <div class="flex items-center space-x-4">
                <div class="relative">
                    <button id="notification-icon-button" onclick="toggleNotificationDropdown(event)" class="relative p-2 rounded-full bg-bg-light hover:bg-bg-light/75 transition duration-150">
                        <span class="material-icons text-primary text-xl">notifications</span>
                    </button>
                    <div id="notification-dropdown" class="absolute right-0 mt-2 w-72 bg-bg-main border border-border-color rounded-lg shadow-xl py-1 z-50 transform origin-top-right transition-all duration-200 opacity-0 scale-95 pointer-events-none">
                        <div class="px-4 py-2 text-sm font-bold text-primary border-b border-border-color/50">Notifications</div>
                        <div id="notification-dropdown-list">
                            <p class="px-4 py-3 text-sm text-secondary text-center">No new notifications.</p>
                        </div>
                        <a href="orders.php" class="block px-4 py-2 text-xs text-center text-secondary hover:text-primary border-t border-border-color/50 mt-1 pt-2">View All</a>
                    </div>
                </div>
                <div class="relative">
                    <button id="profile-icon-button" onclick="toggleProfileDropdown(event)" class="flex items-center p-2 rounded-full bg-bg-light hover:bg-bg-light/75 transition duration-150">
                        <img src="https://placehold.co/32x32/00e5ff/0a192f?text=M" onerror="this.onerror=null; this.src='https://placehold.co/32x32/00e5ff/0a192f?text=M';" alt="Manager Profile" class="w-8 h-8 rounded-full border-2 border-primary">
                        <span id="profile-arrow" class="material-icons text-sm ml-2 text-primary transition-transform duration-200">keyboard_arrow_down</span>
                    </button>
                    <div id="profile-dropdown" class="absolute right-0 mt-2 w-48 bg-bg-main border border-border-color rounded-lg shadow-xl py-1 z-50 transform origin-top-right transition-all duration-200 opacity-0 scale-95 pointer-events-none">
                        <!-- UPDATED: Combined Profile & Settings Link -->
                        <a href="#" onclick="openSettingsModal(event); closeProfileDropdown();" class="flex items-center px-4 py-2 text-sm text-text-main hover:bg-bg-light hover:text-primary">
                            <span class="material-icons mr-2 text-base">account_circle</span>
                            Profile & Settings
                        </a>
                        <a href="#" class="block px-4 py-2 text-sm text-text-main hover:bg-bg-light hover:text-primary border-t border-border-color/50 mt-1 pt-2">Log Out</a>
                    </div>
                </div>
            </div>
        </header>
        <!-- ================================================================= -->
        <!-- END: HEADER REPLACEMENT                                           -->
        <!-- ================================================================= -->

        <main>
            <div class="flex justify-between items-center mb-6">
                <div class="flex items-center space-x-4">
                    <!-- Status Filter Dropdown -->
                    <select id="status-filter" class="p-3 rounded-xl bg-bg-card border border-border-color text-text-main focus:ring-primary focus:border-primary transition duration-150">
                        <option value="all">All Statuses</option>
                        <option value="pending">Pending</option>
                        <option value="in-progress">In Progress</option>
                        <option value="on-hold">On Hold</option>
                        <option value="complete">Complete</option>
                        <option value="cancelled">Cancelled</option>
                    </select>
                    <!-- Search Input for Real-Time Search -->
                    <input type="text" id="order-search" placeholder="Search by WO ID, Client, or Service..." class="w-64 p-3 rounded-xl bg-bg-card border border-border-color text-text-main focus:ring-primary focus:border-primary transition duration-150"/>
                </div>
            </div>

            <div class="card p-0 overflow-hidden">
                <div class="max-h-[70vh] overflow-y-auto">
                    <table class="min-w-full divide-y divide-border-color/50">
                        <thead>
                            <tr>
                                <th class="table-header text-left">WO ID</th>
                                <th class="table-header text-left">Client Name</th>
                                <th class="table-header text-left">Service Type</th>
                                <th class="table-header text-right">Estimate (₱)</th>
                                <th class="table-header text-left">Date Created</th>
                                <th class="table-header text-left">Status</th>
                                <!-- Removed: "Assigned To" column -->
                                <th class="table-header text-center">Details</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-border-color/50" id="orders-table-body">
                            <!-- Loading state -->
                            <tr>
                                <!-- Updated: colspan="7" -->
                                <td colspan="7" class="p-4 text-center text-secondary">
                                    <span class="material-icons animate-spin">sync</span>
                                    Loading work orders...
                                </td>
                            </tr>
                            <!-- Dynamic data will be injected here -->
                        </tbody>
                    </table>
                </div>
                <div class="p-4 bg-bg-light/50 text-center border-t border-border-color/50">
                    <a href="#" class="text-primary hover:underline text-sm font-bold flex items-center justify-center">
                        <span class="material-icons text-base mr-1">trending_flat</span>
                        Load More Work Orders
                    </a>
                </div>
            </div>

            <div class="mt-8 text-center">
                <button id="refresh-orders-button" class="primary-button flex items-center mx-auto">
                    <span class="material-icons mr-2">refresh</span>
                    Refresh Work Order Data
                </button>
            </div>
        </main>
    </div>
</div>

<!-- UPDATED: Include path changed to the new manager-settings.php -->
<?php include 'manager-settings.php'; ?>

<script src="../../assets/js/settings-modal.js"></script>
<!-- UPDATED: Changed from notification.js to notifications.js -->
<script src="../../assets/js/manager/notifications.js"></script>

<!-- New JavaScript for Real-time Filtering and Data Fetching -->
<script>
    // --- Global variable to store all fetched orders ---
    let allOrders = [];

    // --- DOM Elements ---
    const statusFilter = document.getElementById('status-filter');
    const searchInput = document.getElementById('order-search');
    const tableBody = document.getElementById('orders-table-body');
    const refreshButton = document.getElementById('refresh-orders-button');

    // --- Button Loading State Helpers ---
    function showLoading(button, message = "Loading...") {
        button.disabled = true;
        button.innerHTML = `<span class="material-icons animate-spin mr-2">refresh</span> ${message}`;
    }
    function showSuccess(button, message = "Data Refreshed", originalText) {
        button.disabled = true;
        button.innerHTML = `<span class="material-icons mr-2">check</span> ${message}`;
        setTimeout(() => hideLoading(button, originalText), 2000); // Reset after 2s
    }
    function showError(button, message = "Refresh Failed", originalText) {
        button.disabled = true;
        button.innerHTML = `<span class="material-icons mr-2">error</span> ${message}`;
        setTimeout(() => hideLoading(button, originalText), 3000); // Reset after 3s
    }
    function hideLoading(button, originalText) {
         button.disabled = false;
         button.innerHTML = `<span class="material-icons mr-2">refresh</span> ${originalText}`;
    }
    
    // --- Helper Functions ---
    const formatCurrency = (value) => {
        if (typeof value !== 'number') {
            value = parseFloat(value) || 0;
        }
        return new Intl.NumberFormat('en-PH', {
            style: 'currency',
            currency: 'PHP',
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        }).format(value);
    };

    const formatDate = (dateString) => {
        if (!dateString) return 'N/A';
        // Use 'en-CA' for YYYY-MM-DD format
        return new Date(dateString).toLocaleDateString('en-CA');
    };

    const getStatusInfo = (status) => {
        const s = (status || 'pending').toLowerCase();
        switch (s) {
            case 'pending':
                return { text: 'Pending', cssClass: 'pending' };
            case 'in-progress':
                return { text: 'In Progress', cssClass: 'in-progress' };
            case 'complete':
                return { text: 'Complete', cssClass: 'complete' };
            case 'on-hold':
                return { text: 'On Hold', cssClass: 'on-hold' };
            case 'cancelled':
                return { text: 'Cancelled', cssClass: 'cancelled' };
            default:
                return { text: s.charAt(0).toUpperCase() + s.slice(1), cssClass: 'pending' };
        }
    };

    /**
     * Renders the provided list of orders into the table body.
     * @param {Array} ordersToRender - The array of order objects to display.
     */
    function renderOrdersTable(ordersToRender) {
        if (ordersToRender.length === 0) {
            tableBody.innerHTML = `
                <tr>
                    <!-- Updated: colspan="7" -->
                    <td colspan="7" class="p-4 text-center text-secondary">
                        No work orders found matching your criteria.
                    </td>
                </tr>`;
            return;
        }

        tableBody.innerHTML = ordersToRender.map(order => {
            const statusInfo = getStatusInfo(order.status);
            // Note: 'Assigned To' column has been removed
            return `
                <tr class="hover:bg-bg-light/50 transition duration-150">
                    <td class="p-4 text-text-main font-bold font-mono">WO#${order.id}</td>
                    <td class="p-4 text-secondary">${order.client_name || 'N/A'}</td>
                    <td class="p-4 text-text-main">${order.service_type || 'N/A'}</td>
                    <td class="p-4 text-right text-success font-bold">${formatCurrency(order.amount)}</td>
                    <td class="p-4 text-secondary">${formatDate(order.created_at)}</td>
                    <td class="p-4"><span class="status-badge ${statusInfo.cssClass}">${statusInfo.text}</span></td>
                    <!-- Removed: "Assigned To" td element -->
                    <td class="p-4 text-center"><button class="text-primary hover:text-primary/70 material-icons text-lg" title="View Details">visibility</button></td>
                </tr>
            `;
        }).join('');
    }

    /**
     * Filters the `allOrders` array based on current inputs and re-renders the table.
     */
    function filterAndRenderTable() {
        const selectedStatus = statusFilter.value;
        const searchTerm = searchInput.value.toLowerCase().trim();

        const filteredOrders = allOrders.filter(order => {
            const statusMatch = selectedStatus === 'all' || (order.status && order.status.toLowerCase() === selectedStatus);
            
            const searchMatch = searchTerm === '' ||
                `wo#${order.id}`.toLowerCase().includes(searchTerm) ||
                (order.client_name && order.client_name.toLowerCase().includes(searchTerm)) ||
                (order.service_type && order.service_type.toLowerCase().includes(searchTerm));

            return statusMatch && searchMatch;
        });

        renderOrdersTable(filteredOrders);
    }

    /**
     * Fetches all work orders from the backend.
     */
    async function fetchOrders() {
        const originalButtonText = "Refresh Work Order Data";
        showLoading(refreshButton);
        tableBody.innerHTML = `
            <tr>
                <!-- Updated: colspan="7" -->
                <td colspan="7" class="p-4 text-center text-secondary">
                    <span class="material-icons animate-spin">sync</span>
                    Loading work orders...
                </td>
            </tr>`;
        
        try {
            const response = await fetch('../../backend/manager-backend/orders_backend.php?action=get_orders');
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }

            const result = await response.json();

            if (result.status === 'success') {
                allOrders = result.data; // Store the fetched data globally
                filterAndRenderTable(); // Render the table with the new data
                showSuccess(refreshButton, "Orders Refreshed", originalButtonText);
            } else {
                throw new Error(result.message || 'Failed to load data');
            }
        } catch (error) {
            console.error('Error fetching orders:', error);
            tableBody.innerHTML = `
                <tr>
                    <!-- Updated: colspan="7" -->
                    <td colspan="7" class="p-4 text-center text-danger">
                        <span class="material-icons mr-2">error</span>
                        Failed to load work orders. ${error.message}
                    </td>
                </tr>`;
            showError(refreshButton, "Refresh Failed", originalButtonText);
        }
    }

    // --- ============================================ ---
    // --- START: REPLACEMENT SCRIPT BLOCK (from staff.php) ---
    // --- ============================================ ---

    // Added: closeProfileDropdown function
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
        if (dropdown.classList.contains('opacity-0')) {
            // Close notification dropdown if it's open
            const notifDropdown = document.getElementById('notification-dropdown');
            if (notifDropdown.classList.contains('opacity-100')) {
                notifDropdown.classList.remove('opacity-100', 'scale-100');
                notifDropdown.classList.add('opacity-0', 'scale-95', 'pointer-events-none');
            }
            
            dropdown.classList.remove('opacity-0', 'scale-95', 'pointer-events-none');
            dropdown.classList.add('opacity-100', 'scale-100');
            arrow.classList.add('rotate-180');
        } else {
            dropdown.classList.remove('opacity-100', 'scale-100');
            dropdown.classList.add('opacity-0', 'scale-95', 'pointer-events-none');
            arrow.classList.remove('rotate-180');
        }
    }
    // toggleNotificationDropdown is now handled by notifications.js

    document.addEventListener('click', (event) => {
        const profileDropdown = document.getElementById('profile-dropdown');
        const profileButton = document.getElementById('profile-icon-button');
        // Notification dropdown closing is handled by notifications.js

        // Close profile dropdown
        if (profileDropdown && !profileDropdown.contains(event.target) && !profileButton.contains(event.target)) {
            // UPDATED: Use the new close function
            closeProfileDropdown();
        }
    });

    /* * REMOVED CONFLICTING openSettingsModal(event) function.
    * The 'onclick' attribute in the HTML will now correctly call 
    * the global openSettingsModal() function defined in settings-modal.js.
    */
    // --- ============================================ ---
    // --- END: REPLACEMENT SCRIPT BLOCK                ---
    // --- ============================================ ---


    document.addEventListener('DOMContentLoaded', () => {
        // ADDED: Setup notification dropdown from notifications.js
        if (typeof setupNotificationDropdown === 'function') {
            setupNotificationDropdown();
        } else {
            console.warn("notifications.js not found.");
        }

        // Attach event listeners
        statusFilter.addEventListener('change', filterAndRenderTable);
        searchInput.addEventListener('input', filterAndRenderTable);
        refreshButton.addEventListener('click', fetchOrders);

        // Initial data fetch on page load
        fetchOrders();

        /* --- REMOVED: Old Dropdown/Modal Functions --- */
        // window.toggleNotificationDropdown = toggleNotificationDropdown; // Handled by notifications.js
        // window.toggleProfileDropdown = toggleProfileDropdown; // Handled by new script block
        /* --- End REMOVED Functions --- */
    });
</script>

</body>
</html>