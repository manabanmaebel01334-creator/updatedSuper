// --- DUMMY DATA ---
// Variables to calculate dates relative to the system's current time
const today = new Date();
const todayString = today.toISOString().split('T')[0];
// Calculate two days later
const dateTwoDaysLater = new Date();
dateTwoDaysLater.setDate(today.getDate() + 2);
const twoDaysLaterString = dateTwoDaysLater.toISOString().split('T')[0];
// Calculate next month (for testing upcoming features)
const dateNextMonth = new Date();
dateNextMonth.setMonth(today.getMonth() + 1);
const nextMonthString = dateNextMonth.toISOString().split('T')[0].slice(0, 7) + '-05';


const mockBookings = [
    {
        id: 'BKG001',
        date: todayString, // Uses the system's current date
        time: '10:00 AM',
        clientName: 'Alice Johnson',
        carNumber: 'XYZ 789',
        carModel: 'Tesla Model 3',
        service: 'Full Premium Detail',
        notes: 'Client requested extra attention to wheel cleaning.',
        priority: 'High'
    },
    {
        id: 'BKG002',
        date: todayString, // Uses the system's current date
        time: '01:30 PM',
        clientName: 'Bob Smith',
        carNumber: 'ABC 123',
        carModel: 'Ford F-150',
        service: 'Exterior Wash',
        notes: 'Regular customer, quick turnaround needed.',
        priority: 'Medium'
    },
    {
        id: 'BKG003',
        date: twoDaysLaterString, // Uses the system's current date + 2 days
        time: '09:00 AM',
        clientName: 'Charlie Brown',
        carNumber: 'DEF 456',
        carModel: 'Honda Civic',
        service: 'Interior Vacuum',
        notes: '',
        priority: 'Low'
    },
    {
        id: 'BKG004',
        date: nextMonthString, // Uses the 5th of next month
        time: '11:00 AM',
        clientName: 'Diana Prince',
        carNumber: 'WW 1984',
        carModel: 'Mazda MX-5',
        service: 'Ceramic Coating Prep',
        notes: 'Requires a full day slot.',
        priority: 'High'
    }
    // More mock bookings can be added here
];


// --- MODAL MANAGEMENT FUNCTIONS ---

/**
 * Opens a specified modal with a transition effect.
 * @param {string} modalId - The ID of the modal element.
 */
function openModal(modalId) {
    const modal = document.getElementById(modalId);
    if (!modal) return;
    
    // Show modal and backdrop
    modal.classList.remove('hidden');
    modal.classList.add('flex');

    // Add transition classes after a slight delay to ensure the backdrop is rendered
    setTimeout(() => {
        const content = modal.querySelector('div:nth-child(1)'); // The main modal content div
        modal.classList.add('opacity-100');
        content.classList.remove('scale-95', 'opacity-0');
        content.classList.add('scale-100', 'opacity-100');
    }, 10);
}

/**
 * Closes a specified modal with a transition effect.
 * @param {string} modalId - The ID of the modal element.
 */
function closeModal(modalId) {
    const modal = document.getElementById(modalId);
    if (!modal) return;
    
    const content = modal.querySelector('div:nth-child(1)');

    // Start transition out
    modal.classList.remove('opacity-100');
    content.classList.remove('scale-100', 'opacity-100');
    content.classList.add('scale-95', 'opacity-0');

    // Hide modal after transition completes
    setTimeout(() => {
        modal.classList.remove('flex');
        modal.classList.add('hidden');
    }, 300); // Match transition duration
}

/**
 * Populates and opens the Booking Details Modal.
 * @param {object} booking - The booking object to display.
 */
function openDetailsModal(booking) {
    const content = document.getElementById('details-modal-content');
    content.innerHTML = `
        <div class="grid grid-cols-2 gap-x-4 gap-y-2 text-sm">
            <p class="text-secondary font-semibold">Client Name:</p>
            <p class="text-text-main font-bold">${booking.clientName}</p>

            <p class="text-secondary font-semibold">Service:</p>
            <p class="text-text-main">${booking.service}</p>
            
            <p class="text-secondary font-semibold">Date & Time:</p>
            <p class="text-text-main">${booking.date} at ${booking.time}</p>

            <p class="text-secondary font-semibold">Car Model:</p>
            <p class="text-text-main">${booking.carModel}</p>

            <p class="text-secondary font-semibold">Car Number:</p>
            <p class="text-text-main">${booking.carNumber}</p>

            <p class="text-secondary font-semibold">Priority:</p>
            <p class="text-${booking.priority === 'High' ? 'red-500' : booking.priority === 'Medium' ? 'yellow-500' : 'green-500'} font-bold">${booking.priority}</p>
        </div>
        <div class="mt-4 pt-4 border-t border-border-color/50">
            <p class="text-secondary font-semibold mb-1">Notes:</p>
            <p class="text-text-main bg-bg-light p-3 rounded-lg">${booking.notes || 'No specific notes provided.'}</p>
        </div>
    `;
    openModal('details-modal');
}

