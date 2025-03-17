import Chart from 'chart.js/auto';

document.addEventListener("DOMContentLoaded", function() {
    let ctx = document.getElementById('chart').getContext('2d');

    let chart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: categories,
            datasets: [{
                label: 'ยอดขาย',
                data: dataSeries,
                borderColor: 'rgba(75, 192, 192, 1)',
                backgroundColor: 'rgba(75, 192, 192, 0.2)',
                borderWidth: 2
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false
        }
    });
});
