@include('include.head')
@include('include.header')

<section class="cart selection-room">
  
    <div class="container">
        @if(session('success_cart'))
    <div class="alert alert-success alert-dismissible fade show d-flex align-items-center" role="alert">
        <!-- Success Icon -->
        <svg class="bi me-2" width="20" height="20" fill="currentColor" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16">
            <path d="M16 8a8 8 0 1 1-16 0 8 8 0 0 1 16 0zm-3.97-2.97a.75.75 0 0 0-1.06 0L7.75 8.19l-1.72-1.72a.75.75 0 0 0-1.06 1.06l2.25 2.25a.75.75 0 0 0 1.06 0l4.25-4.25a.75.75 0 0 0 0-1.06z"/>
        </svg>
        
        <!-- Alert Message -->
        <span><strong>Success!</strong> {{ session('success_cart') }}</span>

        <!-- SVG Close Button -->
        <button type="button" class="btn-close-custom" data-bs-dismiss="alert" aria-label="Close">
            <svg width="16" height="16" fill="currentColor" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16">
                <path d="M4.646 4.646a.5.5 0 0 1 .708 0L8 7.293l2.646-2.647a.5.5 0 0 1 .708.708L8.707 8l2.647 2.646a.5.5 0 0 1-.708.708L8 8.707l-2.646 2.647a.5.5 0 0 1-.708-.708L7.293 8 4.646 5.354a.5.5 0 0 1 0-.708z"/>
            </svg>
        </button>
        
    </div>
@endif



    
        <div class="cart-content">
            <div class="row">
                <div class="col-md-8">
                    @if(session('cart') && count(session('cart')) > 0)
                        <table class="cart-items">
                            <thead>
                                <tr>
                                    <th>Service</th>
                                    <th>Price</th>
                                    {{-- <th>Day</th> --}}
                                    <th>Time Slot</th>
                                    <th>Service Type</th> <!-- Add Service Type Column -->
                                    <th>Remove</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php $total = 0; @endphp
                                @foreach(session('cart') as $key => $item)
                                    @php $total += $item['price']; @endphp
                                    <tr>
                                        <td>
                                            <div class="product-img">
                                                <img src="{{ $item['image'] }}" alt="{{ $item['name'] }}">
                                                  {{ $item['name'] }}
                                            </div>
                                        </td>
                                        <td>${{ number_format($item['price'], 2) }}</td>
                                        {{-- <td>{{ $item['day'] }}</td> --}}
                                        <td>{{ $item['time_slot'] }}</td>
                                        <td>
                                            {{ $item['service_type'] ?? 'Not Selected' }}
                                        </td>
                                        
                                        

                                        <td>
                                            <form action="{{ route('cart.remove', $key) }}" method="POST">
                                                @csrf
                                                <button type="submit" class="btn btn-danger">X</button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                            
                        </table>
                    @else
                        <p>Your cart is empty.</p>
                    @endif    
                </div>
                <div class="col-md-4">
                    <div class="cart-totals">
                        <h2>Cart totals</h2>
                        <div class="row">
                            <span>Total</span>
                            <span>${{ $total }}</span>
                        </div>
                        
                        <div class="shipping">
                            <span>Shipping</span>
                            <p>Enter your address to view shipping options.  
                                <span class="calculate-shipping">Calculate Shipping</span>
                            </p>
                        </div>
                        <div class="row">
                            <span>Total</span>
                            <span>${{ number_format($total, 2) }}</span>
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
<script>
    function updateCartCount(count) {
        let cartCounter = document.querySelector('.cart-count');

        if (cartCounter) {
            cartCounter.style.animation = 'none'; // Reset animation
            void cartCounter.offsetWidth; // Trigger reflow
            cartCounter.innerText = count;
            cartCounter.style.animation = 'flyIn 0.4s ease-out'; // Apply animation again
        }
    }

    // Example: Update cart count (call this after cart update)
    document.addEventListener('DOMContentLoaded', function() {
        updateCartCount({{ session('cart') ? count(session('cart')) : 0 }});
    });
</script>

