<?php
// Note: payments.php
// This file has been updated to use the new profile dropdown logic,
// merging "Profile" and "Settings" into one modal link.
?>
<!DOCTYPE html>
<html lang="en" class="dark">
<head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Staff Payments Dashboard</title>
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
        links.forEach(link => {
            const href = link.getAttribute('href').split('/').pop();
            if (href === currentPath) {
                link.classList.add('active');
            } else {
                link.classList.remove('active');
            }
        });
    }

    window.onload = setActiveLink;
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
    /* Custom styling for status badges */
    .status-badge {
        font-size: 0.75rem;
        padding: 0.25rem 0.6rem;
        border-radius: 9999px; /* rounded-full */
        font-weight: 600; /* font-semibold */
    }
    .status-paid { background-color: rgba(16, 185, 129, 0.2); color: #10b981; }
    .status-pending { background-color: rgba(245, 158, 11, 0.2); color: #f59e0b; }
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
            <a href="payments.php" class="flex items-center sidebar-link active p-3">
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
            <h1 class="text-3xl font-display text-primary">Payments Overview</h1>
            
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
                <div class="relative w-full max-w-lg">
                    <input type="text" id="paymentSearchInput" oninput="searchPayments()" placeholder="Search payments by client, ID, or service..." class="w-full p-2 pl-10 bg-bg-card border border-border-color rounded-lg focus:ring-primary focus:border-primary">
                    <span class="material-icons absolute left-3 top-1/2 transform -translate-y-1/2 text-secondary text-lg">search</span>
                </div>
            </div>

            <div class="card p-6">
                <div class="table-container">
                    <table class="w-full text-left">
                        <thead>
                            <tr>
                                <th class="table-header">Transaction ID</th>
                                <th class="table-header">Client Name</th>
                                <th class="table-header">Service</th> 
                                <th class="table-header text-right">Amount</th>
                                <th class="table-header text-center">Status</th>
                                <th class="table-header">Date</th>
                                <th class="table-header text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody id="transactionTableBody">
                            </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>
</div>

<div id="paymentDetailsModal" class="fixed inset-0 bg-black/75 z-[100] hidden items-center justify-center transition-opacity duration-300 opacity-0" onclick="closeDetailsModal(event, true)">
    <div class="card w-full max-w-lg mx-4 p-6 transform transition-all duration-300 scale-90" onclick="event.stopPropagation()">
        <div class="flex justify-between items-center border-b border-border-color pb-3 mb-4">
            <h3 class="text-xl font-display text-primary">Transaction Details</h3>
            <button onclick="closeDetailsModal(event)" class="text-text-main hover:text-red-400">
                <span class="material-icons">close</span>
            </button>
        </div>
        
        <div id="modal-content" class="space-y-4 text-text-main">
            <div class="grid grid-cols-2 gap-y-2 text-sm">
                <p class="text-secondary font-semibold">Transaction ID:</p><p class="text-text-main font-mono" id="modal-id">N/A</p>
                <p class="text-secondary font-semibold">Client:</p><p class="text-text-main" id="modal-client">N/A</p>
                <p class="text-secondary font-semibold">Service:</p><p class="text-text-main" id="modal-service">N/A</p>
                <p class="text-secondary font-semibold">Amount:</p><p class="text-text-main font-semibold" id="modal-amount">N/A</p>
                <p class="text-secondary font-semibold">Due Date:</p><p class="text-text-main" id="modal-due-date">N/A</p>
                <p class="text-secondary font-semibold">Payment Method:</p><p class="text-text-main" id="modal-payment-method">N/A</p>
            </div>
            
            <div class="mt-4 border-t border-border-color/50 pt-3">
                <p class="text-secondary font-semibold mb-1">Description:</p>
                <p class="text-text-main text-sm" id="modal-description">N/A</p>
            </div>
        </div>

        <div class="flex justify-between items-center pt-4 border-t border-border-color mt-4">
            <div class="flex items-center space-x-2">
                <p class="text-secondary font-display">Status:</p>
                <span id="modal-status" class="inline-block px-3 py-1 text-xs font-semibold rounded-full">Pending</span>
            </div>
            
            <button id="payNowButton" 
                    class="primary-button text-sm flex items-center bg-primary text-gray-900 hover:text-white"
                    onclick="handlePayment(this.dataset.transactionId)">
                <span class="material-icons mr-2">payments</span>
                Mark as Paid
            </button>
        </div>
    </div>
</div>
<?php include '../settings.php'; ?>

<script src="../../assets/js/staff/payment.js"></script>
<script src="../../assets/js/staff/animation.js"></script>
<script>
    // Helper function for the modal, since the original one was using a different ID
    function openDetailsModal(transactionId) {
        window.openPaymentModal(transactionId);
    }
    function closeDetailsModal(event, backdropClick = false) {
        if (backdropClick && event.target.id !== 'paymentDetailsModal') return;
        
        const modal = document.getElementById('paymentDetailsModal');
        modal.classList.add('opacity-0', 'scale-90');
        modal.classList.remove('opacity-100', 'scale-100');
        setTimeout(() => {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }, 300);
    }
</script>
<script src="../../assets/js/settings-modal.js"></script>
<script src="../../assets/js/notification.js"></script>
</body>
</html>