@include('include.head')
@include('include.header')




<section class="selection-room tantrics">
  <div class="container">
    <div class="slide-cap" data-aos="fade-up">
      <h1 data-aos="zoom-in" data-aos-delay="200">Our VedicRemedy Packages</h1>
      <h5>Real guidance. Real clarity. Real change.<br>Pick the session that fits where you're at right now.</h5>
    </div>

    <div class="row flex-box">
      @foreach ($packages as $package)
        <div class="col-md-4">
          <div class="package-card" data-aos="fade-up" data-aos-delay="100">

            <div class="card-content">
              <span class="icon">
                <img src="{{ asset('images/banner-icon3.png') }}" alt="{{ $package->name }}">
              </span>

              <h5>{{ $package->name }} - ${{ number_format($package->price, 2) }} ({{ $package->duration }} mins)</h5>

              <div class="card-desc">
                <p>{!! $package->description !!}</p>
              </div>
            </div>

            <div class="d-flex flex-column gap-2">
              <form action="{{ route('setService') }}" method="POST">
                @csrf
                <input type="hidden" value="{{ $package->id }}" name="package_id">
                <button type="submit" class="btn-card theme-btn1 mb-2">
                  Select Package
                </button>
              </form>

              <div class="d-flex gap-2">
                  {{--
                  <a href="{{ route('package.checkout', $package->id) }}" class="btn-card theme-btn2 text-center flex-grow-1" style="text-decoration: none; background: #6772e5; color: white; padding: 10px; border-radius: 5px; font-size: 14px;">
                    Stripe
                  </a> --}}
                  <a href="{{ route('package.paypal', $package->id) }}" class="btn-card theme-btn2 text-center flex-grow-1" style="text-decoration: none; background: #ffc439; color: black; padding: 10px; border-radius: 5px; font-size: 14px;">
                    PayPal
                  </a>
              </div>
            </div>

          </div>
        </div>
      @endforeach

    </div>
  </div>
</section>

<section class="redirect-to-call">
  <div class="container">
    <h5>Vedic Remedy is currently offering a limited-time complimentary 15-minute consultation.</h5>
    <p>Start with the <a href="{{ url('/service/book-your-free-discovery-call') }}">Free Call</a></p>
  </div>
</section>

@include('include.footer')
@include('include.links')
<style>
  .redirect-to-call {
    color: white;
    padding-top: 50px;
  }

  .selection-room {
    padding: 230px 0 90px;
  }

  .selection-room .package-card {
    position: relative;
    overflow: hidden;
    border-radius: 15px;
    box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
    transition: all 0.3s ease;

  }

  .selection-room .package-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 30px rgba(0, 0, 0, 0.15);
  }

  .selection-room .btn-card {
    border: none;
    width: 100%;
    text-align: center;
    background: transparent;
    padding: 30px 20px;
    position: relative;
    cursor: pointer;
    display: block;
  }

  .selection-room .btn-card .card-content {
    transition: all 0.3s ease;
  }

  .selection-room .btn-card .icon img {
    width: 60px;
    height: 60px;
    margin-bottom: 15px;
  }

  .selection-room .btn-card h5 {
    font-size: 18px;
    font-weight: 600;
  }

  /* === Description Hover Overlay === */
  /*.selection-room .card-desc {*/
  /*  position: absolute;*/
  /*  left: 0;*/
  /*  bottom: -100%;*/
  /*  width: 100%;*/
  /*  background: #fff;*/
  /*  padding: 20px;*/
  /*  text-align: left;*/
  /*  border-top: 1px solid #eee;*/
  /*  transition: all 0.4s ease;*/
  /*  box-shadow: 0 -4px 10px rgba(0,0,0,0.05);*/
  /*}*/

  /*.selection-room .card-desc p {*/
  /*  font-size: 14px;*/
  /*  color: #555;*/
  /*  margin: 0;*/
  /*}*/

  /* === Hover Effect === */
  /*.selection-room .package-card:hover .card-desc {*/
  /*  bottom: 0;*/
  /*}*/

  /*.selection-room .package-card:hover .card-content {*/
  /*  opacity: 0.7;*/
  /*  transform: translateY(-5px);*/
  /*}*/
</style>

<script>
  // Initialize AOS
  AOS.init({
    duration: 2000, // Optional global override
    once: true, // Animates only once on scroll
  });
</script>