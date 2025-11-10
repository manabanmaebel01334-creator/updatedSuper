/**
 * history.js
 * Handles interaction on the Customer History page (history.php).
 * Logic includes selecting a client/vehicle and simulating the display of its service history,
 * and switching between Service Log and Payment Details.
 * * MODIFICATION: Added real-time search filtering for the vehicle list.
 */

// Global variable to store the currently selected client row element
let activeClientRow = null;

/**
 * Dummy data function to simulate fetching a client's service history based on ID.
 * @param {string} clientId - The ID of the client/vehicle.
 * @returns {Array<Object>} - An array of simulated service records.
 */
function fetchClientHistory(clientId) {
    // --- Simulated Database Call ---
    const histories = {
        '1': [
            { date: '2025-10-25', service: 'Oil Change & Filter Replacement', status: 'Completed & Paid ($79.99)', notes: 'Used synthetic blend oil. Brake fluid check recommended next visit.', statusColor: 'text-green-400' },
            { date: '2025-06-01', service: 'Tire Rotation', status: 'Completed & Paid ($25.00)', notes: 'Tires rotated and balanced.', statusColor: 'text-green-400' },
            { date: '2024-11-10', service: 'Brake Pad and Rotor Replacement', status: 'Completed & Paid ($450.00)', notes: 'Replaced front pads and turned rotors.', statusColor: 'text-green-400' },
        ],
        '2': [
            { date: '2025-09-15', service: 'Transmission Flush', status: 'Completed & Paid ($180.00)', notes: 'Full transmission fluid flush.', statusColor: 'text-green-400' },
            { date: '2525-01-20', service: 'Engine Diagnostic (Check Engine Light)', status: 'Quoted ($150.00)', notes: 'Diagnostic code P0420. Client deferred repair.', statusColor: 'text-yellow-400' },
        ],
        '3': [
            { date: '2025-10-10', service: '100,000 Mile Service Package', status: 'Completed, Pending Payment ($950.00)', notes: 'Major service completed, waiting for pick-up.', statusColor: 'text-red-400' },
        ],
        '4': [
            { date: '2025-08-01', service: 'Alignment and Suspension Check', status: 'Completed & Paid ($150.00)', notes: 'Adjusted toe angle.', statusColor: 'text-green-400' },
        ],
    };
    // Return history for the given ID, or an empty array if not found
    return histories[clientId] || [];
}

/**
 * Dummy data function to simulate fetching a client's payment history based on ID.
 * @param {string} clientId - The ID of the client/vehicle.
 * @returns {Array<Object>} - An array of simulated payment records.
 */
function fetchClientPaymentHistory(clientId) {
    // --- Simulated Database Call for Payments ---
    const paymentHistories = {
        '1': [
            { date: '2025-10-25', service: 'Oil Change & Filter', amount: '79.99', status: 'Paid', method: 'Card (Visa)', statusColor: 'text-green-400' },
            { date: '2025-06-01', service: 'Tire Rotation', amount: '25.00', status: 'Paid', method: 'Cash', statusColor: 'text-green-400' },
            { date: '2024-11-10', service: 'Brake Pad Replacement', amount: '450.00', status: 'Paid', method: 'Card (Master)', statusColor: 'text-green-400' },
        ],
        '2': [
            { date: '2025-09-15', service: 'Transmission Flush', amount: '180.00', status: 'Paid', method: 'Bank Transfer', statusColor: 'text-green-400' },
            { date: '2525-01-20', service: 'Engine Diagnostic', amount: '150.00', status: 'Quoted', method: 'N/A', statusColor: 'text-yellow-400' },
        ],
        '3': [
            { date: '2025-10-10', service: '100k Service', amount: '950.00', status: 'Pending', method: 'N/A', statusColor: 'text-red-400' },
        ],
        '4': [
            { date: '2025-08-01', service: 'Alignment', amount: '150.00', status: 'Paid', method: 'Card (Amex)', statusColor: 'text-green-400' },
        ],
    };
    return paymentHistories[clientId] || [];
}

