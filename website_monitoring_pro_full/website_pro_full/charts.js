const ctx = document.getElementById('chartSensor').getContext('2d');
const chartSensor = new Chart(ctx, {
    type: 'line',
    data: {
        labels: [],
        datasets: [
            { label: 'Kelembaban (%)', data: [], borderWidth: 2 },
            { label: 'Suhu (°C)', data: [], borderWidth: 2 }
        ]
    },
    options: { responsive: true }
});

function addData(chart, hum, temp) {
    let time = new Date().toLocaleTimeString();
    chart.data.labels.push(time);
    chart.data.datasets[0].data.push(hum);
    chart.data.datasets[1].data.push(temp);
    chart.update();
}
