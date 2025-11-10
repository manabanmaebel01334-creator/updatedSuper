<!DOCTYPE html>
<html lang="en" class="dark">
<head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Staff Management Dashboard</title>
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
                    'glow-danger': '0 0 10px 2px rgba(239, 68, 68, 0.5)',
                    'glow-danger-hover': '0 0 15px 5px rgba(239, 68, 68, 0.7)',
                },
                borderColor: theme => ({
                    ...theme('colors'),
                    'border-color': 'rgba(0, 229, 255, 0.3)',
                    'danger-border-color': 'rgba(239, 68, 68, 0.3)',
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
                    '.danger-button': {
                        backgroundColor: theme('colors.danger'),
                        color: theme('colors.white'),
                        fontWeight: theme('fontWeight.bold'),
                        padding: '0.75rem 1.5rem',
                        borderRadius: theme('borderRadius.full'),
                        transition: 'all 0.3s ease-in-out',
                        boxShadow: theme('boxShadow.glow-danger'),
                        '&:hover': {
                            boxShadow: theme('boxShadow.glow-danger-hover'),
                            backgroundColor: theme('colors.danger'),
                            transform: 'translateY(-2px)',
                        },
                        '&:active': {
                            transform: 'translateY(0)',
                        }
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
                    },
                    '.icon-button': {
                        backgroundColor: theme('backgroundColor.bg-light'),
                        color: theme('textColor.primary'),
                        padding: '0.5rem',
                        borderRadius: theme('borderRadius.lg'),
                        transition: 'all 0.2s ease-in-out',
                        '&:hover': {
                            backgroundColor: theme('backgroundColor.bg-main'),
                            boxShadow: theme('boxShadow.glow-primary'),
                        }
                    },
                    '.icon-button-danger': {
                        backgroundColor: theme('backgroundColor.bg-light'),
                        color: theme('textColor.danger'),
                        padding: '0.5rem',
                        borderRadius: theme('borderRadius.lg'),
                        transition: 'all 0.2s ease-in-out',
                        '&:hover': {
                            backgroundColor: theme('backgroundColor.bg-main'),
                            boxShadow: theme('boxShadow.glow-danger'),
                        }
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
        min-height: 36px; /* For loading state */
    }
    .chart-container {
        position: relative;
        height: 350px;
        width: 100%;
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
    /* Animation for custom messages (from inventory.php) */
    @keyframes slide-in {
        from { transform: translateY(100%); opacity: 0; }
        to { transform: translateY(0); opacity: 1; }
    }
    @keyframes slide-out {
        from { transform: translateY(0); opacity: 1; }
        to { transform: translateY(100%); opacity: 0; }
    }
    .animate-slide-in {
        animation: slide-in 0.3s forwards;
    }
    .animate-slide-out {
        animation: slide-out 0.3s forwards;
    }
</style>
</head>
<body class="bg-bg-main font-body text-text-main antialiased dashboard-container">

<div id="custom-message-container" class="fixed bottom-4 right-4 z-[9999] space-y-2">
</div>

<div class="flex">
    <aside class="w-64 fixed top-0 left-0 h-full bg-bg-card border-r border-border-color p-4 flex flex-col z-30">
        <div class="text-2xl font-display text-primary mb-8 border-b border-border-color pb-4">
            Manager Portal
        </div>
        <nav class="space-y-2 flex-grow">
            <a href="dashboard.php" class="flex items-center sidebar-link p-3">
                <span class="material-icons mr-3 text-lg">dashboard</span>
                Dashboard
            </a>
            <a href="staff.php" class="flex items-center sidebar-link active p-3">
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
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

                <div class="lg:col-span-1 space-y-8">
                    
                    <div class="card data-card">
                        <p class="data-card-title">Total Employees</p>
                        <p class="data-card-value skeleton-text" id="stat-total-employees">0</p>
                        <div class="flex items-center text-success text-sm mt-2">
                            <span class="material-icons text-base mr-1">badge</span>
                            Staff & Manager roles
                        </div>
                    </div>

                    <div>
                        <h2 class="text-xl font-display text-text-main mb-4 border-b border-border-color/50 pb-2">Recent Activity</h2>
                        <div class="card p-4 max-h-[570px] overflow-y-auto">
                            <ul id="activity-log-list" class="divide-y divide-border-color/50">
                                <li class="p-3 text-center text-secondary">
                                    <span class="material-icons animate-spin">sync</span>
                                    Loading activity...
                                </li>
                                </ul>
                        </div>
                    </div>

                </div>

                <div class="lg:col-span-2 space-y-8">

                    <div>
                        <h2 class="text-xl font-display text-text-main mb-4 border-b border-border-color/50 pb-2">Management Actions</h2>
                        <div class="card p-6 h-full flex items-center">
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 w-full">
                                <button onclick="openStaffModal()" class="primary-button w-full flex items-center justify-center">
                                    <span class="material-icons mr-2">person_add</span>
                                    Add New Staff
                                </button>
                                <a href="reports.php" class="primary-button w-full bg-warning hover:bg-warning/80 text-gray-900 flex items-center justify-center !shadow-none !glow-none">
                                    <span class="material-icons mr-2">analytics</span>
                                    View Reports
                                </a>
                                <a href="payments.php" class="primary-button w-full bg-bg-light text-primary hover:bg-bg-main flex items-center justify-center !shadow-none !glow-none border border-primary/50">
                                    <span class="material-icons mr-2">payments</span>
                                    Manage Payments
                                </a>
                            </div>
                        </div>
                    </div>

                    <div>
                        <div class="card p-0 overflow-hidden">
                            <div class="flex flex-col sm:flex-row justify-between sm:items-center p-4 border-b border-border-color/50">
                                <h3 class="text-xl font-display text-text-main">Staff Roster</h3>
                                <button id="export-staff-button" class="primary-button flex items-center mt-4 sm:mt-0 !py-2 !px-4 !text-sm">
                                    <span class="material-icons mr-2 !text-base">download</span>
                                    Export Staff Data
                                </button>
                            </div>

                            <div class="max-h-[500px] overflow-x-auto">
                                <table class="min-w-full divide-y divide-border-color/50">
                                    <thead>
                                        <tr>
                                            <th class="table-header text-left">Name</th>
                                            <th class="table-header text-left">Role</th>
                                            <th class="table-header text-center">Status</th>
                                            <th class="table-header text-center">Joined On</th>
                                            <th class="table-header text-right">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-border-color/50" id="staff-roster-body">
                                        <tr>
                                            <td colspan="5" class="p-4 text-center text-secondary">
                                                <span class="material-icons animate-spin">sync</span>
                                                Loading staff roster...
                                            </td>
                                        </tr>
                                        </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                </div>

            </div>
        </main>
        </div>
</div>

<!-- UPDATED: Include path changed to the new manager-settings.php -->
<?php include 'manager-settings.php'; ?>

<div id="addStaffModal" class="fixed inset-0 bg-bg-main bg-opacity-90 backdrop-blur-sm z-50 flex items-center justify-center opacity-0 pointer-events-none transition-opacity duration-300">
    <div class="card w-full max-w-2xl transform scale-95 transition-transform duration-300">
        <div class="p-6">
            <div class="flex justify-between items-center border-b border-border-color/50 pb-4 mb-4">
                <h3 class="text-2xl font-display text-primary">Add New Staff Member</h3>
                <button onclick="closeStaffModal()" class="icon-button">
                    <span class="material-icons text-xl">close</span>
                </button>
            </div>
            <form id="addStaffForm" class="space-y-4">
                <div>
                    <label for="staff-name" class="block text-sm font-medium text-text-secondary mb-1">Full Name</label>
                    <input type="text" id="staff-name" name="name" required class="w-full bg-bg-light border border-border-color rounded-md p-3 text-text-main focus:ring-primary focus:border-primary">
                </div>
                <div>
                    <label for="staff-role" class="block text-sm font-medium text-text-secondary mb-1">Role/Position</label>
                    <select id="staff-role" name="role" required class="w-full bg-bg-light border border-border-color rounded-md p-3 text-text-main focus:ring-primary focus:border-primary">
                        <option value="" class="bg-bg-card">Select Role</option>
                        <option value="staff" class="bg-bg-card">Staff (Technician/Mechanic)</option>
                        <option value="manager" class="bg-bg-card">Manager</option>
                    </select>
                </div>
                <div>
                    <label for="staff-email" class="block text-sm font-medium text-text-secondary mb-1">Email Address (Used as Username)</label>
                    <input type="email" id="staff-email" name="email" required class="w-full bg-bg-light border border-border-color rounded-md p-3 text-text-main focus:ring-primary focus:border-primary">
                </div>
                <div>
                    <label for="staff-password" class="block text-sm font-medium text-text-secondary mb-1">Password</label>
                    <input type="password" id="staff-password" name="password" required class="w-full bg-bg-light border border-border-color rounded-md p-3 text-text-main focus:ring-primary focus:border-primary">
                </div>
                <div>
                    <label for="staff-confirm-password" class="block text-sm font-medium text-text-secondary mb-1">Confirm Password</label>
                    <input type="password" id="staff-confirm-password" name="confirm_password" required class="w-full bg-bg-light border border-border-color rounded-md p-3 text-text-main focus:ring-primary focus:border-primary">
                    <p id="password-match-error" class="text-sm text-danger mt-1 hidden">Passwords do not match.</p>
                </div>
                
                <div id="add-staff-error" class="text-sm text-danger pt-2 hidden"></div>

                <div class="pt-4 flex justify-end">
                    <button type="submit" id="add-staff-submit-button" class="primary-button flex items-center">
                        <span class="material-icons mr-2">save</span>
                        Save Staff
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<div id="deleteStaffModal" class="fixed inset-0 bg-bg-main bg-opacity-90 backdrop-blur-sm z-50 flex items-center justify-center opacity-0 pointer-events-none transition-opacity duration-300">
    <div class="card w-full max-w-md transform scale-95 transition-transform duration-300 border border-danger-border-color shadow-glow-danger">
        <div class="p-6">
            <div class="flex justify-between items-center border-b border-danger-border-color/50 pb-4 mb-4">
                <h3 class="text-2xl font-display text-danger">Confirm Deletion</h3>
                <button onclick="closeDeleteModal()" class="icon-button !text-danger hover:!shadow-glow-danger">
                    <span class="material-icons text-xl">close</span>
                </button>
            </div>
            <p class="text-text-main mb-6">Are you sure you want to delete this staff member?</p>
            <p class="bg-bg-light p-3 rounded-lg text-center font-bold text-lg text-primary mb-6" id="delete-staff-name"></p>
            <p class="text-sm text-secondary mb-6">This action is irreversible and will permanently remove the user.</p>
            
            <div class="flex justify-end space-x-4">
                <button type="button" onclick="closeDeleteModal()" class="primary-button !bg-bg-light !text-primary !shadow-none hover:!bg-bg-main">
                    Cancel
                </button>
                <button type="button" id="confirm-delete-button" class="danger-button flex items-center">
                    <span class="material-icons mr-2">delete</span>
                    Delete
                </button>
            </div>
        </div>
    </div>
</div>


<script src="../../assets/js/settings-modal.js"></script>
<!-- ADDED: notifications.js script -->
<script src="../../assets/js/manager/notifications.js"></script>
<script>
// --- ============================================ ---
// --- START: REPLACEMENT SCRIPT BLOCK              ---
// --- ============================================ ---

// --- Notification & Dropdown JS (Static) ---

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


// --- Custom Toast/Notification Function ---
function showCustomMessage(title, message, type = 'success') {
    const container = document.getElementById('custom-message-container');
    const id = 'toast-' + Math.random().toString(36).substr(2, 9);
    
    let bgColor, textColor, icon, iconColor;
    switch (type) {
        case 'danger':
            bgColor = 'bg-danger/20';
            textColor = 'text-danger';
            icon = 'error';
            iconColor = 'text-danger';
            break;
        case 'warning':
            bgColor = 'bg-warning/20';
            textColor = 'text-warning';
            icon = 'warning';
            iconColor = 'text-warning';
            break;
        default:
            bgColor = 'bg-success/20';
            textColor = 'text-success';
            icon = 'check_circle';
            iconColor = 'text-success';
    }

    const messageEl = document.createElement('div');
    messageEl.id = id;
    messageEl.className = `card ${bgColor} ${textColor} p-4 w-80 shadow-glow-primary animate-slide-in flex items-start space-x-3`;
    messageEl.innerHTML = `
        <span class="material-icons ${iconColor} text-xl">${icon}</span>
        <div>
            <p class="font-bold text-lg">${title}</p>
            <p class="text-sm">${message}</p>
        </div>
    `;
    
    container.appendChild(messageEl);
    
    setTimeout(() => {
        messageEl.classList.add('animate-slide-out');
        messageEl.addEventListener('animationend', () => {
            messageEl.remove();
        });
    }, 5000); // Remove after 5 seconds
}


// --- Add Staff Modal Logic ---
const staffModal = document.getElementById('addStaffModal');
const staffModalContent = staffModal.querySelector('.card');
const addStaffErrorDiv = document.getElementById('add-staff-error');
const addStaffSubmitButton = document.getElementById('add-staff-submit-button');

function openStaffModal() {
    staffModal.classList.remove('opacity-0', 'pointer-events-none');
    staffModal.classList.add('opacity-100');
    staffModalContent.classList.remove('scale-95');
    staffModalContent.classList.add('scale-100');
    document.getElementById('password-match-error').classList.add('hidden');
    addStaffErrorDiv.classList.add('hidden');
}
function closeStaffModal() {
    staffModal.classList.remove('opacity-100');
    staffModal.classList.add('opacity-0', 'pointer-events-none');
    staffModalContent.classList.remove('scale-100');
    staffModalContent.classList.add('scale-95');
    document.getElementById('addStaffForm').reset();
    addStaffErrorDiv.classList.add('hidden');
    addStaffErrorDiv.textContent = '';
}
staffModal.addEventListener('click', (event) => {
    if (event.target === staffModal) {
        closeStaffModal();
    }
});

// --- Delete Staff Modal Logic ---
const deleteModal = document.getElementById('deleteStaffModal');
const deleteModalContent = deleteModal.querySelector('.card');
const deleteStaffName = document.getElementById('delete-staff-name');
const confirmDeleteButton = document.getElementById('confirm-delete-button');

function openDeleteModal(id, name) {
    deleteStaffName.textContent = name;
    // Store the ID on the button itself to retrieve it when clicked
    confirmDeleteButton.dataset.id = id; 
    
    deleteModal.classList.remove('opacity-0', 'pointer-events-none');
    deleteModal.classList.add('opacity-100');
    deleteModalContent.classList.remove('scale-95');
    deleteModalContent.classList.add('scale-100');
}
function closeDeleteModal() {
    deleteModal.classList.remove('opacity-100');
    deleteModal.classList.add('opacity-0', 'pointer-events-none');
    deleteModalContent.classList.remove('scale-100');
    deleteModalContent.classList.add('scale-95');
    deleteStaffName.textContent = '';
    delete confirmDeleteButton.dataset.id;
}
deleteModal.addEventListener('click', (event) => {
    if (event.target === deleteModal) {
        closeDeleteModal();
    }
});


// --- Date Formatting Helper ---
function formatDate(dateString) {
    if (!dateString) return 'N/A';
    return new Date(dateString).toLocaleString('en-US', {
        year: 'numeric',
        month: 'short',
        day: 'numeric'
    });
}
// --- Role Color Helper ---
function getRoleColor(role) {
    if (!role) return 'bg-bg-light text-secondary';
    switch (role.toLowerCase()) {
        case 'manager':
            return 'bg-primary/10 text-primary';
        case 'staff':
            return 'bg-success/10 text-success';
        case 'admin':
            return 'bg-danger/10 text-danger';
        case 'customer':
            return 'bg-bg-light text-secondary';
        default:
            return 'bg-bg-light text-secondary';
    }
}

// --- Time Ago Helper ---
function timeAgo(dateString) {
    if (!dateString) return 'just now';
    
    // Fix for SQL DATETIME format by replacing space with 'T' and adding 'Z' for UTC
    const date = new Date(dateString.replace(' ', 'T') + 'Z');
    const seconds = Math.floor((new Date() - date) / 1000);
    
    let interval = seconds / 31536000; // years
    if (interval > 1) return Math.floor(interval) + (Math.floor(interval) === 1 ? " year" : " years") + " ago";
    
    interval = seconds / 2592000; // months
    if (interval > 1) return Math.floor(interval) + (Math.floor(interval) === 1 ? " month" : " months") + " ago";
    
    interval = seconds / 86400; // days
    if (interval > 1) return Math.floor(interval) + (Math.floor(interval) === 1 ? " day" : " days") + " ago";
    
    interval = seconds / 3600; // hours
    if (interval > 1) return Math.floor(interval) + (Math.floor(interval) === 1 ? " hour" : " hours") + " ago";
    
    interval = seconds / 60; // minutes
    if (interval > 1) return Math.floor(interval) + (Math.floor(interval) === 1 ? " minute" : " minutes") + " ago";
    
    if (seconds < 10) return "just now";
    
    return Math.floor(seconds) + (Math.floor(seconds) === 1 ? " second" : " seconds") + " ago";
}

// --- Dynamic Data Fetching ---

/**
 * Fetches the staff list from the backend and populates the table
 */
async function fetchStaffList() {
    const tableBody = document.getElementById('staff-roster-body');
    tableBody.innerHTML = `
        <tr>
            <td colspan="5" class="p-4 text-center text-secondary">
                <span class="material-icons animate-spin">sync</span>
                Loading staff roster...
            </td>
        </tr>`;
    
    try {
        const response = await fetch('../../backend/manager-backend/staff_backend.php?action=get_list');
        const result = await response.json();

        if (result.status === 'success' && result.data) {
            // Update stat card
            const totalEmployees = result.data.length;
            const statCard = document.getElementById('stat-total-employees');
            statCard.textContent = totalEmployees;
            statCard.classList.remove('skeleton-text');

            if (totalEmployees === 0) {
                tableBody.innerHTML = `
                    <tr>
                        <td colspan="5" class="p-4 text-center text-secondary">
                            No staff members found.
                        </td>
                    </tr>`;
                return;
            }

            // Populate table
            tableBody.innerHTML = result.data.map(staff => {
                const roleClass = getRoleColor(staff.role);
                const avatarLetter = staff.fullname.charAt(0).toUpperCase() || '?';
                const avatarColor = roleClass.split(' ')[1]; // e.g., 'text-primary'
                
                // Escape fullname for use in JavaScript string
                const safeFullname = staff.fullname.replace(/'/g, "\\'");

                return `
                    <tr class="hover:bg-bg-light/50 transition duration-150">
                        <td class="p-4 text-text-main font-bold flex items-center">
                            <img src="https://placehold.co/28x28/${avatarColor.substring(5)}/0a192f?text=${avatarLetter}" class="rounded-full mr-3 border border-border-color" alt="Staff Avatar">
                            ${staff.fullname || 'N/A'}
                        </td>
                        <td class="p-4 text-secondary">
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium ${roleClass}">
                                ${staff.role || 'N/A'}
                            </span>
                        </td>
                        <td class="p-4 text-center">
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-success/10 text-success">
                                <span class="material-icons text-base mr-1">circle</span> Active
                            </span>
                        </td>
                        <td class="p-4 text-center text-sm text-secondary">${formatDate(staff.created_at)}</td>
                        <td class="p-4 text-right space-x-2">
                            <button class="icon-button" title="View Profile (Not Implemented)"><span class="material-icons text-lg">visibility</span></button>
                            <button class="icon-button" title="Edit Staff (Not Implemented)"><span class="material-icons text-lg">edit</span></button>
                            <button class="icon-button-danger" title="Delete Staff" onclick="openDeleteModal(${staff.id}, '${safeFullname}')">
                                <span class="material-icons text-lg">delete</span>
                            </button>
                        </td>
                    </tr>
                `;
            }).join('');

        } else {
            throw new Error(result.message || 'Failed to load data');
        }
    } catch (error) {
        console.error('Error fetching staff list:', error);
        tableBody.innerHTML = `
            <tr>
                <td colspan="5" class="p-4 text-center text-danger">
                    <span class="material-icons mr-2">error</span>
                    Failed to load staff roster.
                </td>
            </tr>`;
        showCustomMessage("Error", "Could not fetch staff list.", "danger");
    }
}

/**
 * Fetches the audit trail from the backend
 */
async function fetchAuditTrail() {
    const logList = document.getElementById('activity-log-list');
    logList.innerHTML = `
        <li class="p-3 text-center text-secondary">
            <span class="material-icons animate-spin">sync</span>
            Loading activity...
        </li>`;

    try {
        const response = await fetch('../../backend/manager-backend/staff_backend.php?action=get_audit_trail');
        const result = await response.json();

        if (result.status === 'success' && result.data) {
            if (result.data.length === 0) {
                logList.innerHTML = `<li class="p-3 text-center text-secondary">No recent activity found.</li>`;
                return;
            }

            // Populate the list
            logList.innerHTML = result.data.map(log => {
                const roleClass = getRoleColor(log.role);
                return `
                    <li class="py-3 px-2 flex justify-between items-center">
                        <div>
                            <p class="text-text-main text-sm">
                                <span class="font-bold ${roleClass} px-2 py-0.5 rounded">${log.fullname || 'Unknown'}</span>
                                ${log.action || 'performed an action'}
                            </p>
                        </div>
                        <span class="text-xs text-secondary whitespace-nowrap">${timeAgo(log.timestamp)}</span>
                    </li>
                `;
            }).join('');
        } else {
            throw new Error(result.message || 'Failed to load activity');
        }
    } catch (error) {
        console.error('Error fetching audit trail:', error);
        logList.innerHTML = `
            <li class="p-3 text-center text-danger">
                <span class="material-icons mr-1 text-base">error</span>
                Failed to load activity.
            </li>`;
    }
}


/**
 * Handles the "Add Staff" form submission
 */
async function handleAddStaff(event) {
    event.preventDefault();
    
    const passwordField = document.getElementById('staff-password');
    const confirmPasswordField = document.getElementById('staff-confirm-password');
    const passwordError = document.getElementById('password-match-error');
    
    // Reset errors
    passwordError.classList.add('hidden');
    addStaffErrorDiv.classList.add('hidden');
    
    // 1. Client-side password check
    if (passwordField.value !== confirmPasswordField.value) {
        passwordError.classList.remove('hidden');
        return;
    }

    // Disable button
    addStaffSubmitButton.disabled = true;
    addStaffSubmitButton.innerHTML = `<span class="material-icons animate-spin mr-2">sync</span> Saving...`;

    // 2. Prepare data
    const form = event.target;
    const formData = new FormData(form);
    formData.append('action', 'add_staff'); // Add the action for the backend

    try {
        // 3. Send to backend
        const response = await fetch('../../backend/manager-backend/staff_backend.php', {
            method: 'POST',
            body: formData
        });

        const result = await response.json();

        // 4. Handle response
        if (result.status === 'success') {
            closeStaffModal();
            showCustomMessage('Success', result.message || 'Staff member added!', 'success');
            fetchStaffList(); // Refresh the table
            fetchAuditTrail(); // Refresh the activity log
        } else {
            // Show backend error (e.g., "Email already exists")
            addStaffErrorDiv.textContent = result.message || 'An unknown error occurred.';
            addStaffErrorDiv.classList.remove('hidden');
        }

    } catch (error) {
        console.error('Error adding staff:', error);
        addStaffErrorDiv.textContent = 'A network error occurred. Please try again.';
        addStaffErrorDiv.classList.remove('hidden');
    } finally {
        // Re-enable button
        addStaffSubmitButton.disabled = false;
        addStaffSubmitButton.innerHTML = `<span class="material-icons mr-2">save</span> Save Staff`;
    }
}

/**
 * Handles the "Delete Staff" confirmation
 */
async function handleDeleteStaff() {
    const id = confirmDeleteButton.dataset.id;
    if (!id) return;

    // Disable button
    confirmDeleteButton.disabled = true;
    confirmDeleteButton.innerHTML = `<span class="material-icons animate-spin mr-2">sync</span> Deleting...`;

    // 1. Prepare data
    const formData = new FormData();
    formData.append('action', 'delete_staff');
    formData.append('id', id);

    try {
        // 2. Send to backend
        const response = await fetch('../../backend/manager-backend/staff_backend.php', {
            method: 'POST',
            body: formData
        });
        
        const result = await response.json();

        // 3. Handle response
        if (result.status === 'success') {
            closeDeleteModal();
            showCustomMessage('Success', result.message || 'Staff member deleted.', 'success');
            fetchStaffList(); // Refresh the table
            fetchAuditTrail(); // Refresh the activity log
        } else {
            showCustomMessage('Error', result.message || 'Could not delete staff.', 'danger');
        }

    } catch (error) {
        console.error('Error deleting staff:', error);
        showCustomMessage('Error', 'A network error occurred.', 'danger');
    } finally {
        // Re-enable button
        confirmDeleteButton.disabled = false;
        confirmDeleteButton.innerHTML = `<span class="material-icons mr-2">delete</span> Delete`;
    }
}


// --- Page Initialization ---
document.addEventListener('DOMContentLoaded', () => {
    // ADDED: Setup notification dropdown from notifications.js
    if (typeof setupNotificationDropdown === 'function') {
        setupNotificationDropdown();
    } else {
        console.warn("notifications.js not found.");
    }

    // Load the dynamic staff list
    fetchStaffList();

    // Load the dynamic activity log
    fetchAuditTrail();
    
    // Attach form submit listener
    document.getElementById('addStaffForm').addEventListener('submit', handleAddStaff);

    // Attach delete confirm listener
    document.getElementById('confirm-delete-button').addEventListener('click', handleDeleteStaff);

    // Attach export button listener (MOVED)
    document.getElementById('export-staff-button')?.addEventListener('click', () => {
        console.log("Exporting staff data... (Not implemented)");
        showCustomMessage("Export", "Export function is not yet implemented.", "warning");
    });
});

</script>
</body>
</html>