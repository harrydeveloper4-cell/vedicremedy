@include('layouts.header')
@include('layouts.topbar')

<section class="contact-sec profile">
   
       <div class="row">
          <div class="admin-profile">
              <h2 class="grd-title">Assign Booking to Professional</h2>

              @if(session('success'))
              <div class="border-l-4 flex items-center justify-between p-4 mb-4 text-sm text-green-700 bg-green-100 border border-green-400 rounded-lg" role="alert">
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

              <form method="post" action="{{ route('admin.booking.assign.post', $booking->id) }}">
                  @csrf      

                  <!-- Service Name & Type -->
                  <div class="col-md-12">
                      <label for="service_name">Service Name</label>
                      <input type="text" id="service_name" name="service_name" value="{{ $booking->service->name ?? 'N/A' }}" readonly class="readonly-input">
                  </div>

                  <div class="col-md-12">
                      <label for="service_type">Service Type</label>
                      <input type="text" id="service_type" name="service_type" value="{{ $booking->service_type ?? 'N/A' }}" readonly class="readonly-input">
                  </div>

                  <!-- User Info -->
                  <div class="col-md-12">
                      <label for="user_name">User Name</label>
                      <input type="text" id="user_name" name="user_name" value="{{ $booking->first_name }} {{ $booking->last_name }}" readonly class="readonly-input">
                  </div>

                  <div class="col-md-12">
                      <label for="email">Email</label>
                      <input type="email" id="email" name="email" value="{{ $booking->email }}" readonly class="readonly-input">
                  </div>

                  <div class="col-md-12">
                      <label for="price">Price</label>
                      <input type="text" id="price" name="price" value="${{ number_format($booking->price, 2) }}" readonly class="readonly-input">
                  </div>
                  
                  <!-- Dropdown for Professional -->
                  <div class="col-md-12">
                      <label for="professional_id">Assign to Professional</label>
                      <select id="professional_id" name="professional_id" required>
                          <option value="">Select Professional</option>
                          @foreach($professionals as $professional)
                              <option value="{{ $professional->id }}">{{ $professional->first_name }} {{ $professional->last_name }}</option>
                          @endforeach
                      </select>
                  </div>

                  <!-- Submit Button -->
                  <div class="col-md-12">
                      <button class="theme-btn1" type="submit">Assign Booking</button>
                  </div> 
              </form>
          </div>
       </div>
    
</section>

@include('layouts.footer')
