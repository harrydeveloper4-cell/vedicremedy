@include('include.head')
@include('include.header')

<section class="contact-sec profile">
    <div class="container" style="padding-top: 200px;">
        <div class="row">
            <div class="col-md-8 mx-auto">
                <h3 class="grd-title text-center mb-4" style="font-size: 42px; font-weight: 600;">Client Reviews</h3>

                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        {{ session('error') }}
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                @endif

                <!-- Review Form -->
                <div class="card mb-5" style="border-radius: 10px; box-shadow: 0 0 20px rgba(0,0,0,0.15);">
                    <div class="card-body p-4">
                        <h2 class="mb-4" style="font-weight: 600; color: #fff;">Write a Review</h2>
                        <form action="{{ route('reviews.store') }}" method="POST">
                            @csrf
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="name" class="form-label" style="color: #fff;">Name <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                           id="name" name="name" 
                                           value="{{ old('name', Auth::user()->name ?? '') }}" required style="background-color: transparent; color: #fff;">
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="email" class="form-label" style="color: #fff;">Email <span class="text-danger">*</span></label>
                                    <input type="email" class="form-control @error('email') is-invalid @enderror" style="background-color: transparent; color: #fff;"
                                            id="email" name="email" 
                                           value="{{ old('email', Auth::user()->email ?? '') }}" required>
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="mb-3">
                                <label for="rating" class="form-label" style="color: #fff;">Rating <span class="text-danger">*</span></label>
                                <div class="rating-input">
                                    <input type="hidden" name="rating" id="rating" value="{{ old('rating', 5) }}" required>
                                    <div class="stars">
                                        @for($i = 5; $i >= 1; $i--)
                                            <span class="star" data-rating="{{ $i }}" style="font-size: 30px; cursor: pointer; color: #ddd;">★</span>
                                        @endfor
                                    </div>
                                    <small style="color: #fff;">Click on a star to rate</small>
                                </div>
                                @error('rating')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label for="comment" class="form-label" style="color: #fff;">Your Review <span class="text-danger">*</span></label>
                                <textarea class="form-control @error('comment') is-invalid @enderror" style="background-color: transparent; color: #fff;" 
                                          id="comment" name="comment" rows="5"
                                          placeholder="Please share your experience..." required>{{ old('comment') }}</textarea>
                                @error('comment')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small style="color: #fff;">Minimum 10 characters required</small>
                            </div>
                            <button type="submit" class="theme-btn1">Submit Review</button>
                        </form>
                    </div>
                </div>

                <!-- Existing Reviews -->
                <h2 class="mb-4" style="font-weight: 600; color: #fff;">What Our Clients Say</h2>
                
                @if($reviews->count() > 0)
                    @foreach($reviews as $review)
                        <div class="card mb-3" style="border-radius: 10px; box-shadow: 0 2px 5px rgba(0,0,0,0.1);">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <div>
                                        <h5 class="mb-1">{{ $review->name }}</h5>
                                        <small class="text-muted">{{ $review->email }}</small>
                                    </div>
                                    <div class="rating-display">
                                        @for($i = 1; $i <= 5; $i++)
                                            <span style="color: {{ $i <= $review->rating ? '#ffc107' : '#ddd' }};">★</span>
                                        @endfor
                                    </div>
                                </div>
                                <p class="mb-2">{{ $review->comment }}</p>
                                <small class="text-muted">{{ $review->created_at->format('F d, Y') }}</small>
                            </div>
                        </div>
                    @endforeach

                    <!-- Pagination -->
                    <div class="mt-4">
                        {{ $reviews->links() }}
                    </div>
                @else
                    <div class="alert alert-info">
                        <p class="mb-0" style="color: #000000;">No reviews yet. Be the first to leave a review!</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>

@include('include.footer')

<script>
    // Star rating functionality
    document.addEventListener('DOMContentLoaded', function() {
        const stars = document.querySelectorAll('.star');
        const ratingInput = document.getElementById('rating');

        stars.forEach(star => {
            star.addEventListener('click', function() {
                const rating = parseInt(this.getAttribute('data-rating'));
                ratingInput.value = rating;
                
                stars.forEach((s, index) => {
                    const starRating = parseInt(s.getAttribute('data-rating'));
                    if (starRating <= rating) {
                        s.style.color = '#ffc107';
                    } else {
                        s.style.color = '#ddd';
                    }
                });
            });

            star.addEventListener('mouseover', function() {
                const rating = parseInt(this.getAttribute('data-rating'));
                stars.forEach((s, index) => {
                    const starRating = parseInt(s.getAttribute('data-rating'));
                    if (starRating <= rating) {
                        s.style.color = '#ffc107';
                    } else {
                        s.style.color = '#ddd';
                    }
                });
            });
        });

        // Reset stars on mouseout if no rating selected
        document.querySelector('.rating-input').addEventListener('mouseleave', function() {
            const currentRating = parseInt(ratingInput.value);
            stars.forEach(s => {
                const starRating = parseInt(s.getAttribute('data-rating'));
                if (starRating <= currentRating) {
                    s.style.color = '#ffc107';
                } else {
                    s.style.color = '#ddd';
                }
            });
        });
    });
</script>
