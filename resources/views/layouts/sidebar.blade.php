<div class="flex flex-col items-center h-full overflow-x-hidden bg-[#471E00] text-white">
    <a class="flex items-center w-full px-3 mt-3" href="#">
        <svg class="w-8 h-8 fill-current" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
            <path
                d="M11 17a1 1 0 001.447.894l4-2A1 1 0 0017 15V9.236a1 1 0 00-1.447-.894l-4 2a1 1 0 00-.553.894V17zM15.211 6.276a1 1 0 000-1.788l-4.764-2.382a1 1 0 00-.894 0L4.789 4.488a1 1 0 000 1.788l4.764 2.382a1 1 0 00.894 0l4.764-2.382zM4.447 8.342A1 1 0 003 9.236V15a1 1 0 00.553.894l4 2A1 1 0 009 17v-5.764a1 1 0 00-.553-.894l-4-2z" />
        </svg>
        <span class="ml-2 text-sm font-bold">Vedic</span>
    </a>

    <div class="w-full px-2">
        <div class="flex flex-col items-center w-full mt-3 border-t border-white">
            <!-- Dashboard -->
            <a class="flex items-center w-full h-12 px-3 mt-2 rounded hover:bg-[#5a2600] hover:text-white"
                href="{{ route('admin.dashboard') }}">
                <svg class="w-6 h-6 stroke-current" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                </svg>
                <span class="ml-2 text-sm font-medium">Dashboard</span>
            </a>
            <!-- Home -->
            <a class="flex items-center w-full h-12 px-3 mt-2 rounded hover:bg-[#5A2600] hover:text-white" href="https://vedicremedy.net">
			<svg class="w-6 h-6 stroke-current" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
				<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3a9 9 0 100 18 9 9 0 000-18z"></path>
				<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.6 9h16.8M3.6 15h16.8M12 3c2.5 3 2.5 15 0 18M12 3c-2.5 3-2.5 15 0 18"></path>
			</svg>
			<span class="ml-2 text-sm font-medium">Go to Website</span>
		</a>
            <!-- Search -->
            <a class="flex items-center w-full h-12 px-3 mt-2 rounded hover:bg-[#5a2600] hover:text-white" href="#">
                <svg class="w-6 h-6 stroke-current" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
                <span class="ml-2 text-sm font-medium">Search</span>
            </a>
            <!-- Recordings -->
            <a class="flex items-center w-full h-12 px-3 mt-2 rounded hover:bg-[#5a2600] hover:text-white"
                href="{{route('admin.recordings.list')}}">
                <svg class="w-6 h-6 stroke-current" fill="none" stroke="currentColor" stroke-width="2"
                    viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 7h10a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2V9a2 2 0 012-2z">
                    </path>
                </svg>

                <span class="ml-2 text-sm font-medium">Recordings</span>
            </a>

            <!-- Profile -->
            <a href="{{ route('admin.profile') }}"
                class="flex items-center w-full h-12 px-3 mt-2 rounded hover:bg-[#5a2600] hover:text-white text-white">
                <svg class="w-6 h-6 stroke-current" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0zm6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span class="ml-2 text-sm font-medium">Profile</span>
            </a>

            <!-- Professional Account List with Dropdown -->
            <div class="flex flex-col items-center w-full mt-2">
                <div class="w-full">
                    <a id="professionalToggle"
                        class="flex items-center w-full h-12 px-3 mt-2 rounded cursor-pointer hover:bg-[#5a2600] hover:text-white">
                        <svg class="w-6 h-6 stroke-current" xmlns="http://www.w3.org/2000/svg" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M8 16h8m-4 0v4M3 3h18M3 6h18M3 9h18M3 12h18M3 15h18M3 18h18" />
                        </svg>
                        <span class="ml-2 text-sm font-medium">Professional Account</span>
                        <svg id="professionalDropdownIcon"
                            class="icon-hide w-4 h-4 ml-auto transition-transform duration-300"
                            xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </a>

                    <!-- Dropdown items -->
                    <div id="professionalDropdown" class="mt-1 ml-6 sidebar-drop space-y-2 hidden">
                        <a href="{{route('admin.professional-account.list')}}"
                            class="block px-3 py-2 text-sm rounded hover:bg-[#5a2600] hover:text-white">List</a>
                        <a href="{{route('admin.professional-account.create')}}"
                            class="block px-3 py-2 text-sm rounded hover:bg-[#5a2600] hover:text-white">Create</a>
                        <a href="{{route('admin.professional-applications')}}"
                            class="block px-3 py-2 text-sm rounded hover:bg-[#5a2600] hover:text-white">Pending
                            Requests</a>
                    </div>
                </div>
            </div>

            <!-- Live Session with Dropdown -->
            <div class="flex flex-col items-center w-full mt-2">
                <div class="w-full">
                    <a id="liveSessionToggle"
                        class="flex items-center w-full h-12 px-3 mt-2 rounded cursor-pointer hover:bg-[#5a2600] hover:text-white">
                        <svg class="w-6 h-6 stroke-current" xmlns="http://www.w3.org/2000/svg" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M5 3l14 9-14 9V3z" />
                        </svg>
                        <span class="ml-2 text-sm font-medium">Live Session</span>
                        <svg id="liveSessionDropdownIcon"
                            class="icon-hide w-4 h-4 ml-auto transition-transform duration-300"
                            xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </a>

                    <!-- Dropdown items -->
                    <div id="liveSessionDropdown" class="sidebar-drop mt-1 ml-6 space-y-2 hidden">
                        <a href="{{route('admin.live-session.list')}}"
                            class="block px-3 py-2 text-sm rounded hover:bg-[#5a2600] hover:text-white">List</a>
                        <a href="{{route('admin.live-session.create')}}"
                            class="block px-3 py-2 text-sm rounded hover:bg-[#5a2600] hover:text-white">Create</a>
                    </div>
                </div>
            </div>
            <!-- Video Conference Dropdown -->
            <div class="flex flex-col items-center w-full mt-2">
                <div class="w-full">
                    <a id="videoConferenceToggle"
                        class="flex items-center w-full h-12 px-3 mt-2 rounded cursor-pointer hover:bg-[#5a2600] hover:text-white">
                        <svg class="w-6 h-6 stroke-current" xmlns="http://www.w3.org/2000/svg" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M4 16V8a2 2 0 012-2h4l2 2h4a2 2 0 012 2v8a2 2 0 01-2 2H6a2 2 0 01-2-2z" />
                        </svg>
                        <span class="ml-2 text-sm font-medium">Video Conference</span>
                        <svg id="videoConferenceDropdownIcon"
                            class="icon-hide w-4 h-4 ml-auto transition-transform duration-300"
                            xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </a>

                    <!-- Dropdown items -->
                    <div id="videoConferenceDropdown" class="sidebar-drop mt-1 ml-6 space-y-2 hidden">
                        <a href="{{route('admin.video-conference.list')}}"
                            class="block px-3 py-2 text-sm rounded hover:bg-[#5a2600] hover:text-white">List</a>
                        <a href="{{route('admin.video-conference.create')}}"
                            class="block px-3 py-2 text-sm rounded hover:bg-[#5a2600] hover:text-white">Create</a>
                    </div>
                </div>
            </div>


        </div>
        <!-- Newsletter Subscribers -->
        <a href="{{route('admin.newsletter.list')}}"
            class="flex items-center w-full h-12 px-3 mt-2 rounded hover:bg-[#5a2600] hover:text-white">
            <svg class="w-6 h-6 stroke-current" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 6h14a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2V8a2 2 0 012-2z" />
            </svg>
            <span class="ml-2 text-sm font-medium">Newsletter Subscribers</span>
        </a>
        <!-- Contact Inquiries -->
        <a href="{{route('admin.contact.list')}}"
            class="flex items-center w-full h-12 px-3 mt-2 rounded hover:bg-[#5a2600] hover:text-white">
            <svg class="w-6 h-6 stroke-current" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M8 10h.01M12 10h.01M16 10h.01M21 12c0 1.38-4.03 2.5-9 2.5S3 13.38 3 12m18 0a9 9 0 10-18 0" />
            </svg>
            <span class="ml-2 text-sm font-medium">Contact Inquiries</span>
        </a>

        <!-- Packages List with Dropdown -->
        <div class="flex flex-col items-center w-full mt-2">
            <div class="w-full">
                <a id="packagesToggle"
                    class="flex items-center w-full h-12 px-3 mt-2 rounded cursor-pointer hover:bg-[#5a2600] hover:text-white">
                    <svg class="w-6 h-6 stroke-current" xmlns="http://www.w3.org/2000/svg" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                    </svg>
                    <span class="ml-2 text-sm font-medium">Packages</span>
                    <svg id="packagesDropdownIcon" class="icon-hide w-4 h-4 ml-auto transition-transform duration-300"
                        xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </a>

                <!-- Dropdown items -->
                <div id="packagesDropdown" class="mt-1 ml-6 sidebar-drop space-y-2 hidden">
                    <a href="{{ route('admin.packages.list') }}"
                        class="block px-3 py-2 text-sm rounded hover:bg-[#5a2600] hover:text-white">List</a>
                    <a href="{{ route('admin.packages.create') }}"
                        class="block px-3 py-2 text-sm rounded hover:bg-[#5a2600] hover:text-white">Create</a>
                </div>
            </div>
        </div>


        <!-- Booking Session Inquiries -->
        @php $newBookingsCount = \App\Models\Booking::where('status', 'pending')->count(); @endphp
        <a href="{{route('admin.booking.list')}}"
            class="flex items-center w-full h-12 px-3 mt-2 rounded hover:bg-[#5a2600] hover:text-white">
            <svg class="w-6 h-6 stroke-current" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M3 10h11m4 0h3m-7-7l-4 4h11l-4-4M3 14h11m4 0h3m-7 7l-4-4h11l-4 4" />
            </svg>
            <span class="ml-2 text-sm font-medium">Booking Session Inquiries</span>
            @if($newBookingsCount > 0)
                <span class="ml-2 px-2 py-1 text-xs font-bold text-white bg-red-500 rounded-full">
                    {{ $newBookingsCount }} New
                </span>
            @endif
        </a>

        <!-- Refund Requests -->
        @php $pendingRefundsCount = \App\Models\RefundRequest::where('status', 'pending')->count(); @endphp
        <a href="{{route('admin.refund-requests.list')}}"
            class="flex items-center w-full h-12 px-3 mt-2 rounded hover:bg-[#5a2600] hover:text-white">
            <svg class="w-6 h-6 stroke-current" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <span class="ml-2 text-sm font-medium">Refund Requests</span>
            @if($pendingRefundsCount > 0)
                <span class="ml-2 px-2 py-1 text-xs font-bold text-white bg-red-500 rounded-full">
                    {{ $pendingRefundsCount }} New
                </span>
            @endif
        </a>
        <!-- Calendar Dropdown Button -->
        <div class="w-full">
            <!-- Calendar Dropdown Button -->
            <a id="calendarToggle"
                class="flex items-center w-full h-12 px-3 mt-2 rounded cursor-pointer hover:bg-[#5a2600] hover:text-white">
                <svg class="w-6 h-6 stroke-current" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M8 7V3m8 4V3m-9 4h10M4 10h16M4 21h16M4 10V8a2 2 0 012-2h12a2 2 0 012 2v2m-14 4h4m4 0h4m-12 4h4m4 0h4" />
                </svg>
                <span class="ml-2 text-sm font-medium">Calendar</span>
                <svg id="calendarDropdownIcon" class="icon-hide w-4 h-4 ml-auto transition-transform duration-300"
                    xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                </svg>
            </a>

            <!-- Dropdown Menu -->
            <div id="calendarDropdown" class="sidebar-drop mt-1 ml-6 space-y-2 hidden">
                <a href="{{ route('admin.calender.service', 'numerology') }}"
                    class="block px-3 py-2 text-sm rounded hover:bg-[#5a2600] hover:text-white">Numerology Remedy
                    Calendar</a>
                <a href="{{ route('admin.calender.service', 'tantrik') }}"
                    class="block px-3 py-2 text-sm rounded hover:bg-[#5a2600] hover:text-white">Tantrik Remedy
                    Calendar</a>
                <a href="{{ route('admin.calender.service', 'face-reading') }}"
                    class="block px-3 py-2 text-sm rounded hover:bg-[#5a2600] hover:text-white">Face Reading Remedy
                    Calendar</a>
                <a href="{{ route('admin.calender.service', 'palm-reading') }}"
                    class="block px-3 py-2 text-sm rounded hover:bg-[#5a2600] hover:text-white">Palm Reading Remedy
                    Calendar</a>
                <a href="{{ route('admin.calender.service', 'horoscope') }}"
                    class="block px-3 py-2 text-sm rounded hover:bg-[#5a2600] hover:text-white">Horoscope Remedy
                    Calendar</a>
            </div>


        </div>

        <!-- Registered Users -->
        <a href="{{route('admin.users.list')}}"
            class="flex items-center w-full h-12 px-3 mt-2 rounded hover:bg-[#5a2600] hover:text-white">
            <svg class="w-6 h-6 stroke-current" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M17 20h5v-2a4 4 0 00-4-4h-1m-6 6H3v-2a4 4 0 014-4h1m3-6a4 4 0 11-8 0 4 4 0 018 0zm9 4a4 4 0 11-8 0 4 4 0 018 0z" />
            </svg>
            <span class="ml-2 text-sm font-medium">Registered Users</span>
        </a>


        <div class="flex flex-col items-center w-full mt-2 border-t border-white">
            <form method="POST" action="{{ route('admin.logout') }}" class="w-full">
                @csrf
                <button type="submit"
                    class="flex items-center w-full h-12 px-3 mt-2 rounded hover:bg-[#5a2600] hover:text-white text-white">
                    <svg class="w-6 h-6 stroke-current" xmlns="http://www.w3.org/2000/svg" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1m-6-1V7m0 12a2 2 0 01-2-2V7a2 2 0 012-2h6a2 2 0 012 2v4" />
                    </svg>
                    <span class="ml-2 text-sm font-medium logout">Logout</span>
                </button>
            </form>
        </div>
    </div>

    <a class="flex items-center justify-left w-full h-16 mt-auto bg-[#5a2600] hover:text-white pl-4"
        href="{{ route('admin.profile') }}">
        <svg class="w-6 h-6 stroke-current" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
            stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0zm6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
        </svg>
        <span class="ml-2 text-sm font-medium">Account</span>
    </a>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        let toggleButton = document.getElementById("productToggle");
        let dropdownMenu = document.getElementById("productDropdown");
        let dropdownIcon = document.getElementById("dropdownIcon");

        toggleButton.addEventListener("click", function () {
            if (dropdownMenu.classList.contains("hidden")) {
                dropdownMenu.classList.remove("hidden");
                dropdownIcon.classList.add("rotate-180");
            } else {
                dropdownMenu.classList.add("hidden");
                dropdownIcon.classList.remove("rotate-180");
            }
        });
    });
