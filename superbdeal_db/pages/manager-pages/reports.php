<?php
// =========================================================
// 1. PHP BLOCK TO HANDLE REPORT DOWNLOAD REQUESTS
// This block must be placed at the very top of the file
// before any HTML is sent to the browser.
// =========================================================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'generate_report') {
    // Collect parameters from the form submission
    $report_type = $_POST['report_type'] ?? 'unknown';
    $start_date = $_POST['start_date'] ?? 'N/A'; // These will be used for custom report modal
    $end_date = $_POST['end_date'] ?? 'N/A';     // These will be used for custom report modal
    $output_format = $_POST['output_format'] ?? 'pdf';

    // *** IMPORTANT: Logic for the main dashboard export ***
    // The main dashboard export uses 'report-type-filter' for the type, 
    // but doesn't have start/end dates. We'll use today's date for the filename.
    $report_filter_type = $_POST['report_filter_type'] ?? $report_type;
    $today_date = date('Y-m-d');

    // Determine the filename based on which button was clicked
    if ($report_filter_type !== 'unknown') {
        // This is the dashboard export
        $safe_report_type = preg_replace('/[^a-zA-Z0-9-]/', '_', $report_filter_type);
        $filename = "Summary_Report_{$safe_report_type}_{$today_date}." . $output_format;
    } else {
        // This is the modal export
        $safe_report_type = preg_replace('/[^a-zA-Z0-9-]/', '_', $report_type);
        $filename = "Custom_Report_{$safe_report_type}_{$start_date}_to_{$end_date}." . $output_format;
    }
    
    // ===================================================
    // CRITICAL SERVER-SIDE LOGIC: 
    // This is where you would call your report generation library/function.
    // Replace this placeholder logic with your actual PHP report generation code.
    // ===================================================

    // Set correct HTTP Headers for file download
    header('Content-Type: application/octet-stream'); // General binary stream
    if ($output_format === 'pdf') {
        header('Content-Type: application/pdf');
    } elseif ($output_format === 'csv') {
        header('Content-Type: text/csv');
    }
    
    // Force the browser to download the file
    header('Content-Disposition: attachment; filename="' . $filename . '"');
    header('Cache-Control: must-revalidate');
    header('Pragma: public');
    
    // Example placeholder content (replace with actual file output)
    if ($output_format === 'csv') {
        echo "Date,Type,Status,Value\n";
        echo "$today_date,$report_filter_type,Success,100\n";
        echo "$today_date,$report_filter_type,Warning,250\n";
    } else {
        // For PDF, you would use a library like FPDF or TCPDF here 
        // to output the content directly to the buffer.
        echo "%PDF-1.4\n% Example PDF Content for {$filename}\n"; 
    }
    
    // Stop execution to ensure no HTML or extra data is sent
    exit;
}

// =========================================================
// 2. PHP BLOCK TO FETCH LIVE DATA FOR STAT CARDS
// =========================================================
// REMOVED: Mock data
$total_orders = 0; // Default to 0
$total_sales = 0.00; // Default to 0.00

// RE-ENABLED: Live data fetching. 
// Make sure '../../config.php' is the correct path.
require_once __DIR__ .'/../../config.php'; 

