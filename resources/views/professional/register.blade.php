@include('include.head')

<section class="contact-sec login-sec">
  <div class="container">
     <div class="row">
        <div class="login">
            <h2 class="grd-title">Join as a Professional</h2>
            <p style="text-align: center; margin-bottom: 20px;">Apply to become a professional on our platform. Your application will be reviewed by our admin team.</p>
            
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            
            <form action="{{ route('professional.register.submit') }}" method="POST" enctype="multipart/form-data">
                @csrf 
                <div class="row">
                    <div class="col-md-6">
                        <input type="text" name="name" placeholder="Full Name" value="{{ old('name') }}" required>
                        @error('name')
                            <span class="error-msg">{{ $message }}</span>
                        @enderror
                    </div>   

                    <div class="col-md-6">
                        <input type="email" name="email" placeholder="Email" value="{{ old('email') }}" required>
                        @error('email')
                            <span class="error-msg">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <input type="text" name="phone" placeholder="Phone Number" value="{{ old('phone') }}" required>
                        @error('phone')
                            <span class="error-msg">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <input type="text" name="profession" placeholder="Profession (e.g., Astrologer, Numerologist)" value="{{ old('profession') }}" required>
                        @error('profession')
                            <span class="error-msg">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                    <div class="col-md-12">
                        <input type="number" name="experience" placeholder="Years of Experience" value="{{ old('experience') }}" min="0" required>
                        @error('experience')
                            <span class="error-msg">{{ $message }}</span>
                        @enderror
                    </div>

                <div class="row">
                    <div class="col-md-6 password-field">
                        <input type="password" name="password" id="password" placeholder="Password" required>
                        <span class="toggle-password" onclick="togglePassword()">
                            <i class="fa fa-eye"></i>
                        </span>
                        @error('password')
                            <span class="error-msg">{{ $message }}</span>
                        @enderror
                    </div>
    
                    <div class="col-md-6">
                        <input type="password" name="password_confirmation" placeholder="Confirm Password" required>
                        @error('password_confirmation')
                            <span class="error-msg">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="col-md-12">
                    <button class="theme-btn1" type="submit">Submit Application</button>
                </div> 
                
                <div class="col-md-12" style="text-align: center; margin-top: 15px;">
                    <p style="color: #fff;">Already have an account? <a href="{{ route('professional.login') }}" style="color: #f39c12;">Login here</a></p>
                </div>
            </form>
        </div>
     </div>
  </div>
</section>

@include('include.links')

<script>
    function togglePassword() {
        var passwordField = document.getElementById("password");
        var icon = document.querySelector(".toggle-password i");

        if (passwordField.type === "password") {
            passwordField.type = "text";
            icon.classList.remove("fa-eye");
            icon.classList.add("fa-eye-slash");
        } else {
            passwordField.type = "password";
            icon.classList.remove("fa-eye-slash");
            icon.classList.add("fa-eye");
        }
    }
</script>
