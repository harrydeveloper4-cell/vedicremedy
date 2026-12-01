@include('include.head')

<div class="static-header">
  @include('include.header')
</div>

<section class="about-sec">
  <div class="container">
    <div class="row flex-box">
      
      <div class="col-md-6">
        <div class="about-img">
          <img src="{{asset('images/boy.png')}}" alt="">
        </div>
      </div>

      <div class="col-md-6">
        <div class="about-blk" data-aos="fade-up" data-aos-duration="1000">
          <h2 class="grd-title" data-aos="fade-down" data-aos-duration="1000">About VedicRemedy</h2>
          
          <p data-aos="fade-right" data-aos-delay="200" data-aos-duration="1000">
            At VedicRemedy, we use ancient Vedic science to solve the stuff that keeps you stuck. Whether it's energy blocks, strange patterns, or things you can't explain, we deal with what others ignore.
          </p>

          <p data-aos="fade-left" data-aos-delay="400" data-aos-duration="1000">
            Our remedies are rooted in numerology, palm reading, face reading, horoscope guidance, and paranormal correction. Each is built to match your situation — nothing generic or random.
          </p>

          <p data-aos="fade-left" data-aos-delay="600" data-aos-duration="1000">
            We work with real people, one-on-one. You’ll feel seen, guided, and clearer — without fluff or filters. This is Vedic healing done right.
          </p>
          
          <div class="theme-btn-box" data-aos="zoom-in" data-aos-delay="800" data-aos-duration="1000">
            <a class="theme-btn1" href="{{route('home')}}">Book Now</a>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>

<section class="awards-sec" style="padding: 100px 0; background: #000; position: relative; overflow: hidden;">
  <div class="container">
    <div class="awards-title text-center mb-5" data-aos="fade-up" data-aos-duration="1000">
      <h3 class="grd-title" style="font-size: 36px; margin-bottom: 20px;">Professional's Awards and Recognitions</h3>
      <p style="color: rgba(255,255,255,0.7); max-width: 700px; margin: 0 auto;">Our expertise is recognized globally for its depth and accuracy in ancient Vedic sciences.</p>
    </div>

    <div class="row">
      <!-- Award for each remedy -->
      <div class="col-md-3 mb-4">
        <div class="award-card" style="background: rgba(187, 131, 31, 0.1); border: 1px solid #bb831f; padding: 30px; border-radius: 15px; text-align: center; height: 100%; transition: all 0.3s ease;" data-aos="zoom-in" data-aos-delay="100">
          <div class="award-icon" style="font-size: 40px; color: #d4a853; margin-bottom: 15px;">
            <i class="fa fa-trophy"></i>
          </div>
          <h5 style="color: #fff; margin-bottom: 10px;">Excellence in Palm Reading</h5>
          <p style="color: rgba(255,255,255,0.6); font-size: 14px;">International Vedic Federation Award 2023</p>
        </div>
      </div>

      <div class="col-md-3 mb-4">
        <div class="award-card" style="background: rgba(187, 131, 31, 0.1); border: 1px solid #bb831f; padding: 30px; border-radius: 15px; text-align: center; height: 100%; transition: all 0.3s ease;" data-aos="zoom-in" data-aos-delay="200">
          <div class="award-icon" style="font-size: 40px; color: #d4a853; margin-bottom: 15px;">
            <i class="fa fa-medal"></i>
          </div>
          <h5 style="color: #fff; margin-bottom: 10px;">Numerology Mastermind</h5>
          <p style="color: rgba(255,255,255,0.6); font-size: 14px;">Global Spiritual Scholars Recognition</p>
        </div>
      </div>

      <div class="col-md-3 mb-4">
        <div class="award-card" style="background: rgba(187, 131, 31, 0.1); border: 1px solid #bb831f; padding: 30px; border-radius: 15px; text-align: center; height: 100%; transition: all 0.3s ease;" data-aos="zoom-in" data-aos-delay="300">
          <div class="award-icon" style="font-size: 40px; color: #d4a853; margin-bottom: 15px;">
            <i class="fa fa-award"></i>
          </div>
          <h5 style="color: #fff; margin-bottom: 10px;">Horoscope Analysis Pro</h5>
          <p style="color: rgba(255,255,255,0.6); font-size: 14px;">Vedic Science Excellence Certificate</p>
        </div>
      </div>

      <div class="col-md-3 mb-4">
        <div class="award-card" style="background: rgba(187, 131, 31, 0.1); border: 1px solid #bb831f; padding: 30px; border-radius: 15px; text-align: center; height: 100%; transition: all 0.3s ease;" data-aos="zoom-in" data-aos-delay="400">
          <div class="award-icon" style="font-size: 40px; color: #d4a853; margin-bottom: 15px;">
            <i class="fa fa-certificate"></i>
          </div>
          <h5 style="color: #fff; margin-bottom: 10px;">Paranormal Correction</h5>
          <p style="color: rgba(255,255,255,0.6); font-size: 14px;">Ancient Wisdom Guardian Award</p>
        </div>
      </div>
    </div>
  </div>
</section>

@include('include.cta')

<section class="services-sec">
  <div class="container">
      <div class="serv-title" data-aos="fade-up" data-aos-duration="1000">
          <h3 class="grd-title">Remedy Services</h3>
      </div>
      <div class="serv-slider">
          @foreach($services as $index => $service)
              <div class="serv-slide" data-aos="fade-up" data-aos-delay="{{ 100 + ($index * 100) }}" data-aos-duration="1000">
                  <div class="serv-slide-blk">
                      <span>
                          <img src="{{ asset('storage/' . $service->image) }}" alt="{{ $service->name }}">
                      </span>
                      <div class="serv-txt">
                          <h4>{{ $service->name }}</h4>
                          <p>{{ $service->short_description ?? 'Experience the ancient power of Vedic wisdom tailored for your unique journey.' }}</p>
                          <div class="theme-btn-box">
                              @if($service->slug == 'horoscope-remedy')
                                  <a class="theme-btn1" href="{{ route('select-star') }}">Read More</a>
                              @else
                                  <a class="theme-btn1" href="{{ route('pages.service', ['slug' => $service->slug]) }}">Read More</a>
                              @endif
                              <a class="theme-btn2" href="{{ route('contact') }}">Book Session</a>
                          </div>
                      </div>
                  </div>
              </div>
          @endforeach
      </div>
  </div>
</section>

@include('include.call-to-action')
@include('include.footer')
@include('include.links')

<script>
  AOS.init({
    duration: 2000,
    once: true,
  });
</script>
