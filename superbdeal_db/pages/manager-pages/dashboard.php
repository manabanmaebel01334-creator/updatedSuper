<!DOCTYPE html>
<html lang="en" class="dark">
<head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Manager Main Dashboard</title>
<link href="../../assets/css/global.css" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;500;700&display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet"/>
<script src="https://cdn.tailwindcss.com?plugins=forms,typography"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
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
                        fontSize: '0.75rem',
                    }
                });
            }
        ],
    };
</script>
<style>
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
    .data-card {
        padding: 1.5rem;
    }
    .data-card-title {
        font-family: 'Orbitron', sans-serif;
        color: var(--text-secondary);
        font-size: 0.875rem;
    }
    .data-card-value {
        font-family: 'Orbitron', sans-serif;
        color: var(--primary);
        font-size: 2.25rem;
        font-weight: 700;
        margin-top: 0.25rem;
        /* Added for loading state */
        min-height: 36px; 
    }
    .chart-container {
        position: relative;
        height: 350px;
        width: 100%;
    }
    #chart-modal .chart-container {
        height: 500px;
    }
    /* Simple skeleton loader for card text */
    .skeleton-text {
        background-color: var(--bg-light);
        color: transparent;
        border-radius: 4px;
        animation: pulse 1.5s cubic-bezier(0.4, 0, 0.6, 1) infinite;
    }
    @keyframes pulse {
        0%, 100% { opacity: 1; }
        50% { opacity: .5; }
    }
</style>
</head>
<body class="bg-bg-main font-body text-text-main antialiased dashboard-container">

