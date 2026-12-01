<section class="call-out">
  <div class="container">
    <div class="row flex-box">
      
      <div class="col-md-6">
        <div class="calout-img">
          <img src="{{asset('images/callout-img.png')}}" alt="">
        </div>
      </div>
      <div class="col-md-6">
        <div class="calout-blk" data-aos="zoom-in" data-aos-duration="1000">
        <h3 class="grd-title">Join Our Membership for Daily Bits of Astrology</h3>
        <p>Get daily insights from numerology, horoscope charts, and face/palm reading wisdom sent straight to your inbox.

        </p>
<div class="theme-btn-box checkout" data-aos="fade-up" data-aos-delay="200">
       @if(session('newsletter_success'))
         <div class="alert alert-success mb-3">
             {{ session('newsletter_success') }}
         </div>
       @endif
       <form action="{{ route('newsletter.subscribe') }}" method="POST">
        @csrf
          <input type="email" name="email" value="{{ old('email') }}" placeholder="Enter your email" required class="mb-3">
          @error('email', 'newsletter')
            <div class="mb-2" style="color: #ffb4b4; font-size: 14px; font-weight: 500;">{{ $message }}</div>
          @enderror
          <div class="mb-3 recaptcha-wrapper">
             <div class="g-recaptcha" data-sitekey="{{ config('services.recaptcha.site_key') }}"></div>
             @error('g-recaptcha-response', 'newsletter')
                <div class="mt-2" style="color: #ffb4b4; font-size: 14px; font-weight: 500;">{{ $message }}</div>
             @enderror
          </div>
          <button type="submit" class="theme-btn1">Subscribe Now</button>
        </form>
      </div>

      </div>
      </div>

    </div>
  </div>
</section>
