<!DOCTYPE html>
<html lang="en" class="dark">
<head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Inventory Management Dashboard</title>
<link href="../../assets/css/global.css" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;500;700&display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet"/>
<script src="https://cdn.tailwindcss.com?plugins=forms,typography"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
    // Minimal Tailwind config for consistent styling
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
    .stock-low {
        color: #ef4444; /* danger */
        font-weight: bold;
    }
    .stock-ok {
        color: #10b981; /* success */
        font-weight: bold;
    }
    .stock-warn {
        color: #f59e0b; /* warning */
        font-weight: bold;
    }

    /* Animation for custom messages */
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
            <a href="inventory.php" class="flex items-center sidebar-link active p-3">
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
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
                <div class="card p-5 text-center flex flex-col justify-center items-center">
                    <p id="stat-total-tyres" class="text-4xl font-display text-primary">
                        <span class="material-icons animate-spin text-3xl">sync</span>
                    </p>
                    <p class="text-secondary text-sm">Total Tyre Units in Stock</p>
                </div>
                <div class="card p-5 lg:col-span-2">
                    <h2 class="text-xl font-display text-primary mb-4">Stock Breakdown by Category</h2>
                    <div class="h-64 flex items-center justify-center relative">
                        <canvas id="tyreCategoryChart"></canvas>
                        <div id="tyre-chart-loader" class="absolute inset-0 flex items-center justify-center bg-bg-card/50">
                            <span class="material-icons text-primary text-3xl animate-spin">sync</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="flex justify-between items-center mb-6">
                <button id="add-inventory-button" class="primary-button flex items-center">
                    <span class="material-icons mr-2">add_circle</span>
                    Add New Tyre Stock
                </button>
                <div class="flex items-center space-x-4">
                    <select id="stock-filter" class="p-3 rounded-xl bg-bg-card border border-border-color text-text-main focus:ring-primary focus:border-primary transition duration-150">
                        <option value="all">All Stock Levels</option>
                        <option value="in-stock">In Stock (10+)</option>
                        <option value="low-stock">Low Stock (1-9)</option>
                        <option value="out-of-stock">Out of Stock (0)</option>
                    </select>
                    <input type="text" id="inventory-search" placeholder="Search by size, brand, or title..." class="w-64 p-3 rounded-xl bg-bg-card border border-border-color text-text-main focus:ring-primary focus:border-primary transition duration-150"/>
                </div>
            </div>

            <div class="card p-0 overflow-hidden">
                <div class="max-h-[70vh] overflow-y-auto">
                    <table class="min-w-full divide-y divide-border-color/50">
                        <thead>
                            <tr>
                                <th class="table-header text-left w-1/12">ID</th>
                                <th class="table-header text-left w-3/12">Tyre Specification</th>
                                <th class="table-header text-left w-2/12">Brand/Model</th>
                                <th class="table-header text-right w-2/12">Unit Price (₱)</th>
                                <th class="table-header text-right w-2/12">Quantity</th>
                                <th class="table-header text-center w-2/12">Actions</th>
                            </tr>
                        </thead>
                        <tbody id="inventory-table-body" class="divide-y divide-border-color/50">
                            <tr>
                                <td colspan="6" class="p-4 text-center text-secondary">
                                    <span class="material-icons animate-spin">sync</span>
                                    Loading inventory...
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div class="p-4 bg-bg-light/50 text-center border-t border-border-color/50">
                    <p id="table-footer-text" class="text-sm text-secondary">Loading inventory data...</p>
                </div>
            </div>

            <div class="mt-8 text-center">
                <button id="refresh-inventory-button" class="primary-button flex items-center mx-auto">
                    <span class="material-icons mr-2">refresh</span>
                    Refresh Inventory Data
                </button>
            </div>
        </main>
    </div>
</div>

<div id="tyre-selection-modal" class="fixed inset-0 z-50 bg-bg-main bg-opacity-75 flex items-center justify-center opacity-0 pointer-events-none transition-opacity duration-300">
    <div class="card w-full max-w-xl p-6 transform scale-95 transition-transform duration-300">
        <div class="flex justify-between items-center border-b border-border-color/50 pb-3 mb-4">
            <h3 class="text-2xl font-display text-primary">Select Tyre Type to Restock</h3>
            <button data-target="tyre-selection-modal" class="close-modal-button text-text-main hover:text-danger material-icons">close</button>
        </div>
        
        <div class="mb-4">
            <input type="text" id="tyre-list-search" placeholder="Search by specification or brand..." class="w-full p-3 rounded-lg bg-bg-light border border-border-color text-text-main focus:ring-primary focus:border-primary">
        </div>

        <div id="tyre-selection-list" class="max-h-96 overflow-y-auto space-y-2 pb-2">
            <div class="text-center text-secondary py-4">Loading tyre inventory list...</div>
        </div>
    </div>
