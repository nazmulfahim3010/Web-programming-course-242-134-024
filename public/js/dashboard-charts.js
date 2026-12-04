// Draws the dashboard charts from JSON embedded in the canvas data attributes (Chart.js).
(function () {
    if (typeof Chart === 'undefined') { return; }

    var green = '#2f6f3e';
    var amber = '#f2b632';
    var palette = ['#2f6f3e', '#f2b632', '#4f9d5d', '#d9822b', '#7fb685', '#b5651d', '#a3c9a8', '#6c757d'];

    var monthlyEl = document.getElementById('monthlyChart');
    if (monthlyEl) {
        var monthly = JSON.parse(monthlyEl.dataset.monthly);
        new Chart(monthlyEl, {
            type: 'bar',
            data: {
                labels: monthly.map(function (m) { return m.month; }),
                datasets: [
                    { label: 'Income', data: monthly.map(function (m) { return m.income; }), backgroundColor: green },
                    { label: 'Expenses', data: monthly.map(function (m) { return m.expenses; }), backgroundColor: amber }
                ]
            },
            options: { responsive: true, scales: { y: { beginAtZero: true } } }
        });
    }

    var categoryEl = document.getElementById('categoryChart');
    if (categoryEl) {
        var categories = JSON.parse(categoryEl.dataset.categories);
        new Chart(categoryEl, {
            type: 'doughnut',
            data: {
                labels: Object.keys(categories),
                datasets: [{ data: Object.values(categories), backgroundColor: palette }]
            },
            options: { responsive: true, plugins: { legend: { position: 'bottom' } } }
        });
    }
})();
