// File: assets/js/staff/reports.js
// This file contains all the logic to fetch data from the backend and populate the reports page.

// --- Helper: returns API timeframe params based on the select ---
// UPDATED: Now handles 'custom' value and checks window variables
function getSelectedTimeframe() {
    const select = document.getElementById('report-range');
    let params = {};
    if (!select) {
        params.range = 30;
        return params;
    }
    
    const selectedValue = select.value;

    if (selectedValue === 'custom') {
        // Use window variables set by the modal
        if (window.customStart && window.customEnd) {
            params.start = window.customStart;
            params.end = window.customEnd;
        } else {
            // Fallback in case something weird happens
            params.range = 30; 
        }
    } else {
        // Handle predefined ranges
        switch (selectedValue) {
            case 'Last 7 Days': 
                params.range = 7; 
                break;
            case 'Last 90 Days': 
                params.range = 90; 
                break;
            case 'Last 30 Days': 
            default: 
                params.range = 30;
        }
    }
    
    return params;
}

// --- Fetch and update Key Metrics ---
async function updateKeyMetrics() {
    const params = getSelectedTimeframe();
    // Ensure action is included
    const query = new URLSearchParams({action:'metrics', ...params});
    
    // Check if params are valid before fetching
    if (!params.range && !(params.start && params.end)) {
        console.warn("Skipping key metrics fetch: No valid timeframe.");
        return;
    }
    
    try {
        const res = await fetch(`../../backend/staff-backend/reports_backend.php?${query.toString()}`);
        if (!res.ok) {
            throw new Error(`Network response was not ok: ${res.statusText}`);
        }
        const data = await res.json();
        
        // Populate the key metrics
        document.getElementById('key-total-revenue').textContent = '₱' + data.total_revenue.toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2});
        document.getElementById('key-total-bookings').textContent = data.total_bookings;
        document.getElementById('key-avg-booking-value').textContent = '₱' + data.avg_booking_value.toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2});
        document.getElementById('key-new-clients').textContent = data.new_clients;

    } catch (error) {
        console.error('Failed to fetch key metrics:', error);
        // Display error state in UI
        document.getElementById('key-total-revenue').textContent = 'Error';
        document.getElementById('key-total-bookings').textContent = 'Error';
        document.getElementById('key-avg-booking-value').textContent = 'Error';
        document.getElementById('key-new-clients').textContent = 'Error';
    }
}

// --- Chart rendering ---
function renderChart(canvasId, chartType, chartData, chartOptions) {
    const ctx = document.getElementById(canvasId)?.getContext('2d');
    if (!ctx) {
        console.error(`Canvas context not found for ${canvasId}`);
        return;
    }
    
    // Use a global or scoped object to keep track of chart instances
    if (window.reportCharts === undefined) window.reportCharts = {};

    // Destroy previous chart if it exists
    if (window.reportCharts[canvasId]) {
        window.reportCharts[canvasId].destroy();
    }
    
    // Create new chart
    window.reportCharts[canvasId] = new Chart(ctx, {
        type: chartType, 
        data: chartData, 
        options: {
            ...chartOptions,
            plugins: {
                ...chartOptions.plugins,
                legend: {
                    ...chartOptions.plugins?.legend,
                    labels: {
                        color: '#8899a8' // text-secondary
                    }
                }
            }
        }
    });
}