/**
 * Configures and opens the Cancel Confirmation Modal.
 * @param {string} bookingId - The ID of the booking to cancel.
 * @param {string} clientName - The client's name.
 */
function openCancelModal(bookingId, clientName) {
    document.getElementById('cancel-client-name').textContent = clientName;
    const confirmBtn = document.getElementById('confirm-cancel-btn');

    // Remove old listeners and attach a new one
    const newConfirmBtn = confirmBtn.cloneNode(true);
    confirmBtn.parentNode.replaceChild(newConfirmBtn, confirmBtn);

    newConfirmBtn.addEventListener('click', () => {
        handleCancelBooking(bookingId);
        closeModal('cancel-modal');
    });

    openModal('cancel-modal');
}

// --- BOOKING LOGIC ---

/**
 * Handles the logic for cancelling a booking (simulated).
 * @param {string} bookingId - The ID of the booking to cancel.
 */
function handleCancelBooking(bookingId) {
    console.log(`Booking ${bookingId} has been CANCELLED (Simulated).`);
    // In a real application, this would involve an AJAX call to the server
    // and a subsequent refresh of the calendar and list.
    alert(`Booking ${bookingId} has been successfully cancelled! (Simulated)`);
    // For the demo, we won't remove it from the array, but in a real app you would.
    // updateCalendar(currentDate); 
    // updateBookingsList(activeDate);
}

/**
 * Renders the list of bookings for a specific date.
 * @param {string} dateString - The date in 'YYYY-MM-DD' format.
 */
function updateBookingsList(dateString) {
    const container = document.getElementById('bookings-list-container');
    const bookings = mockBookings.filter(b => b.date === dateString)
                                 .sort((a, b) => a.time.localeCompare(b.time)); // Sort by time

    // Update the active date display
    document.getElementById('active-date-display').textContent = 
        dateString === new Date().toISOString().split('T')[0] ? 'Today' : 
        new Date(dateString).toLocaleDateString('en-US', { weekday: 'short', month: 'short', day: 'numeric' });

    if (bookings.length === 0) {
        container.innerHTML = `<p id="empty-list-message" class="text-center text-secondary py-8">No bookings scheduled for ${new Date(dateString).toLocaleDateString()}.</p>`;
        return;
    }

    container.innerHTML = ''; // Clear existing list
    bookings.forEach(booking => {
        const priorityColor = booking.priority === 'High' ? 'text-red-500' :
                              booking.priority === 'Medium' ? 'text-yellow-500' :
                              'text-green-500';

        const listItem = document.createElement('div');
        listItem.className = 'booking-list-item p-3 hover:bg-bg-light rounded-lg transition duration-150 flex justify-between items-center';
        listItem.innerHTML = `
            <div>
                <p class="text-text-main font-semibold">${booking.time} - ${booking.clientName}</p>
                <p class="text-secondary text-sm">${booking.service}</p>
                <p class="text-xs ${priorityColor}">${booking.priority} Priority</p>
            </div>
            <div class="flex space-x-2">
                <button class="text-primary hover:text-white" onclick="openDetailsModal(mockBookings.find(b => b.id === '${booking.id}'))" title="View Details">
                    <span class="material-icons text-lg">info</span>
                </button>
                <button class="text-red-500 hover:text-red-400" onclick="openCancelModal('${booking.id}', '${booking.clientName}')" title="Cancel Booking">
                    <span class="material-icons text-lg">event_busy</span>
                </button>
            </div>
        `;
        container.appendChild(listItem);
    });
}

// --- CALENDAR LOGIC ---

// Use fresh Date objects to ensure they reflect the current time upon loading
let currentDate = new Date(); // Tracks the currently displayed month
let activeDate = new Date().toISOString().split('T')[0]; // Tracks the currently selected date for the list

/**
 * Renders the calendar grid for the month of the current Date object.
 * @param {Date} date - The date object used to determine the month and year to display.
 */
