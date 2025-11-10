/**
 * payments.js
 * Handles data fetching and rendering for the Payments Dashboard, including
 * search, filtering, stat calculation, and the payment modal logic.
 * NOTE: This uses mock data and simulates loading, as Firestore integration is not yet implemented.
 */

// --- MOCK DATA (Enhanced with detailed fields) ---
const mockTransactions = [
    {
        id: 'TX9001',
        client: 'Global Secure Tech',
        service: 'Q4 Retainer Fee',
        amount: 4500.00,
        status: 'Completed',
        date: '2025-10-23',
        description: 'Quarterly retainer payment for ongoing security monitoring and compliance checks.',
        paymentMethod: 'Wire Transfer', // Completed transactions have a method
        dueDate: '2025-10-23'
    },
    {
        id: 'TX9002',
        client: 'Apex Cybernetics',
        service: 'System Vulnerability Audit',
        amount: 1250.00,
        status: 'Pending',
        date: '2025-10-22',
        description: 'Comprehensive security audit of internal network systems and public-facing APIs.',
        paymentMethod: null, // Pending transactions have no method
        dueDate: '2025-11-01'
    },
    {
        id: 'TX9003',
        client: 'TerraNova Corp',
        service: 'Emergency Incident Response',
        amount: 5000.00,
        status: 'Pending',
        date: '2025-10-21',
        description: 'Response to a critical server intrusion event. Includes forensic analysis.',
        paymentMethod: null,
        dueDate: '2025-10-28'
    },
    {
        id: 'TX9004',
        client: 'Nexus Solutions',
        service: 'Phishing Campaign Setup',
        amount: 800.00,
        status: 'Completed',
        date: '2025-10-19',
        description: 'Setup and execution of an internal phishing awareness campaign.',
        paymentMethod: 'Credit Card',
        dueDate: '2025-10-19'
    },
    {
        id: 'TX9005',
        client: 'Starlight Robotics',
        service: 'IoT Device Security Review',
        amount: 950.00,
        status: 'Completed',
        date: '2025-10-18',
        description: 'Security review of manufacturing line IoT devices and network segmentation.',
        paymentMethod: 'Wire Transfer',
        dueDate: '2025-10-18'
    },
    {
        id: 'TX9006',
        client: 'Voyager Labs',
        service: 'Data Breach Analysis',
        amount: 3200.00,
        status: 'Completed',
        date: '2025-10-15',
        description: 'Detailed analysis and reporting on a recently discovered data exposure incident.',
        paymentMethod: 'Wire Transfer',
        dueDate: '2025-10-15'
    },
    {
        id: 'TX9007',
        client: 'Helix Software',
        service: 'Application Penetration Test',
        amount: 2100.00,
        status: 'Completed',
        date: '2025-10-14',
        description: 'Full-scope penetration test on the flagship web application.',
        paymentMethod: 'Wire Transfer',
        dueDate: '2025-10-14'
    },
    {
        id: 'TX9008',
        client: 'Zenith Innovations',
        service: 'Firewall Configuration Update',
        amount: 600.00,
        status: 'Pending',
        date: '2025-10-11',
        description: 'Scheduled update and hardening of the core network firewall configuration.',
        paymentMethod: null,
        dueDate: '2025-11-15'
    },
    {
        id: 'TX9009',
        client: 'Quantum Dynamics',
        service: 'Compliance Readiness Check',
        amount: 1800.00,
        status: 'Completed',
        date: '2025-10-09',
        description: 'Audit preparation for ISO 27001 compliance.',
        paymentMethod: 'Credit Card',
        dueDate: '2025-10-09'
    },
    {
        id: 'TX9010',
        client: 'Eos Defense Systems',
        service: 'Annual Security Subscription',
        amount: 8000.00,
        status: 'Completed',
        date: '2025-09-29', // Completed last month
        description: 'Annual subscription for proactive threat hunting and patch management.',
        paymentMethod: 'Wire Transfer',
        dueDate: '2025-09-29'
    },
];

// --- UTILITIES ---

/**
 * Formats a number as USD currency string.
 * @param {number} amount
 * @returns {string}
 */
function formatCurrency(amount) {
    return new Intl.NumberFormat('en-US', {
        style: 'currency',
        currency: 'USD',
        minimumFractionDigits: 2
    }).format(amount);
}

/**
 * Formats an ISO date string into a readable format.
 * @param {string} dateString
 * @returns {string}
 */
function formatDate(dateString) {
    if (!dateString) return 'N/A';
    const options = { year: 'numeric', month: 'short', day: 'numeric' };
    return new Date(dateString).toLocaleDateString(undefined, options);
}

/**
 * Finds a transaction object by its ID.
 * @param {string} id - The transaction ID (e.g., 'TX9001').
 * @returns {Object|null} The transaction object or null if not found.
 */
function findTransactionById(id) {
    return mockTransactions.find(tx => tx.id === id);
}

// --- SEARCH AND FILTER LOGIC ---

/**
 * Filters the mock transactions based on a search term.
 * @param {string} searchTerm - The string to search for.
 * @returns {Array<Object>} The filtered list of transactions.
 */
