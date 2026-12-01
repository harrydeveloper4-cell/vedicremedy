@include('include.head')
@include('include.header')

<section class="selection-room prod-detail">
    <div class="container">
        @if(session()->get('selected_package_price') != "")
            <div id="package-alert" class="alert alert-info d-flex justify-content-between align-items-center">
                <div>
                    You selected the package:
                    <strong>{{ session('selected_package_name') }}</strong>
                    � Price: ${{ number_format(session('selected_package_price'), 2) }}
                </div>
                <a href="{{ route('remove.selected.package') }}" class="btn-close remove-package"
                    style="text-decoration:none; color:#000; font-size:20px;">&times;</a>
            </div>
        @endif

        <div class="row">
            <div class="col-md-3">
                <div class="ctgry-sec">
                    <a href="{{ route('tantriks') }}">
                        @php
                            if (\Illuminate\Support\Facades\File::exists(public_path('storage/' . $service->image))) {
                                $finalImage = asset('storage/' . $service->image);
                            } elseif (\Illuminate\Support\Facades\File::exists(public_path($service->image))) {
                                $finalImage = asset($service->image);
                            } else {
                                $finalImage = asset('images/logo.png');
                            }
                        @endphp
                        <span>
                            <img src="{{ $finalImage }}" alt="{{ $service->name }}">
                        </span>
                    </a>
                </div>
            </div>

            <div class="col-md-9">
                <div class="connect-btn">
                    <h3 class="grd-title">{{ $service->name }}</h3>
                    <h4>Specialize in a {{ $service->name }} ...</h4>
                    <p>{{ $service->description }}</p>

                    @if($service->slug == 'horoscope-remedy' && !empty($zodiacSign))
                        <p>You selected: <strong>{{ $zodiacSign }}</strong></p>

                    @endif

                    <form action="{{ route('cart.add') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="icon_image" value="{{ $finalImage }}">
                        <input type="hidden" name="service_id" value="{{ $service->id }}">
                        <input type="hidden" name="zodiac_sign" value="{{ $zodiacSign }}">



                        <div class="service-type" style="display:none;">
                            <input type="radio" id="private_meeting" name="service_type" value="private_meeting"
                                required checked>
                            <label for="private_meeting">Private Video Meeting</label>
                        </div>

                        <input type="hidden" id="current_service_id" value="{{ $service->id }}">
                        <input type="hidden" id="video_conference_data" name="video_conference_data"
                            value="{{ json_encode($video_conference) }}">
                        <input type="hidden" name="priceForVideo" id="priceForVideo">

                        <h4>Select Date:</h4>
                        <input type="text" id="datePicker" class="form-control dateSlot" placeholder="Select Date">


                        <h4>DOB:</h4>
                        <input type="text" id="dobPicker" name="dob" class="form-control" placeholder="Select DOB">

                        <h4 class="mt-3">Select Time Slot:</h4>
                        <h5 id="timezone-label" style="color: white;">Detecting your timezone...</h5>
                        <select id="timeSlots" class="form-control" required>
                            <option value="">Select Time</option>
                        </select>

                        @if($service->slug == 'palm-reading' || $service->slug == 'palm-reading-remedy')
                            <div class="image-upload-wrapper mt-4">
                                <h4 style="color: #d4a853;">Upload Palm Image (Required)</h4>
                                <p
                                    style="color: rgba(255,255,255,0.7); font-style: italic; font-size: 14px; margin-bottom: 10px;">
                                    <i class="fa fa-info-circle"></i> High-quality palm images are required for a precise
                                    Vedic analysis.
                                </p>

                                <label for="selectimage" class="upload-box"
                                    style="cursor: pointer; border: 2px dashed #bb831f; padding: 25px; text-align: center; border-radius: 12px; display: block; background: rgba(187, 131, 31, 0.08); transition: all 0.3s ease; margin-bottom: 20px;">
                                    <span class="upload-text"
                                        style="display: block; font-weight: 600; font-size: 18px; color: #fff; margin-bottom: 10px;">
                                        <i class="fa fa-camera"
                                            style="font-size: 24px; margin-top: 12px; display: block; color: #d4a853;"></i>
                                    </span>
                                    <span class="file-name"
                                        style="color: #d4a853; display: block; font-size: 13px; background: rgba(0,0,0,0.3); padding: 5px; border-radius: 4px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">No
                                        file chosen</span>
                                    <div class="image-preview-container mt-3" style="display: none;">
                                        <img id="palm-preview" src="#" alt="Palm Preview" style="max-width: 100%; max-height: 200px; border-radius: 8px; border: 1px solid #d4a853; padding: 5px;">
                                    </div>
                                </label>

                                <input type="file" name="service_image" id="selectimage" accept="image/*" required
                                    style="display: none;">
                            </div>
                        @endif

                        <!-- Hidden Inputs for Storing Selected Values -->
                        <input type="hidden" name="selected_date" id="selectedDate">
                        <input type="hidden" name="selected_time" id="selectedTime">
                        <input type="hidden" name="user_timezone" id="userTimezone">
                        <input type="hidden" name="selected_dob" id="selectedDOB">
                        <input type="hidden" name="admin_timezone" value="Asia/Kolkata">

                        @if(!session('selected_package_price'))
                            <div class="package visible">
                                <h4>Select Package</h4>
                                <select name="package_id" id="package_id" class="form-control" required>
                                    <option value="">-- Select a Package --</option>
                                    @if($service->price == 0)
                                        @foreach($freePackages as $package)
                                            <option value="{{ $package->id }}" data-price="{{ $package->price }}">
                                                {{ $package->name }} - ${{ number_format($package->price, 2) }}
                                                ({{ $package->duration }} mins)
                                            </option>
                                        @endforeach
                                    @else
                                        @foreach($packages as $package)
                                            <option value="{{ $package->id }}" data-price="{{ $package->price }}">
                                                {{ $package->name }} - ${{ number_format($package->price, 2) }}
                                                ({{ $package->duration }} mins)
                                            </option>
                                        @endforeach
                                    @endif
                                </select>
                                <input type="hidden" name="package_price" id="package_price">
                            </div>
                        @endif
                        <div class="add-to-cart">
                            @if($service->slug == 'palm-reading' || $service->slug == 'palm-reading-remedy')
                                <div class="palm-reading-notice mb-3" style="background: rgba(187, 131, 31, 0.1); border: 1px solid #d4a853; border-radius: 8px; padding: 12px; display: flex; align-items: center; gap: 10px;">
                                    <i class="fa fa-info-circle" style="color: #d4a853; font-size: 18px;"></i>
                                    <p style="color: #fff; font-size: 14px; margin-bottom: 0; margin-top: 0 !important;"><strong>Palm Image Required:</strong> High-quality palm images are necessary for accurate analysis.</p>
                                </div>
                            @endif
                            <h4>Location Access Required</h4>
                            <p> <em>Appointments require that users enable device location. Without location access,
                                    bookings cannot be processed.</em> </p>
                            <button type="submit" class="theme-btn1">Book Now</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

