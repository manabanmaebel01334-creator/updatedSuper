<?php
// Note: bookings.php
// This file has been updated to use the new profile dropdown logic,
// merging "Profile" and "Settings" into one modal link.
?>
<!DOCTYPE html>
<html lang="en" class="dark">
<head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Staff Bookings Dashboard</title>
<link href="../../assets/css/global.css" rel="stylesheet"/>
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

    // --- SHARED DROPDOWN LOGIC (Unchanged from original bookings.php) ---
    function closeProfileDropdown() {
        const dropdown = document.getElementById('profile-dropdown');
        const arrow = document.getElementById('profile-arrow');
        if (dropdown) {
            dropdown.classList.add('opacity-0', 'scale-95', 'pointer-events-none');
            dropdown.classList.remove('opacity-100', 'scale-100');
        }
        if (arrow) arrow.classList.remove('rotate-180');
    }

    function toggleProfileDropdown(event) {
        event.stopPropagation();
        const dropdown = document.getElementById('profile-dropdown');
        const arrow = document.getElementById('profile-arrow');
        const isOpen = dropdown.classList.contains('opacity-100');
        if (isOpen) {
            closeProfileDropdown();
        } else {
            closeNotificationDropdown(); // Close other dropdown
            dropdown.classList.remove('opacity-0', 'scale-95', 'pointer-events-none');
            dropdown.classList.add('opacity-100', 'scale-100');
            if (arrow) arrow.classList.add('rotate-180');
        }
    }

    function closeNotificationDropdown() {
        const dropdown = document.getElementById('notification-dropdown');
        if (dropdown) {
            dropdown.classList.add('opacity-0', 'scale-95', 'pointer-events-none');
            dropdown.classList.remove('opacity-100', 'scale-100');
        }
    }

    function toggleNotificationDropdown(event) {
        event.stopPropagation();
        const dropdown = document.getElementById('notification-dropdown');
        const isOpen = dropdown.classList.contains('opacity-100');
        if (isOpen) {
            closeNotificationDropdown();
        } else {
            closeProfileDropdown(); // Close other dropdown
            dropdown.classList.remove('opacity-0', 'scale-95', 'pointer-events-none');
            dropdown.classList.add('opacity-100', 'scale-100');
        }
    }

    // Close dropdowns on outside click
    document.addEventListener('click', function(event) {
        const profileDropdown = document.getElementById('profile-dropdown');
        const profileButton = document.getElementById('profile-icon-button');
        const notifDropdown = document.getElementById('notification-dropdown');
        const notifButton = document.getElementById('notification-icon-button');

        if (profileDropdown && profileButton && !profileDropdown.contains(event.target) && !profileButton.contains(event.target)) {
            closeProfileDropdown();
        }
        if (notifDropdown && notifButton && !notifDropdown.contains(event.target) && !notifButton.contains(event.target)) {
            closeNotificationDropdown();
        }
    });

    // --- SIDEBAR LINK LOGIC (Unchanged) ---
    function setActiveLink() {
        const currentPath = window.location.pathname.split('/').pop();
        const links = document.querySelectorAll('.sidebar-link');
        links.forEach(link => {
            const href = link.getAttribute('href').split('/').pop();
            if (href === currentPath || (currentPath === '' && href === 'dashboard.php')) {
                link.classList.add('active');
            } else {
                link.classList.remove('active');
            }
        });
    }
    window.onload = setActiveLink;

    // --- DYNAMIC BOOKINGS DASHBOARD (Unchanged) ---
    async function fetchBookingStats() {
        try {
            const res = await fetch("../../backend/staff-backend/bookings_backend.php?action=stats");
            if (!res.ok) return;
            const stats = await res.json();
            document.getElementById("card-total-upcoming").textContent = stats.total_upcoming ?? "0";
            document.getElementById("card-high-priority").textContent = stats.high_priority ?? "0";
            document.getElementById("card-medium-priority").textContent = stats.medium_priority ?? "0";
            document.getElementById("card-low-priority").textContent = stats.low_priority ?? "0";
        } catch (e) {
            console.error("Failed to fetch booking stats:", e);
        }
    }
    async function fetchCalendar(monthYearStr) {
        // monthYearStr format 'YYYY-MM'
        try {
            const res = await fetch(`../../backend/staff-backend/bookings_backend.php?action=calendar&month=${monthYearStr}`);
            if (!res.ok) return {};
            return await res.json();
        } catch (e) {
            console.error("Failed to fetch calendar:", e);
            return {};
        }
    }
    async function fetchBookingsByDate(dateStr) {
        try {
            const res = await fetch(`../../backend/staff-backend/bookings_backend.php?action=bookings_by_date&date=${dateStr}`);
            if (!res.ok) return [];
            return await res.json();
        } catch (e) {
            console.error("Failed to fetch bookings:", e);
            return [];
        }
    }
    function displayBookingsList(list) {
        const container = document.getElementById('bookings-list-container');
        container.innerHTML = '';
        if (list.length === 0) {
            container.innerHTML = `<p id="empty-list-message" class="text-center text-secondary py-8">No bookings for this date.</p>`;
            return;
        }
        for (const booking of list) {
            const statusClass = booking.status === 'pending' ? 'bg-yellow-500/30 text-yellow-500' 
                                : booking.status === 'complete' ? 'bg-green-500/30 text-green-500'
                                : 'bg-red-500/30 text-red-500'; // canceled
            const serviceName = booking.is_tyre == 1 ? (booking.tyre ?? 'N/A') : (booking.service ?? 'N/A');
            const appointmentTime = booking.appointment_date?.split(' ')[1]?.slice(0,5) ?? 'N/A';
            
            container.innerHTML += `
                <div class="booking-list-item py-3 px-2 flex justify-between items-center border-b border-border-color/20 hover:bg-bg-light/50 transition duration-150">
                    <div class="flex-1 overflow-hidden">
                        <span class="font-bold text-primary truncate block">${booking.client}</span>
                        <span class="text-secondary block text-xs truncate">${serviceName}</span>
                        <span class="text-xs text-secondary">Time: ${appointmentTime}</span>
                    </div>
                    <div class="flex-shrink-0 ml-3 text-right">
                        <span class="inline-block px-3 py-1 rounded-full text-xs font-semibold ${statusClass}">${booking.status}</span>
                        <div class="mt-2">
                            <button class="ml-1 px-3 py-1 rounded-full bg-bg-light text-primary text-xs font-bold hover:bg-primary hover:text-gray-900 transition" onclick="openDetailsModal(${booking.id})">Details</button>
                            ${booking.status === 'pending' ? `<button class="ml-1 px-3 py-1 rounded-full bg-red-600 text-white text-xs font-bold hover:bg-red-700 transition" onclick="openCancelModal('${booking.client}',${booking.id})">Cancel</button>`:''}
                        </div>
                    </div>
                </div>
            `;
        }
    }
    
    // --- Calendar widget logic (Unchanged) ---
    let currentMonthYear = '';
    let currentSelectedDate = ''; // To store YYYY-MM-DD
    let calendarMonth = new Date().getMonth() + 1;
    let calendarYear = new Date().getFullYear();

    function renderCalendar(daysData, month, year) {
        // daysData: {date: slots}
        const grid = document.getElementById('calendar-days-grid');
        grid.innerHTML = '';
        const firstDay = new Date(year, month-1, 1);
        const startDay = firstDay.getDay(); // 0=Sun, 1=Mon...
        const daysInMonth = new Date(year, month, 0).getDate();
        const todayStr = new Date().toISOString().slice(0,10);

        // Fill prev month days for grid
        for (let i=0; i < startDay; ++i) {
            grid.innerHTML += `<div class="calendar-day other-month"></div>`;
        }
        // Fill current month days
        for (let d=1; d <= daysInMonth; ++d) {
            const dateStr = `${year}-${String(month).padStart(2,'0')}-${String(d).padStart(2,'0')}`;
            const hasBooking = daysData[dateStr] && daysData[dateStr] > 0;
            const isToday = dateStr === todayStr;
            const isSelected = dateStr === currentSelectedDate;

            let dayClasses = "calendar-day current-month";
            if (hasBooking) dayClasses += " has-booking";
            if (isToday) dayClasses += " today";
            if (isSelected) dayClasses += " selected";

            grid.innerHTML += `<div class="${dayClasses}" 
                data-date="${dateStr}"
                onclick="handleCalendarDayClick(this, '${dateStr}')">
                    <span>${d}</span>
                    ${hasBooking ? '<span class="booking-dot"></span>':''}
                </div>`;
        }
    }
    async function updateCalendar(month, year) {
        const monthYearStr = `${year}-${String(month).padStart(2,'0')}`;
        currentMonthYear = monthYearStr;
        document.getElementById('current-month-year').textContent = 
            new Date(year, month-1).toLocaleString('default',{month:"long", year:"numeric"});
        
        const grid = document.getElementById('calendar-days-grid');
        grid.innerHTML = '<div class="col-span-7 text-center text-secondary p-4">Loading...</div>'; // Loading state
        
        const daysData = await fetchCalendar(monthYearStr);
        renderCalendar(daysData, month, year);
    }
    async function handleCalendarDayClick(element, dateStr) {
        // Update selected visual state
        const allDays = document.querySelectorAll('.calendar-day.selected');
        allDays.forEach(day => day.classList.remove('selected'));
        if (element) {
            element.classList.add('selected');
        }
        currentSelectedDate = dateStr; // Store selected date
        
        // Update display and fetch bookings
        const dateObj = new Date(dateStr + 'T00:00:00'); // Use local timezone
        document.getElementById('active-date-display').textContent = dateObj.toLocaleDateString('en-US', { month: 'long', day: 'numeric', year: 'numeric' });
        
        document.getElementById('bookings-list-container').innerHTML = `<p class="text-center text-secondary py-8">Loading bookings...</p>`;
        const bookings = await fetchBookingsByDate(dateStr);
        displayBookingsList(bookings);
    }
    
    // Modals (Unchanged)
    async function openDetailsModal(id) {
        const res = await fetch(`../../backend/staff-backend/bookings_backend.php?action=details&id=${id}`);
        if (!res.ok) return;
        const data = await res.json();
        const modal = document.getElementById('details-modal');
        const content = document.getElementById('details-modal-content');
        
        const serviceName = data.is_tyre == 1 ? (data.tyre ?? 'N/A') : (data.service ?? 'N/A');
        
        content.innerHTML = `
            <div class="grid grid-cols-3 gap-x-4 gap-y-2">
                <span class="font-bold text-primary col-span-1">Client:</span> <span class="col-span-2 text-text-main">${data.client ?? 'N/A'}</span>
                <span class="font-bold text-primary col-span-1">Contact:</span> <span class="col-span-2 text-text-main">${data.contact_phone ?? 'N/A'}</span>
                <span class="font-bold text-primary col-span-1">Service:</span> <span class="col-span-2 text-text-main">${serviceName}</span>
                <span class="font-bold text-primary col-span-1">Date:</span> <span class="col-span-2 text-text-main">${data.appointment_date ?? 'N/A'}</span>
                <span class="font-bold text-primary col-span-1">Status:</span> <span class="col-span-2 text-text-main">${data.status ?? 'N/A'}</span>
                <span class="font-bold text-primary col-span-1">Vehicle:</span> <span class="col-span-2 text-text-main">${data.vehicle_type ?? 'N/A'}</span>
                <span class="font-bold text-primary col-span-1">Car Model:</span> <span class="col-span-2 text-text-main">${data.car_model ?? 'N/A'}</span>
                <span class="font-bold text-primary col-span-1">Plate No:</span> <span class="col-span-2 text-text-main">${data.plate_number ?? 'N/A'}</span>
                <span class="font-bold text-primary col-span-1">Amount:</span> <span class="col-span-2 text-text-main">₱${data.amount ?? '0.00'}</span>
                <span class="font-bold text-primary col-span-1">Notes:</span> <span class="col-span-2 text-text-main">${data.notes ?? 'N/A'}</span>
            </div>
        `;
        modal.classList.remove('hidden');
        setTimeout(()=>modal.querySelector('.modal-content-box').classList.add('opacity-100','scale-100'));
    }
    function closeModal(id) {
        const modal = document.getElementById(id);
        modal.querySelector('.modal-content-box').classList.remove('opacity-100','scale-100');
        setTimeout(() => modal.classList.add('hidden'), 300); // Wait for transition
    }
    function openCancelModal(clientName,orderId) {
        document.getElementById('cancel-client-name').textContent = clientName;
        document.getElementById('confirm-cancel-btn').setAttribute('data-order-id', orderId);
        const modal = document.getElementById('cancel-modal');

        modal.classList.remove('hidden');
        setTimeout(()=>modal.querySelector('.modal-content-box').classList.add('opacity-100','scale-100'));
    }

    document.addEventListener('DOMContentLoaded', async function() {
        await fetchBookingStats();
        
        // Calendar: default to current month
        const now = new Date();
        calendarMonth = now.getMonth()+1;
        calendarYear = now.getFullYear();
        await updateCalendar(calendarMonth, calendarYear);

        document.getElementById('prev-month-btn').onclick = ()=>{
            if (calendarMonth === 1) { calendarMonth=12; calendarYear--; } else { calendarMonth--; }
            updateCalendar(calendarMonth, calendarYear);
        };
        document.getElementById('next-month-btn').onclick = ()=>{
            if (calendarMonth === 12) { calendarMonth=1; calendarYear++; } else { calendarMonth++; }
            updateCalendar(calendarMonth, calendarYear);
        };
        
        // Select today bookings by default
        const todayStr = now.toISOString().slice(0,10);
        // We need to wait for calendar to render, then click the day
        setTimeout(() => {
            const todayEl = document.querySelector(`.calendar-day[data-date="${todayStr}"]`);
            handleCalendarDayClick(todayEl, todayStr);
        }, 500); // Small delay to ensure calendar is rendered

        // Add logic for cancel button
        document.getElementById('confirm-cancel-btn').onclick = async function() {
            const orderId = this.getAttribute('data-order-id');
            if (!orderId) return;
            
            try {
                await fetch('../../backend/staff-backend/bookings_backend.php?action=cancel', {
                    method: 'POST', body: `id=${orderId}`,
                    headers: {'Content-Type': 'application/x-www-form-urlencoded'}
                });
                closeModal('cancel-modal');
                
                // Refresh list for current selected date
                if (currentSelectedDate) {
                    const bookings = await fetchBookingsByDate(currentSelectedDate);
                    displayBookingsList(bookings);
                }
                // Refresh calendar for new dot
                updateCalendar(calendarMonth, calendarYear);
                // Refresh stats
                fetchBookingStats();
            } catch (e) {
                console.error("Failed to cancel booking:", e);
            }
        };
    });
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

    /* Calendar specific styles (Unchanged) */
    .calendar-grid {
        display: grid;
        grid-template-columns: repeat(7, 1fr);
        gap: 0.5rem;
    }
    .calendar-day {
        position: relative;
        display: flex;
        justify-content: center;
        align-items: center;
        width: 100%;
        padding-top: 100%; /* Aspect ratio 1:1 */
        border-radius: 9999px; /* circle */
        cursor: pointer;
        transition: all 0.2s ease-in-out;
        font-weight: 600;
        color: var(--text-main);
    }
    .calendar-day > span {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
    }
    .calendar-day.other-month {
        color: var(--text-secondary);
        opacity: 0.3;
        cursor: default;
    }
    .calendar-day.current-month:not(.other-month):hover {
        background-color: var(--bg-light);
    }
    .calendar-day.today {
        border: 2px solid var(--primary);
        color: var(--primary);
    }
    .calendar-day.selected {
        background-color: var(--primary);
        color: var(--bg-main) !important;
        box-shadow: 0 0 10px 2px rgba(0, 229, 255, 0.5);
    }
    .calendar-day .booking-dot {
        position: absolute;
        bottom: 15%;
        left: 50%;
        transform: translateX(-50%);
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background-color: var(--primary);
    }
    .calendar-day.selected .booking-dot {
        background-color: var(--bg-main);
    }
    .calendar-day.today .booking-dot {
        background-color: var(--primary);
    }

    /* Modal styles (Unchanged) */
    .modal-backdrop {
        background-color: rgba(10, 25, 47, 0.8); /* bg-main with alpha */
        backdrop-filter: blur(5px);
    }
    .modal-content-box {
        transition: all 0.3s cubic-bezier(0.18, 0.89, 0.32, 1.28); /* ease-out-back */
        transform: scale(0.95);
        opacity: 0;
    }
