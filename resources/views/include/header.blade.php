<header>
  <div class="container">
     <nav class="navbar navbar-expand-lg navbar-light bg-light">
        <a class="navbar-brand" href="{{ route('home') }}">
          <img src="{{asset('images/logo.png')}}" alt=""> 
        </a>
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
          <ul class="navbar-nav mr-auto">
            <li class="nav-item active">
              <a class="nav-link" href="{{ route('home') }}">Home</a>
            </li>
            <li class="nav-item">
    <a class="nav-link" href="{{ route('about') }}">About</a>
</li>
            <li class="nav-item">
              <a class="nav-link" href="{{ route('select-star') }}">Remedy</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="{{ route('pages.packages') }}">Packages</a>
            </li>
          </ul>
          <div class="form-inline my-2 my-lg-0 hdr-btns">
    @if(Auth::guard('admin')->check())
        <a href="{{ route('admin.dashboard') }}" class="hdr-btn1">
            Dashboard
        </a>
        <a href="{{ route('admin.logout') }}"
           class="hdr-btn2"
           onclick="event.preventDefault();
           document.getElementById('admin-logout').submit();">
            Logout
        </a>
        <form id="admin-logout"
              action="{{ route('admin.logout') }}"
              method="POST"
              style="display:none;">
            @csrf
        </form>
    @elseif(Auth::guard('professional')->check())

        <a href="{{ route('professional.dashboard') }}" class="hdr-btn1">
            Dashboard
        </a>
        <a href="{{ route('professional.logout') }}"
           class="hdr-btn2"
           onclick="event.preventDefault();
           document.getElementById('professional-logout').submit();">
            Logout
        </a>
        <form id="professional-logout"
              action="{{ route('professional.logout') }}"
              method="POST"
              style="display:none;">
            @csrf
        </form>
    @elseif(Auth::guard('web')->check())
        <a href="{{ route('user.dashboard') }}" class="hdr-btn1">
            Dashboard
        </a>
        <a href="{{ route('user.logout') }}"
           class="hdr-btn2"
           onclick="event.preventDefault();
           document.getElementById('user-logout').submit();">
            Logout
        </a>
        <form id="user-logout"
              action="{{ route('user.logout') }}"
              method="POST"
              style="display:none;">
            @csrf
        </form>
    @else
        <a href="{{ route('user.register') }}" class="hdr-btn1">
            Get Started
        </a>
        <a href="{{ route('user.login') }}" class="hdr-btn2">
            Login
        </a>
    @endif
    <a href="{{ route('cart.view') }}" class="cart-icon">
        🛒
        <span class="cart-count">
            {{ session('cart') ? count(session('cart')) : 0 }}
        </span>
    </a>
</div>
        </div>
      </nav>
  </div>    
</header>