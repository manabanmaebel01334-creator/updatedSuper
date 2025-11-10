<!DOCTYPE html>
<html lang="en" class="dark">
<head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Manager Payments Dashboard</title>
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
                        fontSize: '0.75rem', /* text-xs */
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
    .data-card-value {
        font-family: 'Orbitron', sans-serif;
        color: var(--primary);
        font-size: 2.25rem;
        font-weight: 700;
        margin-top: 0.25rem;
        min-height: 36px; /* For loading */
    }
    .data-card-title {
        font-family: 'Orbitron', sans-serif;
        color: var(--text-secondary);
        font-size: 0.875rem;
    }
    .payment-status-badge {
        display: inline-block;
        padding: 0.25rem 0.75rem;
        border-radius: 9999px;
        font-size: 0.75rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }
    .payment-status-badge.paid, .payment-status-badge.complete {
        background-color: rgba(16, 185, 129, 0.1);
        color: #10b981;
        border: 1px solid rgba(16, 185, 129, 0.5);
    }
    .payment-status-badge.pending {
        background-color: rgba(239, 68, 68, 0.1); /* danger */
        color: #ef4444; /* danger */
        border: 1px solid rgba(239, 68, 68, 0.5);
    }
    .payment-status-badge.in-progress {
        background-color: rgba(0, 229, 255, 0.1); /* primary */
        color: #00e5ff; /* primary */
        border: 1px solid rgba(0, 229, 255, 0.5);
    }
    .payment-status-badge.on-hold {
        background-color: rgba(245, 158, 11, 0.1); /* warning */
        color: #f59e0b; /* warning */
        border: 1px solid rgba(245, 158, 11, 0.5);
    }
    .payment-status-badge.failed, .payment-status-badge.cancelled {
        background-color: rgba(140, 140, 140, 0.1);
        color: #8899a8;
        border: 1px solid rgba(140, 140, 140, 0.5);
    }
    /* Skeleton loader from dashboard */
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
            <a href="payments.php" class="flex items-center sidebar-link active p-3">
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
            <!-- Stat Cards -->
            <!-- UPDATED: grid-cols-4 to grid-cols-2 -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                <div class="card p-6">
                    <p class="data-card-title">Total Revenue (Month)</p>
                    <p class="data-card-value skeleton-text" id="stat-revenue-month">₱0</p>
                    <div class="flex items-center text-success text-sm mt-2">
                        <span class="material-icons text-base mr-1">trending_up</span>
                        Current Month
                    </div>
                </div>
                <div class="card p-6">
                    <p class="data-card-title">Pending Payments</p>
                    <p class="data-card-value skeleton-text" id="stat-pending-count">0</p>
                    <div class="flex items-center text-warning text-sm mt-2">
                        <span class="material-icons text-base mr-1">receipt</span>
                        Total: <span id="stat-pending-total">₱0</span>
                    </div>
                </div>
                <!-- REMOVED: Static Card Transactions card -->
                <!-- REMOVED: Static Successful Payments card -->
            </div>

            <!-- Charts -->
            <!-- UPDATED: lg:grid-cols-3 to lg:grid-cols-1 -->
            <div class="grid grid-cols-1 gap-6">
                <!-- UPDATED: Removed lg:col-span-2 -->
                <div>
                    <div id="revenue-chart-trigger" class="cursor-pointer group">
                        <h2 class="text-xl font-display text-text-main mb-4 border-b border-border-color/50 pb-2 group-hover:text-primary transition duration-200" onclick="openChartModal(event)">Monthly Revenue Trend (Last 12 Months) <span class="material-icons text-sm align-middle ml-1 text-secondary group-hover:text-primary">zoom_out_map</span></h2>
                    </div>
                    <div class="card p-6 h-[400px] relative">
                        <canvas id="monthlyRevenueChart"></canvas>
                        <div id="revenue-chart-loader" class="absolute inset-0 flex items-center justify-center bg-bg-card/50">
                            <span class="material-icons text-primary text-3xl animate-spin">sync</span>
                        </div>
                    </div>
                </div>
                <!-- REMOVED: Static Payment Method Breakdown chart -->
            </div>

            <!-- Transactions Log -->
            <div class="mt-8">
                <h2 class="text-xl font-display text-text-main mb-4 border-b border-border-color/50 pb-2">Recent Transactions Log</h2>
                <div class="card p-0 overflow-hidden">
                    <div class="max-h-[380px] overflow-y-auto">
                        <table class="min-w-full divide-y divide-border-color/50">
                            <thead>
                                <tr>
                                    <th class="table-header text-left">WO ID</th>
                                    <th class="table-header text-left">Client</th>
                                    <th class="table-header text-right">Amount (₱)</th>
                                    <!-- REMOVED: Static Method column -->
                                    <th class="table-header text-left">Status</th>
                                    <th class="table-header text-left">Date</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-border-color/50" id="transactions-table-body">
                                <!-- Loading state -->
                                <tr>
                                    <!-- UPDATED: colspan from 6 to 5 -->
                                    <td colspan="5" class="p-4 text-center text-secondary">
                                        <span class="material-icons animate-spin">sync</span>
                                        Loading transactions...
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="p-4 bg-bg-light/50 text-center border-t border-border-color/50">
                        <a href="#" class="text-primary hover:underline text-sm font-bold flex items-center justify-center">
                            <span class="material-icons text-base mr-1">trending_flat</span>
                            View All Transactions
                        </a>
                    </div>
                </div>
            </div>

            <!-- Refresh Button -->
            <div class="mt-8 text-center">
                <button id="refresh-payments-button" class="primary-button flex items-center mx-auto">
                    <span class="material-icons mr-2">refresh</span>
                    Refresh Payments Data
                </button>
            </div>
        </main>
    </div>
