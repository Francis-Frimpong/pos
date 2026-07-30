
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>


<!-- Sales Chart functionality -->
<script>
const salesData = <?= json_encode($salesTrend); ?>;

const labels = salesData.map(item => item.sale_date);

const amounts = salesData.map(item => item.amount);

const ctx = document.getElementById('salesChart');

const salesChart = new Chart(ctx, {
    type: 'line',
    data: {
        labels: labels,
        datasets: [{
            label: 'Sales Revenue',
            data: amounts
        }]
    }
});
</script>


</body>

</html>