/**
 * Renders the history content (Service or Payment) for the currently selected client.
 * @param {string} clientId - The ID of the client/vehicle.
 * @param {string} view - 'service' or 'payment'.
 */
function renderHistoryContent(clientId, view) {
    const historyContainer = document.getElementById(`history-content-${view}`);
    const noSelectionMessage = document.getElementById(`no-client-selected-message-${view}`);

    // Show loading state
    historyContainer.innerHTML = `<div class="text-center text-primary py-10">Loading records...</div>`;
    noSelectionMessage.classList.add('hidden');
    historyContainer.classList.remove('hidden');

    // Fetch and Render History (Simulated)
    setTimeout(() => {
        let historyData = [];
        let historyHtml = '';
        
        if (view === 'service') {
            historyData = fetchClientHistory(clientId);
        } else if (view === 'payment') {
            historyData = fetchClientPaymentHistory(clientId);
        }

        if (historyData.length === 0) {
            historyHtml = `<p class="text-secondary text-center py-10">No previous ${view} records found for this vehicle.</p>`;
        } else {
            historyData.forEach(record => {
                let statusContent;
                let noteLabel;

                if (view === 'payment') {
                    // Custom rendering for payment view
                    noteLabel = 'Method';
                    // status is for the payment transaction status (Paid/Pending)
                    statusContent = `Amount: <span class="${record.statusColor || 'text-text-main'} font-semibold">$${record.amount}</span> - Status: <span class="${record.statusColor || 'text-text-main'} font-semibold">${record.status}</span>`;
                } else {
                    // Default service rendering
                    noteLabel = 'Notes';
                    // status is for the overall service status
                    statusContent = `Status: <span class="${record.statusColor} font-semibold">${record.status}</span>`;
                }
                
                historyHtml += `
                    <div class="client-history-item p-4 bg-bg-light/50 rounded-lg shadow-md hover:shadow-lg hover:bg-bg-light/75 transition duration-200">
                        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center">
                            <span class="font-bold text-lg text-primary">${record.service}</span>
                            <span class="text-sm text-secondary mt-1 sm:mt-0">${record.date}</span>
                        </div>
                        <p class="text-sm text-text-main mt-2">
                            ${statusContent}
                        </p>
                        <p class="text-xs text-secondary mt-1">${noteLabel}: ${view === 'payment' ? record.method : record.notes}</p>
                    </div>
                `;
            });
        }
        historyContainer.innerHTML = historyHtml;
    }, 500); // 500ms delay to simulate network latency
}


/**
 * Function to handle the switching of the history view (Service/Payment).
 * @param {string} view - The ID of the view to show ('service' or 'payment').
 */
function showHistoryView(view) {
    // 1. Manage tab button styling
    const tabs = document.querySelectorAll('.history-tab');
    tabs.forEach(tab => {
        if (tab.getAttribute('data-view') === view) {
            tab.classList.add('active-tab');
            tab.classList.remove('text-text-main', 'hover:bg-bg-light');
        } else {
            tab.classList.remove('active-tab');
            tab.classList.add('text-text-main', 'hover:bg-bg-light');
        }
    });

    // 2. Manage content visibility
    const views = document.querySelectorAll('#history-views-container > div');
    views.forEach(v => {
        v.classList.add('hidden');
    });
    
    document.getElementById(`view-${view}`).classList.remove('hidden');

    // 3. Re-render content if a client is selected
    if (activeClientRow) {
        const clientId = activeClientRow.getAttribute('data-client-id');
        // Render content for the newly activated tab
        renderHistoryContent(clientId, view);
    } else {
        // If no client is active (e.g., after filtering clears selection), show the prompt
        document.getElementById(`no-client-selected-message-${view}`).classList.remove('hidden');
        document.getElementById('history-content-service').classList.add('hidden');
        document.getElementById('history-content-payment').classList.add('hidden');
    }
}