</div>

<!-- Chart Modal -->
<div id="payments-chart-modal" class="fixed inset-0 z-[100] hidden items-center justify-center p-4 bg-black/90 backdrop-blur-sm transition-opacity duration-300 opacity-0">
    <div class="bg-bg-card rounded-xl shadow-glow-primary w-full max-w-5xl p-6 relative transform scale-95 transition-transform duration-300">
        <button onclick="closeChartModal()" class="absolute top-4 right-4 text-primary hover:text-danger transition duration-200">
            <span class="material-icons text-3xl">close</span>
        </button>
        <h3 id="modal-chart-title" class="text-2xl font-display text-primary mb-4 pb-2 border-b border-border-color/50">Full Monthly Revenue Chart View</h3>
        <div class="w-full h-[500px] chart-container">
            <canvas id="modalMonthlyRevenueChart"></canvas>
        </div>
        <div class="mt-4 text-secondary text-sm">
            This detailed view provides a comprehensive breakdown of monthly revenue performance. Click the close button or press ESC to return to the dashboard.
        </div>
    </div>
</div>

<!-- UPDATED: Include path changed to the new manager-settings.php -->
<?php include 'manager-settings.php'; ?>

<script src="../../assets/js/settings-modal.js"></script>
<!-- UPDATED: Changed from notification.js to notifications.js -->
<script src="../../assets/js/manager/notifications.js"></script>
<!-- BEGIN: payments.js logic -->
<script>
// --- Global Chart Instances ---
let revenueChartInstance = null;
let modalRevenueChartInstance = null;
// REMOVED: methodChartInstance

// --- Global Data Store ---
let revenueChartDataStore = { labels: [], datasets: [] }; // Store for modal
// REMOVED: Static paymentMethodDataStore

// --- Helper Functions ---
const formatCurrency = (value) => {
    if (typeof value !== 'number') {
        value = parseFloat(value) || 0;
    }
    return new Intl.NumberFormat('en-PH', {
        style: 'currency',
        currency: 'PHP',
        minimumFractionDigits: 2
    }).format(value);
};

