@include('layouts.header')
@include('layouts.topbar')
 

 <section id="dashboard">

    <div class="topcards">
        <div class="row">
            <div>
                <div class="card">
                    <div class="card-content">
                        <div class="text">
                            <span class="title">Total Earnings</span>
                            <span class="value">${{ number_format($totalEarnings, 2) }}</span>
                        </div>
                        <div class="icon bg-tertiary">
                            <i class="fa-solid fa-dollar-sign"></i>
                        </div>
                    </div>
                    
                    <div class="footer">
                        <span class="badge up">⬆ 13%</span>
                        <span class="text-muted">Since last month</span>
                    </div>
                </div>
            </div>
            <div>
                <div class="card">
                    <div class="card-content">
                        <div class="text">
                            <span class="title">Total Bookings</span>
                            <span class="value">{{ $totalBookings }}</span>
                        </div>
                        <div class="icon bg-primary">
                            <i class="fa-solid fa-calendar-check"></i>
                        </div>
                    </div>
                    <div class="footer">
                        <span class="badge up">⬆ 30%</span>
                        <span class="text-muted">Since last month</span>
                    </div>
                    
                </div>
            </div>
            <div>
                <div class="card">
                    <div class="card-content">
                        <div class="text">
                            <span class="title">Upcoming Appointments</span>
                            <span class="value">{{ $upcomingAppointments }}</span>
                        </div>
                        <div class="icon bg-info">
                            <i class="fa-solid fa-clock"></i>
                        </div>
                    </div>
                    <div class="footer">
                        <span class="badge down">⬇ -5%</span>
                        <span class="text-muted">Next 7 days</span>
                    </div>
                </div>
                
            </div>
            <div>
                <div class="card">
                    <div class="card-content">
                        <div class="text">
                            <span class="title">Booking Acceptance Rate</span>
                            <span class="value">{{ $bookingAcceptanceRate }}%</span>
                        </div>
                        <div class="icon bg-warning">
                            <i class="fa-solid fa-briefcase"></i>
                        </div>
                    </div>
                    <div class="footer">
                        <span class="badge up">⬆ 10%</span>
                        <span class="text-muted">Since last month</span>
                    </div>
                </div>
                
            </div>
        </div>
    </div>
    

        
       <div class="chartsec">
        <div class="row">

            <div class="col-md-4">
                <div class="chart-container">
                    <h3 class="grd-title">Users Bookings Overview</h3>
                    <canvas id="radarChart"></canvas>
                </div>
            </div>

            <div class="col-md-4">
                <div class="chart-container">
                    <h3 class="grd-title">Monthly Revenue Report</h3>
                    <canvas id="barChart"></canvas>
                </div>
            </div>

            <div class="col-md-4">
                <div class="chart-container">
                    <h3 class="grd-title">Popular Services Breakdown</h3>
                    <canvas id="doughnutChart"></canvas>
                </div>
            </div>

        </div>


    </div>

       
  
 </section>

 
    

@include('layouts.footer')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
 // Dummy Data Generator Function
// Dummy Data Generator Function
function getRandomData(count, min, max) {
    let data = [];
    for (let i = 0; i < count; i++) {
        data.push(Math.floor(Math.random() * (max - min + 1) + min));
    }
    return data;
}
// Bookings Users 
document.addEventListener('DOMContentLoaded', function() {
    var radarChart = new Chart(document.getElementById("radarChart"), {
        type: 'radar',
        data: {
            labels: @json($dates), // Dynamic Dates from Backend
            datasets: [{
                label: 'User Bookings',
                data: @json($counts), // Dynamic Counts from Backend
                backgroundColor: 'rgba(225, 158, 29, 0.2)',
                borderColor: '#e19e1d',
                borderWidth: 2
            }]
        },
        options: {
            plugins: {
                legend: { labels: { color: '#fff' } } // White text
            },
            scales: {
                r: {
                    angleLines: { color: '#fff' },
                    grid: { color: '#fff' },
                    pointLabels: { color: '#fff' }
                }
            }
        }
    });
});



// Bar Chart - Monthly Revenue
new Chart(document.getElementById("barChart"), {
    type: 'bar',
    data: {
        labels: [
            'Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 
            'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'
        ],
        datasets: [{
            label: 'Revenue ($1000s)',
            data: [15, 25, 18, 30, 22, 28, 35, 40, 20, 27, 33, 29],
            backgroundColor: [
                '#e19e1d', '#cf8516', '#a6550b', '#a6550b', '#903e07',
                '#e19e1d', '#cf8516', '#a6550b', '#a6550b', '#903e07',
                '#e19e1d', '#cf8516'
            ]
        }]
    },
    options: {
        maintainAspectRatio: true,
        responsive: true,
        indexAxis: 'y',
        plugins: {
            legend: {
                labels: { color: '#fff' } // White text
            }
        },
        scales: {
            x: {
                title: {
                    display: true,
                    text: 'Revenue in $1000s',
                    color: '#fff'
                },
                ticks: { color: '#fff' },
                grid: { color: '#fff' }
            },
            y: {
                title: {
                    display: true,
                    text: 'Month',
                    color: '#fff'
                },
                ticks: { color: '#fff' },
                grid: { color: '#fff' }
            }
        }
    }
});

// Doughnut Chart - Service Popularity
document.addEventListener("DOMContentLoaded", function () {
        var ctx = document.getElementById("doughnutChart").getContext("2d");

        var serviceNames = @json($serviceNames);
        var serviceCounts = @json($serviceCounts);

        new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: serviceNames,
                datasets: [{
                    data: serviceCounts,
                    backgroundColor: ['#e19e1d', '#cf8516', '#a6550b', '#903e07']
                }]
            },
            options: {
                plugins: {
                    legend: {
                        labels: { color: '#fff' }
                    }
                }
            }
        });
    });

</script>