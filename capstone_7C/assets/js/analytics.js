document.addEventListener('DOMContentLoaded', function () {
    const dateInput = document.getElementById('filter_date');
    const bottlesCount = document.getElementById('bottles-count');
    const gallonsCount = document.getElementById('gallons-count');
    const earnings = document.getElementById('earnings');
    const peakDay = document.getElementById('peakday');
    let lineChartInstance;
    let doughnutChartInstance;
    let horizontalBarChartInstance;

    function fetchData(date) {
        // Fetch bottles
        fetch(`../includes/fetch_bottles.php?date=${date}`)
            .then(response => response.text())
            .then(data => bottlesCount.innerHTML = data || '0')
            .catch(() => bottlesCount.innerHTML = 'Error');

        // Fetch gallons
        fetch(`../includes/fetch_gallons.php?date=${date}`)
            .then(response => response.text())
            .then(data => gallonsCount.innerHTML = data || '0')
            .catch(() => gallonsCount.innerHTML = 'Error');

        // Fetch earnings
        fetch(`../includes/fetch_earnings.php?date=${date}`)
            .then(response => response.text())
            .then(data => earnings.innerHTML = data || '₱0.00')
            .catch(() => earnings.innerHTML = 'Error');

        // Fetch peak day
        fetch(`../includes/fetch_weekly_totals.php?filter_date=${date}`)
            .then(response => response.json())
            .then(data => peakDay.innerHTML = data?.peak_day || 'N/A')
            .catch(() => peakDay.innerHTML = 'Error');

        // Load all charts
        loadLineChart(date);
        loadDoughnutChart();
        loadHorizontalBarChart();
    }

    function loadLineChart(date) {
        fetch(`../includes/fetch_line.php?date=${date}`)
            .then(response => response.json())
            .then(data => {
                const defaultDays = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
                const plasticMap = {}, gallonMap = {};
                data.forEach(row => {
                    plasticMap[row.day_name] = parseInt(row.total_bottles);
                    gallonMap[row.day_name] = parseFloat(row.total_gallons);
                });
                const plasticData = defaultDays.map(day => plasticMap[day] || 0);
                const gallonData = defaultDays.map(day => gallonMap[day] || 0);

                if (lineChartInstance) lineChartInstance.destroy();
                const ctx = document.getElementById("lineChart").getContext("2d");

                lineChartInstance = new Chart(ctx, {
                    type: "line",
                    data: {
                        labels: defaultDays,
                        datasets: [
                            {
                                label: "Plastic Bottles",
                                data: plasticData,
                                borderColor: "#FF6384",
                                backgroundColor: "rgba(255,99,132,0.1)",
                                borderWidth: 2,
                                tension: 0.4,
                                fill: false,
                            },
                            {
                                label: "Water Gallons",
                                data: gallonData,
                                borderColor: "#36A2EB",
                                backgroundColor: "rgba(54,162,235,0.1)",
                                borderWidth: 2,
                                tension: 0.4,
                                fill: false,
                            }
                        ]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        interaction: { mode: 'index', intersect: false },
                        plugins: {
                            tooltip: { mode: 'index', intersect: false },
                            legend: { display: true, position: 'top' }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                grid: { display: true }
                            },
                            x: {
                                grid: { display: true }
                            }
                        }
                    }
                });
            })
            .catch(error => console.error("Line chart fetch error:", error));
    }

function loadDoughnutChart() { 
    const selectedDate = document.getElementById('filter_date')?.value || new Date().toISOString().split('T')[0];

    fetch(`../includes/fetch_doughnut.php?filter_date=${selectedDate}`)
        .then(response => response.json())
        .then(data => {
            if (!data.weeks || data.weeks.length === 0) {
                console.warn("No earnings data for this month.");
                return;
            }

            const labels = data.weeks.map(item => item.week);
            const earnings = data.weeks.map(item => item.earnings);
            const colors = ["#FF6384", "#36A2EB", "#FFCE56", "#4BC0C0"];

            if (doughnutChartInstance) doughnutChartInstance.destroy();

            const ctx = document.getElementById("doughnutChart").getContext("2d");
            doughnutChartInstance = new Chart(ctx, {
                type: 'doughnut',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Weekly Earnings',
                        data: earnings,
                        backgroundColor: colors,
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    cutout: '60%',
                    plugins: {
                        legend: { position: 'top' },
                        tooltip: {
                            callbacks: {
                                label: context => `${context.label}: ₱${context.raw.toFixed(2)}`
                            }
                        },
                        title: {
                            display: true,
                        }
                    }
                }
            });

            document.getElementById("doughnutChart").parentElement.style.display = 'block';
        })
        .catch(error => console.error("Doughnut chart error:", error));
}



    function loadHorizontalBarChart() {
    const selectedDate = document.getElementById('filter_date')?.value || '';

    fetch(`../includes/fetch_categories.php?date=${selectedDate}`)
        .then(response => response.json())
        .then(data => {
            const ctx = document.getElementById('horizontalBarChart').getContext('2d');

            let labels = Array.isArray(data.labels) && data.labels.length > 0 ? data.labels : ['No Data'];
            let values = Array.isArray(data.values) && data.values.length > 0 ? data.values : [0];

            if (horizontalBarChartInstance) horizontalBarChartInstance.destroy();

            horizontalBarChartInstance = new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Bottles Collected',
                        data: values,
                        backgroundColor: labels.map(() => getRandomColor()),
                        borderWidth: 1
                    }]
                },
                options: {
                    indexAxis: 'y',
                    responsive: true,
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            callbacks: {
                                label: (tooltipItem) => `${tooltipItem.raw} bottles`
                            }
                        }
                    },
                    scales: {
                        x: {
                            beginAtZero: true,
                            grid: { display: true }
                        },
                        y: {
                            grid: { display: true }
                        }
                    }
                }
            });
        })
        .catch(error => {
            console.error("Horizontal bar chart error:", error);
        });

    function getRandomColor() {
        const colors = ['#B22222', '#B22222', '#B22222', '#B22222', '#B22222', '#B22222'];
        return colors[Math.floor(Math.random() * colors.length)];
    }
}

    // Initial Load
    if (dateInput) {
        fetchData(dateInput.value);
        dateInput.addEventListener('change', () => fetchData(dateInput.value));
    }
});
