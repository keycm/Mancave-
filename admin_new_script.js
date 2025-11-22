document.addEventListener('DOMContentLoaded', () => {
    
    // === CHART.JS (for Dashboard) ===
    // Check if the chart canvas exists on the page
    const chartCanvas = document.getElementById('monthlyBookingsChart');
    if (chartCanvas) {
        // Use the chart data passed from PHP
        new Chart(chartCanvas.getContext('2d'), {
            type: 'bar', // Changed to bar as per your new UI
            data: {
                labels: chartLabels, // From PHP
                datasets: [{
                    label: 'Bookings',
                    data: chartBookingsData, // From PHP
                    backgroundColor: '#ffe0b2', // Brownish color from UI
                    borderColor: '#a1887f',
                    borderWidth: 1,
                    borderRadius: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            color: '#888'
                        },
                        grid: {
                            color: '#eee',
                            borderColor: '#ddd'
                        }
                    },
                    x: {
                        ticks: {
                            color: '#888'
                        },
                        grid: {
                            display: false
                        }
                    }
                }
            }
        });
    }
    
    // All navigation and data loading logic has been removed.
    // Each page (reservations.php, content.php) will have its own script.

});