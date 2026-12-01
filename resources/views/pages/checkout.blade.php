@include('include.head')
@include('include.header')

<section class="checkout selection-room">
   <div class="container">
      <h1 class="grd-title">Our Professional Is Ready. Please Share Your Details</h1>

      <div class="row">
         <!-- Left Side: Checkout Form -->
         <form action="{{ route('checkout.process') }}" method="POST">
            @csrf
            <div class="row">
                
               <div class="col-md-6">
                  <input type="text" name="first_name" placeholder="First Name" required>
               </div>
               <div class="col-md-6">
                  <input type="text" name="last_name" placeholder="Last Name" required>
               </div>
               <div class="col-md-6">
                  <input type="text" name="religion" placeholder="Religion">
               </div>
               <div class="col-md-6">
                  <input type="text" name="star" placeholder="Your Star">
               </div>
               <div class="col-md-6">
                    <input type="email" name="email" value="{{ $userData->email }}" readonly required>
               </div>
               <div class="col-md-6">
                    <input type="text" name="phone" placeholder="Phone" value="{{ $userData->phone }}"  readonly required>
               </div>
               <div class="col-md-6">
                  <input type="text" name="city" placeholder="City">
               </div>
               <div class="col-md-6">
                  <input type="text" name="state" placeholder="State">
               </div>
               <div class="col-md-12">
                  <textarea name="message" placeholder="Message"></textarea>
               </div>
         
               <!-- 🔥 Hidden Fields for Cart Data 🔥 -->
               @if(session('cart') && count(session('cart')) > 0)
               @foreach(session('cart') as $key => $item)
                   <input type="hidden" name="cart[{{ $key }}][service_id]" value="{{ $item['service_id'] }}">
                   <input type="hidden" name="cart[{{ $key }}][service_name]" value="{{ $item['name'] }}">
                   <input type="hidden" name="cart[{{ $key }}][service_type]" value="{{ $item['service_type'] ?? 'Not Selected' }}">
                   <input type="hidden" name="cart[{{ $key }}][day]" value="{{ $item['day'] }}">
                   <input type="hidden" name="cart[{{ $key }}][time_slot]" value="{{ $item['time_slot'] }}">
                   <input type="hidden" name="cart[{{ $key }}][price]" value="{{ $item['price'] }}">
                   <input type="hidden" name="cart[{{ $key }}][zodiac_sign]" value="{{ $item['zodiac_sign'] ?? 'Not Selected' }}"> <!-- ✅ Zodiac Sign Added -->

                    {{-- ✅ Image Path Hidden Field --}}
                     @if(!empty($item['image_path']))
                           <input type="hidden" name="cart[{{ $key }}][image_path]" value="{{ $item['image_path'] }}">
                     @endif
               @endforeach
           @endif
           
         
               <div class="col-md-12 mb-5 mt-5">
                  <h1 class="grd-title">Select Payment Method</h1>
                  <div class="payment-methods-grid">
                    {{--
                      <label class="payment-card" for="stripe">
                          <input type="radio" name="payment_method" id="stripe" value="stripe" checked>
                          <div class="card-inner">
                              <div class="card-icon">
                                  <i class="fa fa-credit-card"></i>
                              </div>
                              <div class="card-details">
                                  <span class="method-name">Credit / Debit Card</span>
                                  <span class="method-desc">Pay securely with Stripe</span>
                              </div>
                              <div class="card-logos">
                                  <img src="https://img.icons8.com/color/48/000000/visa.png" alt="Visa">
                                  <img src="https://img.icons8.com/color/48/000000/mastercard.png" alt="Mastercard">
                              </div>
                              <div class="card-check">
                                  <i class="fa fa-check-circle"></i>
                              </div>
                          </div>
                      </label>
                    --}}

                      <label class="payment-card" for="paypal">
                          <input type="radio" name="payment_method" id="paypal" value="paypal">
                          <div class="card-inner">
                              <div class="card-icon paypal-icon">
                                  <i class="fa fa-paypal"></i>
                              </div>
                              <div class="card-details">
                                  <span class="method-name">PayPal</span>
                                  <span class="method-desc">Pay via your PayPal account</span>
                              </div>
                              <div class="card-logos">
                                  <img src="https://img.icons8.com/color/48/000000/paypal.png" alt="PayPal">
                              </div>
                              <div class="card-check">
                                  <i class="fa fa-check-circle"></i>
                              </div>
                          </div>
                      </label>
                  </div>
                  <div class="col-md-12 text-center">
                     <button class="theme-btn1 w-50 py-3" id="submit-button" type="submit">
                        <h2>Complete Your Order</h2>
                     </button>
                  </div>
               </div>
            </div>
         </form>
         
      </div>
   </div>
