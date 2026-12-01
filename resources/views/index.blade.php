@include('include.head')
@include('include.header')

    

<section class="banner">
  <div class="container">
    @if(session('success'))
            <div class=" flex success-alert items-center justify-between p-2 mb-4 text-sm text-green-700   rounded-lg" role="alert">
                <div class="flex items-center" style="display: flex; align-items: center;">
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
      <div class="slide-cap" data-aos="fade-up">
          <h6 data-aos="fade-down" data-aos-delay="100">Welcome To</h6>
          <h1 data-aos="zoom-in" data-aos-delay="200">VedicRemedy</h1>
      </div>

      <div class="slide-vedie">
  @foreach($services as $service)
    <div class="slide-ved" data-aos="fade-up">
      @if($service->slug == 'horoscope-remedy')
        <a href="{{ route('select-star') }}">
      @elseif($service->slug == 'discovery-call')
        <a href="{{ route('pages.service', ['slug' => 'discovery-call']) }}">
      @else
        <a href="{{ route('pages.service', ['slug' => $service->slug]) }}">
      @endif
          <span>
             @php
                $imagePath = public_path('storage/' . $service->image);
                $fallbackPath = public_path($service->image);
            @endphp

            @if(\Illuminate\Support\Facades\File::exists($imagePath))
                <img src="{{ asset('storage/' . $service->image) }}" alt="{{ $service->name }}">
            @elseif(\Illuminate\Support\Facades\File::exists($fallbackPath))
                <img src="{{ asset('/' . $service->image) }}" alt="{{ $service->name }}">
            @else
                <img src="{{ asset('images/logo.png') }}" alt="Default Logo">
            @endif


          </span>
          <h5>{{ $service->name }}</h5>
        </a>
    </div>
  @endforeach
</div>

    @guest
      <div class="create-account" data-aos="zoom-in" data-aos-duration="1000">
          <a class="theme-btn1" href="{{route('user.register')}}">Create An Account</a>
      </div>
    @endguest
  </div>
</section>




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
        <h2 class="grd-title" data-aos="fade-down" data-aos-duration="1000">About Pure VedicRemedy</h2>
        <p data-aos="fade-right" data-aos-delay="200" data-aos-duration="1000">
         At VedicRemedy, we use ancient Vedic science to solve the stuff that keeps you stuck. Whether it's energy blocks, strange patterns, or things you can't explain, we deal with what others ignore.


            </p>
        <p data-aos="fade-left" data-aos-delay="400" data-aos-duration="1000">
         Our remedies are rooted in numerology, palm reading, face reading, horoscope guidance, and paranormal correction. Each is built to match your situation — nothing generic or random.


        </p>
                <p data-aos="fade-left" data-aos-delay="400" data-aos-duration="1000">
       We work with real people, one-on-one. You’ll feel seen, guided, and clearer — without fluff or filters. This is Vedic healing done right.




        </p>
        <div class="theme-btn-box" data-aos="zoom-in" data-aos-delay="600" data-aos-duration="1000">
          <a class="theme-btn1"  href="{{ route('about') }}">Read more</a>
        </div>
      </div>
      </div>

    </div>
  </div>
</section>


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




  


<!--<section class="prod-sec" id="products">-->
<!--  <div class="row">-->
    
<!--    <div class="col-md-4">-->
<!--      <div class="prod-title" data-aos="fade-up" data-aos-duration="1000">-->
<!--        <h3>Top 10 Religious <span>Products</span> You May Select</h3>-->
<!--      </div>-->
<!--    </div>-->

