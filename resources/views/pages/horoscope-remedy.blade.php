@include('include.head')
@include('include.header')
    

<section class="selection-room">
  <div class="container">
    <div class="row flex-box">
      
      <div class="col-md-3">
        <div class="connect-btn">
          <a href="">
            <span><img src="{{ asset('images/livechat-icon.png') }}" alt=""></span>
            <h4>Live Session</h4>
          </a>
        </div>
      </div>

      <div class="col-md-6">
        <div class="ctgry-sec">
          <a href="{{ route('select-star') }}">
            <span><img src="{{ asset('images/banner-icon1.png') }}" alt=""></span>
            <h3 class="grd-title">Horoscope Remedy</h3>
          </a>
        </div>
      </div>

      <div class="col-md-3">
        <div class="connect-btn">
          <a href="">
            <span><img src="{{ asset('images/videocall-icon.png') }}" alt=""></span>
            <h4>Video Call</h4>
          </a>
        </div>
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