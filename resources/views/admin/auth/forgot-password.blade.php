@include('include.head')

<section class="contact-sec login-sec">
  <div class="container">
     <div class="row">
        <div class="login">
            <h2 class="grd-title">Forgot Password</h2>
            <form method="POST" action="{{ route('admin.password.email') }}">
                @csrf      
                <div class="col-md-12">
                    <input type="email" name="email" placeholder="Enter your email" required>
                </div>
        
                <div class="col-md-12">
                    <button class="theme-btn1" type="submit">Send Password Reset Link</button>
                </div> 

                <div class="col-md-12">
                    <a href="{{ route('admin.login') }}" class="back-to-login">Back to Login</a>
                </div>
            </form>
        </div>
     </div>
  </div>
</section>

@include('include.links')
