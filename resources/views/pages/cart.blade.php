@include('include.head')
@include('include.header')
    

<section class="cart selection-room">
    <div class="container">
        <div class="cart-content">
            <div class="row">
                <div class="col-md-8">
                    <table class="cart-items">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Price</th>
                                <th>Quantity</th>
                                <th>Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>
                                    <div class="product-img">
                                        <img src="{{ asset('images/banner-icon3.png') }}" alt="">  
                                        Product Name
                                    </div>
                                </td>
                                <td>$40.00</td>
                                <td class="quantity">
                                    <div class="btn">
                                        <button>-</button>
                                        <input type="text" value="1">
                                        <button>+</button>
                                    </div>
                                </td>
                                <td>$40.00</td>
                            </tr>
                            <tr>
                                <td>
                                    <div class="product-img">
                                        <img src="{{ asset('images/banner-icon3.png') }}" alt="">  
                                        Product Name
                                    </div>
                                </td>
                                <td>$40.00</td>
                                <td class="quantity">
                                    <div class="btn">
                                        <button>-</button>
                                        <input type="text" value="1">
                                        <button>+</button>
                                    </div>
                                </td>
                                <td>$40.00</td>
                            </tr>
                        </tbody>
                    </table>    
                </div>
                <div class="col-md-4">
                    <div class="cart-totals">
                        <h2>Cart totals</h2>
                        <div class="row">
                            <p>Subtotal</p>
                            <p>$40.00</p>
                        </div>
                        <div class="shipping">
                            <span>Shipping</span>
                            <p>Enter your address to view shipping options.  
                                <span class="calculate-shipping">Calculate Shipping</span>
                            </p>
                        </div>
                        <div class="row">
                            <span>Total</span>
                            <span>$40.00</span>
                        </div>
                        <a href="{{ route('checkout') }}" class="theme-btn1">PROCEED TO CHECK OUT</a>
                    </div>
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