</section>

<style>
   .payment-title {
       color: #d4af37;
       font-family: 'Playfair Display', serif;
       font-size: 2.2rem;
       font-weight: 700;
       margin-bottom: 40px !important;
   }

   .payment-methods-grid {
       display: grid;
       grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
       gap: 25px;
       margin-bottom: 20px;
       margin-top: 20px;
       max-width: 900px;
       margin-left: auto;
       margin-right: auto;
   }

   .payment-card {
       position: relative;
       cursor: pointer;
       width: 100%;
       margin: 0;
   }

   .payment-card input[type="radio"] {
       position: absolute;
       opacity: 0;
       width: 0;
       height: 0;
   }

   .card-inner {
       background: rgba(255, 255, 255, 0.03);
       backdrop-filter: blur(12px);
       -webkit-backdrop-filter: blur(12px);
       border: 1px solid rgba(255, 255, 255, 0.1);
       border-radius: 20px;
       padding: 25px;
       display: flex;
       align-items: center;
       transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
       position: relative;
       box-shadow: 0 4px 30px rgba(0, 0, 0, 0.1);
   }

   .payment-card:hover .card-inner {
       background: rgba(255, 255, 255, 0.08);
       transform: translateY(-8px);
       border-color: #e48e34;
       box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
   }

   .payment-card input[type="radio"]:checked + .card-inner {
       background: rgba(255, 255, 255, 0.1);
       border-color: #e48e34;
       box-shadow: 0 10px 40px #e48e3433;
   }

   .card-icon {
       width: 55px;
       height: 55px;
       background: linear-gradient(135deg, #e48e34, #e48e34);
       border-radius: 15px;
       display: flex;
       align-items: center;
       justify-content: center;
       margin-right: 20px;
       font-size: 24px;
       color: #1a1a1a;
       flex-shrink: 0;
   }

   .paypal-icon {
       background: linear-gradient(135deg, #003087, #009cde);
       color: #fff;
   }

   .card-details {
       flex-grow: 1;
       text-align: left;
   }

   .method-name {
       display: block;
       font-size: 1.15rem;
       font-weight: 700;
       color: #fff;
       margin-bottom: 2px;
   }

   .method-desc {
       display: block;
       font-size: 0.85rem;
       color: rgba(255, 255, 255, 0.5);
   }

   .card-logos {
       display: flex;
       gap: 8px;
       margin-top: 10px;
   }

   .card-logos img {
       height: 20px;
       width: auto;
       object-fit: contain;
   }

   .card-check {
       position: absolute;
       top: 15px;
       right: 15px;
       color: #d4af37;
       font-size: 22px;
       opacity: 0;
       transform: scale(0.5);
       transition: all 0.3s ease;
   }

   .payment-card input[type="radio"]:checked + .card-inner .card-check {
       opacity: 1;
       transform: scale(1);
   }

   #submit-button {
       background: linear-gradient(135deg, #d4af37, #b8860b);
       border: none;
       color: #000;
       font-size: 1.1rem;
       letter-spacing: 1.5px;
       text-transform: uppercase;
       font-weight: 800;
       border-radius: 50px;
       transition: all 0.4s ease;
       box-shadow: 0 10px 20px rgba(0,0,0,0.2);
       margin-top: 20px;
   }

   #submit-button:hover {
       transform: translateY(-3px) scale(1.02);
       box-shadow: 0 15px 30px rgba(212, 175, 55, 0.3);
       background: linear-gradient(135deg, #e5be42, #d4af37);
   }
</style>

@include('include.links')

<script>
   AOS.init({
      duration: 2000,
      once: true,
   });
</script>