const formatDate = (dateString) => {
    if (!dateString) return 'N/A';
    return new Date(dateString).toLocaleDateString('en-CA'); // YYYY-MM-DD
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

// Button Loading State Helpers
function showLoading(button, message = "Loading...") {
    button.disabled = true;
    button.innerHTML = `<span class="material-icons animate-spin mr-2">sync</span> ${message}`;
}
function showSuccess(button, message = "Data Refreshed", originalText) {
    button.disabled = true;
    button.innerHTML = `<span class="material-icons mr-2">check</span> ${message}`;
    setTimeout(() => hideLoading(button, originalText), 2000); 
}
function showError(button, message = "Refresh Failed", originalText) {
    button.disabled = true;
    button.innerHTML = `<span class="material-icons mr-2">error</span> ${message}`;
    setTimeout(() => hideLoading(button, originalText), 3000); 
}
function hideLoading(button, originalText) {
    button.disabled = false;
    button.innerHTML = `<span class="material-icons mr-2">refresh</span> ${originalText}`;
}

// --- Data Population Functions ---

function updateStatCards(stats) {
    const revenueCard = document.getElementById('stat-revenue-month');
    const pendingCountCard = document.getElementById('stat-pending-count');
    const pendingTotalEl = document.getElementById('stat-pending-total');

    revenueCard.textContent = formatCurrency(stats.revenue_month || 0);
    revenueCard.classList.remove('skeleton-text');

    pendingCountCard.textContent = stats.pending_count || 0;
    pendingCountCard.classList.remove('skeleton-text');
    
    pendingTotalEl.textContent = formatCurrency(stats.pending_total || 0);
}

function renderTransactionsTable(transactions) {
    const tableBody = document.getElementById('transactions-table-body');
    if (transactions.length === 0) {
        tableBody.innerHTML = `
            <!-- UPDATED: colspan from 6 to 5 -->
            <tr><td colspan="5" class="p-4 text-center text-secondary">
                No recent transactions found.
            </td></tr>`;
        return;
    }
    
    tableBody.innerHTML = transactions.map(tx => {
        const statusInfo = getStatusInfo(tx.status);
        // REMOVED: Static paymentMethod logic
        
        return `
            <tr class="hover:bg-bg-light/50 transition duration-150">
                <td class="p-4 text-secondary font-mono">WO#${tx.id}</td>
                <td class="p-4 text-text-main font-bold">${tx.client_name || 'N/A'}</td>
                <td class="p-4 text-right text-success font-bold">${formatCurrency(tx.amount)}</td>
                <!-- REMOVED: Static paymentMethod <td> -->
                <td class="p-4"><span class="payment-status-badge ${statusInfo.cssClass}">${statusInfo.text}</span></td>
                <td class="p-4 text-secondary">${formatDate(tx.created_at)}</td>
            </tr>
        `;
    }).join('');
}

// --- Chart Drawing Functions ---

// 1. Monthly Revenue Chart (Main Dashboard View)
function drawMonthlyRevenueChart(chartData) {
    const ctx = document.getElementById('monthlyRevenueChart');
    if (!ctx) return;
    document.getElementById('revenue-chart-loader').style.display = 'flex';

    // Process data
    const labels = chartData.map(d => new Date(d.month + '-02').toLocaleString('default', { month: 'short', year: '2-digit' }));
    const data = chartData.map(d => d.monthly_revenue);
    
    // Store for modal
    revenueChartDataStore = {
        labels: labels,
        datasets: [{
            label: 'Monthly Revenue (PHP)',
            data: data,
            borderColor: '#00e5ff',
            backgroundColor: 'rgba(0, 229, 255, 0.2)',
            tension: 0.4,
            fill: true,
            pointBackgroundColor: '#00e5ff',
            pointBorderColor: '#0a192f',
            pointHoverRadius: 6,
            borderWidth: 3,
        }]
    };

    if (revenueChartInstance) revenueChartInstance.destroy();
    
    revenueChartInstance = new Chart(ctx, {
        type: 'line',
        data: revenueChartDataStore,
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        label: (context) => `${context.dataset.label}: ${formatCurrency(context.raw)}`
                    },
                    backgroundColor: 'rgba(26, 42, 68, 0.9)',
                    titleColor: '#00e5ff',
                    bodyColor: '#c9d1d9',
                    borderColor: '#00e5ff',
                    borderWidth: 1,
                    cornerRadius: 8,
                }
            },
            scales: {
                y: {
                    grid: { color: 'rgba(0, 229, 255, 0.1)' },
                    ticks: {
                        color: '#8899a8',
                        callback: (value) => '₱' + (value / 1000).toFixed(0) + 'k'
                    },
                    title: { display: true, text: 'Revenue (PHP)', color: '#00e5ff', font: { size: 14 } }
                },
                x: {
                    grid: { display: false },
                    ticks: { color: '#8899a8' }
                }
            }
        }
    });
    document.getElementById('revenue-chart-loader').style.display = 'none';
}

