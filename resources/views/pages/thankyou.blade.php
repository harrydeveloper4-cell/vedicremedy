@include('include.head')
@include('include.header')
    

<section class="thankyou selection-room">
   <div class="slide-cap container">
            <h1>Thank You</h1>
            <a class="theme-btn1" href="/">Go to Homepage</a>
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