<!--    <div class="col-md-8">-->
<!--      <div class="prod-slider">-->
<!--  <div class="prod-slide" data-aos="fade-up" data-aos-delay="100" data-aos-duration="1000">-->
<!--    <span><img src="{{asset('images/prod1.png')}}" alt=""></span>-->
<!--    <div class="prod-slide-blk">-->
<!--      <a href="">Hindu Mala 256 Beats</a>-->
<!--      <div class="flx-pric">-->
<!--        <div class="prod-pric">-->
<!--          <h5><b>$300.98</b> <del>$350.99</del></h5>-->
<!--        </div>-->
<!--        <div class="stars">-->
<!--          <i class="fa fa-star" aria-hidden="true"></i>-->
<!--          <i class="fa fa-star" aria-hidden="true"></i>-->
<!--          <i class="fa fa-star" aria-hidden="true"></i>-->
<!--          <i class="fa fa-star" aria-hidden="true"></i>-->
<!--          <i class="fa fa-star" aria-hidden="true"></i>-->
<!--        </div>-->
<!--      </div>-->
<!--    </div>-->
<!--  </div>-->

<!--  <div class="prod-slide" data-aos="fade-up" data-aos-delay="200" data-aos-duration="1000">-->
<!--    <span><img src="{{asset('images/prod2.png')}}" alt=""></span>-->
<!--    <div class="prod-slide-blk">-->
<!--      <a href="">Hindu Mala 256 Beats</a>-->
<!--      <div class="flx-pric">-->
<!--        <div class="prod-pric">-->
<!--          <h5><b>$300.98</b> <del>$350.99</del></h5>-->
<!--        </div>-->
<!--        <div class="stars">-->
<!--          <i class="fa fa-star" aria-hidden="true"></i>-->
<!--          <i class="fa fa-star" aria-hidden="true"></i>-->
<!--          <i class="fa fa-star" aria-hidden="true"></i>-->
<!--          <i class="fa fa-star" aria-hidden="true"></i>-->
<!--          <i class="fa fa-star" aria-hidden="true"></i>-->
<!--        </div>-->
<!--      </div>-->
<!--    </div>-->
<!--  </div>-->

<!--  <div class="prod-slide" data-aos="fade-up" data-aos-delay="300" data-aos-duration="1000">-->
<!--    <span><img src="{{asset('images/prod3.png')}}" alt=""></span>-->
<!--    <div class="prod-slide-blk">-->
<!--      <a href="">Hindu Mala 256 Beats</a>-->
<!--      <div class="flx-pric">-->
<!--        <div class="prod-pric">-->
<!--          <h5><b>$300.98</b> <del>$350.99</del></h5>-->
<!--        </div>-->
<!--        <div class="stars">-->
<!--          <i class="fa fa-star" aria-hidden="true"></i>-->
<!--          <i class="fa fa-star" aria-hidden="true"></i>-->
<!--          <i class="fa fa-star" aria-hidden="true"></i>-->
<!--          <i class="fa fa-star" aria-hidden="true"></i>-->
<!--          <i class="fa fa-star" aria-hidden="true"></i>-->
<!--        </div>-->
<!--      </div>-->
<!--    </div>-->
<!--  </div>-->

<!--  <div class="prod-slide" data-aos="fade-up" data-aos-delay="400" data-aos-duration="1000">-->
<!--    <span><img src="{{asset('images/prod1.png')}}" alt=""></span>-->
<!--    <div class="prod-slide-blk">-->
<!--      <a href="">Hindu Mala 256 Beats</a>-->
<!--      <div class="flx-pric">-->
<!--        <div class="prod-pric">-->
<!--          <h5><b>$300.98</b> <del>$350.99</del></h5>-->
<!--        </div>-->
<!--        <div class="stars">-->
<!--          <i class="fa fa-star" aria-hidden="true"></i>-->
<!--          <i class="fa fa-star" aria-hidden="true"></i>-->
<!--          <i class="fa fa-star" aria-hidden="true"></i>-->
<!--          <i class="fa fa-star" aria-hidden="true"></i>-->
<!--          <i class="fa fa-star" aria-hidden="true"></i>-->
<!--        </div>-->
<!--      </div>-->
<!--    </div>-->
<!--  </div>-->
<!--</div>-->

<!--    </div>-->

<!--  </div>-->
<!--</section>-->

@include('include.call-to-action')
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