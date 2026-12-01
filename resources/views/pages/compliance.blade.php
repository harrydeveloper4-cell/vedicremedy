@include('include.head')
@include('include.header')

<section class="banner terms">
    <div class="container py-5">
        <h1 class="mb-4 text-center grd-title" data-aos="fade-up">Compliance</h1>

        <div data-aos="fade-up" data-aos-delay="100">
            <p>
                This page explains our compliance with astrology services and website accessibility, ensuring fairness and transparency at all times.
            </p>
        </div>

        <div data-aos="fade-up" data-aos-delay="200">
            <h4 class="grd-title">1. Data Privacy</h4>
            <p>
                We follow data privacy laws to protect user information and maintain transparent practices online.
            </p>
        </div>

        <div data-aos="fade-up" data-aos-delay="300">
            <h4 class="grd-title">2. Regulatory Standards</h4>
            <p>
                We offer astrology as a wellness service under consumer and advertising rules.
            </p>
        </div>

        <div data-aos="fade-up" data-aos-delay="400">
            <h4 class="grd-title">3. Accessibility</h4>
            <p>
                Our website follows WCAG 2.1 and ADA standards so people with disabilities can use it.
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
