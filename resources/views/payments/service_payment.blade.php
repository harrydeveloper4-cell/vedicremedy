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

    .stripe-logo {
        height: 60px;
        margin-bottom: 30px;
        color: #635bff;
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
        color: #d4af37;
        margin-bottom: 30px;
        display: block;
    }

    #payment-form {
        text-align: left;
    }

    #payment-element {
        margin-bottom: 24px;
    }

    #submit {
        background: linear-gradient(135deg, #d4af37, #b8860b);
        border: none;
        color: #000;
        font-size: 1.1rem;
        letter-spacing: 1.5px;
        text-transform: uppercase;
        font-weight: 800;
        border-radius: 50px;
        width: 100%;
        padding: 15px;
        transition: all 0.4s ease;
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
    }

    #submit:hover {
        transform: translateY(-3px);
        box-shadow: 0 15px 30px rgba(212, 175, 55, 0.3);
    }

    #submit:disabled {
        opacity: 0.5;
        cursor: not-allowed;
    }

    #payment-message {
        color: #ff4d4d;
        margin-top: 20px;
        text-align: center;
    }

    .spinner {
        display: inline-block;
        width: 20px;
        height: 20px;
        border: 3px solid rgba(0, 0, 0, 0.3);
        border-radius: 50%;
        border-top-color: #000;
        animation: spin 1s ease-in-out infinite;
    }

    @keyframes spin {
        to {
            transform: rotate(360deg);
        }
    }

    .hidden {
        display: none;
    }
</style>

<section class="payment-container">
    <div class="container d-flex justify-content-center">
        <div class="payment-box">
            <h2 class="payment-title">Stripe Checkout</h2>
            <span class="payment-amount">${{ $amount }}</span>

            <script src="https://js.stripe.com/v3/"></script>
            <form id="payment-form">
                <div id="payment-element"></div>
                <button id="submit">
                    <div class="spinner hidden" id="spinner"></div>
                    <span id="button-text">Pay Now</span>
                </button>
                <div id="payment-message" class="hidden"></div>
            </form>
        </div>
    </div>
</section>

@include('include.links')

<script>
    const stripe = Stripe("{{ env('STRIPE_KEY') }}");
    let elements;

    initialize();
    checkStatus();

    document
        .querySelector("#payment-form")
        .addEventListener("submit", handleSubmit);

    async function initialize() {
        const clientSecret = '{{ $secret }}';
        elements = stripe.elements({ clientSecret });

        const paymentElementOptions = {
            layout: "tabs",
            theme: 'night',
            variables: {
                colorPrimary: '#d4af37',
            }
        };

        const paymentElement = elements.create("payment", paymentElementOptions);
        paymentElement.mount("#payment-element");
    }

    async function handleSubmit(e) {
        e.preventDefault();
        setLoading(true);

        const { error } = await stripe.confirmPayment({
            elements,
            confirmParams: {
                return_url: "{{route('order.submit')}}?amount={{ $amount }}&user_id={{ $user->id }}&booking_id={{ $booking }}",
            },
        });

        if (error.type === "card_error" || error.type === "validation_error") {
            showMessage(error.message);
        } else {
            showMessage("An unexpected error occurred.");
        }

        setLoading(false);
    }

    async function checkStatus() {
        const clientSecret = new URLSearchParams(window.location.search).get("payment_intent_client_secret");
        if (!clientSecret) return;

        const { paymentIntent } = await stripe.retrievePaymentIntent(clientSecret);
        switch (paymentIntent.status) {
            case "succeeded": showMessage("Payment succeeded!"); break;
            case "processing": showMessage("Your payment is processing."); break;
            case "requires_payment_method": showMessage("Your payment was not successful, please try again."); break;
            default: showMessage("Something went wrong."); break;
        }
    }

    function showMessage(messageText) {
        const messageContainer = document.querySelector("#payment-message");
        messageContainer.classList.remove("hidden");
        messageContainer.textContent = messageText;
        setTimeout(function () {
            messageContainer.classList.add("hidden");
        }, 4000);
    }

    function setLoading(isLoading) {
        if (isLoading) {
            document.querySelector("#submit").disabled = true;
            document.querySelector("#spinner").classList.remove("hidden");
            document.querySelector("#button-text").classList.add("hidden");
        } else {
            document.querySelector("#submit").disabled = false;
            document.querySelector("#spinner").classList.add("hidden");
            document.querySelector("#button-text").classList.remove("hidden");
        }
    }
</script>