/**
 * Handles the click event on a client row to display the service history.
 * @param {Event} event - The click event object.
 */
function showClientHistory(event) {
    const row = event.currentTarget;
    const clientId = row.getAttribute('data-client-id');
    const clientName = row.getAttribute('data-client-name');
    
    // Find the vehicle details within the first cell (index 0)
    const vehicleDetailsCell = row.cells[0]; 
    const carNumberSpan = vehicleDetailsCell.querySelector('.font-bold');
    const carNameSpan = vehicleDetailsCell.querySelector('.text-sm');
    
    const carNumber = carNumberSpan ? carNumberSpan.textContent.trim() : 'N/A';
    const carName = carNameSpan ? carNameSpan.textContent.trim() : 'N/A';


    const nameDisplay = document.getElementById('client-history-name');

    // 1. Update active row styling
    if (activeClientRow) {
        activeClientRow.classList.remove('bg-bg-light', 'shadow-glow-primary', 'border-primary');
    }
    row.classList.add('bg-bg-light', 'shadow-glow-primary', 'border-primary');
    activeClientRow = row;

    // 2. Update Header
    nameDisplay.textContent = `${carNumber} (${carName}) - ${clientName}`;

    // 3. Set default view to 'service' and trigger content rendering
    showHistoryView('service');
}

/**
 * Filters the client vehicle list based on the search query.
 */
function filterVehicles() {
    const searchInput = document.getElementById('vehicle-search');
    const filter = searchInput.value.toLowerCase();
    const rows = document.querySelectorAll('#client-vehicle-list .client-row');
    const noResultsRow = document.getElementById('no-results-row');
    let foundResults = 0;
    let isActiveRowHidden = false;

    rows.forEach(row => {
        // Concatenate all searchable text from the row
        const rowText = (row.textContent || row.innerText).toLowerCase();

        if (rowText.includes(filter)) {
            row.style.display = "";
            foundResults++;
        } else {
            row.style.display = "none";
            // Check if the currently active row is being hidden
            if (row === activeClientRow) {
                isActiveRowHidden = true;
            }
        }
    });

    // 1. Manage No Results message
    if (noResultsRow) {
        if (foundResults === 0) {
            noResultsRow.style.display = "";
        } else {
            noResultsRow.style.display = "none";
        }
    }


    // 2. If the active row was hidden by the filter, deselect it and reset the history view.
    if (isActiveRowHidden && activeClientRow) {
        // Deselect the row visually
        activeClientRow.classList.remove('bg-bg-light', 'shadow-glow-primary', 'border-primary');
        activeClientRow = null;

        // Reset the main history display
        document.getElementById('client-history-name').textContent = 'Select a Vehicle';
        showHistoryView(document.querySelector('.history-tab.active-tab')?.getAttribute('data-view') || 'service');
    }
}


/**
 * Initialization function: Attaches event listeners to all client rows and the search bar.
 */
function initializeHistoryListeners() {
    const clientRows = document.querySelectorAll('.client-row');
    clientRows.forEach(row => {
        // Add a temporary subtle border class to make the row highlight pop
        row.classList.add('border-l-4', 'border-transparent', 'hover:border-primary');
        row.addEventListener('click', showClientHistory);
    });
    
    // Attach the real-time search listener
    const searchInput = document.getElementById('vehicle-search');
    if (searchInput) {
        searchInput.addEventListener('input', filterVehicles);
    }
    
    // Check if there are rows and automatically select the first *visible* one for a better UX
    // Since search is empty on load, this defaults to the first row.
    if (clientRows.length > 0) {
        // Find the first row and simulate a click
        clientRows[0].click();
    } else {
        // If no clients, ensure the default view is styled correctly
        showHistoryView('service');
    }
}

// Wait for the entire DOM content to load before attaching listeners
document.addEventListener('DOMContentLoaded', initializeHistoryListeners);
