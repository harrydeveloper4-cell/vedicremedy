@include('layouts.header')
@include('layouts.topbar')
 
<section class="contact-sec profile">
   
       <div class="row">
           
          <div class="admin-profile">
              <h2 class="grd-title">Profile</h2>
              <form method="POST" action="{{ route('admin.profile.update') }}">
                  @csrf      
                  <div class="col-md-12">
                    <input type="text" name="name" value="{{ $admin->name }}" required>
                  </div>
                  <div class="col-md-12">
                    <input type="email" name="email" value="{{ $admin->email }}" required>
                  </div>
                  
                  <div class="col-md-12 password-field">
                    <input type="password" name="password" placeholder="New Password">
                  </div>
          
                  <div class="col-md-12 ">
                    <input type="password" name="password_confirmation" placeholder="Confirm Password">
                  </div>
          
                  <div class="col-md-12">
                    
                      <button  class="theme-btn1" type="submit">Update Profile</button>
                  </div> 
                  
                  
              </form>
          </div>
           
       </div>
   
  </section>
     

@include('layouts.footer')


