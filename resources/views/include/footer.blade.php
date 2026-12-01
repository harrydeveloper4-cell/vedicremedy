<footer>
 <div class="container">
 	<div class="row">
 		
 		<div class="col-md-3">
 		  <div class="ftr-logo">
 		  	<a href="#"><img src="{{asset('images/logo.png')}}" alt=""></a>
 		  	<ul>
 		  	  <li><a href="https://www.facebook.com/people/Vedic-Remedy/61576573210809/"><i class="fa fa-facebook" aria-hidden="true"></i></a></li>
 		  	  <li><a href="https://www.instagram.com/vedic.remedy/"><i class="fa fa-instagram" aria-hidden="true"></i></a></li>
 		  	  <li><a href="https://www.youtube.com/@vedicremedy-x4x"><i class="fa fa-youtube-play" aria-hidden="true"></i></a></li>
 		  	 
 		  	</ul>
 		  </div>	
 		</div>
 		
 		
 		<div class="col-md-3">
 			<div class="ftr-links">
 				<h5>Quick Links</h5>
 				<ul>
    <li><a href="{{ route('about') }}">About Us</a></li>
    <li><a href="{{ route('horoscope-remedy') }}">Remedy</a></li>
    <li><a href="{{ route('contact') }}">Contact Us</a></li>

    {{-- Newly Added Links --}}
    <li><a href="{{ route('disclaimer') }}">Disclaimer</a></li>
    <li><a href="{{ route('refund') }}">Refund Policy</a></li>
    <li><a href="{{ route('compliance') }}">Compliance</a></li>
    <li><a href="{{ route('professional.register') }}">Join as a Professional</a></li>
    <li><a href="{{ route('reviews') }}">Reviews</a></li>
</ul>

 			</div>
 		</div>
 		
 		
 		<div class="col-md-3">
 			<div class="ftr-links">
 				<h5>Remedy</h5>
 				<ul>
				@foreach(DB::table('services')->select('name', 'slug')->get() as $service)
					<li>
						@if($service->slug == 'horoscope-remedy')
							<a href="{{ url('/select-star') }}">{{ $service->name }}</a>
						@else
							<a href="{{ url('/service/' . $service->slug) }}">{{ $service->name }}</a>
						@endif
					</li>
				@endforeach
				</ul>
				
				
				  
 			</div>
 		</div>
 			<div class="col-md-3">
 		  <div class="ftr-logo">
 		  	<img src="{{asset('images/gdpr.webp')}}" alt="">
 		  	
 		  </div>	
 		</div>

 	</div>
 </div>
</footer>
<div class="copyright">
	<div class="container">
		<div class="copy-txt">
			<p>
   Copyright © {{ date('Y') }} Vedicremedy | All Rights Reserved |
    <a href="{{ route('terms') }}">Terms and Conditions</a> |
    <a href="{{ route('privacy') }}">Privacy Policy</a>
</p>

		<p>Design & Developed By <a target="_blank" href="https://www.americanwebtronics.com/">American Web Tronics</a></p>
		</div>
	</div>
</div>