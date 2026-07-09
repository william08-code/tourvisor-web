@extends('layouts.main')

@section('content')

<!-- HERO IMAGE -->
<section class="contact-hero container">
  <div class="hero-wrapper">

    <img src="{{ asset('assets/contact-us-hero.jpg') }}" class="hero-slide active">
    <img src="{{ asset('assets/contact-us-hero-2.jpg') }}" class="hero-slide">
    <img src="{{ asset('assets/contact-us-hero-3.jpg') }}" class="hero-slide">
    <img src="{{ asset('assets/contact-us-hero-4.jpg') }}" class="hero-slide">

  </div>

  <div class="hero-dots">
    <span class="dot active"></span>
    <span class="dot"></span>
    <span class="dot"></span>
    <span class="dot"></span>
  </div>
</section>

<!-- TITLE -->
<section class="contact-title">
  <div class="contact-container">
    <h1></h1>
  </div>
</section>


<!-- CONTACT CARD -->
<section class="contact-section container">
  <div class="contact-card">

    <h3 class="contact-card-title">Contact Information</h3>

    <div class="contact-card-content">
      <div class="contact-photo">
        <img src="{{ asset('assets/hero2.jpg') }}" alt="">
      </div>

      <div class="contact-details">
        <p>
          If you have any questions or need assistance. We’re here to help you
          with any inquiries you might have about your stay.
        </p>

        <div class="contact-info-item">
          <i class="fa fa-envelope" aria-hidden="true"></i>
          <a href="mailto:example@mail.com">example@mail.com</a>
        </div>

        <div class="contact-info-item">
          <i class="fa fa-phone" aria-hidden="true"></i>
          <span>+12 345 6789</span>
        </div>

        <div class="contact-socials">
          <a href="#"><i class="fa-brands fa-square-x-twitter" style="color: #000000;"></i></a>
          <a href="#"><i class="fa-brands fa-square-instagram" style="color: #000000;"></i></a>
          <a href="#"><i class="fa-brands fa-facebook" style="color: #000000;"></i></a>
        </div>

      </div>
    </div>

  </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', () => {

  document.querySelectorAll('.contact-hero').forEach(hero => {

    const slides = hero.querySelectorAll('.hero-slide');
    const dots = hero.querySelectorAll('.hero-dots .dot');

    if (!slides.length || slides.length !== dots.length) return;

    let current = 0;
    const delay = 4000;

    function show(index) {
      slides.forEach((s,i)=> s.classList.toggle('active', i === index));
      dots.forEach((d,i)=> d.classList.toggle('active', i === index));
    }

    function next() {
      current = (current + 1) % slides.length;
      show(current);
    }

    show(current);
    let timer = setInterval(next, delay);

    dots.forEach((dot, index) => {
      dot.addEventListener('click', () => {
        current = index;
        show(current);
        clearInterval(timer);
        timer = setInterval(next, delay);
      });
    });

  });

});
</script>

@endsection