function updateCalendar(date) {
    const calendarGrid = document.getElementById('calendar-days-grid');
    const monthYearDisplay = document.getElementById('current-month-year');
    
    // Get year and month (0-indexed)
    const year = date.getFullYear();
    const month = date.getMonth();

    // Set month/year header
    monthYearDisplay.textContent = date.toLocaleDateString('en-US', { month: 'long', year: 'numeric' });
    calendarGrid.innerHTML = ''; // Clear previous days

    // Determine the first and last day of the current month
    const firstDayOfMonth = new Date(year, month, 1).getDay(); // 0 (Sun) - 6 (Sat)
    const daysInMonth = new Date(year, month + 1, 0).getDate(); // Last day of month
    const daysInPrevMonth = new Date(year, month, 0).getDate();

    // Map of booked dates for the current month for quick lookup
    const bookedDates = mockBookings
        .filter(b => {
            const bookingDate = new Date(b.date);
            return bookingDate.getFullYear() === year && bookingDate.getMonth() === month;
        })
        .map(b => new Date(b.date).getDate());
    
    // Today's date for highlighting
    const today = new Date();
    const isCurrentMonth = today.getFullYear() === year && today.getMonth() === month;

    // 1. Render days from the previous month
    for (let i = firstDayOfMonth - 1; i >= 0; i--) {
        const dayNum = daysInPrevMonth - i;
        const dayElement = document.createElement('div');
        dayElement.className = 'calendar-day other-month';
        dayElement.textContent = dayNum;
        calendarGrid.appendChild(dayElement);
    }

    // 2. Render days of the current month
    for (let day = 1; day <= daysInMonth; day++) {
        const dateString = `${year}-${String(month + 1).padStart(2, '0')}-${String(day).padStart(2, '0')}`;
        
        const dayElement = document.createElement('div');
        dayElement.textContent = day;
        dayElement.classList.add('calendar-day', 'current-month', 'font-semibold');
        dayElement.dataset.date = dateString; // Store the full date

        if (bookedDates.includes(day)) {
            dayElement.classList.add('has-booking');
        }

        if (isCurrentMonth && day === today.getDate()) {
            // Highlight today's date with a strong border
            dayElement.classList.add('border-2', 'border-primary', 'rounded-lg'); 
        }
        
        if (dateString === activeDate) {
            // Highlight the currently selected date
            // Ensure today's border isn't removed if today is the active date
            if (!dayElement.classList.contains('border-2')) { 
                 dayElement.classList.add('bg-primary', 'text-gray-900', 'rounded-lg');
            } else {
                 dayElement.classList.add('bg-primary/50', 'text-gray-900', 'rounded-lg'); // Slightly less intense background if it's today
            }
        }

        // Add click listener
        dayElement.addEventListener('click', (event) => {
            // Remove active style from previously active day
            const prevActive = calendarGrid.querySelector('.calendar-day.bg-primary, .calendar-day.bg-primary\\/50');
            if (prevActive) {
                prevActive.classList.remove('bg-primary', 'bg-primary/50', 'text-gray-900');
            }
            
            // Set new active date
            activeDate = event.currentTarget.dataset.date;
             if (event.currentTarget.classList.contains('border-2')) {
                event.currentTarget.classList.add('bg-primary/50', 'text-gray-900');
            } else {
                event.currentTarget.classList.add('bg-primary', 'text-gray-900');
            }

            // Update the bookings list for the newly selected date
            updateBookingsList(activeDate);
        });

        calendarGrid.appendChild(dayElement);
    }

    // 3. Render days from the next month (fill up the grid)
    const totalDaysDisplayed = firstDayOfMonth + daysInMonth;
    const remainingSlots = 42 - totalDaysDisplayed; // Max 6 rows * 7 days = 42

    for (let i = 1; i <= remainingSlots; i++) {
        const dayElement = document.createElement('div');
        dayElement.className = 'calendar-day other-month';
        dayElement.textContent = i;
        calendarGrid.appendChild(dayElement);
    }
}

/**
 * Handles navigation to the previous month.
 */
function goToPrevMonth() {
    currentDate.setMonth(currentDate.getMonth() - 1);
    updateCalendar(currentDate);
}

/**
 * Handles navigation to the next month.
 */
function goToNextMonth() {
    currentDate.setMonth(currentDate.getMonth() + 1);
    updateCalendar(currentDate);
}

// --- DATA CARD LOGIC ---

/**
 * Updates the counter values on the data cards based on mock data.
 */
function updateDataCards() {
    const upcomingBookings = mockBookings.filter(b => new Date(b.date) >= new Date(new Date().setHours(0,0,0,0)));
    
    const high = upcomingBookings.filter(b => b.priority === 'High').length;
    const medium = upcomingBookings.filter(b => b.priority === 'Medium').length;
    const low = upcomingBookings.filter(b => b.priority === 'Low').length;

    document.getElementById('card-total-upcoming').textContent = upcomingBookings.length;
    document.getElementById('card-high-priority').textContent = high;
    document.getElementById('card-medium-priority').textContent = medium;
    document.getElementById('card-low-priority').textContent = low;
}

// --- INITIALIZATION ---

document.addEventListener('DOMContentLoaded', () => {
    // 1. Initialize Calendar and List
    updateDataCards();
    updateCalendar(currentDate);
    // Initially, show today's bookings
    updateBookingsList(activeDate); 

    // 2. Attach Calendar Navigation Listeners
    document.getElementById('prev-month-btn').addEventListener('click', goToPrevMonth);
    document.getElementById('next-month-btn').addEventListener('click', goToNextMonth);

    // 3. Attach backdrop listeners for modals
    document.getElementById('details-modal').addEventListener('click', (e) => {
        if (e.target.id === 'details-modal') {
            closeModal('details-modal');
        }
    });
    document.getElementById('cancel-modal').addEventListener('click', (e) => {
        if (e.target.id === 'cancel-modal') {
            closeModal('cancel-modal');
        }
    });

    // Make modal functions globally accessible for inline HTML
    window.openModal = openModal;
    window.closeModal = closeModal;
    window.openDetailsModal = openDetailsModal;
    window.openCancelModal = openCancelModal;
    window.handleCancelBooking = handleCancelBooking;
});