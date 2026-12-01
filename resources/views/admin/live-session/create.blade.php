@include('layouts.header')
@include('layouts.topbar')

<section class="contact-sec profile">
   
       <div class="row">
          <div class="admin-profile">
              <h2 class="grd-title">Create Service</h2>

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

              @if ($errors->any())
              <div class="p-4 mb-4 text-sm text-red-700 bg-red-100 border border-red-400 rounded-lg">
                  <ul>
                      @foreach ($errors->all() as $error)
                          <li>{{ $error }}</li>
                      @endforeach
                  </ul>
              </div>
              @endif

              <form method="POST" action="{{ route('services.store') }}" enctype="multipart/form-data">
                  @csrf      

                  <div class="col-md-12">
                      <input type="text" name="name" placeholder="Service Name" value="{{ old('name') }}" required>
                  </div>

                  <div class="col-md-12">
                      <textarea name="description" placeholder="Service Description" required>{{ old('description') }}</textarea>
                  </div>

                  <div class="col-md-12">
                      <input type="number" name="price" placeholder="Price" value="{{ old('price') }}" required>
                  </div>

                  <div class="col-md-12">
                      <input type="number" name="duration" placeholder="Duration (in minutes)" value="{{ old('duration') }}" required>
                  </div>

                  <div class="col-md-12">
                      <input type="file" name="image" accept="image/*">
                  </div>

                  <div class="col-md-12">
                      <button class="theme-btn1" type="submit">Create Service</button>
                  </div>  
              </form>
          </div>
       </div>
 
</section>

@include('layouts.footer')