function filterTransactions(searchTerm) {
    const term = searchTerm.toLowerCase().trim();
    if (!term) {
        return mockTransactions; // Return all if no search term
    }

    return mockTransactions.filter(tx => {
        // Check ID, Client Name, and Service
        return tx.id.toLowerCase().includes(term) ||
               tx.client.toLowerCase().includes(term) ||
               tx.service.toLowerCase().includes(term);
    });
}

/**
 * Handles the real-time search from the input field.
 */
function searchPayments() {
    const searchInput = document.getElementById('paymentSearchInput');
    if (!searchInput) return;

    const searchTerm = searchInput.value;
    const filteredList = filterTransactions(searchTerm);
    loadTransactions(filteredList); // Pass the filtered list directly to loadTransactions
}


// --- MODAL LOGIC ---

/**
 * Closes the payment details modal.
 */
function closePaymentModal() {
    // The HTML now uses ID 'paymentDetailsModal'
    const modal = document.getElementById('paymentDetailsModal'); 
    if (modal) {
        modal.classList.add('opacity-0', 'scale-90');
        modal.classList.remove('opacity-100', 'scale-100');
        setTimeout(() => {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }, 300);
    }
}

/**
 * Opens and populates the payment details modal.
 * @param {string} transactionId - The ID of the transaction to display.
 */
function openPaymentModal(transactionId) {
    const tx = findTransactionById(transactionId);
    if (!tx) {
        console.error('Transaction not found:', transactionId);
        return;
    }

    // The HTML now uses ID 'paymentDetailsModal'
    const modal = document.getElementById('paymentDetailsModal'); 
    if (!modal) {
        console.error('Modal element not found!');
        return;
    }

    // Populate the modal fields
    document.getElementById('modal-id').textContent = tx.id;
    document.getElementById('modal-client').textContent = tx.client;
    document.getElementById('modal-service').textContent = tx.service;
    document.getElementById('modal-amount').textContent = formatCurrency(tx.amount);
    document.getElementById('modal-description').textContent = tx.description;
    document.getElementById('modal-due-date').textContent = formatDate(tx.dueDate);

    // Status and Payment Method
    const modalStatus = document.getElementById('modal-status');
    const modalPaymentMethod = document.getElementById('modal-payment-method');
    const payNowButton = document.getElementById('payNowButton');

    // Update status badge
    modalStatus.textContent = tx.status;
    modalStatus.className = 'inline-block px-3 py-1 text-xs font-semibold rounded-full';
    
    // Use background colors from the CSS styles for consistency
    if (tx.status === 'Completed') {
        modalStatus.classList.add('status-paid');
        modalStatus.classList.remove('status-pending');
        modalPaymentMethod.textContent = tx.paymentMethod || 'N/A';
        payNowButton.classList.add('hidden');
    } else {
        modalStatus.classList.add('status-pending');
        modalStatus.classList.remove('status-paid');
        modalPaymentMethod.textContent = 'Pending';
        payNowButton.classList.remove('hidden');
    }

    // Set the transaction ID on the pay button for the handler
    payNowButton.dataset.transactionId = tx.id;

    // Show the modal with transition
    modal.classList.remove('hidden');
    modal.classList.add('flex');
    setTimeout(() => {
        modal.classList.remove('opacity-0', 'scale-90');
        modal.classList.add('opacity-100', 'scale-100');
    }, 10);
}

/**
 * Simulates a payment action for a pending transaction.
 * @param {string} transactionId - The ID of the transaction to process.
 */
function handlePayment(transactionId) {
    const tx = findTransactionById(transactionId);
    if (!tx || tx.status === 'Completed') {
        // If already paid or not found, do nothing.
        return;
    }

    const payButton = document.getElementById('payNowButton');
    const originalText = payButton.innerHTML;

    // Show loading state
    payButton.disabled = true;
    payButton.innerHTML = `<span class="material-icons animate-spin mr-2 text-lg">loop</span> Processing...`;

    // Simulate payment processing delay
    setTimeout(() => {
        // 1. Update mock data status
        tx.status = 'Completed';
        tx.paymentMethod = 'Staff Processed (CC)'; // Set the payment method
        
        // 2. Refresh the dashboard stats and table, using the currently displayed (filtered) list
        const searchInput = document.getElementById('paymentSearchInput');
        if(searchInput) {
            const filteredList = filterTransactions(searchInput.value);
            loadTransactions(filteredList);
        } else {
            loadTransactions(mockTransactions); // Fallback to all transactions
        }


        // 3. Re-open/update the modal with the new status
        openPaymentModal(transactionId);
        
        // 4. Restore button state (though it will be hidden by openPaymentModal)
        payButton.disabled = false;
        payButton.innerHTML = originalText;
        
        console.log(`Transaction ${transactionId} marked as Paid via Staff Processed (CC).`);
    }, 1500);
}

// --- RENDERING & CALCULATION (Stat Cards) ---
// NOTE: Stat cards are not in the provided HTML but the JS has the logic, so keeping the logic.
/**
 * Calculates and updates the dashboard statistic cards.
 * @param {Array<Object>} transactions - The list of transactions.
 */
