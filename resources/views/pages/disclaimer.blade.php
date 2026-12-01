@include('include.head')
@include('include.header')

<section class="banner terms">
    <div class="container py-5">
        <h1 class="mb-4 text-center grd-title" data-aos="fade-up">Disclaimer</h1>

        <div data-aos="fade-up" data-aos-delay="100">
            <p>
                By using this site you accept our disclaimer. Verified astrologers offer guidance. Advice is subjective and may differ. We give no warranties for accuracy or results. Seek advice before relying on content.
            </p>
        </div>

        <div data-aos="fade-up" data-aos-delay="200">
            <h4 class="grd-title">1. Accuracy And No Warranties</h4>
            <p>
                Guidance reflects interpretation; astrologers suggest remedies in good faith; we give no warranties on accuracy, service, or software.
            </p>
        </div>

        <div data-aos="fade-up" data-aos-delay="300">
            <h4 class="grd-title">2. No Liability</h4>
            <p>
                We are not liable for astrologers’ errors or outcomes; disclose your state fully and seek professional advice.
            </p>
        </div>
    </div>
</section>

@include('include.footer')
@include('include.links')

<script>
  AOS.init({
    duration: 2000,
    once: true,
  });
</script>
