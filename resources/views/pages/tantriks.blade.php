@include('include.head')
@include('include.header')
    

<section class="selection-room tantrics">
  <div class="container">
    <div class="row flex-box">
      
      <div class="col-md-3">
        <div class="connect-btn">
          <a href="{{ route('product-detail') }}">
          <span><img src="{{ asset('images/banner-icon3.png') }}" alt="Tantric 01"></span>
          <h4>Tantric 01</h4>
          </a>
        </div>
      </div>

      <div class="col-md-3">
        <div class="connect-btn">
          <a href="{{ route('product-detail') }}">
          <span><img src="{{ asset('images/banner-icon3.png') }}" alt="Tantric 02"></span>
          <h4>Tantric 02</h4>
          </a>
        </div>
      </div>

      <div class="col-md-3">
        <div class="connect-btn">
          <a href="{{ route('product-detail') }}">
          <span><img src="{{ asset('images/banner-icon3.png') }}" alt="Tantric 03"></span>
          <h4>Tantric 03</h4>
          </a>
        </div>
      </div>

      <div class="col-md-3">
        <div class="connect-btn">
          <a href="{{ route('product-detail') }}">
          <span><img src="{{ asset('images/banner-icon3.png') }}" alt="Tantric 04"></span>
          <h4>Tantric 04</h4>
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