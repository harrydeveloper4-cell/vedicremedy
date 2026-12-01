@include('include.head')





<section class="contact-sec login-sec">
  <div class="container">
     <div class="row">
         
        <div class="login">
            <h2 class="grd-title">Login</h2>
            <form method="POST" action="{{ route('admin.login') }}">
                @csrf      
            
                <div class="col-md-12">
                    <input type="email" name="email" placeholder="Email" value="{{ old('email') }}" required>
                    @error('email')
                        <span class="error-msg">{{ $message }}</span>
                    @enderror
                </div>
                
                <div class="col-md-12 password-field">
                    <input type="password" name="password" id="password" placeholder="Password" required>
                    <span class="toggle-password" onclick="togglePassword()">
                        <i class="fa fa-eye"></i>
                    </span>
                    @error('password')
                        <span class="error-msg">{{ $message }}</span>
                    @enderror
                </div>
            
                @if ($errors->has('email'))
                    <div class="col-md-12">
                        <span class="error-msg">{{ $errors->first('email') }}</span>
                    </div>
                @endif
            
                <div class="col-md-12 remember-me">
                    <input type="checkbox" name="remember" id="remember">
                    <label for="remember">Remember Me</label>
                </div>
            
                <div class="col-md-12">
                    <button class="theme-btn1" type="submit">Login</button>
                </div> 
                
                <div class="col-md-12">
                    <a href="{{ route('admin.password.request') }}" class="forgot-password">Forgot Password?</a>
                </div>
            </form>
            
        </div>
         
     </div>
  </div>
</section>
   



@include('include.links')


<script>
  // Initialize AOS
  AOS.init({
    duration: 2000, // Optional global override
    once: true, // Animates only once on scroll
  });
</script>
<script>
    function togglePassword() {
        var passwordInput = document.getElementById("password");
        var icon = document.querySelector(".toggle-password i");

        if (passwordInput.type === "password") {
            passwordInput.type = "text";
            icon.classList.remove("fa-eye");
            icon.classList.add("fa-eye-slash");
        } else {
            passwordInput.type = "password";
            icon.classList.remove("fa-eye-slash");
            icon.classList.add("fa-eye");
        }
    }
</script>
