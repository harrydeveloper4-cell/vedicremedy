@include('layouts.header')
@include('layouts.topbar')

<div class="container mx-auto mt-5 p-5 shadow rounded">
    <h2 class="grd-title">{{ ucfirst(str_replace('-', ' ', $service)) }} Bookings Calendar</h2>
    <div id="calendar"></div>
</div>

@include('layouts.footer')

<script>
    document.addEventListener('DOMContentLoaded', function() {
        var calendarEl = document.getElementById('calendar');
    
        var calendar = new FullCalendar.Calendar(calendarEl, {
            initialView: 'dayGridMonth',
            events: @json($events), // Laravel se events JSON me convert ho rahe hain
            eventTimeFormat: { hour: '2-digit', minute: '2-digit', meridiem: 'short' },
            eventClick: function(info) {
                alert("Booking Status: " + info.event.title);
            }
        });
    
        calendar.render();
    });
    </script>
    