<div class="flex">
    <aside class="w-64 fixed top-0 left-0 h-full bg-bg-card border-r border-border-color p-4 flex flex-col z-30">
        <div class="text-2xl font-display text-primary mb-8 border-b border-border-color pb-4">
            Manager Portal
        </div>
        <nav class="space-y-2 flex-grow">
            <a href="dashboard.php" class="flex items-center sidebar-link active p-3">
                <span class="material-icons mr-3 text-lg">dashboard</span>
                Dashboard
            </a>
            <a href="staff.php" class="flex items-center sidebar-link p-3">
                <span class="material-icons mr-3 text-lg">group</span>
                Staff
            </a>
            <a href="orders.php" class="flex items-center sidebar-link p-3">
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

    <div class="flex-1 ml-64 p-8">
        <!-- ================================================================= -->
        <!-- START: HEADER REPLACEMENT                                         -->
        <!-- This header block is copied directly from staff.php -->
        <!-- ================================================================= -->
        <header class="flex justify-between items-center pb-6 border-b border-border-color/50 mb-8">
            <h1 class="text-3xl font-display text-primary">Management Overview</h1>
            <div class="flex items-center space-x-4">
                <div class="relative">
                    <button id="notification-icon-button" onclick="toggleNotificationDropdown(event)" class="relative p-2 rounded-full bg-bg-light hover:bg-bg-light/75 transition duration-150">
                        <span class="material-icons text-primary text-xl">notifications</span>
                    </button>
                    <!-- UPDATED: Notification dropdown now matches staff.php -->
                    <div id="notification-dropdown" class="absolute right-0 mt-2 w-72 bg-bg-main border border-border-color rounded-lg shadow-xl py-1 z-50 transform origin-top-right transition-all duration-200 opacity-0 scale-95 pointer-events-none">
                        <div class="px-4 py-2 text-sm font-bold text-primary border-b border-border-color/50">Notifications</div>
                        <!-- Dynamic content container -->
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
                    <!-- UPDATED: Profile dropdown now matches staff.php -->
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
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                <div class="card data-card">
                    <p class="data-card-title">Total Revenue (Completed)</p>
                    <p class="data-card-value skeleton-text" id="stat-total-revenue">₱0</p>
                    <div class="flex items-center text-success text-sm mt-2" id="stat-total-revenue-desc">
                        <span class="material-icons text-base mr-1">trending_up</span>
                        All completed orders
                    </div>
                </div>
                <div class="card data-card">
                    <p class="data-card-title">New Work Orders (Today)</p>
                    <p class="data-card-value skeleton-text" id="stat-new-orders">0</p>
                    <div class="flex items-center text-warning text-sm mt-2" id="stat-new-orders-desc">
                        <span class="material-icons text-base mr-1">schedule</span>
                        Loading...
                    </div>
                </div>
                <div class="card data-card">
                    <p class="data-card-title">Total Tyre Stock</p>
                    <p class="data-card-value skeleton-text" id="stat-total-stock">0</p>
                    <div class="flex items-center text-primary text-sm mt-2" id="stat-total-stock-desc">
                        <span class="material-icons text-base mr-1">inventory_2</span>
                        All tyre units
                    </div>
                </div>
                <div class="card data-card">
                    <p class="data-card-title">Active Staff</p>
                    <p class="data-card-value skeleton-text" id="stat-active-staff">0</p>
                    <div class="flex items-center text-success text-sm mt-2" id="stat-active-staff-desc">
                        <span class="material-icons text-base mr-1">person_add_alt_1</span>
                        Staff & Manager accounts
                    </div>
                </div>
            </div>

            <div class="mt-8 grid grid-cols-1 lg:grid-cols-3 gap-6">
                <div class="lg:col-span-2">
                    <div id="revenue-chart-trigger" class="cursor-pointer group">
                        <h2 class="text-xl font-display text-text-main mb-4 border-b border-border-color/50 pb-2 group-hover:text-primary transition duration-200">Revenue Trends (Last 6 Months - PHP) <span class="material-icons text-sm align-middle ml-1 text-secondary group-hover:text-primary">zoom_out_map</span></h2>
                    </div>
                    <div class="card p-6 chart-container">
                        <canvas id="revenueChart"></canvas>
                    </div>
                </div>
                <div>
                    <h2 class="text-xl font-display text-text-main mb-4 border-b border-border-color/50 pb-2">Real-time Alerts</h2>
                    <div class="card p-4 space-y-3 max-h-[400px] overflow-y-auto">
                        <!-- Real-time alerts content remains -->
                        <div class="flex items-start p-3 rounded-lg bg-danger/10 border border-danger/50">
                            <span class="material-icons text-danger mr-3 mt-1 text-lg">priority_high</span>
                            <div>
                                <p class="text-sm font-bold text-danger">High Priority Work Order</p>
                                <p class="text-xs text-text-main">WO#1098 - Urgent tire replacement. ETA: 2 hours.</p>
                            </div>
                        </div>
                        <div class="flex items-start p-3 rounded-lg bg-warning/10 border border-warning/50">
                            <span class="material-icons text-warning mr-3 mt-1 text-lg">warning</span>
                            <div>
                                <p class="text-sm font-bold text-warning">Low Stock: All-Season 205/55R16</p>
                                <p class="text-xs text-text-main">Only 5 units remaining. Re-order immediately.</p>
                            </div>
                        </div>
                        <div class="flex items-start p-3 rounded-lg bg-primary/10 border border-border-color/50">
                            <span class="material-icons text-primary mr-3 mt-1 text-lg">access_time</span>
                            <div>
                                <p class="text-sm font-bold text-primary">Staff Overtime Alert</p>
                                <p class="text-xs text-text-main">John Doe has logged 9 hours today. Review schedule.</p>
                            </div>
                        </div>
                        <p class="text-center text-xs text-secondary pt-2">System operational. No critical alerts.</p>
                    </div>
                </div>
            </div>

            <div class="mt-8 grid grid-cols-1 lg:grid-cols-2 gap-6">
                 <div>
                    <h2 class="text-xl font-display text-text-main mb-4 border-b border-border-color/50 pb-2">Work Order Status Breakdown</h2>
                    <div class="card p-6 chart-container max-w-lg mx-auto">
                        <canvas id="workOrderStatusChart"></canvas>
                    </div>
                </div>
                <div>
                    <h2 class="text-xl font-display text-text-main mb-4 border-b border-border-color/50 pb-2">Recent Transactions</h2>
                    <div class="card p-0 overflow-hidden">
                        <div class="max-h-[380px] overflow-y-auto">
                            <table class="min-w-full divide-y divide-border-color/50">
                                <thead>
                                    <tr>
                                        <th class="table-header text-left">WO ID</th>
                                        <th class="table-header text-left">Client</th>
                                        <th class="table-header text-right">Amount (₱)</th>
                                    </tr>
                                </thead>
                                <tbody id="transactions-table-body" class="divide-y divide-border-color/50">
                                    <tr>
                                        <td colspan="3" class="p-4 text-center text-secondary">
                                            <span class="material-icons animate-spin mr-2">refresh</span>
                                            Loading transactions...
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="p-4 bg-bg-light/50 text-center border-t border-border-color/50">
                            <a href="payments.php" class="text-primary hover:underline text-sm font-bold flex items-center justify-center">
                                <span class="material-icons text-base mr-1">trending_flat</span>
                                View All Transactions
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-8 text-center">
                <button id="refresh-data-button" class="primary-button flex items-center mx-auto">
                    <span class="material-icons mr-2">refresh</span>
                    Refresh Manager Data
                </button>
            </div>
        </main>
    </div>
