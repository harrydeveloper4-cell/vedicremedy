@include('include.head')

<section class="contact-sec login-sec">
    <div class="container">
        <div class="row">
            <div class="login">
                <h2 class="grd-title">User Register</h2>
                <form id="payment-form" action="{{ route('user.register') }}" method="POST">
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
                            <input type="text" name="phone" placeholder="Phone Number" value="{{ old('phone') }}"
                                required>
                            @error('phone')
                                <span class="error-msg">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <input type="text" name="place_of_birth" placeholder="Place of Birth"
                                value="{{ old('place_of_birth') }}" required>
                            @error('place_of_birth')
                                <span class="error-msg">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <label for="dob">Date of Birth</label>
                            <input type="date" name="date_of_birth" placeholder="Date of Birth"
                                value="{{ old('date_of_birth') }}" required>
                            @error('date_of_birth')
                                <span class="error-msg">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="tob">Time of Birth</label>

                            <input type="time" id="time_of_birth" name="time_of_birth"
                                value="{{ old('time_of_birth') }}" required>

                            <div class="mt-2">
                                <label>
                                    <input type="checkbox" id="unknown_tob">
                                    I don’t know my time of birth
                                </label>
                            </div>

                            @error('time_of_birth')
                                <span class="error-msg">{{ $message }}</span>
                            @enderror
                        </div>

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
                        <button class="theme-btn1" id="submit-button" type="submit">Submit</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

@include('include.links')

<script src="https://js.stripe.com/v3/"></script>
<script>
    var stripe = Stripe("{{ env('STRIPE_KEY') }}");
    var elements = stripe.elements();
    var card = elements.create("card");
    card.mount("#card-element");

    card.addEventListener("change", function (event) {
        var displayError = document.getElementById("card-errors");
        if (event.error) {
            displayError.textContent = event.error.message;
        } else {
            displayError.textContent = "";
        }
    });

    var form = document.getElementById("payment-form");
    form.addEventListener("submit", function (event) {
        event.preventDefault();
        document.getElementById("submit-button").disabled = true;

        stripe.createPaymentMethod({
            type: "card",
            card: card
        }).then(function (result) {
            console.log(result); // Debugging: Check this in Console

            if (result.error) {
                document.getElementById("card-errors").textContent = result.error.message;
                document.getElementById("submit-button").disabled = false;
            } else {
                document.getElementById("payment-method").value = result.paymentMethod.id;
                console.log("Payment Method ID:", result.paymentMethod.id); // Debugging
                form.submit();
            }
        });
    });

</script>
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
<script>
    document.getElementById('unknown_tob').addEventListener('change', function () {
        const tob = document.getElementById('time_of_birth');

        if (this.checked) {
            tob.value = '00:00';
            tob.readOnly = true;
            tob.removeAttribute('required');
        } else {
            tob.value = '';
            tob.readOnly = false;
            tob.setAttribute('required', 'required');
        }
    });
</script>