</style>
</head>
<body class="bg-bg-main font-body text-text-main antialiased dashboard-container">
<div class="flex">
    <aside class="w-64 fixed top-0 left-0 h-full bg-bg-card border-r border-border-color p-4 flex flex-col z-30">
        <div class="text-2xl font-display text-primary mb-8 border-b border-border-color pb-4">Staff Portal</div>
        <nav class="space-y-2 flex-grow">
            <a href="dashboard.php" class="flex items-center sidebar-link p-3">
                <span class="material-icons mr-3 text-lg">dashboard</span> Dashboard
            </a>
            <a href="bookings.php" class="flex items-center sidebar-link active p-3">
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
            <h1 class="text-3xl font-display text-primary">Bookings Management</h1>
            <div class="flex items-center space-x-4">
                <!-- Notification Icon (Unchanged) -->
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
            <!-- Dashboard content (stats, calendar, list) unchanged -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                <div class="card data-card">
                    <p class="data-card-title">Total Upcoming</p>
                    <p class="data-card-value" id="card-total-upcoming">0</p>
                    <div class="flex items-center text-primary text-sm mt-2">
                        <span class="material-icons text-base mr-1">schedule</span>
                        All future bookings
                    </div>
                </div>
                <div class="card data-card">
                    <p class="data-card-title">High Priority</p>
                    <p class="data-card-value" id="card-high-priority">0</p>
                    <div class="flex items-center text-red-500 text-sm mt-2">
                        <span class="material-icons text-base mr-1">error</span>
                        Urgent attention
                    </div>
                </div>
                <div class="card data-card">
                    <p class="data-card-title">Medium Priority</p>
                    <p class="data-card-value" id="card-medium-priority">0</p>
                    <div class="flex items-center text-yellow-500 text-sm mt-2">
                        <span class="material-icons text-base mr-1">warning</span>
                        Standard action
                    </div>
                </div>
                <div class="card data-card">
                    <p class="data-card-title">Low Priority</p>
                    <p class="data-card-value" id="card-low-priority">0</p>
                    <div class="flex items-center text-green-500 text-sm mt-2">
                        <span class="material-icons text-base mr-1">check_circle</span>
                        Routine follow-up
                    </div>
                </div>
            </div>
            
            <div class="grid grid-cols-1 lg:grid-cols-5 gap-6">
                <!-- Calendar (Takes 2/5 width) -->
                <div class="lg:col-span-2">
                     <h2 class="text-xl font-display text-text-main mb-4">Booking Calendar</h2>
                    <div class="card p-6">
                        <div class="flex justify-between items-center mb-6">
                            <button id="prev-month-btn" class="p-2 rounded-full hover:bg-bg-light transition text-primary">
                                <span class="material-icons">chevron_left</span>
                            </button>
                            <h2 id="current-month-year" class="text-xl font-display text-primary"></h2>
                            <button id="next-month-btn" class="p-2 rounded-full hover:bg-bg-light transition text-primary">
                                <span class="material-icons">chevron_right</span>
                            </button>
                        </div>
                        <div class="calendar-grid text-xs font-semibold text-secondary mb-3 uppercase">
                            <span class="text-center">SUN</span>
                            <span class="text-center">MON</span>
                            <span class="text-center">TUE</span>
                            <span class="text-center">WED</span>
                            <span class="text-center">THU</span>
                            <span class="text-center">FRI</span>
                            <span class="text-center">SAT</span>
                        </div>
                        <div id="calendar-days-grid" class="calendar-grid">
                            <!-- Days will be injected by JS -->
                        </div>
                    </div>
                </div>
                <!-- Bookings List (Takes 3/5 width) -->
                <div class="lg:col-span-3">
                    <h2 class="text-xl font-display text-text-main mb-4">
                        Bookings for <span id="active-date-display">Today</span>
                    </h2>
                    <div class="card h-[484px] overflow-y-auto p-4">
                        <div id="bookings-list-container" class="space-y-2">
                            <p id="empty-list-message" class="text-center text-secondary py-8">Select a date to view bookings.</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Details Modal (Unchanged) -->
            <div id="details-modal" class="fixed inset-0 modal-backdrop hidden justify-center items-center z-50 p-4">
                <div class="modal-content-box bg-bg-card w-full max-w-lg p-6 rounded-xl shadow-2xl border border-border-color">
                    <div class="flex justify-between items-center border-b border-border-color/50 pb-3 mb-4">
                        <h3 class="text-xl font-display text-primary">Booking Details</h3>
                        <button onclick="closeModal('details-modal')" class="text-text-main hover:text-primary transition">
                            <span class="material-icons">close</span>
                        </button>
                    </div>
                    <div id="details-modal-content" class="space-y-3 max-h-[60vh] overflow-y-auto pr-2">
                        <!-- Details Injected by JS -->
                    </div>
                    <div class="mt-6 flex justify-end">
                        <button onclick="closeModal('details-modal')" class="primary-button bg-bg-light text-text-main hover:bg-bg-light/75 shadow-none hover:shadow-none">Close</button>
                    </div>
                </div>
            </div>
            
            <!-- Cancel Modal (Unchanged) -->
            <div id="cancel-modal" class="fixed inset-0 modal-backdrop hidden justify-center items-center z-50 p-4">
                <div class="modal-content-box bg-bg-card w-full max-w-sm p-6 rounded-xl shadow-2xl border border-border-color">
                    <div class="flex justify-between items-center border-b border-border-color/50 pb-3 mb-4">
                        <h3 class="text-xl font-display text-red-500">Confirm Cancellation</h3>
                        <button onclick="closeModal('cancel-modal')" class="text-text-main hover:text-primary transition">
                            <span class="material-icons">close</span>
                        </button>
                    </div>
                    <p class="text-text-main mb-6">Are you sure you want to cancel the booking for <span id="cancel-client-name" class="font-bold text-primary"></span>?</p>
                    <div class="flex justify-end space-x-4">
                        <button onclick="closeModal('cancel-modal')" class="px-4 py-2 rounded-full text-text-main bg-bg-light hover:bg-bg-light/75 transition">No, Keep It</button>
                        <button id="confirm-cancel-btn" class="px-4 py-2 rounded-full bg-red-600 text-white hover:bg-red-700 transition font-bold">Yes, Cancel</button>
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>
<?php include '../settings.php'; ?>
<script src="../../assets/js/settings-modal.js"></script>
<script src="../../assets.js/notification.js"></script>
<!-- <script src="../../assets/js/staff/booking.js"></script> --> <!-- Removed as logic is now inline -->
</body>
</html>