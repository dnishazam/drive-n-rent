</main>

<footer class="mt-5 py-5 text-center" style="background-color: #0f172a; color: #94a3b8;">
    <div class="container">
        <p style="font-size: 13px; letter-spacing: 0.5px;">
            &copy; <script>document.write(new Date().getFullYear());</script> DriveNRent Enterprise | Fleet Management Systems
        </p>
    </div>
</footer>

<!-- 1. Bootstrap Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<!-- 2. Chart.js Library -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<!-- 3. SWEETALERT2 LIBRARY (Crucial: Add this line!) -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    // Nav Active State
    const currentPath = window.location.pathname;
    document.querySelectorAll('.nav-links a').forEach(link => {
        if (link.getAttribute('href') === currentPath || currentPath.includes(link.getAttribute('href'))) {
            link.classList.add('active');
        }
    });

    // Chart.js initialization
    const chartCanvas = document.getElementById('ownerAnalyticsChart');
    if (chartCanvas) {
        new Chart(chartCanvas.getContext('2d'), {
            type: 'line',
            data: {
                labels: <?= json_encode($chartLabels ?? ['Jan','Feb','Mar','Apr','May','Jun']) ?>,
                datasets: [{
                    label: 'Earnings (RM)',
                    data: <?= json_encode($chartData ?? [0,0,0,0,0,0]) ?>,
                    borderColor: '#1e40af', 
                    backgroundColor: 'rgba(30, 64, 175, 0.05)',
                    borderWidth: 3,
                    tension: 0.4,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: { grid: { color: '#e2e8f0' }, ticks: { color: '#475569' } },
                    x: { grid: { display: false }, ticks: { color: '#475569' } }
                }
            }
        });
    }
});
</script>
</body>
</html>