// 2. Monthly Revenue Chart (Modal Full View)
window.drawModalMonthlyRevenueChart = function() {
    const ctx = document.getElementById('modalMonthlyRevenueChart');
    if (!ctx) return;
    if (modalRevenueChartInstance) modalRevenueChartInstance.destroy();
    
    modalRevenueChartInstance = new Chart(ctx, {
        type: 'line',
        data: revenueChartDataStore, // Use the stored data
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: true, labels: { color: '#c9d1d9' } },
                tooltip: {
                    callbacks: {
                        label: (context) => formatCurrency(context.raw),
                    },
                    backgroundColor: 'rgba(26, 42, 68, 0.9)',
                    titleColor: '#00e5ff',
                    bodyColor: '#c9d1d9',
                    borderColor: '#00e5ff',
                    borderWidth: 1,
                    cornerRadius: 8,
                }
            },
            scales: {
                y: {
                    grid: { color: 'rgba(0, 229, 255, 0.15)' },
                    ticks: {
                        color: '#8899a8',
                        callback: (value) => formatCurrency(value) // Show full value
                    },
                    title: { display: true, text: 'Revenue (PHP)', color: '#00e5ff', font: { size: 16 } }
                },
                x: {
                    grid: { display: false },
                    ticks: { color: '#8899a8' }
                }
            }
        }
    });
}

// REMOVED: Static drawPaymentMethodChart function

// --- Main Data Fetching Function ---
async function fetchPaymentsData() {
    const refreshButton = document.getElementById('refresh-payments-button');
    const originalButtonText = "Refresh Payments Data";
    showLoading(refreshButton);

    // Set loading states
    document.getElementById('revenue-chart-loader').style.display = 'flex';
    document.getElementById('transactions-table-body').innerHTML = `
        <!-- UPDATED: colspan from 6 to 5 -->
        <tr><td colspan="5" class="p-4 text-center text-secondary">
            <span class="material-icons animate-spin">sync</span> Loading transactions...
        </td></tr>`;
    document.getElementById('stat-revenue-month').classList.add('skeleton-text');
    document.getElementById('stat-pending-count').classList.add('skeleton-text');

    try {
        const response = await fetch('../../backend/manager-backend/payments_backend.php?action=get_data');
        if (!response.ok) throw new Error(`HTTP error! status: ${response.status}`);
        
        const result = await response.json();
        if (result.status !== 'success') throw new Error(result.message || 'Failed to load data');
        
        const data = result.data;

        // Populate all dynamic elements
        updateStatCards(data.stats);
        renderTransactionsTable(data.transactions);
        drawMonthlyRevenueChart(data.revenue_chart);
        
        showSuccess(refreshButton, "Data Refreshed", originalButtonText);

    } catch (error) {
        console.error('Error fetching payments data:', error);
        showError(refreshButton, "Refresh Failed", originalButtonText);
        document.getElementById('transactions-table-body').innerHTML = `
            <!-- UPDATED: colspan from 6 to 5 -->
            <tr><td colspan="5" class="p-4 text-center text-danger">
                <span class="material-icons mr-2">error</span> Failed to load transactions.
            </td></tr>`;
    } finally {
        // Hide loaders regardless of outcome
        document.getElementById('revenue-chart-loader').style.display = 'none';
        document.getElementById('stat-revenue-month').classList.remove('skeleton-text');
        document.getElementById('stat-pending-count').classList.remove('skeleton-text');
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


// --- Page Initialization ---
document.addEventListener('DOMContentLoaded', () => {
    // ADDED: Setup notification dropdown from notifications.js
    if (typeof setupNotificationDropdown === 'function') {
        setupNotificationDropdown();
    } else {
        console.warn("notifications.js not found.");
    }

    // Fetch dynamic data
    fetchPaymentsData();
    
    // REMOVED: Static chart drawing
    
    // Wire up refresh button
    document.getElementById('refresh-payments-button').addEventListener('click', fetchPaymentsData);
});

// Chart Modal logic (specific to this page)
function openChartModal(event) {
    event.preventDefault();
    const modal = document.getElementById('payments-chart-modal');
    if (modal) {
        modal.classList.remove('hidden', 'opacity-0');
        modal.classList.add('flex');
        setTimeout(() => {
            modal.classList.remove('opacity-0');
            modal.querySelector('div').classList.remove('scale-95');
            if (window.drawModalMonthlyRevenueChart) {
                window.drawModalMonthlyRevenueChart();
            }
        }, 50);
    }
}
function closeChartModal() {
    const modal = document.getElementById('payments-chart-modal');
    if (modal) {
        modal.classList.add('opacity-0');
        modal.querySelector('div').classList.add('scale-95');
        setTimeout(() => {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }, 300);
    }
}
document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape') {
        closeChartModal();
    }
});

</script>
</body>
</html>