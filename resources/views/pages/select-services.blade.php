@include('include.head')
@include('include.header')


<section class="banner">
  <div class="container">

@if(session()->get('selected_package_price') != "")
<div id="package-alert" class="alert alert-info d-flex justify-content-between align-items-center">
    <div>
        You selected the package:
        <strong>{{ session('selected_package_name') }}</strong>
        — Price: ${{ number_format(session('selected_package_price'), 2) }}
    </div>
    <a href="{{ route('remove.selected.package') }}" 
       class="btn-close remove-package" 
       style="text-decoration:none; color:#000; font-size:20px;">&times;</a>
</div>

@endif


    @if(session('success'))
            <div class=" flex success-alert items-center justify-between p-2 mb-4 text-sm text-green-700   rounded-lg" role="alert">
                <div class="flex items-center">
                    <svg class="w-5 h-5 mr-2 text-green-700" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    <span>{{ session('success') }}</span>
                </div>
                <button onclick="this.parentElement.remove();" class="text-green-700 hover:text-green-900">
                    &times;
                </button>
            </div>
            @endif
      <div class="slide-cap" data-aos="fade-up">
          <h6 data-aos="fade-down" data-aos-delay="100">Select </h6>
          <h1 data-aos="zoom-in" data-aos-delay="200">Service</h1>
      </div>

      <div class="slide-vedie">
          @foreach($services as $service)
              <div class="slide-ved" data-aos="fade-up">
                @if($service->slug == 'horoscope-remedy')
                    <a href="{{ route('select-star') }}">
                @else
                    <a href="{{ route('pages.service', ['slug' => $service->slug]) }}">
                @endif
                        <span>
                            <img src="{{ asset('storage/' . $service->image) }}" alt="{{ $service->name }}">
                        </span>
                        <h5>{{ $service->name }}</h5>
                    </a>

              </div>
          @endforeach
      </div>
   
  </div>
</section>

@include('include.footer')
@include('include.links')


<script>
  // Initialize AOS
  AOS.init({
    duration: 2000, // Optional global override
    once: true, // Animates only once on scroll
  });
</script>
<script>
    document.addEventListener("DOMContentLoaded", function () {
        const closeBtn = document.querySelector(".remove-package");
        closeBtn.addEventListener("click", function (e) {
            // Add class before navigating
            const alertDiv = document.getElementById("package-alert");
            alertDiv.classList.add("closed");
        });
    });
</script>
