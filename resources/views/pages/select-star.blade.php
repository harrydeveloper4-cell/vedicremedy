@include('include.head')

<div class="hide-nav">
 
  @include('include.header')
</div>
    
<section class="select-star">
  <div class="container">
    <div class="circle-slide">
      
      <div class="slider round-slider">
        @php
        $zodiacSigns = [
            ['name' => 'Cancer', 'image' => 'cancer.png', 'description1' => 'Cancer individuals are emotional and intuitive.', 'description2' => 'They have a very strong sixth sense.'],
            ['name' => 'Leo', 'image' => 'leo.png', 'description1' => 'Leos are natural leaders, confident and bold.', 'description2' => 'Their presence is always noticeable.'],
            ['name' => 'Virgo', 'image' => 'virgo.png', 'description1' => 'Virgos are perfectionists and detail-oriented.', 'description2' => 'They like to give their best in everything.'],
            ['name' => 'Libra', 'image' => 'libra.png', 'description1' => 'Libras are known for balance and harmony.', 'description2' => 'Their nature is diplomatic and peaceful.'],
            ['name' => 'Scorpio', 'image' => 'scorpio.png', 'description1' => 'Scorpios are intense and passionate.', 'description2' => 'They are deeply loyal and highly focused.'],
            ['name' => 'Sagittarius', 'image' => 'sagitarius.png', 'description1' => 'Sagittarius individuals love adventure and freedom.', 'description2' => 'They are open-minded and optimistic.'],
            ['name' => 'Capricorn', 'image' => 'capricorn.png', 'description1' => 'Capricorns are hardworking and disciplined.', 'description2' => 'They have a practical and goal-oriented approach.'],
            ['name' => 'Aries', 'image' => 'aries.png', 'description1' => 'Aries are energetic and courageous.', 'description2' => 'They welcome new challenges with excitement.'],
            ['name' => 'Taurus', 'image' => 'taurus.png', 'description1' => 'Taurus individuals are reliable and loyal.', 'description2' => 'They value comfort and stability.'],
            ['name' => 'Gemini', 'image' => 'gemini.png', 'description1' => 'Geminis are intelligent and communicative.', 'description2' => 'They are experts in multitasking.'],
            ['name' => 'Aquarius', 'image' => 'aquarius.png', 'description1' => 'Aquarius individuals are innovative and independent.', 'description2' => 'They think differently and value freedom.'],
    ['name' => 'Pisces', 'image' => 'pisces.png', 'description1' => 'Pisces are compassionate and imaginative.', 'description2' => 'They are deeply emotional and intuitive.'],
        ];
    @endphp
    
    
    
        @foreach ($zodiacSigns as $sign)
            <div>
                <div class="starimg">
                    <a href="{{ route('horoscope.details', ['sign' => strtolower($sign['name'])]) }}">
                        <img src="{{ asset('images/' . $sign['image']) }}" alt="{{ $sign['name'] }}">
                    </a>
                </div>
            </div>
        @endforeach
      </div>

      <div class="slider slider-for star-details">
        @foreach ($zodiacSigns as $sign)
          <div class="star-det-blk">
            <div class="star-set">
              <div class="star-disp star-disp1">
                <h3>{{ $sign['name'] }}</h3>
                <p>{{ $sign['description1'] }}</p>
              </div>
              <div class="star-disp star-disp2">
                <p>{{ $sign['description2'] }}</p>
      
                <!-- Form to submit selected zodiac sign -->
                <form method="GET" action="{{ route('pages.service', ['slug' => 'horoscope-remedy']) }}">
                  <input type="hidden" name="zodiac_sign" value="{{ $sign['name'] }}">
                  <button type="submit" class="theme-btn1">Select {{ $sign['name'] }}</button>
                </form>
      
              </div>
            </div>
          </div>
        @endforeach
      </div>
      

    </div>
  </div>
</section>





@include('include.footer')
@include('include.links')





<script>
  // Initialize AOS
  AOS.init({
    duration: 2000, // Optional global override
    once: true, // Animates only once on scroll
  });
</script>
<script>
  function selectZodiac(zodiac) {
      document.getElementById('selectedZodiac').value = zodiac;
      
      // Sab details blocks ko hide karo
      document.querySelectorAll('.star-det-blk').forEach(el => el.style.display = 'none');

      // Selected zodiac ka details block show karo
      let detailsBlock = document.getElementById('details-' + zodiac.toLowerCase());
      if (detailsBlock) {
          detailsBlock.style.display = 'block';
      }
  }

  function submitForm() {
      document.getElementById('booking-form').submit();
  }
</script>
