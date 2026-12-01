@include('include.head')
@include('include.header')

<section class="banner terms">
    <div class="container py-5">
        <h1 class="mb-4 text-center grd-title" data-aos="fade-up">Refund Policy</h1>

        <div data-aos="fade-up" data-aos-delay="100">
            <p>
                Below you will find our refund rules, including when you can cancel and how refunds are handled.
            </p>
        </div>

        <div data-aos="fade-up" data-aos-delay="200">
            <h4 class="grd-title">1. Cancellation Window</h4>
            <ul style="color: rgba(255,255,255,0.7); line-height: 1.8;">
                <li>You can cancel or reschedule your booking up to <strong>48 hours</strong> before your scheduled
                    call.</li>
                <li>Cancellations made within 48 hours of the scheduled call time are not eligible for any changes or
                    refunds.</li>
            </ul>
        </div>

        <div data-aos="fade-up" data-aos-delay="300">
            <h4 class="grd-title">2. Refund Eligibility</h4>
            <ul style="color: rgba(255,255,255,0.7); line-height: 1.8;">
                <li>All services are generally non-refundable.</li>
                <li>A refund may only be considered if there is a verified technical failure on our server side during
                    the scheduled session.</li>
                <li>Failure to attend the session (No-show) will result in a total loss of the booking fee.</li>
            </ul>
        </div>

        <div data-aos="fade-up" data-aos-delay="400">
            <h4 class="grd-title">3. Processing Timeline</h4>
            <ul style="color: rgba(255,255,255,0.7); line-height: 1.8;">
                <li>Approved refund requests are processed within <strong>2 to 5 weeks</strong>.</li>
                <li>Funds will be returned to the original payment method used during checkout.</li>
            </ul>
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