// --- Fetch and update all charts ---
async function updateCharts() {
    const params = getSelectedTimeframe();
    const query = new URLSearchParams({action:'charts', ...params});

    // Check if params are valid before fetching
    if (!params.range && !(params.start && params.end)) {
        console.warn("Skipping charts fetch: No valid timeframe.");
        return;
    }
    
    try {
        const res = await fetch(`../../backend/staff-backend/reports_backend.php?${query.toString()}`);
        if (!res.ok) {
            throw new Error(`Network response was not ok: ${res.statusText}`);
        }
        const data = await res.json();

        // --- Bar chart - Monthly Revenue ---
        const barData = {
            labels: data.bar.map(row => row.month),
            datasets: [{
                label: 'Revenue (₱)',
                data: data.bar.map(row => row.revenue),
                backgroundColor: '#00e5ff',
                borderColor: '#00e5ff'
            }]
        };
        renderChart('monthlyRevenueChart', 'bar', barData, {
            responsive:true, maintainAspectRatio:false,
            scales: {
                x: {ticks:{color:'#8899a8'}, grid: {color:'rgba(0,229,255,0.3)'}},
                y: {ticks:{color:'#8899a8'}, grid: {color:'rgba(0,229,255,0.3)'}, beginAtZero:true}
            }
        });

        // --- Line chart - New Clients ---
        let lineLabels, lineValues, lineLabel;
        if (data.line.length && ('quarter' in data.line[0])) {
            // Quarterly data
            lineLabels = data.line.map(row => `Q${row.quarter} ${row.year}`);
            lineValues = data.line.map(row => row.new_clients);
            lineLabel = "New Clients (Quarterly)";
        } else {
            // Weekly data (or default)
            lineLabels = data.line.map(row => `W${row.week} ${row.year}`);
            lineValues = data.line.map(row => row.new_clients);
            lineLabel = "New Clients (Weekly)";
        }
        const lineData = {
            labels: lineLabels,
            datasets: [{
                label: lineLabel,
                data: lineValues,
                borderColor: '#00e5ff',
                backgroundColor: 'rgba(0,229,255,0.1)',
                tension:0.3,
                fill: true
            }]
        };
        renderChart('clientGrowthChart', 'line', lineData, {
            responsive:true, maintainAspectRatio:false,
            scales: {
                x: {ticks:{color:'#8899a8'}, grid: {color:'rgba(0,229,255,0.3)'}},
                y: {ticks:{color:'#8899a8'}, grid: {color:'rgba(0,229,255,0.3)'}, beginAtZero:true}
            }
        });

        // --- Doughnut chart - Service Popularity ---
        const doughnutData = {
            labels: data.doughnut.map(row => row.service),
            datasets: [{
                label: 'Bookings',
                data: data.doughnut.map(row => row.bookings),
                backgroundColor: ['#00e5ff','#10b981','#f59e0b','#ef4444','#8899a8','#c9d1d9','#1a2a44'], // Array of colors
                hoverOffset:8,
            }]
        };
        renderChart('servicePopularityChart', 'doughnut', doughnutData, {
            responsive:true, maintainAspectRatio:false, cutout:'70%',
            plugins:{legend:{labels:{color:'#8899a8'}}}
        });

    } catch (error) {
        console.error('Failed to fetch chart data:', error);
        // Optionally clear or show error states on charts
    }
}

// --- Initial page load and on timeframe change ---
function fetchAndRefreshReports() {
    console.log("Refreshing reports...");
     // Get params.
    const params = getSelectedTimeframe(); 
            
    // Only fetch if we have valid params (either a range or start/end)
    if (params.range || (params.start && params.end)) {
        updateKeyMetrics();
        updateCharts();
    } else {
        console.log("Skipping refresh: No valid timeframe selected.");
    }
}

// UPDATED: This function handles dropdown changes
function handleTimeframeChange() {
    const select = document.getElementById('report-range');
    const customOption = document.getElementById('custom-range-option');

    // If the user selects a predefined range, clear custom dates
    // and hide the custom option
    if (select.value !== 'custom') {
        window.customStart = undefined;
        window.customEnd = undefined;
        customOption.style.display = 'none';
        customOption.textContent = 'Custom Range';
    }
    
    // Refresh the reports based on the new selection
    fetchAndRefreshReports();
}


// Add event listeners once the DOM is loaded
document.addEventListener('DOMContentLoaded', function() {
    // Initial load
    fetchAndRefreshReports();
    
    // Add listener for the dropdown
    const rangeSelect = document.getElementById('report-range');
    if (rangeSelect) {
        rangeSelect.addEventListener('change', handleTimeframeChange);
    } else {
        console.error('Report range select not found');
    }
});