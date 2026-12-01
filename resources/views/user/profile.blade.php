@include('user-layout.header')
@include('user-layout.topbar')
 
<section class="contact-sec profile">
    <div class="container">
       <div class="row">
          <div class="admin-profile">
              <h2 class="grd-title">User Profile</h2>
              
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

              <form method="POST" action="{{ route('user.profile.update') }}">
                  @csrf      

                  <div class="col-md-12">
                      <input type="text" name="name" value="{{ old('name', $user->name) }}" required>
                      @error('name') <span class="error-msg">{{ $message }}</span> @enderror
                  </div>

                  <div class="col-md-12">
                      <input type="email" name="email" value="{{ old('email', $user->email) }}" required>
                      @error('email') <span class="error-msg">{{ $message }}</span> @enderror
                  </div>
                  
                  <div class="col-md-12 password-field">
                      <input type="password" name="password" placeholder="New Password">
                      @error('password') <span class="error-msg">{{ $message }}</span> @enderror
                  </div>

                  <div class="col-md-12">
                      <input type="password" name="password_confirmation" placeholder="Confirm Password">
                  </div>

                  <div class="col-md-12">
                      <button class="theme-btn1" type="submit">Update Profile</button>
                  </div> 
              </form>
          </div>
       </div>
    </div>
</section>

@include('layouts.footer')
