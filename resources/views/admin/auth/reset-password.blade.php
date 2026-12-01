@include('include.head')

<section class="contact-sec login-sec">
  <div class="container">
     <div class="row">
        <div class="login">
            <h2 class="grd-title">Reset Password</h2>
            <form method="POST" action="{{ route('admin.password.update') }}">
                @csrf
                <input type="hidden" name="token" value="{{ $token }}">

                <div class="col-md-12">
                    <input type="email" name="email" placeholder="Enter your email" required>
                </div>

                <div class="col-md-12">
                    <input type="password" name="password" placeholder="New Password" required>
                </div>

                <div class="col-md-12">
                    <input type="password" name="password_confirmation" placeholder="Confirm New Password" required>
                </div>
        
                <div class="col-md-12">
                    <button class="theme-btn1" type="submit">Reset Password</button>
                </div>
            </form>
        </div>
     </div>
  </div>
</section>

@include('include.links')
