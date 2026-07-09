@extends('layouts.main')

@section('content')

<!-- HERO / MAIN IMAGE -->
<section class="dest-hero container">
  <div class="dest-hero-image">

    <img src="{{ asset('assets/destinations-hero.jpg') }}" class="hero-slide active">
    <img src="{{ asset('assets/destinations-hero-2.jpg') }}" class="hero-slide">
    <img src="{{ asset('assets/destinations-hero-3.jpg') }}" class="hero-slide">
    <img src="{{ asset('assets/destinations-hero-4.jpg') }}" class="hero-slide">
    <img src="{{ asset('assets/destinations-hero-5.jpg') }}" class="hero-slide">

  </div>

  <div class="dest-hero-dots">
    <span class="dot active"></span>
    <span class="dot"></span>
    <span class="dot"></span>
    <span class="dot"></span>
    <span class="dot"></span>
  </div>
</section>

<!-- EXPLORE DESTINATIONS TITLE -->
<section class="dest-section container">
  <div class="dest-section-header">
    <h2>Explore Destinations</h2>
    <p>Choose your destination to see the accommodations available there.</p>
  </div>

  <div class="dest-grid">

    @foreach($destinasi as $item)
    <article class="dest-card">
      <div class="dest-image">
        <img
          src="{{ asset('assets/' . ($item->hero_image ?? 'placeholder.jpg')) }}"
          alt="{{ $item->desa }}">
      </div>

      <div class="dest-content">
        <h3>{{ $item->desa }}</h3>

        <p>
          {{ \Illuminate\Support\Str::limit($item->deskripsi, 120) }}
        </p>

        <a
          href="{{ route('destinations.show', $item->slug) }}"
          class="btn-pill">
          See Details
        </a>
      </div>
    </article>
    @endforeach

  </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', () => {
  const slides = document.querySelectorAll('.hero-slide');
  const dots = document.querySelectorAll('.dest-hero-dots .dot');

  if (!slides.length || !dots.length) {
    console.warn('Hero slider: slides or dots not found');
    return;
  }

  let current = 0;
  const delay = 5000;

  function showSlide(index) {
    slides.forEach((slide, i) => {
      slide.classList.toggle('active', i === index);
      dots[i].classList.toggle('active', i === index);
    });
  }

  function nextSlide() {
    current = (current + 1) % slides.length;
    showSlide(current);
  }

  let autoplay = setInterval(nextSlide, delay);

  dots.forEach((dot, index) => {
    dot.addEventListener('click', () => {
      current = index;
      showSlide(current);
      clearInterval(autoplay);
      autoplay = setInterval(nextSlide, delay);
    });
  });
});
</script>

@endsection