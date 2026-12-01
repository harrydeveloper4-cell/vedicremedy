@include('user-layout.header')
@include('user-layout.topbar')
 

<section class="contact-sec profile">
    <div class="container">
        <div class="row">
            <div class="admin-profile">
                <h2 class="grd-title">Booking List</h2>
               
                    
                <div class="overflow-x-auto mt-4 text-nowrap">
                    <table class="custom-table">
                        <thead>
                            <tr>
                                <th>Service</th>
                                <th>Service Type</th>
                                <th>Time Slot</th>
                                <th>Date</th>
                                <th>Professional Name</th>
                                <th>Professional Email</th>
                                <th>Status</th>
                                <th>Meeting Link</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($bookings as $assign)
                            <tr>
                                @php
                                    $utcTime = $assign->booking->time_slot ?? null;

                                    $localTime = $utcTime
                                        ? \Carbon\Carbon::parse($utcTime, 'UTC')->setTimezone($timezone)->format('Y-m-d h:i A')
                                        : 'N/A';
                                @endphp
                                <td>{{ $assign->booking->service->name ?? 'N/A' }}</td>
                                <td>{{ $assign->booking->service_type ?? 'N/A' }}</td>
                                <td class="tooltip">
                                     {{ $utcTime ?? 'N/A' }}
                                    <span class="tooltiptext">{{ $localTime }}  {{$timezone}}</span>
                                </td>
                                <td>{{ $assign->booking->date ?? 'N/A' }}</td>
                                <td>{{ $assign->professional->first_name ?? 'N/A' }}</td>
                                <td>{{ $assign->professional->email ?? 'N/A' }}</td>
                                <td>
                                    @if($assign->status === 'accepted')
                                        <span class="text-success fw-bold accepted">✔ Accepted</span>
                                    @elseif($assign->status === 'rejected')
                                        <span class="text-danger fw-bold rejected">✖ Rejected</span>
                                    @else
                                        <span class="text-warning fw-bold">⏳ Pending</span>
                                    @endif
                                </td>
                                
                                <td>
                                    @if($assign->status === 'accepted' && $assign->meeting_link)
                                        <a href="{{ route('user.booking.meet', ['id' => $assign->id]) }}" class="accept fw-bold text-success">
                                            Join Meeting
                                        </a>
                                    @else
                                        <span class="text-muted">No Meeting Link Available</span>
                                    @endif
                                </td>
                         


                                {{--
                                <td>
                                    @php
                                        $currentTime = \Carbon\Carbon::now();
                                        $meetingTime = \Carbon\Carbon::parse($assign->booking->time_slot);
                                        $meetingEndTime = $meetingTime->copy()->addMinutes(15); // Meeting ke 15 min baad expire hoga
                                
                                        $timeRemaining = $currentTime->diffInSeconds($meetingTime, false);
                                        $timeUntilEnd = $currentTime->diffInSeconds($meetingEndTime, false);
                                
                                        $meetingExpired = $currentTime->greaterThanOrEqualTo($meetingEndTime);
                                    @endphp
                                
                                    @if($assign->status === 'accepted' && $assign->meeting_link)
                                        
                                        @if($meetingExpired)
                                            <span class="text-danger fw-bold reject">Meeting Expired</span>
                                        @else
                                            <span id="countdown-{{ $assign->id }}" class="text-warning fw-bold"></span>
                                            <script>
                                                var meetingStart{{ $assign->id }} = new Date("{{ $meetingTime->format('Y-m-d H:i:s') }}").getTime();
                                                var meetingEnd{{ $assign->id }} = new Date("{{ $meetingEndTime->format('Y-m-d H:i:s') }}").getTime();
                                            
                                                function formatTime(num) {
                                                    return num < 10 ? "0" + num : num; // Leading zero for single digits
                                                }
                                            
                                                function updateCountdown{{ $assign->id }}() {
                                                    var now = new Date().getTime();
                                                    var timeToStart = meetingStart{{ $assign->id }} - now;
                                                    var timeToEnd = meetingEnd{{ $assign->id }} - now;
                                            
                                                    if (timeToStart > 0) {
                                                        // Meeting start hone me kitna time bacha hai
                                                        var days = Math.floor(timeToStart / (1000 * 60 * 60 * 24));
                                                        var hours = Math.floor((timeToStart % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                                                        var minutes = Math.floor((timeToStart % (1000 * 60 * 60)) / (1000 * 60));
                                                        var seconds = Math.floor((timeToStart % (1000 * 60)) / 1000);
                                            
                                                        document.getElementById("countdown-{{ $assign->id }}").innerHTML = 
                                                            `⏳ Meeting Starts in: ${days} days, ${formatTime(hours)} hours, ${formatTime(minutes)} minutes, ${formatTime(seconds)} seconds`;
                                            
                                                    } else if (timeToEnd > 0) {
                                                        // Meeting chal rahi hai, ab 15 min ka countdown chalu
                                                        document.getElementById("countdown-{{ $assign->id }}").innerHTML = 
                                                            `<a href="{{ route('user.booking.meet', ['id' => $assign->id]) }}" class="accept">Join Meeting</a>`;
                                            
                                                        var remainingMinutes = Math.floor((timeToEnd % (1000 * 60 * 60)) / (1000 * 60));
                                                        var remainingSeconds = Math.floor((timeToEnd % (1000 * 60)) / 1000);
                                                        document.getElementById("countdown-{{ $assign->id }}").innerHTML += 
                                                            `⏳ Meeting Ends in: ${formatTime(remainingMinutes)}m ${formatTime(remainingSeconds)}s`;
                                            
                                                    } else {
                                                        // Meeting end ho gayi
                                                        clearInterval(countdown{{ $assign->id }});
                                                        document.getElementById("countdown-{{ $assign->id }}").innerHTML = 
                                                            `<span class="text-danger fw-bold reject">Meeting Expired</span>`;
                                                    }
                                                }
                                            
                                                var countdown{{ $assign->id }} = setInterval(updateCountdown{{ $assign->id }}, 1000);
                                                updateCountdown{{ $assign->id }}();
                                            </script>
                                            
                                        @endif
                                
                                    @else
                                        <span class="text-muted">Not Available</span>
                                    @endif
                                </td>
                                --}}
                                
                                
                                
                                
                                
                                
                                
                            </tr>
                            @endforeach
                        
                            @if($bookings->isEmpty())
                            <tr>
                                <td colspan="8" class="text-center">No bookings found.</td>
                            </tr>
                            @endif
                        </tbody>

                    </table>
                    
                        
                </div>
            </div>
        </div>
    </div>
</section>

 
    

@include('user-layout.footer')