</div>

<!-- UPDATED: Include path changed to the new manager-settings.php -->
<?php include 'manager-settings.php'; ?>

<div id="chart-modal" class="fixed inset-0 z-[100] hidden items-center justify-center p-4 bg-black/90 backdrop-blur-sm transition-opacity duration-300 opacity-0">
    </div>

<script src="../../assets/js/settings-modal.js"></script>
<!-- ADDED: notifications.js script -->
<script src="../../assets/js/manager/notifications.js"></script>
<script>
    // --- Chart.js Global Instances ---
    let revenueChartInstance = null;
    let workOrderStatusChartInstance = null;
    let modalRevenueChartInstance = null; // For the popup modal

    // --- Utility Functions ---
    const formatCurrency = (value) => {
        if (typeof value !== 'number') {
            value = parseFloat(value) || 0;
        }
        return new Intl.NumberFormat('en-PH', {
            style: 'currency',
            currency: 'PHP',
            minimumFractionDigits: 2, // Use 2 for currency
            maximumFractionDigits: 2
        }).format(value);
    };

    const formatCurrencyShort = (value) => {
        if (typeof value !== 'number') {
            value = parseFloat(value) || 0;
        }
        // Format to 0 decimal places for the large chart
        return new Intl.NumberFormat('en-PH', {
            style: 'currency',
            currency: 'PHP',
            minimumFractionDigits: 0,
            maximumFractionDigits: 0
        }).format(value);
    };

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
        
        // Also show error states in the dynamic sections
        const transactionsBody = document.getElementById('transactions-table-body');
        if(transactionsBody) {
            transactionsBody.innerHTML = `<tr><td colspan="3" class="p-4 text-center text-danger">${message}</td></tr>`;
        }
        // Note: Notification count logic is now handled in updateNotifications
        
        setTimeout(() => hideLoading(button, originalText), 3000); // Reset after 3s
    }

    function hideLoading(button, originalText) {
         button.disabled = false;
         button.innerHTML = `<span class="material-icons mr-2">refresh</span> ${originalText}`;
    }

    // --- UI Update Functions ---

    /**
     * Populates the 4 main statistic cards
     * @param {object} stats - The stats data from the backend
     */
    function updateStatCards(stats) {
        document.getElementById('stat-total-revenue').textContent = formatCurrencyShort(stats.total_revenue || 0);
        document.getElementById('stat-total-revenue').classList.remove('skeleton-text');
        
        document.getElementById('stat-new-orders').textContent = stats.new_orders || 0;
        document.getElementById('stat-new-orders').classList.remove('skeleton-text');
        
        document.getElementById('stat-total-stock').textContent = stats.total_stock || 0;
        document.getElementById('stat-total-stock').classList.remove('skeleton-text');
        
        document.getElementById('stat-active-staff').textContent = stats.active_staff || 0;
        document.getElementById('stat-active-staff').classList.remove('skeleton-text');

        // Update sub-text for new orders
        const newOrdersDesc = document.getElementById('stat-new-orders-desc');
        if (stats.new_orders > 0) {
             newOrdersDesc.innerHTML = `<span class="material-icons text-base mr-1">schedule</span> ${stats.new_orders} new today`;
             newOrdersDesc.className = "flex items-center text-warning text-sm mt-2";
        } else {
             newOrdersDesc.innerHTML = `<span class="material-icons text-base mr-1">check_circle</span> No new orders today`;
             newOrdersDesc.className = "flex items-center text-success text-sm mt-2";
        }
    }

    /**
     * Creates or updates the Revenue Line Chart
     * @param {Array} chartData - Data from backend (action=revenue_chart)
     */
    function updateRevenueChart(chartData) {
        const ctx = document.getElementById('revenueChart').getContext('2d');
        
        // Use 'short' for month and '2-digit' for year, e.g., "Nov '25"
        const labels = chartData.map(d => new Date(d.month + '-02').toLocaleString('default', { month: 'short', year: '2-digit' }));
        const data = chartData.map(d => d.monthly_revenue);

        if (revenueChartInstance) {
            revenueChartInstance.destroy();
        }

        revenueChartInstance = new Chart(ctx, {
            type: 'line',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Monthly Revenue (₱)',
                    data: data,
                    borderColor: '#00e5ff',
                    backgroundColor: 'rgba(0, 229, 255, 0.1)',
                    borderWidth: 2,
                    pointBackgroundColor: '#00e5ff',
                    tension: 0.4,
                    fill: true,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: 'rgba(26, 42, 68, 0.9)',
                        titleFont: { family: 'Orbitron, sans-serif' },
                        bodyFont: { family: 'Roboto, sans-serif' },
                        borderColor: '#00e5ff',
                        borderWidth: 1,
                        cornerRadius: 8,
                        callbacks: {
                            label: (context) => formatCurrency(context.raw),
                        }
                    }
                },
                scales: {
                    x: {
                        ticks: { color: '#8899a8' },
                        grid: { display: false }
                    },
                    y: {
                        ticks: {
                            color: '#8899a8',
                            callback: (value) => formatCurrencyShort(value)
                        },
                        grid: { color: 'rgba(0, 229, 255, 0.1)' }
                    }
                }
            }
        });
    }

    /**
     * Creates or updates the Work Order Status Doughnut Chart
     * @param {Array} statusData - Data from backend (action=order_status_chart)
     */
    function updateOrderStatusChart(statusData) {
        const ctx = document.getElementById('workOrderStatusChart').getContext('2d');

        const labels = [];
        const data = [];
        const colors = [];

        const colorMap = {
            'pending': '#ef4444',     // danger
            'in-progress': '#00e5ff', // primary
            'completed': '#10b981',    // success (matching "complete" from JS)
            'on-hold': '#f59e0b',    // warning
            'cancelled': '#8899a8'    // secondary
        };

        statusData.forEach(item => {
            const label = item.status.charAt(0).toUpperCase() + item.status.slice(1);
            labels.push(label);
            data.push(item.status_count);
            // Match against 'completed' as well
            const statusKey = item.status.toLowerCase() === 'complete' ? 'completed' : item.status.toLowerCase();
            colors.push(colorMap[statusKey] || '#c9d1d9');
        });

        if (workOrderStatusChartInstance) {
            workOrderStatusChartInstance.destroy();
        }

        workOrderStatusChartInstance = new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: labels,
                datasets: [{
                    data: data,
                    backgroundColor: colors,
                    borderColor: '#0a192f',
                    borderWidth: 2,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '70%',
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            color: '#c9d1d9',
                            font: { family: 'Roboto, sans-serif' }
                        }
                    },
                    tooltip: {
                        backgroundColor: 'rgba(26, 42, 68, 0.9)',
                        titleFont: { family: 'Orbitron, sans-serif' },
                        bodyFont: { family: 'Roboto, sans-serif' },
                        borderColor: '#00e5ff',
                        borderWidth: 1,
                        cornerRadius: 8,
                        callbacks: {
                            label: (context) => ` ${context.label}: ${context.raw} orders`,
                        }
                    }
                }
            }
        });
    }

    /**
     * Populates the Recent Transactions table
     * @param {Array} transactions - Data from backend
     */
    function updateTransactionsTable(transactions) {
        const tbody = document.getElementById('transactions-table-body');
        tbody.innerHTML = ''; // Clear loading state

        if (!transactions || transactions.length === 0) {
            tbody.innerHTML = `<tr><td colspan="3" class="p-4 text-center text-secondary">No recent transactions found.</td></tr>`;
            return;
        }

        transactions.forEach(tx => {
            const row = document.createElement('tr');
            row.className = 'hover:bg-bg-light/50 transition duration-150';
            row.innerHTML = `
                <td class="p-4 text-text-main font-bold">WO#${tx.id}</td>
                <td class="p-4 text-secondary">${tx.client || 'N/A'}</td>
                <td class="p-4 text-right text-success font-bold">${formatCurrency(tx.amount)}</td>
            `;
            tbody.appendChild(row);
        });
    }

    /**
     * Updates the notification icon and dropdown
     * @param {object} notifications - Data from backend
     */
    function updateNotifications(notifications) {
        const countSpan = document.getElementById('notification-count');
        const header = document.getElementById('notification-dropdown-header');
        const list = document.getElementById('notification-dropdown-list');

        list.innerHTML = ''; // Clear loading state

        if (notifications.total > 0) {
            countSpan.textContent = notifications.total;
            countSpan.classList.remove('hidden');
            header.textContent = `Notifications (${notifications.total} Unread)`;

            if (notifications.pending_orders > 0) {
                const item = document.createElement('a');
                item.href = 'orders.php';
                item.className = 'block px-4 py-2 text-sm text-text-main hover:bg-bg-light hover:text-primary border-b border-border-color/50';
                item.innerHTML = `
                    <p class="font-bold text-warning">${notifications.pending_orders} Pending Order(s)</p>
                    <p class="text-xs text-secondary">Review new and pending work orders.</p>
                `;
                list.appendChild(item);
            }

            if (notifications.low_stock_items > 0) {
                const item = document.createElement('a');
                item.href = 'inventory.php';
                item.className = 'block px-4 py-2 text-sm text-text-main hover:bg-bg-light hover:text-primary';
                item.innerHTML = `
                    <p class="font-bold text-danger">${notifications.low_stock_items} Low Stock Item(s)</p>
                    <p class="text-xs text-secondary">Tyre stock is running low. Re-order needed.</p>
                `;
                list.appendChild(item);
            }
            
            // Add a fallback if items exist but aren't the ones we check for
            if (list.innerHTML === '') {
                 list.innerHTML = `<p class="p-4 text-sm text-center text-secondary">You have ${notifications.total} general notifications.</p>`;
            }

        } else {
            countSpan.classList.add('hidden');
            header.textContent = 'No New Notifications';
            list.innerHTML = `<p class="p-4 text-sm text-center text-secondary">You're all caught up!</p>`;
        }
    }

    // --- Main Data Fetching Function ---
    async function fetchDashboardData() {
        const refreshButton = document.getElementById('refresh-data-button');
        const originalButtonText = "Refresh Manager Data";
        showLoading(refreshButton);
        
        const backendURL = '../../backend/manager-backend/dashboard_backend.php';

        try {
            // Fetch all data in parallel
            const [statsRes, revenueRes, statusRes, transactionsRes, notificationsRes] = await Promise.all([
                fetch(`${backendURL}?action=stats`),
                fetch(`${backendURL}?action=revenue_chart`),
                fetch(`${backendURL}?action=order_status_chart`),
                fetch(`${backendURL}?action=recent_transactions`),
                fetch(`${backendURL}?action=notifications`)
            ]);

            // Check all responses
            const responses = [statsRes, revenueRes, statusRes, transactionsRes, notificationsRes];
            for (const res of responses) {
                if (!res.ok) {
                    throw new Error(`Network response was not ok (status: ${res.status})`);
                }
            }

            const statsJson = await statsRes.json();
            const revenueJson = await revenueRes.json();
            const statusJson = await statusRes.json();
            const transactionsJson = await transactionsRes.json();
            const notificationsJson = await notificationsRes.json();

            // Check for backend errors
            const jsons = [statsJson, revenueJson, statusJson, transactionsJson, notificationsJson];
            for (const json of jsons) {
                if (json.status !== 'success') {
                    console.error("Backend error:", json.message);
                    throw new Error(json.message || 'Backend returned an error');
                }
            }

            // Update all UI components with new data
            updateStatCards(statsJson.data);
            updateRevenueChart(revenueJson.data);
            updateOrderStatusChart(statusJson.data);
            updateTransactionsTable(transactionsJson.data);
            updateNotifications(notificationsJson.data);

            showSuccess(refreshButton, "Data Refreshed", originalButtonText);

        } catch (error) {
            console.error('Failed to fetch dashboard data:', error);
            showError(refreshButton, error.message || "Refresh Failed", originalButtonText);
            // Update notification UI on error
            updateNotifications({ total: 1, pending_orders: 0, low_stock_items: 0 }); 
            const list = document.getElementById('notification-dropdown-list');
            list.innerHTML = `<div class="p-3 bg-danger/20 text-danger text-sm">
                                <span class="material-icons text-base align-bottom mr-1">error</span>
                                Failed to load data.
                              </div>`;
            document.getElementById('notification-count').textContent = '!';
        }
    }

    // --- ================================================= --
    // --- START: REPLACEMENT SCRIPT BLOCK (from staff.php) ---
    // --- ================================================= --
    
    // ADDED: closeProfileDropdown function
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
    function toggleNotificationDropdown(event) {
        event.stopPropagation();
        const dropdown = document.getElementById('notification-dropdown');
        if (dropdown.classList.contains('opacity-0')) {
            // Close profile dropdown if it's open
            const profileDropdown = document.getElementById('profile-dropdown');
            if (profileDropdown.classList.contains('opacity-100')) {
                 profileDropdown.classList.remove('opacity-100', 'scale-100');
                 profileDropdown.classList.add('opacity-0', 'scale-95', 'pointer-events-none');
                 document.getElementById('profile-arrow').classList.remove('rotate-180');
            }
            
            dropdown.classList.remove('opacity-0', 'scale-95', 'pointer-events-none');
            dropdown.classList.add('opacity-100', 'scale-100');
        } else {
            dropdown.classList.remove('opacity-100', 'scale-100');
            dropdown.classList.add('opacity-0', 'scale-95', 'pointer-events-none');
        }
    }
    document.addEventListener('click', (event) => {
        const profileDropdown = document.getElementById('profile-dropdown');
        const profileButton = document.getElementById('profile-icon-button');
        const notificationDropdown = document.getElementById('notification-dropdown');
        const notificationButton = document.getElementById('notification-icon-button');

        // Close profile dropdown
        if (profileDropdown && !profileDropdown.contains(event.target) && !profileButton.contains(event.target)) {
            // UPDATED: Use the new close function
            closeProfileDropdown();
        }

        // Close notification dropdown
        if (notificationDropdown && !notificationDropdown.contains(event.target) && !notificationButton.contains(event.target)) {
            notificationDropdown.classList.remove('opacity-100', 'scale-100');
            notificationDropdown.classList.add('opacity-0', 'scale-95', 'pointer-events-none');
        }
    });
    
    // This function is defined in settings-modal.js, but we ensure it's callable
    // from the inline 'onclick' attribute.
    /* * REMOVED CONFLICTING openSettingsModal(event) function.
     * The 'onclick' attribute in the HTML will now correctly call 
     * the global openSettingsModal() function defined in settings-modal.js.
     */
    
    // --- =============================================== --
    // --- END: REPLACEMENT SCRIPT BLOCK (from staff.php) ---
    // --- =============================================== --


    function setActiveLink() {
        const currentPath = window.location.pathname.split('/').pop();
        const links = document.querySelectorAll('.sidebar-link');
        links.forEach(link => {
            const href = link.getAttribute('href').split('/').pop();
            if (href === currentPath || (currentPath === '' && href === 'manager-dashboard.php') || (currentPath === '' && href === 'dashboard.php')) {
                link.classList.add('active');
            } else {
                link.classList.remove('active');
            }
        });
    }

    // --- Page Initialization ---
    window.onload = function() {
        setActiveLink();
        
        // ADDED: Setup notification dropdown from notifications.js
        if (typeof setupNotificationDropdown === 'function') {
            setupNotificationDropdown();
        } else {
            // Fallback for inline script if notifications.js fails to load
            console.warn("notifications.js not found, using inline fallback.");
            document.getElementById('notification-icon-button').addEventListener('click', toggleNotificationDropdown);
        }
        
        // Fetch data on load
        fetchDashboardData(); 

        // Attach listener for the refresh button
        document.getElementById('refresh-data-button').addEventListener('click', fetchDashboardData);
    };
</script>

</body>
</html>