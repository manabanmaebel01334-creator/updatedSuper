<?php
// index.php
// Staff main dashboard page (complete file)

require_once __DIR__ . '/auth_check.php';

// Protect the page. Only 'staff' can view this.
$user = require_auth('staff');

// Prepare user-specific variables for the HTML (sanitize output)
$fullname = htmlspecialchars($user['fullname'] ?? 'Staff Member', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
$avatar_letter = strtoupper(substr($fullname, 0, 1));
$avatar_url = htmlspecialchars($user['avatar'] ?? "https://placehold.co/32x32/00e5ff/0a192f?text={$avatar_letter}", ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="en" class="dark">
<head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Staff Main Dashboard</title>
<link href="/assets/css/global.css" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;500;700&display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet"/>
<script src="https://cdn.tailwindcss.com?plugins=forms,typography"></script>
<script>
    tailwind.config = {
        darkMode: "class",
        theme: {
            extend: {
                colors: { 'primary': '#00e5ff', },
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
                        '&:hover': { boxShadow: theme('boxShadow.glow-primary-hover'), },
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
                        '&:active': { transform: 'translateY(0)', }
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

    // Profile Dropdown logic
    function closeProfileDropdown() {
        const dropdown = document.getElementById('profile-dropdown');
        if (dropdown) {
            dropdown.style.opacity = '0';
            dropdown.style.transform = 'scale(0.95)';
            dropdown.style.pointerEvents = 'none';
        }
    }
    function openProfileDropdown() {
        const dropdown = document.getElementById('profile-dropdown');
        if (dropdown) {
            dropdown.style.opacity = '1';
            dropdown.style.transform = 'scale(1)';
            dropdown.style.pointerEvents = 'auto';
        }
    }
    function toggleProfileDropdown(event) {
        event && event.stopPropagation();
        const dropdown = document.getElementById('profile-dropdown');
        if (!dropdown) return;
        const visible = dropdown.style.pointerEvents === 'auto';
        if (visible) closeProfileDropdown();
        else openProfileDropdown();
    }

    // Notification dropdown logic
    function closeNotificationDropdown() {
        const dropdown = document.getElementById('notification-dropdown');
        if (dropdown) {
            dropdown.style.opacity = '0';
            dropdown.style.transform = 'scale(0.95)';
            dropdown.style.pointerEvents = 'none';
        }
    }
    function openNotificationDropdown() {
        const dropdown = document.getElementById('notification-dropdown');
        if (dropdown) {
            dropdown.style.opacity = '1';
            dropdown.style.transform = 'scale(1)';
            dropdown.style.pointerEvents = 'auto';
        }
    }
    function toggleNotificationDropdown(event) {
        event && event.stopPropagation();
        const dropdown = document.getElementById('notification-dropdown');
        if (!dropdown) return;
        const visible = dropdown.style.pointerEvents === 'auto';
        if (visible) closeNotificationDropdown();
        else openNotificationDropdown();
    }

    document.addEventListener('click', function(event) {
        const profileDropdown = document.getElementById('profile-dropdown');
        const profileButton = document.getElementById('profile-icon-button');
        if (profileDropdown && profileButton && !profileDropdown.contains(event.target) && !profileButton.contains(event.target)) {
            closeProfileDropdown();
        }
        const notificationDropdown = document.getElementById('notification-dropdown');
        const notificationButton = document.getElementById('notification-icon-button');
        if (notificationDropdown && notificationButton && !notificationDropdown.contains(event.target) && !notificationButton.contains(event.target)) {
            closeNotificationDropdown();
        }
    });

    function setActiveLink() {
        const currentPath = window.location.pathname.split('/').pop();
        const links = document.querySelectorAll('.sidebar-link');
        links.forEach(link => {
            const href = (link.getAttribute('href') || '').split('/').pop();
            if (href === currentPath || (currentPath === '' && href === 'dashboard.php')) {
                link.classList.add('active');
            } else {
                link.classList.remove('active');
            }
        });
    }
    window.onload = setActiveLink;

    // --- DASHBOARD AJAX LOGIC ---
    async function fetchDashboardStats() {
        try {
            const res = await fetch('../../backend/staff-backend/dashboard_backend.php?action=stats');
            if (!res.ok) {
                console.error('Failed to fetch stats');
                return;
            }
            const stats = await res.json();
            document.getElementById('dashboard-total-bookings').textContent = stats.total_bookings ?? '0';
            document.getElementById('dashboard-monthly-revenue').textContent = '₱' + (stats.monthly_revenue ?? '0');
            document.getElementById('dashboard-active-clients').textContent = stats.active_clients ?? '0';
            document.getElementById('dashboard-pending-payments').textContent = stats.pending_payments ?? '0';
        } catch (error) {
            console.error('Error fetching stats:', error);
        }
    }
    async function fetchRecentBookings() {
        try {
            const res = await fetch('../../backend/staff-backend/dashboard_backend.php?action=recent_bookings');
            const list = document.getElementById('dashboard-bookings-list');
            list.innerHTML = '';
            if (!res.ok) {
                list.innerHTML = `<tr><td class="p-4 text-center text-red-400" colspan="4">Error loading bookings.</td></tr>`;
                return;
            }
            const bookings = await res.json();
            if (!Array.isArray(bookings) || bookings.length === 0) {
                list.innerHTML = `<tr>
                <td class="p-4 text-center text-secondary" colspan="4">No recent booking activity.</td>
            </tr>`;
                return;
            }
            for (const b of bookings) {
                list.innerHTML += `<tr class="border-b border-border-color/20 last:border-b-0 hover:bg-bg-light transition duration-100">
                <td class="p-4 text-text-main font-semibold">${escapeHtml(b.client ?? '')}</td>
                <td class="p-4 text-secondary">${escapeHtml(b.service ?? 'N/A')}</td>
                <td class="p-4 text-secondary">${escapeHtml((b.appointment_date || '').split(' ')[0] ?? '')}</td>
                <td class="p-4 text-secondary">${escapeHtml((b.appointment_date || '').split(' ')[1]?.slice(0,5) ?? '')}</td>
            </tr>`;
            }
        } catch (error) {
            console.error('Error fetching bookings:', error);
            document.getElementById('dashboard-bookings-list').innerHTML = `<tr><td class="p-4 text-center text-red-400" colspan="4">Error loading bookings.</td></tr>`;
        }
    }
    async function fetchRecentPayments() {
        try {
            const res = await fetch('../../backend/staff-backend/dashboard_backend.php?action=recent_payments');
            const list = document.getElementById('dashboard-payments-list');
            list.innerHTML = '';
            if (!res.ok) {
                 list.innerHTML = `<tr><td class="p-4 text-center text-red-400" colspan="5">Error loading payments.</td></tr>`;
                return;
            }
            const payments = await res.json();
            if (!Array.isArray(payments) || payments.length === 0) {
                list.innerHTML = `<tr>
                <td class="p-4 text-center text-secondary" colspan="5">No recent payment transactions.</td>
            </tr>`;
                return;
            }
            for (const p of payments) {
                list.innerHTML += `<tr class="border-b border-border-color/20 last:border-b-0 hover:bg-bg-light transition duration-100">
                <td class="p-4 text-secondary font-mono text-xs">${escapeHtml(p.id ?? '')}</td>
                <td class="p-4 text-text-main font-semibold">${escapeHtml(p.client ?? '')}</td>
                <td class="p-4 text-primary font-bold">₱${escapeHtml(p.amount ?? '0')}</td>
                <td class="p-4 text-secondary">${escapeHtml(p.purchase_type ?? '')}</td>
                <td class="p-4 text-secondary">${escapeHtml((p.appointment_date || '').split(' ')[0] ?? '')}</td>
            </tr>`;
            }
        } catch (error) {
            console.error('Error fetching payments:', error);
            document.getElementById('dashboard-payments-list').innerHTML = `<tr><td class="p-4 text-center text-red-400" colspan="5">Error loading payments.</td></tr>`;
        }
    }
    async function refreshDashboard() {
        // Added loading placeholders
        const tb = document.getElementById('dashboard-total-bookings');
        const mr = document.getElementById('dashboard-monthly-revenue');
        const ac = document.getElementById('dashboard-active-clients');
        const pp = document.getElementById('dashboard-pending-payments');
        if (tb) tb.textContent = '...';
        if (mr) mr.textContent = '...';
        if (ac) ac.textContent = '...';
        if (pp) pp.textContent = '...';
        const bl = document.getElementById('dashboard-bookings-list');
        const pl = document.getElementById('dashboard-payments-list');
        if (bl) bl.innerHTML = `<tr><td class="p-4 text-center text-secondary" colspan="4">Loading...</td></tr>`;
        if (pl) pl.innerHTML = `<tr><td class="p-4 text-center text-secondary" colspan="5">Loading...</td></tr>`;
        
        // Run all fetches
        await Promise.all([fetchDashboardStats(), fetchRecentBookings(), fetchRecentPayments()]);
    }

    document.addEventListener('DOMContentLoaded', function() {
        refreshDashboard();
        const refreshButton = document.getElementById('refresh-data-button');
        if (refreshButton) refreshButton.addEventListener('click', refreshDashboard);
    });

    // Basic client-side escaping for strings inserted via template literals
    function escapeHtml(str) {
        if (typeof str !== 'string') return str;
        return str.replace(/[&<>"'`=\/]/g, function (s) {
            return ({
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#39;',
                '/': '&#x2F;',
                '`': '&#x60;',
                '=': '&#x3D;'
            })[s];
        });
    }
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
    .dashboard-container { height: 100vh; overflow-y: auto; }
    .data-card { padding: 1.5rem; }
    .data-card-title { font-family: 'Orbitron', sans-serif; color: var(--text-secondary); font-size: 0.875rem; }
    .data-card-value { font-family: 'Orbitron', sans-serif; color: var(--primary); font-size: 2.25rem; font-weight: 700; margin-top: 0.25rem; }
    .table-container { max-height: 400px; overflow-y: auto; }
</style>
</head>
<body class="bg-bg-main font-body text-text-main antialiased dashboard-container">

<div class="flex">
    <aside class="w-64 fixed top-0 left-0 h-full bg-bg-card border-r border-border-color p-4 flex flex-col z-30">
        <div class="text-2xl font-display text-primary mb-8 border-b border-border-color pb-4">Staff Portal</div>
        <nav class="space-y-2 flex-grow">
            <a href="dashboard.php" class="flex items-center sidebar-link active p-3">
                <span class="material-icons mr-3 text-lg">dashboard</span> Dashboard
            </a>
            <a href="bookings.php" class="flex items-center sidebar-link p-3">
                <span class="material-icons mr-3 text-lg">schedule</span> Bookings
            </a>
            <a href="clients.php" class="flex items-center sidebar-link p-3">
                <span class="material-icons mr-3 text-lg">people</span> Clients
            </a>
            <a href="payments.php" class="flex items-center sidebar-link p-3">
                <span class="material-icons mr-3 text-lg">payments</span> Payments
            </a>
            <a href="reports.php" class="flex items-center sidebar-link p-3">
                <span class="material-icons mr-3 text-lg">assessment</span> Reports
            </a>
        </nav>
        <div class="mt-8 text-center border-t border-border-color pt-4">
            <p class="text-sm text-secondary">V 1.2.0</p>
        </div>
    </aside>

    <div class="flex-1 ml-64 p-8">
        <header class="flex justify-between items-center pb-6 border-b border-border-color/50 mb-8">
            <h1 class="text-3xl font-display text-primary">System Overview</h1>
            <div class="flex items-center space-x-4">
                <div class="relative">
                    <button id="notification-icon-button" onclick="toggleNotificationDropdown(event)" class="relative p-2 rounded-full bg-bg-light hover:bg-bg-light/75 transition duration-150 text-text-main hover:text-primary" aria-haspopup="true" aria-expanded="false">
                        <span class="material-icons">notifications</span>
                        <span id="notification-count" class="absolute top-0 right-0 inline-flex items-center justify-center w-5 h-5 text-xs font-bold leading-none text-gray-900 transform translate-x-1/2 -translate-y-1/2 bg-primary rounded-full ring-2 ring-bg-main">3</span>
                    </button>
                    <div id="notification-dropdown" class="absolute right-0 mt-2 w-72 bg-bg-main border border-border-color rounded-lg shadow-xl py-2 z-50 transform origin-top-right transition-all duration-200 opacity-0 scale-95 pointer-events-none" role="menu" aria-hidden="true">
                        <div class="px-4 py-2 text-sm font-semibold text-primary border-b border-border-color/50">Notifications (3 Unread)</div>
                        <a href="#" class="block px-4 py-3 border-b border-border-color/30 hover:bg-bg-light transition duration-100">
                            <p class="text-sm text-text-main"><strong>New booking</strong> from Client X.</p>
                            <p class="text-xs text-secondary mt-1">5 minutes ago</p>
                        </a>
                        <a href="#" class="block px-4 py-3 border-b border-border-color/30 hover:bg-bg-light transition duration-100">
                            <p class="text-sm text-text-main">Payment of <strong>₱120</strong> received.</p>
                            <p class="text-xs text-secondary mt-1">1 hour ago</p>
                        </a>
                        <a href="#" class="block px-4 py-3 hover:bg-bg-light transition duration-100">
                            <p class="text-sm text-text-main">System update scheduled for 2 AM.</p>
                            <p class="text-xs text-secondary mt-1">Yesterday</p>
                        </a>
                        <a href="#" class="block text-center text-xs text-primary py-2 hover:underline">View All Notifications</a>
                    </div>
                </div>
                <div class="relative">
                    <button id="profile-icon-button" onclick="toggleProfileDropdown(event)" class="flex items-center p-2 rounded-full bg-bg-light hover:bg-bg-light/75 transition duration-150" aria-haspopup="true" aria-expanded="false">
                        <img src="<?php echo $avatar_url; ?>" alt="Staff Profile" class="w-8 h-8 rounded-full border-2 border-primary">
                        <span id="profile-arrow" class="material-icons text-sm ml-2 text-primary transition-transform duration-200">keyboard_arrow_down</span>
                    </button>
                    <div id="profile-dropdown" class="absolute right-0 mt-2 w-48 bg-bg-main border border-border-color rounded-lg shadow-xl py-1 z-50 transform origin-top-right transition-all duration-200 opacity-0 scale-95 pointer-events-none" role="menu" aria-hidden="true">
                        <div class="px-4 py-2 text-sm text-text-main border-b border-border-color/30">
                            Signed in as<br>
                            <strong class="text-primary"><?php echo $fullname; ?></strong>
                        </div>
                        <a href="#" class="block px-4 py-2 text-sm text-text-main hover:bg-bg-light hover:text-primary">Profile</a>
                        <a href="#" onclick="openSettingsModal(event)" class="flex items-center px-4 py-2 text-sm text-text-main hover:bg-bg-light hover:text-primary">
                            <span class="material-icons mr-2 text-base">settings</span> Settings
                        </a>
                        <!-- UPDATED: Added /includes/ path to logout link -->
                        <a href="/includes/header.php?action=logout" onclick="event.preventDefault(); logoutUser();" class="block px-4 py-2 text-sm text-text-main hover:bg-bg-light hover:text-primary border-t border-border-color/50 mt-1 pt-2">
                            Log Out
                        </a>
                    </div>
                </div>
            </div>
        </header>
        <main>
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                <div class="card data-card">
                    <p class="data-card-title">Total Bookings</p>
                    <p class="data-card-value" id="dashboard-total-bookings">...</p>
                    <div class="flex items-center text-green-400 text-sm mt-2">
                        <span class="material-icons text-base mr-1">arrow_upward</span>
                        +12% vs last month
                    </div>
                </div>
                <div class="card data-card">
                    <p class="data-card-title">Monthly Revenue</p>
                    <p class="data-card-value" id="dashboard-monthly-revenue">...</p>
                    <div class="flex items-center text-red-400 text-sm mt-2">
                        <span class="material-icons text-base mr-1">arrow_downward</span>
                        -5% vs last month
                    </div>
                </div>
                <div class="card data-card">
                    <p class="data-card-title">Active Clients</p>
                    <p class="data-card-value" id="dashboard-active-clients">...</p>
                    <div class="flex items-center text-green-400 text-sm mt-2">
                        <span class="material-icons text-base mr-1">arrow_upward</span>
                        +2% vs last month
                    </div>
                </div>
                <div class="card data-card">
                    <p class="data-card-title">Pending Payments</p>
                    <p class="data-card-value" id="dashboard-pending-payments">...</p>
                    <div class="flex items-center text-yellow-400 text-sm mt-2">
                        <span class="material-icons text-base mr-1">info</span>
                        Action Required
                    </div>
                </div>
            </div>
            <div class="mt-8 grid grid-cols-1 lg:grid-cols-2 gap-6">
                <div>
                    <h2 class="text-xl font-display text-text-main mb-4 border-b border-border-color/50 pb-2">Recent Bookings</h2>
                    <div class="card table-container">
                        <table class="w-full text-left">
                            <thead>
                                <tr>
                                    <th class="table-header">Client</th>
                                    <th class="table-header">Service</th>
                                    <th class="table-header">Date</th>
                                    <th class="table-header">Time</th>
                                </tr>
                            </thead>
                            <tbody id="dashboard-bookings-list">
                                <tr>
                                    <td class="p-4 text-center text-secondary" colspan="4">Loading...</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div>
                    <h2 class="text-xl font-display text-text-main mb-4 border-b border-border-color/50 pb-2">Recent Payments</h2>
                    <div class="card table-container">
                        <table class="w-full text-left">
                            <thead>
                                <tr>
                                    <th class="table-header">Transaction ID</th>
                                    <th class="table-header">Client</th>
                                    <th class="table-header">Amount</th>
                                    <th class="table-header">Method</th>
                                    <th class="table-header">Date Paid</th>
                                </tr>
                            </thead>
                            <tbody id="dashboard-payments-list">
                                <tr>
                                    <td class="p-4 text-center text-secondary" colspan="5">Loading...</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="mt-8 text-center">
                <button id="refresh-data-button" class="primary-button flex items-center mx-auto">
                    <span class="material-icons mr-2">refresh</span>
                    Refresh Data
                </button>
            </div>
        </main>
    </div>
</div>

<?php // include '../settings.php'; // optional settings modal include ?>

<script>
// This script should be in a global JS file, but kept here for simplicity.
async function logoutUser() {
    try {
        // UPDATED: Use absolute path to /includes/header.php
        const response = await fetch('/includes/header.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: 'action=logout'
        });
        const result = await response.json();
        if (result && result.success) {
            // UPDATED: Redirect to login page at /includes/header.php
            window.location.href = '/includes/header.php';
            return;
        }
        // Use a non-blocking notification instead of alert()
        console.error('Logout failed. Please try again.');
    } catch (error) {
        console.error('Logout failed:', error);
    }
}

// Placeholder for settings modal opener (if you implement a modal)
function openSettingsModal(evt) {
    evt && evt.preventDefault();
    // Use a non-blocking notification instead of alert()
    console.log('Settings modal not implemented in this snippet.');
}
</script>

 <script src="/assets/js/settings-modal.js"></script>  
  <script src="/assets/js/staff/dashboard.js"></script>  
 <script src="/assets/js/notification.js"></script> 
</body>
</html>