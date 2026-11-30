<div class="row mt-4">
    <div class="col-12 mb-4">
        <div class="card shadow-sm p-3">
            <canvas id="chartPenjualan" style="width:100%"></canvas>
        </div>
    </div>
    <div class="col-12 mb-4">
        <div class="card shadow-sm p-3">
            <canvas id="chartPembelian" style="width:100%"></canvas>
        </div>
    </div>
</div>

<script>
(function() {
    // Data dummy
    const xLabels = ["Jan", "Feb", "Mar", "Apr", "Mei", "Jun"];

    // 1. Chart Penjualan
    const ctxJual = document.getElementById('chartPenjualan');
    new Chart(ctxJual, {
        type: "bar",
        data: {
            labels: xLabels,
            datasets: [{
                backgroundColor: "red",
                data: [55, 49, 44, 24, 15, 56]
            }]
        },
        options: {
            plugins: {
                legend: { display: false },
                title: { display: true, text: "Data Penjualan", font: { size: 16 } }
            }
        }
    });

    // 2. Chart Pembelian
    const ctxBeli = document.getElementById('chartPembelian');
    new Chart(ctxBeli, {
        type: "bar",
        data: {
            labels: xLabels,
            datasets: [{
                backgroundColor: "blue",
                data: [40, 30, 60, 45, 20, 35] // Data dummy pembelian
            }]
        },
        options: {
            plugins: {
                legend: { display: false },
                title: { display: true, text: "Data Pembelian", font: { size: 16 } }
            }
        }
    });
})();
</script>