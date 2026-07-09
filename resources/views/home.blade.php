@extends('layouts.main')

@section('content')

<!-- Search Bar -->
<section class="hero">
  <h1>Stay somewhere great</h1>

  <div class="search-bar">
    <i class="fa fa-search"></i>

    <input
      type="text"
      placeholder="Hotel name or destinations"
      autocomplete="off">

    <button type="button">Search</button>

    <!-- SUGGESTION CONTAINER -->
    <div id="search-suggestions" class="search-suggestions" style="display:none"></div>
  </div>
</section>


<!-- Main Image / Carousel -->
<section class="carousel">
  <div class="carousel-image placeholders" style="background-image: url('/assets/hero1.jpg')"></div>

  <div class="dest-hero-dots">
    <span class="dot active"></span>
    <span class="dot"></span>
    <span class="dot"></span>
    <span class="dot"></span>
    <span class="dot"></span>
  </div>
</section>


<!-- You Might Like These -->
<section class="section">
  <h2>You might like these</h2>
  <p>Whatever you're into, we've got it.</p>

  {{-- WRAPPER EXISTING --}}
  <div>
    @foreach ($youMightLike as $accommodation)
    @include('partials.accommodation-card', ['item' => $accommodation])
    @endforeach
  </div>
</section>


<!-- Highest Rating -->
<section class="section">
  <h2>Highest rating</h2>
  <p>Trusted by travelers, loved by everyone.</p>

  {{-- WRAPPER EXISTING --}}
  <div>
    @foreach ($highestRating as $accommodation)
    @include('partials.accommodation-card', ['item' => $accommodation])
    @endforeach
  </div>
</section>


<!-- Explore Destinations -->
<section class="section explore">
  <div class="section-header">
    <div>
      <h2>Explore destinations</h2>
      <p>Uncover unique places and stories across Badung Regency.</p>
    </div>

    <a href="{{ route('destinations.index') }}" class="btn-outline">
      See all destinations
    </a>
  </div>

  <div class="destination-grid">
    @foreach ($destinations as $destination)
    <a href="{{ route('destinations.show', $destination->slug) }}" class="destination">
      <img
        src="{{ asset('assets/' . $destination->hero_image) }}"
        alt="{{ $destination->desa }}">
      <span>{{ $destination->desa }}</span>
    </a>
    @endforeach
  </div>
</section>


<!-- Hero Slider -->
<script>
  document.addEventListener('DOMContentLoaded', () => {
    const images = [
      '/assets/hero1.jpg',
      '/assets/hero2.jpg',
      '/assets/hero3.jpg',
      '/assets/hero4.jpg',
      '/assets/legian-street.jpg',
    ];

    const carouselImage = document.querySelector('.carousel-image');
    const dots = document.querySelectorAll('.dest-hero-dots .dot');
    let currentIndex = 0;
    let interval;

    function showSlide(index) {
      carouselImage.style.backgroundImage = `url('${images[index]}')`;

      dots.forEach(dot => dot.classList.remove('active'));
      dots[index].classList.add('active');

      currentIndex = index;
    }

    function nextSlide() {
      let next = currentIndex + 1;
      if (next >= images.length) next = 0;
      showSlide(next);
    }

    function startAutoSlide() {
      interval = setInterval(nextSlide, 5000);
    }

    function resetAutoSlide() {
      clearInterval(interval);
      startAutoSlide();
    }

    dots.forEach((dot, index) => {
      dot.addEventListener('click', () => {
        showSlide(index);
        resetAutoSlide();
      });
    });

    // init
    showSlide(0);
    startAutoSlide();
  });
</script>

<!-- Accommodations Card Carousel -->
<script>
  document.querySelectorAll('.accommodation-grid').forEach(carousel => {
    let isDown = false;
    let startX;
    let scrollLeft;

    carousel.addEventListener('mousedown', e => {
      isDown = true;
      startX = e.pageX - carousel.offsetLeft;
      scrollLeft = carousel.scrollLeft;
    });

    carousel.addEventListener('mouseup', () => isDown = false);
    carousel.addEventListener('mouseleave', () => isDown = false);

    carousel.addEventListener('mousemove', e => {
      if (!isDown) return;
      e.preventDefault();
      const x = e.pageX - carousel.offsetLeft;
      const walk = (x - startX) * 1.5;
      carousel.scrollLeft = scrollLeft - walk;
    });
  });
</script>

@endsection