</div>

<div id="stock-entry-modal" class="fixed inset-0 z-[60] bg-bg-main bg-opacity-75 flex items-center justify-center opacity-0 pointer-events-none transition-opacity duration-300">
    <div class="card w-full max-w-md p-6 transform scale-95 transition-transform duration-300">
        <div class="flex justify-between items-center border-b border-border-color/50 pb-3 mb-4">
            <h3 class="text-2xl font-display text-primary">Enter Stock Details</h3>
            <button onclick="goBackToSelectionModal()" class="text-text-main hover:text-primary material-icons">arrow_back</button>
        </div>
        
        <form id="stock-entry-form" class="space-y-4">
            <input type="hidden" id="selected-tyre-id" name="tyre_id"> 
            
            <div class="p-3 bg-bg-light rounded-lg border border-border-color">
                <p class="text-sm text-secondary">Restocking:</p>
                <p id="tyre-display-spec" class="text-lg font-bold text-text-main">[Tyre Specification]</p>
                <p id="tyre-display-brand" class="text-sm text-primary">[Brand & Model]</p>
            </div>
            
            <div>
                <label for="tyre-quantity" class="block text-sm font-bold text-text-main mb-1">Quantity to Add</label>
                <input type="number" id="tyre-quantity" name="quantity" min="1" required class="w-full p-3 rounded-lg bg-bg-light border border-border-color text-text-main focus:ring-primary focus:border-primary">
            </div>
            <div>
                <label for="purchase-price" class="block text-sm font-bold text-text-main mb-1">Unit Purchase Price (₱) <span class="text-xs text-secondary">(for logging)</span></label>
                <input type="number" id="purchase-price" name="price" min="0" step="0.01" required class="w-full p-3 rounded-lg bg-bg-light border border-border-color text-text-main focus:ring-primary focus:border-primary">
            </div>

            <div id="add-stock-error" class="text-sm text-danger pt-2 hidden"></div>
            
            <div class="pt-4 flex justify-end">
                <button type="submit" id="add-stock-submit-button" class="primary-button flex items-center">
                    <span class="material-icons mr-2">save</span>
                    Confirm Stock Entry
                </button>
            </div>
        </form>
    </div>
</div>


<!-- UPDATED: Include path changed to the new manager-settings.php -->
<?php include 'manager-settings.php'; ?>

<script src="../../assets/js/settings-modal.js"></script>
<!-- UPDATED: Changed from notification.js to notifications.js -->
<script src="../../assets/js/manager/notifications.js"></script>
<script>
// --- Global variables ---
let allTyres = [];
let tyreCategoryChartInstance = null;
const LOW_STOCK_THRESHOLD = 10; // Tyres at or below this are "low stock"

// --- DOM Elements ---
const selectionModal = document.getElementById('tyre-selection-modal');
const entryModal = document.getElementById('stock-entry-modal');
const entryForm = document.getElementById('stock-entry-form');
const tyreListContainer = document.getElementById('tyre-selection-list');
const stockFilter = document.getElementById('stock-filter');
const searchInput = document.getElementById('inventory-search');
const inventoryTableBody = document.getElementById('inventory-table-body');
const refreshButton = document.getElementById('refresh-inventory-button');
const addStockButton = document.getElementById('add-inventory-button');
const modalSearchInput = document.getElementById('tyre-list-search');
const addStockErrorDiv = document.getElementById('add-stock-error');
const addStockSubmitButton = document.getElementById('add-stock-submit-button');