</script>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        let professionalToggle = document.getElementById("professionalToggle");
        let professionalDropdown = document.getElementById("professionalDropdown");
        let professionalDropdownIcon = document.getElementById("professionalDropdownIcon");

        professionalToggle.addEventListener("click", function () {
            if (professionalDropdown.classList.contains("hidden")) {
                professionalDropdown.classList.remove("hidden");
                professionalDropdownIcon.classList.add("rotate-180");
            } else {
                professionalDropdown.classList.add("hidden");
                professionalDropdownIcon.classList.remove("rotate-180");
            }
        });
    });
</script>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        let packagesToggle = document.getElementById("packagesToggle");
        let packagesDropdown = document.getElementById("packagesDropdown");
        let packagesDropdownIcon = document.getElementById("packagesDropdownIcon");

        packagesToggle.addEventListener("click", function () {
            if (packagesDropdown.classList.contains("hidden")) {
                packagesDropdown.classList.remove("hidden");
                packagesDropdownIcon.classList.add("rotate-180");
            } else {
                packagesDropdown.classList.add("hidden");
                packagesDropdownIcon.classList.remove("rotate-180");
            }
        });
    });
</script>


<script>
    document.addEventListener("DOMContentLoaded", function () {
        let liveSessionToggle = document.getElementById("liveSessionToggle");
        let liveSessionDropdown = document.getElementById("liveSessionDropdown");
        let liveSessionDropdownIcon = document.getElementById("liveSessionDropdownIcon");

        liveSessionToggle.addEventListener("click", function () {
            if (liveSessionDropdown.classList.contains("hidden")) {
                liveSessionDropdown.classList.remove("hidden");
                liveSessionDropdownIcon.classList.add("rotate-180");
            } else {
                liveSessionDropdown.classList.add("hidden");
                liveSessionDropdownIcon.classList.remove("rotate-180");
            }
        });
    });
</script>
<script>
    document.addEventListener("DOMContentLoaded", function () {
        let calendarToggle = document.getElementById("calendarToggle");
        let calendarDropdown = document.getElementById("calendarDropdown");
        let calendarDropdownIcon = document.getElementById("calendarDropdownIcon");

        calendarToggle.addEventListener("click", function () {
            if (calendarDropdown.classList.contains("hidden")) {
                calendarDropdown.classList.remove("hidden");
                calendarDropdownIcon.classList.add("rotate-180");
            } else {
                calendarDropdown.classList.add("hidden");
                calendarDropdownIcon.classList.remove("rotate-180");
            }
        });
    });
</script>

<script>
    document.getElementById('videoConferenceToggle').addEventListener('click', function () {
        let dropdown = document.getElementById('videoConferenceDropdown');
        let icon = document.getElementById('videoConferenceDropdownIcon');
        dropdown.classList.toggle('hidden');
        icon.classList.toggle('rotate-180');
    });
</script>