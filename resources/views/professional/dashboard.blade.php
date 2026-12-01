@include('professional-layout.header')
@include('professional-layout.topbar')
 

<section id="dashboard">

    <h2 class="grd-title mb-4">Professional Dashboard</h2>

    <div class="topcards">
        <div class="row">

            <!-- Total Services -->
            <div class="col-md-3">
                <div class="card">
                    <div class="card-content">
                        <div class="text">
                            <span class="title">Total Services</span>
                            <span class="value">12</span>
                        </div>
                        <div class="icon bg-primary">
                            <i class="fa-solid fa-concierge-bell"></i>
                        </div>
                    </div>
                    <div class="footer">
                        <span class="badge up">+5%</span>
                        <span class="text-muted">This Month</span>
                    </div>
                </div>
            </div>

            <!-- Assigned Bookings -->
            <div class="col-md-3">
                <div class="card">
                    <div class="card-content">
                        <div class="text">
                            <span class="title">Assigned Bookings</span>
                            <span class="value">{{ $assignedBookingCount }}</span>
                        </div>
                        
                        <div class="icon bg-success">
                            <i class="fa-solid fa-calendar-check"></i>
                        </div>
                    </div>
                    <div class="footer">
                        <span class="badge up">+10%</span>
                        <span class="text-muted">This Week</span>
                    </div>
                </div>
            </div>

            <!-- Recordings Uploaded -->
            <div class="col-md-3">
                <div class="card">
                    <div class="card-content">
                        <div class="text">
                            <span class="title">Recordings Uploaded</span>
                            <span class="value">30</span>
                        </div>
                        <div class="icon bg-warning">
                            <i class="fa-solid fa-upload"></i>
                        </div>
                    </div>
                    <div class="footer">
                        <span class="badge down">-2%</span>
                        <span class="text-muted">Compared to last week</span>
                    </div>
                </div>
            </div>

            <!-- Live Sessions Done -->
            <div class="col-md-3">
                <div class="card">
                    <div class="card-content">
                        <div class="text">
                            <span class="title">Live Sessions Done</span>
                            <span class="value">20</span>
                        </div>
                        <div class="icon bg-info">
                            <i class="fa-solid fa-video"></i>
                        </div>
                    </div>
                    <div class="footer">
                        <span class="badge up">+15%</span>
                        <span class="text-muted">This Month</span>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <!-- Optional Graph -->
    <div class="chartsec mt-4">
        <div class="chart-container">
            <h3 class="grd-title">Weekly Activity Overview</h3>
            <canvas id="professionalActivityChart"></canvas>
        </div>
    </div>

</section>


 
    

@include('professional-layout.footer')

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    new Chart(document.getElementById("professionalActivityChart"), {
        type: 'line',
        data: {
            labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
            datasets: [{
                label: 'Sessions',
                data: [3, 5, 2, 6, 4, 1, 7],
                borderColor: '#ffc107',
                backgroundColor: 'rgba(255,193,7,0.2)',
                fill: true,
                tension: 0.3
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
</script>


