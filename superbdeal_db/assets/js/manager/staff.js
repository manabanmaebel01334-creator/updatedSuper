// staff.js - Logic for the Staff Management Dashboard

document.addEventListener('DOMContentLoaded', () => {
    // Check if the required canvas element exists before initializing the chart
    if (document.getElementById('staffPerformanceChart')) {
        initStaffPerformanceChart();
    } else {
        console.error("Canvas element 'staffPerformanceChart' not found. Cannot initialize chart.");
    }

    // Placeholder for other staff dashboard specific JS functions (e.g., table filtering, staff search)
    // ...
});

/**
 * Initializes the Chart.js bar chart for individual staff task completion rates.
 */
function initStaffPerformanceChart() {
    const ctx = document.getElementById('staffPerformanceChart').getContext('2d');

    // Sample data for staff performance (Task Completion Rate - TCR)
    const staffData = {
        names: ['John Doe', 'Maria Garcia', 'Ramon Padilla', 'Jane Smith', 'Chris Lee', 'Alex Cruz'],
        tasksCompleted: [35, 30, 22, 41, 28, 38], // Number of tasks completed in the last 7 days
        backgroundColors: [
            'rgba(16, 185, 129, 0.8)', // Success/Green
            'rgba(245, 158, 11, 0.8)', // Warning/Yellow
            'rgba(239, 68, 68, 0.8)',  // Danger/Red
            'rgba(0, 229, 255, 0.8)',  // Primary/Cyan
            'rgba(16, 185, 129, 0.8)',
            'rgba(0, 229, 255, 0.8)'
        ],
        borderColors: [
            '#10b981',
            '#f59e0b',
            '#ef4444',
            '#00e5ff',
            '#10b981',
            '#00e5ff'
        ]
    };

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: staffData.names,
            datasets: [{
                label: 'Tasks Completed (Last 7 Days)',
                data: staffData.tasksCompleted,
                backgroundColor: staffData.backgroundColors,
                borderColor: staffData.borderColors,
                borderWidth: 1,
                borderRadius: 5,
                hoverBackgroundColor: staffData.borderColors.map(color => color.replace('0.8', '1.0')), // Solid color on hover
                hoverBorderColor: '#fff',
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: true,
                    labels: {
                        color: '#c9d1d9', // text-main
                        font: {
                            family: 'Roboto, sans-serif'
                        }
                    }
                },
                tooltip: {
                    backgroundColor: 'rgba(26, 42, 68, 0.9)', // bg-card darker
                    titleFont: { family: 'Orbitron, sans-serif' },
                    bodyFont: { family: 'Roboto, sans-serif' },
                    borderColor: '#00e5ff',
                    borderWidth: 1,
                    cornerRadius: 8,
                }
            },
            scales: {
                x: {
                    grid: {
                        color: 'rgba(0, 229, 255, 0.1)', // border-color very light
                        borderColor: '#8899a8', // secondary
                        borderWidth: 0.5,
                    },
                    ticks: {
                        color: '#c9d1d9', // text-main
                        font: { family: 'Roboto, sans-serif' }
                    },
                    title: {
                        display: true,
                        text: 'Staff Member',
                        color: '#00e5ff', // primary
                        font: { family: 'Orbitron, sans-serif', weight: 'bold' }
                    }
                },
                y: {
                    beginAtZero: true,
                    grid: {
                        color: 'rgba(0, 229, 255, 0.1)',
                        borderColor: '#8899a8',
                        borderWidth: 0.5,
                    },
                    ticks: {
                        color: '#c9d1d9',
                        font: { family: 'Roboto, sans-serif' },
                        stepSize: 5,
                    },
                    title: {
                        display: true,
                        text: 'Tasks Completed',
                        color: '#00e5ff',
                        font: { family: 'Orbitron, sans-serif', weight: 'bold' }
                    }
                }
            }
        }
    });
}