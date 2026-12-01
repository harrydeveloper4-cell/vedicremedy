@include('user-layout.header')
@include('user-layout.topbar')
 
<section id="dashboard">

    <div class="topcards">
        <div class="row">

            <!-- Total Orders -->
            <div class="col-md-3">
                <div class="card">
                    <div class="card-content">
                        <div class="text">
                            <span class="title">Total Orders</span>
                            <span class="value">{{ $totalBookings }}</span>
                        </div>
                        <div class="icon bg-primary">
                            <i class="fa-solid fa-box"></i>
                        </div>
                    </div>
                    <div class="footer">
                        <span class="badge up">⬆ 12%</span>
                        <span class="text-muted">Since last week</span>
                    </div>
                </div>
            </div>

            <!-- Live Sessions -->
            <div class="col-md-3">
                <div class="card">
                    <div class="card-content">
                        <div class="text">
                            <span class="title">Users Live Sessions</span>
                            <span class="value">{{ $liveSessionsCount }}</span>
                        </div>
                        <div class="icon bg-success">
                            <i class="fa-solid fa-video"></i>
                        </div>
                    </div>
                    <div class="footer">
                        <span class="badge up">⬆ 8%</span>
                        <span class="text-muted">In last 24h</span>
                    </div>
                </div>
            </div>

            <!-- Recordings -->
            <div class="col-md-3">
                <div class="card">
                    <div class="card-content">
                        <div class="text">
                            <span class="title">Recordings</span>
                            <span class="value">{{ $recordingCount }}</span>
                        </div>
                        <div class="icon bg-warning">
                            <i class="fa-solid fa-film"></i>
                        </div>
                    </div>
                    <div class="footer">
                        <span class="badge down">⬇ 3%</span>
                        <span class="text-muted">Stored This Month</span>
                    </div>
                </div>
            </div>

            <!-- USA Time -->
            <div class="col-md-3">
                <div class="card">
                    <div class="card-content">
                        <div class="text">
                            <span class="title">USA Current Time</span>
                            <span class="value" id="usaTime">--:--</span>
                        </div>
                        <div class="icon bg-info">
                            <i class="fa-solid fa-clock"></i>
                        </div>
                    </div>
                    <div class="footer">
                        <span class="text-muted">America/New_York</span>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <!-- Charts Section -->
    {{-- <div class="chartsec mt-4">
        <div class="row">

         

            <!-- Monthly Orders Bar -->
            <div class="col-md-8 user-order">
                <div class="chart-container">
                    <h3 class="grd-title">Orders Per Month</h3>
                    <canvas id="barChart"></canvas>
                </div>
            </div>

            <!-- Session Type Doughnut -->
            <div class="col-md-4">
                <div class="chart-container">
                    <h3 class="grd-title">Session Type Share</h3>
                    <canvas id="doughnutChart"></canvas>
                </div>
            </div>

        </div>
    </div> --}}

</section>

 

 
    

@include('user-layout.footer')

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// USA Time Clock
function updateUSATime() {
    const usaTime = new Date().toLocaleTimeString("en-US", {
        timeZone: "America/New_York",
        hour: "2-digit",
        minute: "2-digit",
        second: "2-digit"
    });
    document.getElementById("usaTime").textContent = usaTime;
}
setInterval(updateUSATime, 1000);
updateUSATime();

// Bar Chart (Static Monthly Orders)
const ordersData = @json($ordersData);

    new Chart(document.getElementById("barChart"), {
        type: 'bar',
        data: {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
            datasets: [{
                label: 'Orders',
                data: ordersData,
                backgroundColor: '#ffc107'
            }]
        },
        options: {
            plugins: {
                legend: { labels: { color: '#fff' } }
            },
            scales: {
                x: { ticks: { color: '#fff' }, grid: { color: '#444' }},
                y: { ticks: { color: '#fff' }, grid: { color: '#444' }}
            }
        }
    });

// Doughnut Chart (Static Session Types)
const doughnutData = @json([$liveSessionsCount, $recordingCount, $missedSessions]);

new Chart(document.getElementById("doughnutChart"), {
    type: 'doughnut',
    data: {
        labels: ['Live Sessions', 'Recorded', 'Missed'],
        datasets: [{
            data: doughnutData,
            backgroundColor: ['#e19e1d', '#cf8516', '#a6550b']
        }]
    },
    options: {
        plugins: {
            legend: { labels: { color: '#fff' } }
        }
    }
});
</script>


