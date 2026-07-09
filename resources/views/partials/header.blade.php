<!-- Header -->
<header class="header">
  <div class="container header-content">
    <div class="logo">Tourvisor</div>

    <nav class="nav">
      <a href="{{ route('home') }}">Home</a>
      <a href="{{ route('destinations.index') }}">Destinations</a>
      <a href="{{ route('contact-us') }}">Contact Us</a>

      @auth
      <!-- USER LOGGED IN -->
      <div class="user-menu">
        <img
          src="{{ Auth::user()->avatar }}"
          alt="{{ Auth::user()->name }}"
          class="user-avatar"
          id="userAvatar">

        <div class="user-dropdown" id="userDropdown">
          <a href="{{ route('profile') }}">Profile</a>
          <a href="{{ route('reviews.mine') }}" class="dropdown-item">Reviews</a>
          <a href="{{ route('favorites.index') }}">Favorite</a>

          <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="logout-btn">Sign out</button>
          </form>
        </div>
      </div>
      @else
      <!-- USER NOT LOGGED IN -->
      <button class="btn-signin" id="openLoginModal">
        Sign in
      </button>
      @endauth


    </nav>
  </div>
</header>