// manager-dashboard.js

// == Profile Dropdown Logic ==
function toggleProfileDropdown(event) {
    event.stopPropagation();
    const dropdown = document.getElementById('profile-dropdown');
    const arrow = document.getElementById('profile-arrow');
    
    const isVisible = dropdown.classList.contains('opacity-100');
    
    if (isVisible) {
        dropdown.classList.remove('opacity-100', 'scale-100', 'pointer-events-auto');
        dropdown.classList.add('opacity-0', 'scale-95', 'pointer-events-none');
        arrow.classList.remove('rotate-180');
    } else {
        dropdown.classList.remove('opacity-0', 'scale-95', 'pointer-events-none');
        dropdown.classList.add('opacity-100', 'scale-100', 'pointer-events-auto');
        arrow.classList.add('rotate-180');
    }
}

document.addEventListener('click', function(event) {
    const dropdown = document.getElementById('profile-dropdown');
    const arrow = document.getElementById('profile-arrow');
    const button = document.getElementById('profile-icon-button');

    // Close dropdown if click is outside the dropdown and the button
    if (dropdown && !dropdown.contains(event.target) && !button.contains(event.target)) {
        dropdown.classList.remove('opacity-100', 'scale-100', 'pointer-events-auto');
        dropdown.classList.add('opacity-0', 'scale-95', 'pointer-events-none');
        arrow.classList.remove('rotate-180');
    }
});

// == Sidebar Active Link Logic ==
function setActiveLink() {
    const currentPath = window.location.pathname.split('/').pop();
    const links = document.querySelectorAll('.sidebar-link');
    links.forEach(link => {
        const href = link.getAttribute('href').split('/').pop();
        // Check if the link matches the current file or if the current path is empty (index)
        if (href === currentPath || (currentPath === '' && href === 'manager-dashboard.php')) {
            link.classList.add('active');
        } else {
            link.classList.remove('active');
        }
    });
}

// == Chart.js Initialization Logic ==
function initCharts() {
    // --- 1. Revenue Trends Chart (Line Chart) ---
    const revenueCtx = document.getElementById('revenueChart').getContext('2d');
    const revenueChart = new Chart(revenueCtx, {
        type: 'line',
        data: {
            labels: ['Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep'],
            datasets: [{
                label: 'Monthly Revenue (₱)',
                data: [1960000, 2296000, 2688000, 2464000, 2912000, 3640000],
                borderColor: '#00e5ff',
                backgroundColor: 'rgba(0, 229, 255, 0.1)',
                borderWidth: 2,
                pointBackgroundColor: '#00e5ff',
                tension: 0.4,
                fill: true,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false,
                },
                title: {
                    display: false,
                },
            },
            scales: {
                x: {
                    ticks: { color: '#8899a8' },
                    grid: { display: false }
                },
                y: {
                    ticks: { 
                        color: '#8899a8',
                        // Display currency symbol for Philippine Peso (₱)
                        callback: function(value) { return '₱' + value.toLocaleString(); }
                    },
                    grid: { color: 'rgba(0, 229, 255, 0.1)' }
                }
            }
        }
    });

    // --- 2. Work Order Status Chart (Doughnut Chart) ---
    const workOrderCtx = document.getElementById('workOrderStatusChart').getContext('2d');
    const workOrderStatusChart = new Chart(workOrderCtx, {
        type: 'doughnut',
        data: {
            labels: ['Completed', 'In Progress', 'Pending'],
            datasets: [{
                data: [72, 21, 7], // Percentages
                backgroundColor: ['#10b981', '#f59e0b', '#00e5ff'],
                borderColor: '#0a192f', // Background color for separation effect
                borderWidth: 2,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '70%',
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        color: '#c9d1d9',
                        font: { family: 'Roboto, sans-serif' }
                    }
                },
                title: {
                    display: false
                }
            }
        }
    });
}

// == Main Load Function ==
window.onload = function() {
    setActiveLink();
    initCharts();
    
    // Example for refresh button handler
    document.getElementById('refresh-data-button').addEventListener('click', function() {
        // Using console.log instead of alert for better user experience
        console.log('Manager data refresh initiated!');
        // In a real application, you'd fetch and update the card values and chart data here
        // For demonstration, a custom alert message is shown
        const refreshMessage = document.createElement('div');
        refreshMessage.textContent = 'Manager data refreshed! (Placeholder)';
        refreshMessage.className = 'fixed bottom-5 right-5 bg-primary text-gray-900 px-4 py-2 rounded-lg shadow-glow-primary z-50 transition-opacity duration-300';
        document.body.appendChild(refreshMessage);
        
        setTimeout(() => {
            refreshMessage.style.opacity = '0';
            refreshMessage.addEventListener('transitionend', () => refreshMessage.remove());
        }, 2000);
    });
};
