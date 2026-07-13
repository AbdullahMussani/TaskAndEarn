// Wait for the page to load before applying the active class
window.onload = function () {
    const currentPath = window.location.pathname; // Get the current URL path
    const menuItems = document.querySelectorAll('.menu-item'); // All menu items

    // Loop through each menu item to find the one that matches the current page
    menuItems.forEach(item => {
        if (currentPath.includes(item.getAttribute('href'))) {
            // Add active class to the matching item
            item.classList.add('active');
        } else {
            // Remove active class from other items
            item.classList.remove('active');
        }
    });
};


//   Task earning
const ctx3 = document.getElementById('earningsChart').getContext('2d');
new Chart(ctx3, {
    type: 'line',
    data: {
        labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
        datasets: [
            {
                label: 'Revenue',
                data: [0, 15, 30, 50, 65, 70, 60, 90, 100, 110, 115, 120],
                borderColor: '#22c55e',
                backgroundColor: 'transparent',
                pointBackgroundColor: '#22c55e',
                tension: 0.4,
                borderWidth: 2,
                pointRadius: 4,
                pointHoverRadius: 6
            },
            {
                label: 'Expenses',
                data: [10, 20, 25, 40, 55, 65, 85, 75, 70, 80, 85, 90],
                borderColor: '#3fb6f4',
                backgroundColor: 'transparent',
                pointBackgroundColor: '#3fb6f4',
                tension: 0.4,
                borderWidth: 2,
                pointRadius: 4,
                pointHoverRadius: 6
            }
        ]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { display: false },
            tooltip: {
                backgroundColor: '#1f1f1f',
                titleColor: '#fff',
                bodyColor: '#fff',
                borderColor: '#333',
                borderWidth: 1,
                padding: 10,
                usePointStyle: true
            }
        },
        scales: {
            x: {
                ticks: { color: '#aaa', font: { size: 11 } },
                grid: { display: false }
            },
            y: {
                ticks: { color: '#555' },
                grid: { color: 'rgba(255,255,255,0.05)' },
                beginAtZero: true
            }
        }
    }
});
