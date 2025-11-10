<?php
// Note: reports.php
// This file has been updated to use the new profile dropdown logic,
// merging "Profile" and "Settings" into one modal link.
?>
<!DOCTYPE html>
<html lang="en" class="dark">
<head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Staff Reports Dashboard</title>
<link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;500;700&display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet"/>
<script src="https://cdn.tailwindcss.com?plugins=forms,typography"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script> 
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.25/jspdf.plugin.autotable.min.js"></script>

<script src="assets/js/staff/reports.js" defer></script>

<script>
    // --- 1. Hardcoded Tailwind Configuration (UNCHANGED) ---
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

    /* --- Modal & Dropdown Logic --- */
    function closeProfileDropdown() {
        const dropdown = document.getElementById('profile-dropdown');
        const arrow = document.getElementById('profile-arrow');
        if (dropdown && dropdown.classList.contains('opacity-100')) {
            dropdown.classList.remove('opacity-100', 'scale-100', 'pointer-events-auto');
            dropdown.classList.add('opacity-0', 'scale-95', 'pointer-events-none');
            if (arrow) arrow.classList.remove('rotate-180');
        }
    }
    
    function closeNotificationDropdown() {
        const dropdown = document.getElementById('notification-dropdown');
        if (dropdown && dropdown.classList.contains('opacity-100')) {
            dropdown.classList.remove('opacity-100', 'scale-100', 'pointer-events-auto');
            dropdown.classList.add('opacity-0', 'scale-95', 'pointer-events-none');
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
            closeNotificationDropdown(); 
            dropdown.classList.remove('opacity-0', 'scale-95', 'pointer-events-none');
            dropdown.classList.add('opacity-100', 'scale-100', 'pointer-events-auto');
            if (arrow) arrow.classList.add('rotate-180');
        }
    }
    
    function toggleNotificationDropdown(event) {
        event.stopPropagation();
        const dropdown = document.getElementById('notification-dropdown');
        const isVisible = dropdown.classList.contains('opacity-100');
        if (isVisible) {
            closeNotificationDropdown();
        } else {
            closeProfileDropdown(); 
            dropdown.classList.remove('opacity-0', 'scale-95', 'pointer-events-none');
            dropdown.classList.add('opacity-100', 'scale-100', 'pointer-events-auto');
        }
    }
    
    document.addEventListener('click', function(event) {
        const profileDropdown = document.getElementById('profile-dropdown');
        const profileButton = document.getElementById('profile-icon-button');
        const notificationDropdown = document.getElementById('notification-dropdown');
        const notificationButton = document.getElementById('notification-icon-button');

        if (profileDropdown && profileButton && !profileDropdown.contains(event.target) && !profileButton.contains(event.target)) {
            closeProfileDropdown();
        }
        if (notificationDropdown && notificationButton && !notificationDropdown.contains(event.target) && !notificationButton.contains(event.target)) {
            closeNotificationDropdown();
        }
    });

    function openSettingsModal(event) {
        if(event) event.preventDefault();
        closeProfileDropdown();
        const modal = document.getElementById('settingsModal');
        modal.classList.remove('hidden');
        modal.classList.add('flex', 'opacity-0'); 
        setTimeout(() => {
            modal.classList.remove('opacity-0'); 
            modal.classList.add('opacity-100');
        }, 10);
    }

    function closeSettingsModal() {
        const modal = document.getElementById('settingsModal');
        modal.classList.remove('opacity-100');
        modal.classList.add('opacity-0');
        setTimeout(() => modal.classList.add('hidden'), 300); 
    }
    
    function showMessageBox(title, content) {
        document.getElementById('message-box-title').textContent = title;
        document.getElementById('message-box-content').innerHTML = `<p>${content}</p>`;
        const modal = document.getElementById('messageBoxModal');
        modal.classList.remove('hidden'); 
        modal.classList.remove('opacity-0'); 
        modal.classList.add('flex'); 
        setTimeout(() => {
            modal.classList.add('opacity-100');
        }, 10);
    }

    function closeMessageBox() {
        const modal = document.getElementById('messageBoxModal');
        modal.classList.remove('opacity-100');
        modal.classList.add('opacity-0');
        setTimeout(() => modal.classList.add('hidden'), 300);
    }

    function setActiveLink() {
        const currentPath = window.location.pathname.split('/').pop();
        const links = document.querySelectorAll('.sidebar-link');
        links.forEach(link => {
            const href = link.getAttribute('href').split('/').pop();
            if (href === currentPath || (href === 'reports.php' && currentPath === 'reports.php')) {
                link.classList.add('active');
            } else {
                link.classList.remove('active');
            }
        });
    }
    
    document.addEventListener('DOMContentLoaded', setActiveLink);


    /* --- Export Functionality (Reads from DOM) --- */
    
    function generateCsvData() {
        const metrics = [
            ["Metric", "Value"],
            ["Total Revenue", document.getElementById('key-total-revenue')?.textContent || 'N/A'],
            ["Total Bookings", document.getElementById('key-total-bookings')?.textContent || 'N/A'],
            ["Avg Booking Value", document.getElementById('key-avg-booking-value')?.textContent || 'N/A'],
            ["New Clients", document.getElementById('key-new-clients')?.textContent || 'N/A']
        ];
        let csvContent = "";
        metrics.forEach(row => {
            csvContent += row.join(",") + "\n";
        });
        return csvContent;
    }

    function generatePdfData(filename) {
        const { jsPDF } = window.jspdf;
        const doc = new jsPDF('p', 'mm', 'a4'); 
        const darkBg = [26, 42, 68]; 
        const primaryColor = [0, 229, 255]; 
        const textColorMain = [201, 209, 217]; 
        const textColorSecondary = [136, 153, 168]; 
        
        doc.setFillColor(darkBg[0], darkBg[1], darkBg[2]); 
        doc.rect(0, 0, 210, 30, 'F'); 
        doc.setFillColor(primaryColor[0], primaryColor[1], primaryColor[2]); 
        doc.rect(10, 10, 10, 10, 'F'); 
        doc.setFont('helvetica', 'bold');
        doc.setFontSize(18);
        doc.setTextColor(textColorMain[0], textColorMain[1], textColorMain[2]);
        doc.text("STAFF PORTAL - PERFORMANCE REPORT", 25, 17);
        doc.setFontSize(10);
        doc.setTextColor(textColorSecondary[0], textColorSecondary[1], textColorSecondary[2]);
        const rangeSelect = document.getElementById('report-range');
        const reportPeriod = rangeSelect ? rangeSelect.options[rangeSelect.selectedIndex].text : 'Selected Period';
        doc.text(`Report Period: ${reportPeriod}`, 25, 24);
        doc.setFontSize(14);
        doc.setTextColor(10, 25, 47); 
        doc.setFont('helvetica', 'bold');
        doc.text("Key Metrics Summary", 14, 45);
        doc.setFont('helvetica', 'normal');

        const revenue = document.getElementById('key-total-revenue')?.textContent || 'N/A';
        const bookings = document.getElementById('key-total-bookings')?.textContent || 'N/A';
        const avgValue = document.getElementById('key-avg-booking-value')?.textContent || 'N/A';
        const newClients = document.getElementById('key-new-clients')?.textContent || 'N/A';

        const data = [
            ["Metric", "Value"],
            ["Total Revenue", revenue],
            ["Total Bookings", bookings],
            ["Avg. Booking Value", avgValue],
            ["New Clients", newClients]
        ];

        doc.autoTable({
            startY: 50,
            head: [data[0]],
            body: data.slice(1),
            theme: 'grid', 
            styles: { fontSize: 10, cellPadding: 3, textColor: [50, 50, 50] }, 
            headStyles: { 
                fillColor: primaryColor, 
                textColor: [0, 0, 0], 
                fontStyle: 'bold' 
            },
            bodyStyles: { 
                fillColor: [245, 245, 245], 
            },
            alternateRowStyles: { 
                fillColor: [255, 255, 255] 
            }
        });

        doc.setFontSize(8);
        doc.setTextColor(textColorSecondary[0], textColorSecondary[1], textColorSecondary[2]);
        doc.text(`Generated by Staff Portal on ${new Date().toLocaleString()}`, 10, 290, { align: 'left' });
        doc.save(filename);
    }

    function exportReport(format) {
        showMessageBox(
            'Exporting Report',
            `Initiating export to **${format.toUpperCase()}**. Please wait, generating file...` + 
            `<div class="mt-4 flex justify-center"><div class="animate-spin rounded-full h-8 w-8 border-b-2 border-primary"></div></div>`
        );

        setTimeout(() => {
            const filename = `staff_report_${new Date().toISOString().slice(0, 10).replace(/-/g, '')}.${format}`;
            try {
                if (format === 'csv') {
                    const csvContent = generateCsvData();
                    const blob = new Blob([csvContent], { type: 'text/csv;charset=utf-8;' });
                    const url = URL.createObjectURL(blob);
                    const link = document.createElement("a");
                    link.setAttribute("href", url);
                    link.setAttribute("download", filename);
                    document.body.appendChild(link);
                    link.click();
                    document.body.removeChild(link);
                } else if (format === 'pdf') {
                    generatePdfData(filename); 
                }
                closeMessageBox();
                showMessageBox(
                    'Export Complete',
                    `Your report has been successfully generated as a **${format.toUpperCase()}** file. Download started for <code>${filename}</code>.`
                );
            } catch (e) {
                closeMessageBox();
                showMessageBox(
                    'Export Error',
                    `Could not generate ${format.toUpperCase()}. Please check console for details.`,
                    'danger'
                );
                console.error(`Export Error for ${format.toUpperCase()}:`, e);
            }
        }, 1500);
    }

    // --- MODAL FUNCTIONS FOR CUSTOM RANGE ---
    
    // UPDATED: Added event.preventDefault()
    function openCustomRangeModal(event) {
        if (event) event.preventDefault();
        
        const modal = document.getElementById('customRangeModal');
        // Pre-fill dates if they exist
        if(window.customStart) {
            document.getElementById('custom-start-date').value = window.customStart;
        }
        if(window.customEnd) {
            document.getElementById('custom-end-date').value = window.customEnd;
        }
        
        modal.classList.remove('hidden');
        modal.classList.add('flex', 'opacity-0'); 
        setTimeout(() => {
            modal.classList.remove('opacity-0'); 
            modal.classList.add('opacity-100');
        }, 10);
    }

    // UPDATED: Simplified close function
    function closeCustomRangeModal() {
        const modal = document.getElementById('customRangeModal');
        modal.classList.remove('opacity-100');
        modal.classList.add('opacity-0');
        setTimeout(() => modal.classList.add('hidden'), 300);
    }

    // UPDATED: This function now updates the dropdown
    function applyCustomRange() {
        const startDate = document.getElementById('custom-start-date').value;
        const endDate = document.getElementById('custom-end-date').value;

        if (!startDate || !endDate) {
            showMessageBox('Input Error', 'Please select both a start and end date.');
            return;
        }
        if (new Date(startDate) > new Date(endDate)) {
            showMessageBox('Input Error', 'Start date cannot be after the end date.');
            return;
        }

        // Store dates globally
        window.customStart = startDate;
        window.customEnd = endDate;

        // Update the dropdown to show "Custom Range"
        const select = document.getElementById('report-range');
        const customOption = document.getElementById('custom-range-option');
        customOption.textContent = `${startDate} to ${endDate}`; // Show the dates
        customOption.style.display = 'block'; // Make it visible
        select.value = 'custom'; // Select it

        // Call the refresh function from reports.js
        if (typeof fetchAndRefreshReports === 'function') {
            fetchAndRefreshReports();
        } else {
            console.error('fetchAndRefreshReports function not found.');
        }

        // Close the modal
        closeCustomRangeModal();
    }
