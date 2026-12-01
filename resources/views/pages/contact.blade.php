@include('include.head')


<div class="static-header">
  @include('include.header')
</div>
    

<section class="inn-banner">
    <div class="container">
      <h2 class="grd-title">Contact Us</h2>
  </div>
</section>

<section class="contact-sec">
  <div class="container">
     @if(session('success'))
        <div class="alert alert-success mt-3">
            {{ session('success') }}
        </div>
    @endif
    @if(isset($errors) && $errors->any())
        <div class="alert alert-danger mt-3">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    <form action="{{ route('contact.submit') }}" method="POST">
        @csrf
        <div class="row">
            <div class="col-md-6">
                <input type="text" name="name" value="{{ old('name') }}" placeholder="Name" required>
            </div>
            <div class="col-md-6">
                <input type="email" name="email" value="{{ old('email') }}" placeholder="Email" required>
            </div>
            <div class="col-md-12">
                <input type="text" name="phone" value="{{ old('phone') }}" placeholder="Phone">
            </div>
            <div class="col-md-12">
                <textarea name="message" placeholder="Message">{{ old('message') }}</textarea> 
                <div class="mb-3 recaptcha-wrapper">
                    <div class="g-recaptcha" data-sitekey="{{ config('services.recaptcha.site_key') }}"></div>
                    @error('g-recaptcha-response')
                        <span class="text-danger d-block mt-2 font-weight-bold">{{ $message }}</span>
                    @enderror
                </div>
                <input class="theme-btn1" type="submit" name="send" value="Submit">
            </div>
        </div>
    </form>

   
  </div>
</section>


@include('include.cta')
@include('include.footer')
@include('include.links')



<script>
  // Initialize AOS
  AOS.init({
    duration: 2000, // Optional global override
    once: true, // Animates only once on scroll
  });
</script>
