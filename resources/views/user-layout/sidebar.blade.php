<div class="flex flex-col items-center h-full overflow-hidden bg-[#471E00] text-white rounded">
	<a class="flex items-center w-full px-3 mt-3" href="{{route('home')}}">
		<svg class="w-8 h-8 fill-current" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
			<path d="M11 17a1 1 0 001.447.894l4-2A1 1 0 0017 15V9.236a1 1 0 00-1.447-.894l-4 2a1 1 0 00-.553.894V17zM15.211 6.276a1 1 0 000-1.788l-4.764-2.382a1 1 0 00-.894 0L4.789 4.488a1 1 0 000 1.788l4.764 2.382a1 1 0 00.894 0l4.764-2.382zM4.447 8.342A1 1 0 003 9.236V15a1 1 0 00.553.894l4 2A1 1 0 009 17v-5.764a1 1 0 00-.553-.894l-4-2z" />
		</svg>
		<span class="ml-2 text-sm font-bold">Vedic</span>
	</a>
	
	<div class="w-full px-2">
		<div class="flex flex-col items-center w-full mt-3 border-t border-white">
				<!-- Dashboard -->
		<a class="flex items-center w-full h-12 px-3 mt-2 rounded hover:bg-[#5a2600] hover:text-white" href="{{ route('home') }}">
			<svg class="w-6 h-6 stroke-current" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
				<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
					d="M12 3a9 9 0 100 18 9 9 0 000-18z" />
				<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
					d="M3.6 9h16.8M3.6 15h16.8M12 3c2.5 3 2.5 15 0 18M12 3c-2.5 3-2.5 15 0 18" />
			</svg>
			<span class="ml-2 text-sm font-medium">Go to Website</span>
		</a>

			<!-- Dashboard -->
			<a class="flex items-center w-full h-12 px-3 mt-2 rounded hover:bg-[#5a2600] hover:text-white" href="{{ route('user.dashboard') }}">
				<svg class="w-6 h-6 stroke-current" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
					<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
				</svg>
				<span class="ml-2 text-sm font-medium">Dashboard</span>
			</a>
		
		
		
		
			<!-- Recordings -->
			<a class="flex items-center w-full h-12 px-3 mt-2 rounded hover:bg-[#5a2600] hover:text-white" href="{{route('user.recordings.list')}}">
				<svg class="w-6 h-6 stroke-current" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"
     xmlns="http://www.w3.org/2000/svg">
    <path stroke-linecap="round" stroke-linejoin="round"
          d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 7h10a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2V9a2 2 0 012-2z">
    </path>
</svg>

				<span class="ml-2 text-sm font-medium">Recordings</span>
			</a>
		
			<!-- Profile -->
			<a href="{{ route('user.profile') }}" class="flex items-center w-full h-12 px-3 mt-2 rounded hover:bg-[#5a2600] hover:text-white text-white">
				<svg class="w-6 h-6 stroke-current" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
					<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0zm6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
				</svg>
				<span class="ml-2 text-sm font-medium">Profile</span>
			</a>
		</div>
		
		@php
		$newOrdersCountBooking = \App\Models\BookingAssign::whereHas('booking', function ($query) {
			$query->where('user_id', Auth::id());
		})->where('is_read', false)->count();
	@endphp
	
	<!-- Booking Session Inquiries -->
	<a href="{{ route('user.booking.list') }}" class="flex items-center w-full h-12 px-3 mt-2 rounded hover:bg-[#5a2600] hover:text-white">
		<svg class="w-6 h-6 stroke-current" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
			<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h11m4 0h3m-7-7l-4 4h11l-4-4M3 14h11m4 0h3m-7 7l-4-4h11l-4 4" />
		</svg>
		<span class="ml-2 text-sm font-medium">Booking Session Inquiries</span>
		@if($newOrdersCountBooking > 0)
			<span class="ml-2 px-2 py-1 text-xs font-bold text-white bg-red-500 rounded-full">
				{{ $newOrdersCountBooking }} New
			</span>
		@endif
	</a>
	

			@php
				$newOrdersCount = \App\Models\Booking::where('user_id', Auth::id())->where('is_read', false)->count();
			@endphp

		<!-- My Orders -->
		<a href="{{route('user.booking.order')}}" class="flex items-center w-full h-12 px-3 mt-2 rounded hover:bg-[#5a2600] hover:text-white">
			<svg class="w-6 h-6 stroke-current" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
				<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h18M3 9h18M3 15h18M3 21h18M6 3v18M18 3v18" />
			</svg>
			<span class="ml-2 text-sm font-medium">My Orders</span>

			@if($newOrdersCount > 0)
				<span class="ml-2 px-2 py-1 text-xs font-bold text-white bg-red-500 rounded-full">
					{{ $newOrdersCount }} New
				</span>
			@endif
		</a>

		

		
		<div class="flex flex-col items-center w-full mt-2 border-t border-white">
			<form action="{{ route('user.logout') }}" method="POST"class="w-full">
				@csrf
				<button type="submit" class="flex items-center w-full h-12 px-3 mt-2 rounded hover:bg-[#5a2600] hover:text-white text-white">
					<svg class="w-6 h-6 stroke-current" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
						<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1m-6-1V7m0 12a2 2 0 01-2-2V7a2 2 0 012-2h6a2 2 0 012 2v4" />
					</svg>
					<span class="ml-2 text-sm font-medium logout">Logout</span>
				</button>
			</form>
		</div>
		
		
	</div>

	<a class="flex items-center justify-left w-full h-16 mt-auto bg-[#5a2600] hover:text-white pl-4" href="{{ route('professional.profile') }}" >
		<svg class="w-6 h-6 stroke-current" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
			<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0zm6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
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