function updateStatCards(transactions) {
    let totalRevenue = 0;
    let pendingValue = 0;
    let completedThisMonth = 0;
    let largestPending = 0;
    
    // NOTE: For a persistent app, the date comparison should be more robust
    const today = new Date();
    const currentMonth = today.getMonth();
    const currentYear = today.getFullYear();

    // Iterate over the FULL mockTransactions array for total stats, regardless of table filter
    mockTransactions.forEach(tx => { 
        if (tx.status === 'Completed') {
            totalRevenue += tx.amount;
            const txDate = new Date(tx.date);
            if (txDate.getMonth() === currentMonth && txDate.getFullYear() === currentYear) {
                completedThisMonth++;
            }
        } else if (tx.status === 'Pending') {
            pendingValue += tx.amount;
            if (tx.amount > largestPending) {
                largestPending = tx.amount;
            }
        }
    });

    // The provided HTML did not include stat cards, so these will likely cause errors
    // but I'll leave the logic in case the cards are added later.
    const totalRevenueEl = document.getElementById('totalRevenue');
    if(totalRevenueEl) totalRevenueEl.textContent = formatCurrency(totalRevenue);
    
    const pendingValueEl = document.getElementById('pendingValue');
    if(pendingValueEl) pendingValueEl.textContent = formatCurrency(pendingValue);

    const monthCountEl = document.getElementById('monthCount');
    if(monthCountEl) monthCountEl.textContent = completedThisMonth.toString();
    
    const largestPendingEl = document.getElementById('largestPending');
    if(largestPendingEl) largestPendingEl.textContent = formatCurrency(largestPending);
}

/**
 * Renders the transaction data into the HTML table.
 * @param {Array<Object>} transactions - The list of transactions.
 */
function renderTransactionsTable(transactions) {
    const tableBody = document.getElementById('transactionTableBody');
    if (!tableBody) return;

    // Clear previous content
    tableBody.innerHTML = '';

    if (transactions.length === 0) {
        tableBody.innerHTML = `<tr><td class="p-4 text-center text-secondary" colspan="7">No transactions found matching your search criteria.</td></tr>`;
        return;
    }

    transactions.forEach(tx => {
        // Determine status tag styling
        let statusClass = '';
        // Use the classes defined in <style> block in payments.php
        if (tx.status === 'Completed') {
            statusClass = 'status-paid';
        } else if (tx.status === 'Pending') {
            statusClass = 'status-pending';
        } else {
            statusClass = 'bg-gray-500/20 text-gray-400';
        }

        const row = document.createElement('tr');
        row.className = 'border-b border-border-color/30 hover:bg-bg-light/50 transition-colors'; // Adjusted to match old PHP table row classes

        row.innerHTML = `
            <td class="p-4">${tx.id}</td>
            <td class="p-4">${tx.client}</td>
            <td class="p-4">${tx.service}</td>
            <td class="p-4 text-right">${formatCurrency(tx.amount)}</td>
            <td class="p-4 text-center">
                <span class="status-badge ${statusClass}">
                    ${tx.status}
                </span>
            </td>
            <td class="p-4">${formatDate(tx.date)}</td>
            <td class="p-4 text-center">
                <button class="text-primary hover:text-primary/70 transition duration-150" onclick="openPaymentModal('${tx.id}')">
                    <span class="material-icons text-lg">visibility</span>
                </button>
            </td>
        `;
        tableBody.appendChild(row);
    });
}

/**
 * Main function to load and display transaction data.
 * @param {Array<Object>} [transactionsToLoad=mockTransactions] - The list of transactions to display.
 */
function loadTransactions(transactionsToLoad = mockTransactions) {
    console.log('Fetching transactions...');
    const tableBody = document.getElementById('transactionTableBody');
    if (tableBody) {
        // Show loading state
        tableBody.innerHTML = `<tr><td class="p-4 text-center text-secondary animate-pulse" colspan="7">Fetching transaction data...</td></tr>`;
    }


    // Simulate API fetch delay
    setTimeout(() => {
        // 1. Calculate and update stats (use FULL list)
        updateStatCards(mockTransactions);

        // 2. Sort the provided transactions list by date (newest first)
        const sortedTransactions = [...transactionsToLoad].sort((a, b) => new Date(b.date) - new Date(a.date));

        // 3. Render the table
        renderTransactionsTable(sortedTransactions);

        console.log('Transactions loaded and rendered.');
    }, 500);
}


// --- INITIALIZATION ---

// Attach the load function to run when the window loads
window.onload = function() {
    // Load data immediately on page load
    loadTransactions();

    // The refresh button is already set to call loadTransactions() via its onclick attribute.
};

// Expose the function globally for the HTML onclick attribute and search logic
window.loadTransactions = loadTransactions;
window.openPaymentModal = openPaymentModal;
window.closePaymentModal = closePaymentModal;
window.handlePayment = handlePayment;
window.searchPayments = searchPayments; // New global exposure for oninput event