try {
    // Query 1: Total orders completed this month
    $stmt_orders = $pdo->query("
        SELECT COUNT(id) 
        FROM orders 
        WHERE status = 'completed' 
          AND created_at >= DATE_SUB(NOW(), INTERVAL 1 MONTH)
    ");
    $total_orders = $stmt_orders->fetchColumn() ?? 0;

    // Query 2: Total sales this month
    $stmt_sales = $pdo->query("
        SELECT SUM(amount) 
        FROM orders 
        WHERE status = 'completed' 
          AND created_at >= DATE_SUB(NOW(), INTERVAL 1 MONTH)
    ");
    $total_sales = $stmt_sales->fetchColumn() ?? 0.00;

} catch (PDOException $e) {
    // Handle database errors gracefully, e.g., log them
    // For now, we'll just let the values remain 0
    error_log("Reports.php stat card error: " . $e->getMessage());
}
// =========================================================
?>
<!DOCTYPE html>
<html lang="en" class="dark">
<head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Manager Reports Dashboard</title>
<link href="../../assets/css/global.css" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;500;700&display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet"/>
<script src="https://cdn.tailwindcss.com?plugins=forms,typography"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
    // Minimal Tailwind config from dashboard.php for consistency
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
    .data-card-value {
        font-family: 'Orbitron', sans-serif;
        color: var(--primary);
        font-size: 2.25rem; /* text-4xl */
        font-weight: 700;
        margin-top: 0.25rem;
    }
    .data-card-title {
        font-family: 'Orbitron', sans-serif;
        color: var(--text-secondary);
        font-size: 0.875rem; /* text-sm */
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
            <a href="reports.php" class="flex items-center sidebar-link active p-3">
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
            <!-- Report Generation Controls -->
            <div class="flex justify-between items-center mb-6">
                <button id="generate-report-button" class="primary-button flex items-center" onclick="openCustomReportModal(event)">
                    <span class="material-icons mr-2">add_chart</span>
                    Generate Custom Report
                </button>
                <div class="flex items-center space-x-4">
                    <select id="report-type-filter" class="p-3 rounded-xl bg-bg-card border border-border-color text-text-main focus:ring-primary focus:border-primary transition duration-150">
                        <option value="monthly">Monthly Summary</option>
                        <option value="quarterly">Quarterly</option>
                        <option value="staff-performance">Staff Performance</option>
                        <option value="inventory-sales">Inventory Sales</option>
                    </select>
                    <div class="relative">
                        <button id="export-report-button" onclick="toggleExportDropdown(event)" class="p-3 rounded-full bg-bg-card border border-border-color text-primary hover:bg-bg-light transition duration-150" title="Export Report">
                            <span class="material-icons">cloud_download</span>
                        </button>
                        
                        <div id="export-dropdown" class="absolute right-0 mt-2 w-32 bg-bg-main border border-border-color rounded-lg shadow-xl py-1 z-50 transform origin-top-right transition-all duration-200 opacity-0 scale-95 pointer-events-none">
                            <a href="#" onclick="exportReport('pdf', event)" class="flex items-center px-4 py-2 text-sm text-text-main hover:bg-bg-light hover:text-primary">
                                <span class="material-icons mr-2 text-base">picture_as_pdf</span> PDF
                            </a>
                            <a href="#" onclick="exportReport('csv', event)" class="flex items-center px-4 py-2 text-sm text-text-main hover:bg-bg-light hover:text-primary">
                                <span class="material-icons mr-2 text-base">cloud_queue</span> CSV
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Stat Cards (Dynamic) -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                <div class="card p-6">
                    <p class="data-card-title">Total Orders Completed (Month)</p>
                    <p class="data-card-value"><?php echo htmlspecialchars($total_orders); ?></p>
                    <div class="flex items-center text-secondary text-sm mt-2">
                        <span class="material-icons text-base mr-1">check_circle</span>
                        Last 30 days
                    </div>
                </div>
                <div class="card p-6">
                    <p class="data-card-title">Total Sales (Month)</p>
                    <p class="data-card-value">₱<?php echo number_format($total_sales, 2); ?></p>
                     <div class="flex items-center text-secondary text-sm mt-2">
                        <span class="material-icons text-base mr-1">payments</span>
                        Last 30 days
                    </div>
                </div>
            </div>

            <!-- Dynamic Charts -->
            <div class="grid grid-cols-1 gap-6">
                <div>
                    <h2 class="text-xl font-display text-text-main mb-4 border-b border-border-color/50 pb-2">Monthly Sales vs Target</h2>
                    <div class="card p-6 h-[450px]">
                        <canvas id="monthlySalesChart"></canvas>
                        <div id="sales-chart-loader" class="absolute inset-0 flex items-center justify-center bg-bg-card/50">
                            <span class="material-icons text-primary text-3xl animate-spin">sync</span>
                        </div>
                    </div>
                </div>
                <!-- Staff Productivity Chart Removed -->
            </div>

            <!-- Reports Archive (Removed) -->

            <!-- Refresh Button -->
            <div class="mt-8 text-center">
                <button id="refresh-reports-button" class="primary-button flex items-center mx-auto">
                    <span class="material-icons mr-2">refresh</span>
                    Refresh Report Data
                </button>
            </div>
        </main>
    </div>
</div>

<!-- Settings Modal -->
<!-- UPDATED: Include path changed to the new manager-settings.php -->
<?php include 'manager-settings.php'; ?>

<!-- Custom Report Modal -->
<div id="custom-report-modal" class="fixed inset-0 bg-black bg-opacity-75 flex items-center justify-center z-50 transition-opacity duration-300 opacity-0 pointer-events-none">
    <div class="bg-bg-card card w-full max-w-md p-6 transform transition-transform duration-300 scale-95">
        <div class="flex justify-between items-center border-b border-border-color/50 pb-3 mb-4">
            <h3 class="text-xl font-display text-primary">Configure Custom Report</h3>
            <button onclick="closeCustomReportModal()" class="text-text-main hover:text-danger material-icons">close</button>
        </div>
        
        <form id="custom-report-form">
            <div class="space-y-4">
                <div>
                    <label for="custom-report-type" class="block text-sm font-bold mb-1 text-text-main">Report Type</label>
                    <select id="custom-report-type" name="report_type" required class="w-full p-2 rounded-lg bg-bg-main border border-border-color text-text-main focus:ring-primary focus:border-primary">
                        <option value="">Select a Report Type</option>
                        <option value="financial">Financial Performance</option>
                        <option value="staff-detailed">Detailed Staff Analysis</option>
                        <option value="inventory-movement">Inventory Movement</option>
                        <option value="customer-feedback">Customer Feedback Summary</option>
                    </select>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label for="date-start" class="block text-sm font-bold mb-1 text-text-main">Start Date</label>
                        <input type="date" id="date-start" name="start_date" required class="w-full p-2 rounded-lg bg-bg-main border border-border-color text-text-main focus:ring-primary focus:border-primary">
                    </div>
                    <div>
                        <label for="date-end" class="block text-sm font-bold mb-1 text-text-main">End Date</label>
                        <input type="date" id="date-end" name="end_date" required class="w-full p-2 rounded-lg bg-bg-main border border-border-color text-text-main focus:ring-primary focus:border-primary">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-bold mb-2 text-text-main">Output Format</label>
                    <div class="flex space-x-4">
                        <label class="inline-flex items-center">
                            <input type="radio" name="output_format" value="pdf" required class="form-radio text-primary bg-bg-main border-border-color focus:ring-primary" checked>
                            <span class="ml-2 text-text-main flex items-center"><span class="material-icons text-base mr-1">picture_as_pdf</span> PDF</span>
                        </label>
                        <label class="inline-flex items-center">
                            <input type="radio" name="output_format" value="csv" required class="form-radio text-primary bg-bg-main border-border-color focus:ring-primary">
                            <span class="ml-2 text-text-main flex items-center"><span class="material-icons text-base mr-1">cloud_queue</span> CSV</span>
                        </label>
                    </div>
                </div>
            </div>
            
            <div class="mt-6 flex justify-end">
                <button type="button" onclick="generateCustomReport(event)" class="primary-button flex items-center">
                    <span class="material-icons mr-2">analytics</span>
                    Generate Report
                </button>
            </div>
        </form>
    </div>
</div>

<script src="../../assets/js/settings-modal.js"></script>
<!-- UPDATED: Changed from notification.js to notifications.js -->
<script src="../../assets/js/manager/notifications.js"></script>

<!-- Merged and Updated reports.js -->
<script>
    // --- Chart.js Global Instances ---
    let monthlySalesChartInstance = null;
    // staffProductivityChartInstance removed

    // --- Utility Functions ---
    const formatCurrency = (value) => {
        if (typeof value !== 'number') {
            value = parseFloat(value) || 0;
        }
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
        setTimeout(() => hideLoading(button, originalText), 3000); // Reset after 3s
    }
    function hideLoading(button, originalText) {
         button.disabled = false;
         button.innerHTML = `<span class="material-icons mr-2">refresh</span> ${originalText}`;
    }

    // --- Chart Initialization Functions ---

    /**
     * Creates or updates the Monthly Sales Chart
     * @param {Array} salesData - Data from backend (e.g., [{month: '2025-01', monthly_sales: 1000}])
     */
    function initMonthlySalesChart(salesData) {
        const ctx = document.getElementById('monthlySalesChart');
        if (!ctx) return;

        // Use mock data if salesData is empty or undefined
        if (!salesData || salesData.length === 0) {
            console.warn("No sales data received, displaying empty chart.");
            salesData = []; // Ensure it's an empty array if invalid
        }

        const labels = salesData.map(d => new Date(d.month + '-02').toLocaleString('default', { month: 'short', year: '2-digit' }));
        const data = salesData.map(d => d.monthly_sales);
        // Static target data for demo
        const targetData = salesData.map(() => 2500000); // Example: ₱2.5M target

        if (monthlySalesChartInstance) {
            monthlySalesChartInstance.destroy();
        }

        monthlySalesChartInstance = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [
                    {
                        label: 'Actual Sales (₱)',
                        data: data,
                        backgroundColor: 'rgba(0, 229, 255, 0.7)',
                        borderColor: '#00e5ff',
                        borderWidth: 1,
                        borderRadius: 5,
                    },
                    {
                        label: 'Sales Target (₱)',
                        data: targetData,
                        type: 'line',
                        borderColor: '#ef4444',
                        backgroundColor: 'transparent',
                        borderWidth: 2,
                        pointRadius: 0,
                        borderDash: [5, 5],
                        fill: false,
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'top',
                        labels: { color: '#c9d1d9' }
                    },
                    tooltip: {
                        backgroundColor: 'rgba(26, 42, 68, 0.9)',
                        titleFont: { family: 'Orbitron, sans-serif' },
                        bodyFont: { family: 'Roboto, sans-serif' },
                        borderColor: '#00e5ff',
                        borderWidth: 1,
                        cornerRadius: 8,
                        callbacks: {
                            label: (context) => `${context.dataset.label}: ${formatCurrency(context.raw)}`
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
                            callback: (value) => formatCurrency(value)
                        },
                        grid: { color: 'rgba(0, 229, 255, 0.1)' }
                    }
                }
            }
        });
        document.getElementById('sales-chart-loader').style.display = 'none';
    }

    /**
     * Staff Productivity Chart function removed as per request
     */

    /**
     * Fetches all chart data from the backend
     */
    async function fetchReportsData() {
        const refreshButton = document.getElementById('refresh-reports-button');
        const originalButtonText = "Refresh Report Data";
        showLoading(refreshButton);
        
        // Show loaders on charts
        document.getElementById('sales-chart-loader').style.display = 'flex';
        // staff-chart-loader removed
        
        try {
            // RE-ENABLED: Live data fetch
            const response = await fetch('backend/manager-backend/reports_backend.php?action=get_charts');
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            const result = await response.json();
            
            // REMOVED: Mock success data block

            if (result.status === 'success') {
                initMonthlySalesChart(result.data.sales_chart);
                // initStaffProductivityChart call removed
                showSuccess(refreshButton, "Data Refreshed", originalButtonText);
            } else {
                throw new Error(result.message || 'Failed to load data');
            }
        } catch (error) {
            console.error('Error fetching reports data:', error);
            showError(refreshButton, "Refresh Failed", originalButtonText);
            // Hide loaders even on error
            document.getElementById('sales-chart-loader').style.display = 'none';
            // staff-chart-loader removed
            // Optionally show an error message on the charts
            initMonthlySalesChart([]); // Init with empty data on failure
        }
    }

    // --- ============================================ ---
    // --- START: REPLACEMENT SCRIPT BLOCK (from staff.php) ---
    // --- ============================================ ---
    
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
    // toggleNotificationDropdown is now handled by notifications.js
    
    // --- END: REPLACEMENT SCRIPT BLOCK ---

    // --- Static Header & Modal JS (reports.php specific) ---
    
    // Export dropdown
    function toggleExportDropdown(event) {
        event.stopPropagation();
        const dropdown = document.getElementById('export-dropdown');
        // Close profile dropdown if it's open
        closeProfileDropdown(); 
        
        if (dropdown.classList.contains('opacity-0')) {
            dropdown.classList.remove('opacity-0', 'scale-95', 'pointer-events-none');
            dropdown.classList.add('opacity-100', 'scale-100', 'pointer-events-auto');
        } else {
            dropdown.classList.remove('opacity-100', 'scale-100', 'pointer-events-auto');
            dropdown.classList.add('opacity-0', 'scale-95', 'pointer-events-none');
        }
    }

    // Main dashboard export function (uses form post)
    function exportReport(format, event) {
        event.preventDefault(); 
        const currentReportType = document.getElementById('report-type-filter').value;
        const iframeName = 'report-download-iframe-' + Date.now();
        
        const iframe = document.createElement('iframe');
        iframe.setAttribute('name', iframeName);
        iframe.style.display = 'none'; 
        document.body.appendChild(iframe);

        const downloadForm = document.createElement('form');
        downloadForm.method = 'POST';
        downloadForm.action = window.location.pathname; 
        downloadForm.target = iframeName;

        const parameters = {
            action: 'generate_report', 
            report_filter_type: currentReportType, 
            output_format: format
        };
        for (const key in parameters) {
            const hiddenField = document.createElement('input');
            hiddenField.type = 'hidden';
            hiddenField.name = key;
            hiddenField.value = parameters[key];
            downloadForm.appendChild(hiddenField);
        }
        document.body.appendChild(downloadForm);
        downloadForm.submit();

        setTimeout(() => {
            document.body.removeChild(downloadForm); 
            document.getElementById('export-dropdown').classList.add('opacity-0', 'scale-95', 'pointer-events-none');
        }, 100); 
    }

    // Modal functions
    function openCustomReportModal(event) {
        if (event) event.stopPropagation();
        const modal = document.getElementById('custom-report-modal');
        modal.classList.remove('opacity-0', 'pointer-events-none');
        modal.querySelector('.card').classList.remove('scale-95');
    }
    function closeCustomReportModal() {
        const modal = document.getElementById('custom-report-modal');
        modal.classList.add('opacity-0', 'pointer-events-none');
        modal.querySelector('.card').classList.add('scale-95');
    }

    // Custom report generation (uses form post)
    function generateCustomReport(event) {
        event.preventDefault();
        const typeSelect = document.getElementById('custom-report-type');
        const start = document.getElementById('date-start').value;
        const end = document.getElementById('date-end').value;
        const format = document.querySelector('input[name="output_format"]:checked').value;
        
        if (!typeSelect.value || !start || !end) {
            alert("Please fill in all required fields (Report Type, Start Date, End Date).");
            return;
        }

        const iframeName = 'report-download-iframe-' + Date.now();
        const iframe = document.createElement('iframe');
        iframe.setAttribute('name', iframeName);
        iframe.style.display = 'none'; 
        document.body.appendChild(iframe);

        const downloadForm = document.createElement('form');
        downloadForm.method = 'POST';
        downloadForm.action = window.location.pathname; 
        downloadForm.target = iframeName;

        const parameters = {
            action: 'generate_report', 
            report_type: typeSelect.value,
            start_date: start,
            end_date: end,
            output_format: format
        };
        for (const key in parameters) {
            const hiddenField = document.createElement('input');
            hiddenField.type = 'hidden';
            hiddenField.name = key;
            hiddenField.value = parameters[key];
            downloadForm.appendChild(hiddenField);
        }
        document.body.appendChild(downloadForm);
        downloadForm.submit();

        setTimeout(() => {
            document.body.removeChild(downloadForm); 
            closeCustomReportModal(); 
        }, 300);
    }
    
    // Global click listener to close dropdowns/modals
    document.addEventListener('click', function (event) {
        // Profile dropdown closing
        const profileDropdown = document.getElementById('profile-dropdown');
        const profileButton = document.getElementById('profile-icon-button');
        if (profileDropdown && profileButton && !profileButton.contains(event.target) && !profileDropdown.contains(event.target)) {
            closeProfileDropdown();
        }
        // Notification dropdown closing (handled by notifications.js)

        // Export dropdown closing
        const exportDropdown = document.getElementById('export-dropdown');
        const exportButton = document.getElementById('export-report-button');
        if (exportDropdown && exportButton && !exportButton.contains(event.target) && !exportDropdown.contains(event.target)) {
            exportDropdown.classList.add('opacity-0', 'scale-95', 'pointer-events-none');
        }
        
        // Custom report modal closing
        const modal = document.getElementById('custom-report-modal');
        if (modal && !modal.classList.contains('pointer-events-none')) {
            const content = modal.querySelector('.card');
            if (content && !content.contains(event.target)) {
                closeCustomReportModal();
            }
        }
    });

    // --- Page Initialization ---
    document.addEventListener('DOMContentLoaded', () => {
        // ADDED: Setup notification dropdown from notifications.js
        if (typeof setupNotificationDropdown === 'function') {
            setupNotificationDropdown();
        } else {
            console.warn("notifications.js not found.");
        }

        // Fetch dynamic chart data on load
        fetchReportsData();

        // Wire up refresh button
        document.getElementById('refresh-reports-button').addEventListener('click', fetchReportsData);
    });
</script>

</body>
</html>