@include('include.footer')
@include('include.links')

<style>
    .alert-warning {
        margin-top: 10px;
        padding: 10px;
        border-radius: 4px;
        background-color: #fff3cd;
        border: 1px solid #ffeaa7;
        color: #856404;
    }

    .timezone-info {
        font-size: 0.9rem;
        color: #6c757d;
        margin-top: 5px;
    }

    .office-hours-info {
        font-size: 0.8rem;
        color: #17a2b8;
        margin-top: 5px;
        font-style: italic;
    }
</style>

<script>
    // Initialize AOS
    AOS.init({
        duration: 2000,
        once: true,
    });
</script>


<script>
    document.addEventListener("DOMContentLoaded", function () {

        flatpickr("#dobPicker", {
            dateFormat: "Y-m-d",
            maxDate: "today",        // ❌ Future date disable
            allowInput: false,
            yearSelectorType: "static",
            defaultDate: null
        });

    });
</script>

<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script>
    document.getElementById('package_id').addEventListener('change', function () {
        const selectedOption = this.options[this.selectedIndex];
        const price = selectedOption.getAttribute('data-price') || 0;

        document.getElementById('package_price').value = price;

        console.log('Selected package price:', price); // debug
    });
</script>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        const videoConferenceRadio = document.getElementById('video_conference');
        const privateMeetingRadio = document.getElementById('private_meeting');
        const timeSlotsDropdown = document.getElementById('timeSlots');
        const serviceId = document.getElementById("current_service_id").value;
        const videoConferenceData = JSON.parse(document.getElementById('video_conference_data').value);

        let userTimezone = "UTC"; // User's local timezone
        const adminTimezone = "Asia/Kolkata"; // Admin/Professional timezone (IST)

        // Date & Time Hidden Field Sync
        document.getElementById("datePicker").addEventListener("change", function () {
            document.getElementById("selectedDate").value = this.value;
        });

        document.getElementById("datePicker").addEventListener("change", function () {
            document.getElementById("selectedDOB").value = this.value;
        });



        document.getElementById("timeSlots").addEventListener("change", function () {
            const selectedOption = this.options[this.selectedIndex];
            if (selectedOption && selectedOption.value) {
                // Get the IST time from data attribute
                const istTime = selectedOption.getAttribute('data-ist-time');
                document.getElementById("selectedTime").value = istTime;
                console.log('User selected (display):', selectedOption.value);
                console.log('Storing in IST:', istTime);
            }
        });

        function resetDateTimeFields() {
            $("#datePicker").val('');
            $("#selectedDate").val('');
            $("#timeSlots").val('');
            $("#selectedTime").val('');
            $("#timeSlots").html('<option value="">Select Time</option>');
        }

        function formatTime(hours, minutes) {
            let period = hours >= 12 ? "PM" : "AM";
            hours = hours % 12 || 12;
            let minFormatted = minutes.toString().padStart(2, "0");
            return `${hours}:${minFormatted} ${period}`;
        }

        // Check if current time in user's timezone is past their local 10 PM
        function isUserLocalBookingClosed() {
            const now = new Date();
            const userParts = new Intl.DateTimeFormat('en-US', {
                timeZone: userTimezone,
                hour: 'numeric',
                minute: 'numeric',
                hour12: false
            }).formatToParts(now);

            let userHour = 0;
            let userMinute = 0;

            for (const part of userParts) {
                if (part.type === 'hour') userHour = parseInt(part.value);
                if (part.type === 'minute') userMinute = parseInt(part.value);
            }

            const userCurrentMinutes = userHour * 60 + userMinute;
            const closingTime = 22 * 60; // 10:00 PM

            return userCurrentMinutes >= closingTime;
        }

        // Get current date in user's timezone
        function getUserLocalDate() {
            const now = new Date();
            const userDateParts = new Intl.DateTimeFormat('en-CA', {
                timeZone: userTimezone,
                year: 'numeric',
                month: '2-digit',
                day: '2-digit'
            }).formatToParts(now);

            let partsObj = {};
            userDateParts.forEach(part => {
                if (part.type !== 'literal') {
                    partsObj[part.type] = part.value;
                }
            });

            return `${partsObj.year}-${partsObj.month}-${partsObj.day}`;
        }

        function updateTimeSlots(selectedDate) {
            timeSlotsDropdown.innerHTML = '<option value="">Select Time</option>';

            const userCurrentDate = getUserLocalDate();
            const isToday = selectedDate === userCurrentDate;

            // Check if booking is closed for today in user's timezone
            if (isToday && isUserLocalBookingClosed()) {
                const option = document.createElement("option");
                option.textContent = "Today booking is closed (Office hours: 8 AM - 10 PM in your timezone)";
                option.disabled = true;
                option.selected = true;
                timeSlotsDropdown.appendChild(option);
                return;
            }

            // Get current time in user's timezone
            const now = new Date();
            const userParts = new Intl.DateTimeFormat('en-US', {
                timeZone: userTimezone,
                hour: 'numeric',
                minute: 'numeric',
                hour12: false
            }).formatToParts(now);

            let userCurrentHour = 0;
            let userCurrentMinute = 0;

            for (const part of userParts) {
                if (part.type === 'hour') userCurrentHour = parseInt(part.value);
                if (part.type === 'minute') userCurrentMinute = parseInt(part.value);
            }

            const userCurrentMinutes = userCurrentHour * 60 + userCurrentMinute;

            // Generate slots in USER's timezone (8 AM - 10 PM in their time)
            let startTime = 8 * 60; // 8:00 AM in user's timezone
            const endTime = 22 * 60; // 10:00 PM in user's timezone
            const interval = 45;

            // If today in user's timezone, start from current time or next available slot
            if (isToday) {
                startTime = Math.max(8 * 60, Math.ceil(userCurrentMinutes / interval) * interval);
            }

            while (startTime < endTime) {
                const userHours = Math.floor(startTime / 60);
                const userMinutes = startTime % 60;

                // Create datetime in user's timezone
                const userDateTimeStr = `${selectedDate}T${userHours.toString().padStart(2, '0')}:${userMinutes.toString().padStart(2, '0')}:00`;

                // Parse as user's local time
                const userDateTime = new Date(userDateTimeStr);

                // Convert to IST for storage
                const istDateTimeStr = userDateTime.toLocaleString('en-CA', {
                    timeZone: adminTimezone,
                    year: 'numeric',
                    month: '2-digit',
                    day: '2-digit',
                    hour: '2-digit',
                    minute: '2-digit',
                    second: '2-digit',
                    hour12: false
                });

                // Calculate end time in user's timezone
                const endUserMinutes = (startTime + interval) % (24 * 60);
                const endUserHour = Math.floor(endUserMinutes / 60);
                const endUserMinute = endUserMinutes % 60;

                const startLabel = formatTime(userHours, userMinutes);
                const endLabel = formatTime(endUserHour, endUserMinute);

                const slotValue = `${selectedDate} ${userHours.toString().padStart(2, '0')}:${userMinutes.toString().padStart(2, '0')}`;

                const option = document.createElement("option");
                option.value = slotValue;
                option.textContent = `${startLabel} - ${endLabel}`;
                option.setAttribute('data-ist-time', istDateTimeStr); // Store IST time

                timeSlotsDropdown.appendChild(option);
                startTime += interval;
            }

            if (timeSlotsDropdown.options.length === 1) {
                const option = document.createElement("option");
                option.textContent = "No available time slots for today";
                option.disabled = true;
                timeSlotsDropdown.appendChild(option);
            }
        }

        function initDefaultFlatpickr() {
            const userToday = getUserLocalDate();
            const isTodayBookingClosed = isUserLocalBookingClosed();

            // Calculate minimum date based on user's local time
            let minDate = userToday;
            if (isTodayBookingClosed) {
                // If past 10 PM in user's timezone, start from tomorrow
                const tomorrow = new Date();
                tomorrow.setDate(tomorrow.getDate() + 1);
                minDate = tomorrow.toLocaleDateString('en-CA', { timeZone: userTimezone });
            }

            flatpickr("#datePicker", {
                dateFormat: "Y-m-d",
                minDate: minDate,
                maxDate: new Date().fp_incr(30),
                onChange: function (selectedDates, dateStr) {
                    document.getElementById("selectedDate").value = dateStr;
                    updateTimeSlots(dateStr);
                },
                onReady: function () {
                    if (isTodayBookingClosed) {
                        // Show message that today's booking is closed
                        const messageDiv = document.createElement('div');
                        messageDiv.className = 'alert alert-warning mt-2';
                        messageDiv.innerHTML = '<strong>Note:</strong> Today\'s booking is closed (Office hours: 8 AM - 10 PM in your timezone). Please select tomorrow or later.';
                        const existingMessage = document.querySelector('.alert-warning');
                        if (!existingMessage) {
                            document.getElementById('datePicker').parentNode.appendChild(messageDiv);
                        }
                    }
                }
            });
        }

        // Function to get timezone display name
        function getTimezoneDisplayName(timezone) {
            const timezoneNames = {
                'America/New_York': 'Eastern Time (ET)',
                'America/Chicago': 'Central Time (CT)',
                'America/Denver': 'Mountain Time (MT)',
                'America/Los_Angeles': 'Pacific Time (PT)',
                'America/Phoenix': 'Mountain Time (MT)',
                'America/Anchorage': 'Alaska Time (AKT)',
                'Pacific/Honolulu': 'Hawaii Time (HT)',
                'Europe/London': 'British Time (GMT/BST)',
                'Europe/Paris': 'Central European Time (CET)',
                'Asia/Kolkata': 'Indian Time Zone (IST)',
                'Asia/Dubai': 'Gulf Time (GST)',
                'Asia/Singapore': 'Singapore Time (SGT)',
                'Asia/Tokyo': 'Japan Time (JST)',
                'Australia/Sydney': 'Australian Eastern Time (AET)',
                'Asia/Karachi': 'Pakistan Time (PKT)',
                'UTC': 'Coordinated Universal Time (UTC)'
            };

            return timezoneNames[timezone] || timezone.replace(/_/g, ' ');
        }

        // Fetch user's timezone
        fetch("https://ipinfo.io/json")
            .then(response => response.json())
            .then(data => {
                userTimezone = data.timezone || "UTC";
                console.log("User Timezone:", userTimezone);
                console.log("Admin Timezone:", adminTimezone);
                console.log("Office Hours: 8 AM - 10 PM in user's timezone");

                // Update timezone label dynamically
                const timezoneLabelElement = document.querySelector('h5[style*="color: white"]');
                if (timezoneLabelElement) {
                    timezoneLabelElement.textContent = getTimezoneDisplayName(userTimezone);
                }

                initDefaultFlatpickr();
            })
            .catch(error => {
                console.error("Error fetching timezone:", error);
                userTimezone = "UTC";
                initDefaultFlatpickr();
            });

        let availableVideoSlots = [];

        // Handle video_conference selection
        $("#video_conference").click(function () {
            resetDateTimeFields();

            $.ajax({
                url: "{{ route('fetchConference') }}",
                type: "POST",
                data: {
                    _token: "{{ csrf_token() }}",
                    service_id: serviceId,
                    service_type: "video_conference"
                },
                success: function (response) {
                    if (response.available && response.slots) {
                        availableVideoSlots = response.slots;

                        // Convert IST dates to user's timezone for calendar
                        const availableDates = [...new Set(response.slots.map(slot => {
                            const istDateTime = new Date(slot.date + 'T' + slot.time + ':00+05:30');
                            return istDateTime.toLocaleDateString('en-CA', { timeZone: userTimezone });
                        }))];

                        flatpickr("#datePicker", {
                            dateFormat: "Y-m-d",
                            enable: availableDates,
                            onChange: function (selectedDates, dateStr) {
                                $("#selectedDate").val(dateStr);
                                updateVideoTimeSlots(dateStr);
                            }
                        });
                    }
                },
                error: function (xhr) {
                    console.error("Error:", xhr.responseJSON.message);
                    alert(xhr.responseJSON.message || "Failed to fetch slots.");
                }
            });
        });

        // Load video time slots from backend (convert IST to user timezone)
        function updateVideoTimeSlots(selectedDate) {
            $("#timeSlots").html('<option value="">Select Time</option>');

            // Find slots that fall on the selected date in user's timezone
            const matchedSlots = availableVideoSlots.filter(slot => {
                const istDateTime = new Date(slot.date + 'T' + slot.time + ':00+05:30');
                const userDate = istDateTime.toLocaleDateString('en-CA', { timeZone: userTimezone });
                return userDate === selectedDate;
            });

            if (matchedSlots.length === 0) {
                const option = document.createElement("option");
                option.textContent = "No available time slots.";
                option.disabled = true;
                $("#timeSlots").append(option);
                return;
            }

            matchedSlots.forEach(slot => {
                // Convert IST time to user's timezone
                const istDateTime = new Date(slot.date + 'T' + slot.time + ':00+05:30');

                const userHour = parseInt(istDateTime.toLocaleString('en-US', {
                    timeZone: userTimezone,
                    hour: 'numeric',
                    hour12: false
                }));
                const userMinute = parseInt(istDateTime.toLocaleString('en-US', {
                    timeZone: userTimezone,
                    minute: 'numeric'
                }));
                const userDateStr = istDateTime.toLocaleDateString('en-CA', { timeZone: userTimezone });

                const timeFormatted = formatTime(userHour, userMinute);

                const option = document.createElement("option");
                option.value = `${userDateStr} ${userHour.toString().padStart(2, '0')}:${userMinute.toString().padStart(2, '0')}`;
                option.textContent = `${timeFormatted} (${slot.description})`;
                option.setAttribute('data-ist-time', `${slot.date} ${slot.time}`);
                $("#timeSlots").append(option);
            });
        }

        // Handle private_meeting selection
        $("#private_meeting").click(function () {
            resetDateTimeFields();
            // Remove any existing warning message
            const existingWarning = document.querySelector('.alert-warning');
            if (existingWarning) {
                existingWarning.remove();
            }
            initDefaultFlatpickr();
        });
    });
</script>
<script>
    document.getElementById('selectimage').addEventListener('change', function () {
        const file = this.files[0];
        const fileName = file ? file.name : 'No file chosen';
        const previewImg = document.getElementById('palm-preview');
        const previewContainer = document.querySelector('.image-preview-container');
        
        document.querySelector('.file-name').textContent = fileName;
        document.querySelector('.upload-box').classList.add('active');

        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                previewImg.src = e.target.result;
                previewContainer.style.display = 'block';
            }
            reader.readAsDataURL(file);
        } else {
            previewContainer.style.display = 'none';
        }
    });
</script>