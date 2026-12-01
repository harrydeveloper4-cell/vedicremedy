@include('include.head')
<style>
    .payment-container {
        min-height: 80vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 50px 0;
    }

    .payment-box {
        background: rgba(255, 255, 255, 0.05);
        backdrop-filter: blur(15px);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 30px;
        padding: 50px;
        text-align: center;
        max-width: 500px;
        width: 100%;
        box-shadow: 0 20px 50px rgba(0, 0, 0, 0.3);
    }

    .paypal-logo {
        height: 40px;
        margin-bottom: 30px;
    }

    .payment-title {
        color: #fff;
        font-family: 'Playfair Display', serif;
        font-size: 2rem;
        margin-bottom: 15px;
    }

    .payment-amount {
        font-size: 3rem;
        font-weight: 800;
        color: #ffc439;
        margin-bottom: 30px;
        display: block;
    }

    .payment-desc {
        color: rgba(255, 255, 255, 0.6);
        margin-bottom: 40px;
        line-height: 1.6;
    }

    #paypal-button-container {
        margin-top: 20px;
    }
</style>

<section class="payment-container">
    <div class="container d-flex justify-content-center">
        <div class="payment-box">
            <img src="https://img.icons8.com/color/96/000000/paypal.png" alt="PayPal" class="paypal-logo">
            <h2 class="payment-title">PayPal Checkout</h2>
            <span class="payment-amount">${{ $amount }}</span>
            <p class="payment-desc">Finalize your payment securely via PayPal. Your booking will be confirmed instantly
                after a successful transaction.</p>

            <div id="paypal-button-container"></div>
            <div id="payment-message" class="hidden"></div>
        </div>
    </div>
</section>

@include('include.links')
@php
    $paypalClientId = env('PAYPAL_MODE') === 'production'
        ? env('PAYPAL_LIVE_CLIENT_ID')
        : env('PAYPAL_SANDBOX_CLIENT_ID');
@endphp

<script src="https://www.paypal.com/sdk/js?client-id={{ $paypalClientId }}&currency=USD"></script>
<script>
    paypal.Buttons({
        style: {
            layout: 'vertical',
            color: 'gold',
            shape: 'pill',
            label: 'paypal'
        },
        createOrder: function (data, actions) {
            return actions.order.create({
                purchase_units: [{
                    amount: {
                        value: '{{ $amount }}'
                    }
                }]
            });
        },
        onApprove: function (data, actions) {
            return actions.order.capture().then(function (details) {
                window.location.href = "{{ route('order.submit') }}?redirect_status=succeeded&amount={{ $amount }}&user_id={{ $user->id }}&booking_id={{ $booking }}";
            });
        },
        onError: function (err) {
            console.error(err);
            alert('An error occurred during the transaction. Please try again.');
        }
    }).render('#paypal-button-container');
</script>