// --- Helper Functions ---
const formatCurrency = (value) => {
    // Check if value is a range (e.g., "₱50–80")
    if (typeof value === 'string' && value.includes('₱')) {
        return value; 
    }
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

// Button Loading State Helpers
function showLoading(button, message = "Loading...") {
    button.disabled = true;
    button.innerHTML = `<span class="material-icons animate-spin mr-2">refresh</span> ${message}`;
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

// Toast/Notification Function
function showCustomMessage(title, message, type = 'success') {
    const container = document.getElementById('custom-message-container');
    if (!container) return;
    const id = 'toast-' + Math.random().toString(36).substr(2, 9);
    
    let bgColor, textColor, icon, iconColor;
    switch (type) {
        case 'danger':
            bgColor = 'bg-danger/20'; textColor = 'text-danger'; icon = 'error'; iconColor = 'text-danger';
            break;
        case 'warning':
            bgColor = 'bg-warning/20'; textColor = 'text-warning'; icon = 'warning'; iconColor = 'text-warning';
            break;
        default:
            bgColor = 'bg-success/20'; textColor = 'text-success'; icon = 'check_circle'; iconColor = 'text-success';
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
        messageEl.addEventListener('animationend', () => messageEl.remove());
    }, 5000);
}

// --- Modal Helper Functions ---
function showModal(modalElement) {
    modalElement.classList.remove('opacity-0', 'pointer-events-none');
    modalElement.querySelector('.card').classList.remove('scale-95');
}
function hideModal(modalElement) {
    modalElement.classList.add('opacity-0', 'pointer-events-none');
    modalElement.querySelector('.card').classList.add('scale-95');
}
function closeModals() {
    hideModal(selectionModal);
    hideModal(entryModal);
    addStockErrorDiv.classList.add('hidden');
    entryForm.reset();
}
function openSelectionModal() {
    filterAndRenderModalList(); // Re-render the list based on current data
    showModal(selectionModal);
}
function moveToStockEntry(tyre) {
    hideModal(selectionModal);
    document.getElementById('selected-tyre-id').value = tyre.id;
    document.getElementById('tyre-display-spec').textContent = tyre.size;
    document.getElementById('tyre-display-brand').textContent = `${tyre.brand} ${tyre.title}`;
    entryForm.reset(); 
    addStockErrorDiv.classList.add('hidden');
    showModal(entryModal);
}
function goBackToSelectionModal() {
    hideModal(entryModal);
    showModal(selectionModal);
}

// --- Data Rendering Functions ---

/**
 * Renders the main inventory table based on filtered data.
 * @param {Array} tyresToRender - The array of tyre objects to display.
 */
function renderInventoryTable(tyresToRender) {
    if (tyresToRender.length === 0) {
        inventoryTableBody.innerHTML = `
            <tr><td colspan="6" class="p-4 text-center text-secondary">
                No tyres found matching your criteria.
            </td></tr>`;
    } else {
        inventoryTableBody.innerHTML = tyresToRender.map(tyre => {
            let stockClass = 'stock-ok';
            if (tyre.stock == 0) stockClass = 'stock-low';
            else if (tyre.stock < LOW_STOCK_THRESHOLD) stockClass = 'stock-warn';

            return `
                <tr class="hover:bg-bg-light/50 transition duration-150">
                    <td class="p-4 text-secondary font-mono">T${String(tyre.id).padStart(3, '0')}</td>
                    <td class="p-4 text-text-main font-bold">${tyre.size || 'N/A'}</td>
                    <td class="p-4 text-secondary">${tyre.brand || 'N/A'} ${tyre.title || ''}</td>
                    <td class="p-4 text-right">${formatCurrency(tyre.unit_price)}</td>
                    <td class="p-4 text-right ${stockClass}">${tyre.stock}</td>
                    <td class="p-4 text-center space-x-2">
                        <button class="text-primary hover:text-primary/70 material-icons text-lg" title="View Details">visibility</button>
                        <button class="text-warning hover:text-warning/70 material-icons text-lg" title="Edit Stock">edit</button>
                        <button class="text-success hover:text-success/70 material-icons text-lg" title="Place Re-order">add_shopping_cart</button>
                    </td>
                </tr>`;
        }).join('');
    }
    document.getElementById('table-footer-text').textContent = `Showing ${tyresToRender.length} of ${allTyres.length} Total Tyre Types`;
}

/**
 * Renders the list of tyres in the "Add Stock" modal.
 * @param {Array} tyresToFilter - The array of tyre objects to display in the list.
 */
function renderTyreSelectionList(tyresToFilter) {
    if (tyresToFilter.length === 0) {
        tyreListContainer.innerHTML = '<p class="text-center text-secondary py-4">No matching tyre types found.</p>';
        return;
    }
    tyreListContainer.innerHTML = tyresToFilter.map(tyre => `
        <div class="p-3 card cursor-pointer hover:bg-bg-light/75 transition duration-150 border-2 border-transparent hover:border-primary/50" data-id="${tyre.id}">
            <p class="font-bold text-text-main">${tyre.size} (${tyre.brand} ${tyre.title})</p>
            <p class="text-sm text-secondary">Current Stock: ${tyre.stock}</p>
        </div>
    `).join('');

    // Add event listeners to the new list items
    tyreListContainer.querySelectorAll('.card').forEach(item => {
        item.addEventListener('click', () => {
            const tyreId = item.getAttribute('data-id');
            const selectedTyre = allTyres.find(t => t.id == tyreId);
            if (selectedTyre) {
                moveToStockEntry(selectedTyre);
            }
        });
    });
}

/**
 * Updates the "Total Tyre Units" stat card.
 * @param {Array} tyres - The full list of tyres.
 */
function updateStatCards(tyres) {
    const totalStock = tyres.reduce((acc, tyre) => acc + (parseInt(tyre.stock) || 0), 0);
    document.getElementById('stat-total-tyres').textContent = totalStock;
}

/**
 * Updates the "Stock Breakdown by Category" doughnut chart.
 * @param {Array} tyres - The full list of tyres.
 */
function updateTyreCategoryChart(tyres) {
    const ctx = document.getElementById('tyreCategoryChart');
    if (!ctx) return;
    
    document.getElementById('tyre-chart-loader').style.display = 'flex';
    
    // Process data: Group by category and sum stock
    const categoryData = tyres.reduce((acc, tyre) => {
        const category = tyre.category || 'Uncategorized';
        const stock = parseInt(tyre.stock) || 0;
        if (!acc[category]) {
            acc[category] = 0;
        }
        acc[category] += stock;
        return acc;
    }, {});

    const labels = Object.keys(categoryData);
    const data = Object.values(categoryData);

    // Dynamic colors
    const chartColors = [
        '#00e5ff', '#10b981', '#f59e0b', '#ef4444', 
        '#a855f7', '#3b82f6', '#ec4899'
    ];
    const backgroundColors = labels.map((_, i) => chartColors[i % chartColors.length] + '80'); // With 50% opacity
    const borderColors = labels.map((_, i) => chartColors[i % chartColors.length]);

    if (tyreCategoryChartInstance) {
        tyreCategoryChartInstance.destroy();
    }

    tyreCategoryChartInstance = new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: labels,
            datasets: [{
                data: data,
                backgroundColor: backgroundColors,
                borderColor: borderColors,
                borderWidth: 1,
                hoverOffset: 4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '60%',
            plugins: {
                legend: {
                    position: 'right',
                    labels: { color: '#c9d1d9' }
                },
                tooltip: {
                    backgroundColor: 'rgba(26, 42, 68, 0.9)',
                    borderColor: '#00e5ff',
                    borderWidth: 1,
                    cornerRadius: 8,
                    callbacks: {
                        label: (context) => ` ${context.label}: ${context.raw} units`
                    }
                }
            }
        }
    });
    
    document.getElementById('tyre-chart-loader').style.display = 'none';
}

