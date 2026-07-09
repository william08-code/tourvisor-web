<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Tourvisor</title>
  <link rel="icon" type="image/png" href="{{ asset('assets/logo.png') }}">
  <link rel="stylesheet" href="{{ asset('css/style.css') }}">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/glightbox/dist/css/glightbox.min.css">
  @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="site-wrapper">

    {{-- HEADER --}}
    @include('partials.header')

    {{-- TEMPAT HALAMAN MENAMPILKAN KONTEN --}}
    <main class="site-content">
        @yield('content')
    </main>

    {{-- FOOTER --}}
    @include('partials.footer')

<script>
    window.FIREBASE_API_KEY = "{{ config('services.firebase.api_key') }}";
    window.FIREBASE_AUTH_DOMAIN = "{{ config('services.firebase.auth_domain') }}";
    window.FIREBASE_PROJECT_ID = "{{ config('services.firebase.project_id') }}";
    window.FIREBASE_APP_ID = "{{ config('services.firebase.app_id') }}";
</script>

<!-- SIGN IN POPUP -->
<div id="signin-overlay" class="signin-overlay">
  <div class="signin-popup">

    <button class="close-btn" id="close-signin">
      &times;
    </button>

    <img src="{{ asset('assets/logo.png') }}" class="signin-logo" alt="Logo">

    <h2 class="signin-title">Sign in to unlock<br>more of Tourvisor</h2>

    <button class="google-btn">
      <img src="{{ asset('assets/google.png') }}" alt="Google">
      Continue with Google
    </button>

    <p class="signin-terms">
      By proceeding, you agree to our
      <a href="#">Terms of Use</a>
      and confirm you have read our
      <a href="#">Privacy and Cookie Statement</a>.
    </p>

  </div>
</div>

<script type="module" src="{{ asset('js/firebase.js') }}"></script>
<script src="{{ asset('js/script.js') }}"></script>
<script src="{{ asset('js/search-suggest.js') }}"></script>

<!-- REVIEW PHOTO LIGHTBOX -->
<div id="reviewPhotoModal" class="review-photo-modal hidden">
  <span class="review-photo-close" onclick="closeReviewPhoto()">×</span>
  <img id="reviewPhotoModalImg" src="" alt="Full review photo">
</div>

<script src="https://cdn.jsdelivr.net/npm/glightbox/dist/js/glightbox.min.js"></script>
<script>
    GLightbox({
        selector: '.accommodation-lightbox',
        touchNavigation: true,
        loop: true,
        zoomable: true
    });
</script>

<script>
    window.isAuthenticated = {{ auth()->check() ? 'true' : 'false' }};
</script>

</body>
</html>
