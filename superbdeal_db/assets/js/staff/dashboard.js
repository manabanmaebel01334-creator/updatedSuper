// Updated staff dashboard JS with debugging

async function fetchDashboardStats() {
    try {
        const res = await fetch('../../backend/staff-backend/dashboard_backend.php?action=stats');
        console.log('Stats fetch HTTP status:', res.status);          // Debug: HTTP status
        if (!res.ok) {
            console.error('Failed to fetch stats');
            return;
        }
        const stats = await res.json();
        console.log('Stats fetched:', stats);                         // Debug: show stats
        document.getElementById('dashboard-total-bookings').textContent = stats.total_bookings ?? '0';
        document.getElementById('dashboard-monthly-revenue').textContent = '₱' + (stats.monthly_revenue ?? '0');
        document.getElementById('dashboard-active-clients').textContent = stats.active_clients ?? '0';
        document.getElementById('dashboard-pending-payments').textContent = stats.pending_payments ?? '0';
    } catch (error) {
        console.error('Error fetching stats:', error);                // Debug: fetch error
    }
}

async function fetchRecentBookings() {
    try {
        const res = await fetch('../../backend/staff-backend/dashboard_backend.php?action=recent_bookings');
        console.log('Bookings fetch status:', res.status);
        const list = document.getElementById('dashboard-bookings-list');
        list.innerHTML = '';
        if (!res.ok) {
            list.innerHTML = `<tr><td class="p-4 text-center text-red-400" colspan="4">Error loading bookings.</td></tr>`;
            return;
        }
        const bookings = await res.json();
        console.log('Bookings fetched:', bookings);
        if (!bookings || bookings.length === 0) {
            list.innerHTML = `<tr>
            <td class="p-4 text-center text-secondary" colspan="4">No recent booking activity.</td>
        </tr>`;
            return;
        }
        for (const b of bookings) {
            list.innerHTML += `<tr class="border-b border-border-color/20 last:border-b-0 hover:bg-bg-light transition duration-100">
            <td class="p-4 text-text-main font-semibold">${b.client ?? ''}</td>
            <td class="p-4 text-secondary">${b.service ?? 'N/A'}</td>
            <td class="p-4 text-secondary">${b.appointment_date?.split(' ')[0] ?? ''}</td>
            <td class="p-4 text-secondary">${b.appointment_date?.split(' ')[1]?.slice(0,5) ?? ''}</td>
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
        console.log('Payments fetch status:', res.status);
        const list = document.getElementById('dashboard-payments-list');
        list.innerHTML = '';
        if (!res.ok) {
            list.innerHTML = `<tr><td class="p-4 text-center text-red-400" colspan="5">Error loading payments.</td></tr>`;
            return;
        }
        const payments = await res.json();
        console.log('Payments fetched:', payments);
        if (!payments || payments.length === 0) {
            list.innerHTML = `<tr>
            <td class="p-4 text-center text-secondary" colspan="5">No recent payment transactions.</td>
        </tr>`;
            return;
        }
        for (const p of payments) {
            list.innerHTML += `<tr class="border-b border-border-color/20 last:border-b-0 hover:bg-bg-light transition duration-100">
            <td class="p-4 text-secondary font-mono text-xs">${p.id}</td>
            <td class="p-4 text-text-main font-semibold">${p.client ?? ''}</td>
            <td class="p-4 text-primary font-bold">₱${p.amount ?? '0'}</td>
            <td class="p-4 text-secondary">${p.purchase_type ?? ''}</td>
            <td class="p-4 text-secondary">${p.appointment_date?.split(' ')[0] ?? ''}</td>
        </tr>`;
        }
    } catch (error) {
        console.error('Error fetching payments:', error);
        document.getElementById('dashboard-payments-list').innerHTML = `<tr><td class="p-4 text-center text-red-400" colspan="5">Error loading payments.</td></tr>`;
    }
}

// Refresher that calls all three loaders, with loader placeholders
async function refreshDashboard() {
    document.getElementById('dashboard-total-bookings').textContent = '...';
    document.getElementById('dashboard-monthly-revenue').textContent = '...';
    document.getElementById('dashboard-active-clients').textContent = '...';
    document.getElementById('dashboard-pending-payments').textContent = '...';
    document.getElementById('dashboard-bookings-list').innerHTML = `<tr><td class="p-4 text-center text-secondary" colspan="4">Loading...</td></tr>`;
    document.getElementById('dashboard-payments-list').innerHTML = `<tr><td class="p-4 text-center text-secondary" colspan="5">Loading...</td></tr>`;

    await fetchDashboardStats();
    await fetchRecentBookings();
    await fetchRecentPayments();
}

// Ensure DOM exists, then attach event
document.addEventListener('DOMContentLoaded', function() {
    refreshDashboard();
    document.getElementById('refresh-data-button').addEventListener('click', refreshDashboard);
});