// --- Filtering Functions ---

/**
 * Filters and renders the main inventory table based on current UI controls.
 */
function filterAndRenderTable() {
    const filterTerm = stockFilter.value;
    const searchTerm = searchInput.value.toLowerCase().trim();

    const filteredTyres = allTyres.filter(tyre => {
        // Stock Level Filter
        let stockMatch = false;
        const stock = parseInt(tyre.stock);
        switch (filterTerm) {
            case 'in-stock':
                stockMatch = stock >= LOW_STOCK_THRESHOLD;
                break;
            case 'low-stock':
                stockMatch = stock > 0 && stock < LOW_STOCK_THRESHOLD;
                break;
            case 'out-of-stock':
                stockMatch = stock == 0;
                break;
            case 'all':
            default:
                stockMatch = true;
        }

        // Search Term Filter
        const searchString = `T${tyre.id} ${tyre.brand} ${tyre.title} ${tyre.size}`.toLowerCase();
        const searchMatch = searchString.includes(searchTerm);

        return stockMatch && searchMatch;
    });

    renderInventoryTable(filteredTyres);
}

/**
 * Filters and renders the "Add Stock" modal list.
 */
function filterAndRenderModalList() {
    const searchTerm = modalSearchInput.value.toLowerCase().trim();
    
    if (searchTerm === '') {
        renderTyreSelectionList(allTyres);
        return;
    }

    const filteredTyres = allTyres.filter(tyre => 
        tyre.brand.toLowerCase().includes(searchTerm) ||
        tyre.title.toLowerCase().includes(searchTerm) ||
        tyre.size.toLowerCase().includes(searchTerm)
    );

    renderTyreSelectionList(filteredTyres);
}