</script>
<style>
    /* CSS Variables (UNCHANGED) */
    .dark {
        --bg-main: #0a192f;
        --bg-card: #1a2a44;
        --border-color: rgba(0, 229, 255, 0.3);
        --text-main: #c9d1d9;
        --text-secondary: #8899a8;
        --primary: #00e5ff;
        --success: #10b981; 
        --warning: #f59e0b; 
        --danger: #ef4444; 
    }
    .dashboard-container {
        height: 100vh;
        overflow-y: auto;
    }
    .chart-container {
        height: 300px; 
    }
    #settingsModal .toggle-checkbox {
        right: 0;
        top: 0;
        transition: right 0.2s ease-in-out;
        border-color: var(--bg-main);
    }
    #settingsModal .toggle-checkbox:checked {
        right: -14px;
        border-color: var(--primary);
    }
    #settingsModal .toggle-checkbox:checked + .toggle-label {
        background-color: var(--primary);
    }
    #settingsModal .toggle-label {
        background-color: var(--border-color);
    }
    /* Fix for date picker icon */
    input[type="date"]::-webkit-calendar-picker-indicator {
        filter: invert(1);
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
            <a href="clients.php" class="flex items-center sidebar-link p-3">
                <span class="material-icons mr-3 text-lg">people</span>
                Clients
            </a>
            <a href="payments.php" class="flex items-center sidebar-link p-3">
                <span class="material-icons mr-3 text-lg">payments</span>
                Payments
            </a>
            <a href="reports.php" class="flex items-center sidebar-link active p-3">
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
            <h1 class="text-3xl font-display text-primary">Performance Reports</h1>
            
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
            <div class="flex justify-between items-center mb-6 card p-4">
                <div class="flex items-center space-x-4">
                    <label for="report-range" class="text-secondary font-display">Timeframe:</label>
                    <select id="report-range" class="p-2 bg-bg-light border border-border-color rounded-lg focus:ring-primary focus:border-primary">
                        <option>Last 7 Days</option>
                        <option selected>Last 30 Days</option>
                        <option>Last 90 Days</option>
                        <option value="custom" id="custom-range-option" style="display: none;" disabled>Custom Range</option>
                    </select>
                    <button onclick="openCustomRangeModal(event)" class="secondary-button text-sm py-2 px-3 flex items-center">
                        <span class="material-icons mr-1 text-sm">date_range</span>
                        Custom
                    </button>
                </div>
                <div class="flex space-x-3">
                    <button id="exportPdfButton" class="secondary-button text-sm flex items-center" onclick="exportReport('pdf')">
                        <span class="material-icons mr-2">picture_as_pdf</span>
                        Export to PDF
                    </button>
                    <button id="exportCsvButton" class="secondary-button text-sm flex items-center" onclick="exportReport('csv')">
                        <span class="material-icons mr-2">download</span>
                        Export to CSV
                    </button>
                </div>
            </div>
            <div class="grid grid-cols-1 lg:grid-cols-2 xl:grid-cols-3 gap-6">
                <div class="card p-6">
                    <div class="chart-container">
                        <canvas id="monthlyRevenueChart"></canvas>
                    </div>
                </div>

                <div class="card p-6">
                    <div class="chart-container">
                        <canvas id="clientGrowthChart"></canvas>
                    </div>
                </div>

                <div class="card p-6">
                    <div class="chart-container">
                        <canvas id="servicePopularityChart"></canvas>
                    </div>
                </div>
            </div>

            <div class="mt-8">
                <h2 class="text-xl font-display text-text-main mb-4 border-b border-border-color/50 pb-2">Key Metrics Summary</h2>
                <div class="card p-6">
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-6 text-center">
                        <div class="border-r border-border-color/50 pr-6">
                            <p class="text-secondary text-sm mb-1">Total Revenue</p>
                            <p id="key-total-revenue" class="text-primary text-2xl font-display font-bold">...</p>
                        </div>
                        <div class="border-r border-border-color/50 pr-6">
                            <p class="text-secondary text-sm mb-1">Total Bookings</p>
                            <p id="key-total-bookings" class="text-primary text-2xl font-display font-bold">...</p>
                        </div>
                        <div class="border-r border-border-color/50 pr-6">
                            <p class="text-secondary text-sm mb-1">Avg. Booking Value</p>
                            <p id="key-avg-booking-value" class="text-primary text-2xl font-display font-bold">...</p>
                        </div>
                        <div>
                            <p class="text-secondary text-sm mb-1">New Clients</p>
                            <p id="key-new-clients" class="text-primary text-2xl font-display font-bold">...</p>
                        </div>
                    </div>
                </div>
            </div>
            
        </main>
    </div>
</div>

<div id="messageBoxModal" class="fixed inset-0 bg-black/75 z-[110] hidden items-center justify-center transition-opacity duration-300 opacity-0" onclick="closeMessageBox()">
    <div class="card w-full max-w-sm mx-4 p-6 transform transition-all duration-300 scale-90" onclick="event.stopPropagation()">
        <div class="flex justify-between items-center border-b border-border-color pb-3 mb-4">
            <h3 class="text-xl font-display text-primary" id="message-box-title">Message</h3>
            <button onclick="closeMessageBox()" class="text-text-main hover:text-red-400">
                <span class="material-icons">close</span>
            </button>
        </div>
        <div id="message-box-content" class="space-y-4 text-text-main">
            <p>This is a custom message.</p>
        </div>
        <div class="mt-6 text-right">
            <button onclick="closeMessageBox()" class="secondary-button">Close</button>
        </div>
    </div>
</div>
<div id="settingsModal" class="fixed inset-0 bg-black/75 z-[100] hidden items-center justify-center transition-opacity duration-300 opacity-0" onclick="closeSettingsModal()">
    <div class="card w-full max-w-lg mx-4 p-6 transform transition-all duration-300 scale-90" onclick="event.stopPropagation()">
        <div class="flex justify-between items-center border-b border-border-color pb-3 mb-4">
            <h3 class="text-xl font-display text-primary">System Settings</h3>
            <button onclick="closeSettingsModal()" class="text-text-main hover:text-red-400">
                <span class="material-icons">close</span>
            </button>
        </div>
        <div class="space-y-4">
            <div class="flex items-center justify-between p-3 bg-bg-light rounded-lg">
                <label for="dark-mode-toggle" class="text-text-main">Dark Mode</label>
                <div class="relative inline-block w-10 mr-2 align-middle select-none transition duration-200 ease-in">
                    <input type="checkbox" name="dark-mode-toggle" id="dark-mode-toggle" class="toggle-checkbox absolute block w-6 h-6 rounded-full bg-white border-4 appearance-none cursor-pointer" checked>
                    <label for="dark-mode-toggle" class="toggle-label block overflow-hidden h-6 rounded-full bg-border-color cursor-pointer"></label>
                </div>
            </div>
            <div class="flex items-center justify-between p-3 bg-bg-light rounded-lg">
                <label for="notifications-toggle" class="text-text-main">Email Notifications</label>
                <div class="relative inline-block w-10 mr-2 align-middle select-none transition duration-200 ease-in">
                    <input type="checkbox" name="notifications-toggle" id="notifications-toggle" class="toggle-checkbox absolute block w-6 h-6 rounded-full bg-white border-4 appearance-none cursor-pointer" checked>
                    <label for="notifications-toggle" class="toggle-label block overflow-hidden h-6 rounded-full bg-border-color cursor-pointer"></label>
                </div>
            </div>
            <div class="pt-2">
                <label class="block text-secondary text-sm mb-2">Time Zone</label>
                <select class="w-full p-2 bg-bg-main border border-border-color rounded-lg focus:ring-primary focus:border-primary">
                    <option>America/Los_Angeles</option>
                    <option selected>Europe/London</option>
                    <option>Asia/Manila</option>
                </select>
            </div>
        </div>
        <div class="mt-6 flex justify-end space-x-3">
            <button onclick="closeSettingsModal()" class="secondary-button">Cancel</button>
            <button class="primary-button">Save Changes</button>
        </div>
    </div>
</div>

<div id="customRangeModal" class="fixed inset-0 bg-black/75 z-[100] hidden items-center justify-center transition-opacity duration-300 opacity-0" onclick="closeCustomRangeModal()">
    <div class="card w-full max-w-md mx-4 p-6 transform transition-all duration-300 scale-90" onclick="event.stopPropagation()">
        <div class="flex justify-between items-center border-b border-border-color pb-3 mb-4">
            <h3 class="text-xl font-display text-primary">Select Custom Date Range</h3>
            <button onclick="closeCustomRangeModal()" class="text-text-main hover:text-red-400">
                <span class="material-icons">close</span>
            </button>
        </div>
        
        <div class="space-y-4">
            <div>
                <label for="custom-start-date" class="block text-secondary text-sm mb-2">Start Date</label>
                <input type="date" id="custom-start-date" name="custom-start-date" class="w-full p-2 bg-bg-main border border-border-color rounded-lg focus:ring-primary focus:border-primary text-text-main" style="color-scheme: dark;">
            </div>
            <div>
                <label for="custom-end-date" class="block text-secondary text-sm mb-2">End Date</label>
                <input type="date" id="custom-end-date" name="custom-end-date" class="w-full p-2 bg-bg-main border border-border-color rounded-lg focus:ring-primary focus:border-primary text-text-main" style="color-scheme: dark;">
            </div>
        </div>

        <div class="mt-6 flex justify-end space-x-3">
            <button onclick="closeCustomRangeModal()" class="secondary-button">Cancel</button>
            <button onclick="applyCustomRange()" class="primary-button">Apply Range</button>
        </div>
    </div>
</div>
<!-- NOTE: This file does not need the settings.php include or settings-modal.js script -->
<!-- It has its own modal definitions and functions -->
</body>
</html>