// --- Main Data Fetching and Form Handling ---

/**
 * Fetches all inventory data from the backend and updates the entire page.
 */
async function fetchInventoryData() {
    const originalButtonText = "Refresh Inventory Data";
    showLoading(refreshButton, "Refreshing...");
    
    inventoryTableBody.innerHTML = `
        <tr><td colspan="6" class="p-4 text-center text-secondary">
            <span class="material-icons animate-spin">sync</span> Loading inventory...
        </td></tr>`;
    document.getElementById('tyre-chart-loader').style.display = 'flex';
    
    try {
        const response = await fetch('../../backend/manager-backend/inventory_backend.php?action=get_tyres');
        if (!response.ok) throw new Error(`HTTP error! status: ${response.status}`);
        
        const result = await response.json();
        if (result.status !== 'success') throw new Error(result.message || 'Failed to load data');

        allTyres = result.data; // Store the fetched data globally

        // Update all parts of the UI
        updateStatCards(allTyres);
        updateTyreCategoryChart(allTyres);
        filterAndRenderTable();       // Initial render of the main table
        filterAndRenderModalList();   // Initial render of the modal list

        showSuccess(refreshButton, "Data Refreshed", originalButtonText);

    } catch (error) {
        console.error('Error fetching inventory:', error);
        showError(refreshButton, "Refresh Failed", originalButtonText);
        showCustomMessage("Error", `Failed to load inventory: ${error.message}`, "danger");
        inventoryTableBody.innerHTML = `
            <tr><td colspan="6" class="p-4 text-center text-danger">
                <span class="material-icons mr-2">error</span> Failed to load inventory data.
            </td></tr>`;
        document.getElementById('tyre-chart-loader').style.display = 'none';
    }
}

/**
 * Handles the submission of the "Add Stock" form.
 */
async function handleAddStockSubmit(event) {
    event.preventDefault();
    addStockErrorDiv.classList.add('hidden');
    
    const originalButtonText = `<span class="material-icons mr-2">save</span> Confirm Stock Entry`;
    addStockSubmitButton.disabled = true;
    addStockSubmitButton.innerHTML = `<span class="material-icons animate-spin mr-2">sync</span> Saving...`;

    const formData = new FormData(entryForm);
    formData.append('action', 'add_stock');

    try {
        const response = await fetch('../../backend/manager-backend/inventory_backend.php', {
            method: 'POST',
            body: formData
        });

        const result = await response.json();
        
        if (result.status === 'success') {
            closeModals();
            showCustomMessage("Success", result.message || "Stock added successfully!", "success");
            fetchInventoryData(); // Refresh all data
        } else {
            throw new Error(result.message || 'An unknown error occurred.');
        }

    } catch (error) {
        console.error('Error adding stock:', error);
        addStockErrorDiv.textContent = error.message;
        addStockErrorDiv.classList.remove('hidden');
    } finally {
        addStockSubmitButton.disabled = false;
        addStockSubmitButton.innerHTML = originalButtonText;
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


// --- DOMContentLoaded: Attach all event listeners ---
document.addEventListener('DOMContentLoaded', function() {
    // ADDED: Setup notification dropdown from notifications.js
    if (typeof setupNotificationDropdown === 'function') {
        setupNotificationDropdown();
    } else {
        console.warn("notifications.js not found.");
    }

    // --- Button Listeners ---
    addStockButton.addEventListener('click', openSelectionModal);
    refreshButton.addEventListener('click', fetchInventoryData);
    entryForm.addEventListener('submit', handleAddStockSubmit);

    // --- Filter Listeners ---
    stockFilter.addEventListener('change', filterAndRenderTable);
    searchInput.addEventListener('input', filterAndRenderTable);
    modalSearchInput.addEventListener('input', filterAndRenderModalList);

    // --- Modal Close Listeners ---
    document.querySelectorAll('.close-modal-button').forEach(button => {
        button.addEventListener('click', closeModals);
    });
    selectionModal.addEventListener('click', (e) => {
        if (e.target === selectionModal) closeModals();
    });
    entryModal.addEventListener('click', (e) => {
        if (e.target === entryModal) closeModals();
    });

    // --- REMOVED: Old Static Header Dropdown Logic ---
    // This is now handled by the new script block above
    // and by notifications.js

    // --- Initial Data Fetch ---
    fetchInventoryData();
});
</script>
</body>
</html>